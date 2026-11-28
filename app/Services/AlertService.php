<?php

namespace App\Services;

use App\Models\Alert;
use App\Models\SensorReading;
use App\Models\SystemSetting;
use App\Models\User;
use App\Notifications\PondAlertNotification;

class AlertService
{
    public function evaluate(SensorReading $reading): void
    {
        $sensor = $reading->sensor;
        $pond = $reading->pond;

        if (!$sensor || !$pond) {
            return;
        }

        $threshold = $pond->thresholds()
            ->where('sensor_type', $sensor->sensor_type)
            ->where('is_active', true)
            ->first();

        if (!$threshold) {
            return;
        }

        $value = (float) $reading->value;
        $severity = null;
        $thresholdValue = null;
        $condition = null;

        if ($sensor->sensor_type === 'dissolved_oxygen') {
            if (
                $threshold->critical_min !== null &&
                $value <= (float) $threshold->critical_min
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_min;
                $condition = 'below the critical minimum';
            } elseif (
                $threshold->warning_min !== null &&
                $value <= (float) $threshold->warning_min
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_min;
                $condition = 'below the warning minimum';
            }
        }

        if ($sensor->sensor_type === 'water_temperature') {
            if (
                $threshold->critical_min !== null &&
                $value <= (float) $threshold->critical_min
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_min;
                $condition = 'below the critical minimum';
            } elseif (
                $threshold->critical_max !== null &&
                $value >= (float) $threshold->critical_max
            ) {
                $severity = 'critical';
                $thresholdValue = (float) $threshold->critical_max;
                $condition = 'above the critical maximum';
            } elseif (
                $threshold->warning_min !== null &&
                $value <= (float) $threshold->warning_min
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_min;
                $condition = 'below the warning minimum';
            } elseif (
                $threshold->warning_max !== null &&
                $value >= (float) $threshold->warning_max
            ) {
                $severity = 'warning';
                $thresholdValue = (float) $threshold->warning_max;
                $condition = 'above the warning maximum';
            }
        }

        $openAlert = Alert::where('sensor_id', $sensor->id)
            ->where('sensor_type', $sensor->sensor_type)
            ->whereIn('status', ['active', 'acknowledged'])
            ->latest()
            ->first();

        // Automatically resolve alerts when readings return to normal.
        if ($severity === null) {
            if ($openAlert) {
                $oldValues = [
                    'status' => $openAlert->status,
                    'resolved_by' => $openAlert->resolved_by,
                    'resolved_at' => $openAlert->resolved_at,
                ];

                $openAlert->update([
                    'status' => 'resolved',
                    'resolved_at' => now(),
                    'resolved_by' => null,
                ]);

                app(AuditLogService::class)->log(
                    'auto_resolved',
                    'Alerts',
                    "Alert #{$openAlert->id} for pond '{$pond->pond_name}' was automatically resolved because the sensor reading returned to normal.",
                    $openAlert,
                    $oldValues,
                    [
                        'status' => $openAlert->status,
                        'resolved_by' => $openAlert->resolved_by,
                        'resolved_at' => $openAlert->resolved_at,
                    ]
                );
            }

            return;
        }

        $title = ucfirst(str_replace('_', ' ', $sensor->sensor_type))
            . ' ' . ucfirst($severity) . ' Alert';

        $message = sprintf(
            '%s reading is %.2f %s, which is %s (threshold: %.2f %s).',
            ucfirst(str_replace('_', ' ', $sensor->sensor_type)),
            $value,
            $reading->unit,
            $condition,
            $thresholdValue,
            $reading->unit
        );

        $alertData = [
            'pond_id' => $pond->id,
            'sensor_id' => $sensor->id,
            'sensor_reading_id' => $reading->id,
            'sensor_type' => $sensor->sensor_type,
            'severity' => $severity,
            'title' => $title,
            'message' => $message,
            'triggered_value' => $value,
            'threshold_value' => $thresholdValue,
        ];

        // Update an existing alert.
        if ($openAlert) {
            $wasEscalated = $openAlert->severity !== 'critical'
                && $severity === 'critical';

            $alertData['status'] = $wasEscalated
                ? 'active'
                : $openAlert->status;

            if ($wasEscalated) {
                $alertData['acknowledged_by'] = null;
                $alertData['acknowledged_at'] = null;
            }

            $openAlert->update($alertData);

            // Notify the farmer only when severity escalates
            // and critical notifications are enabled.
            if ($wasEscalated && $this->notificationsEnabled('critical')) {
                $farmer = User::find($pond->farmer_id);

                $farmer?->notify(
                    new PondAlertNotification($openAlert->fresh())
                );
            }

            return;
        }

        // Create a new alert.
        $alert = Alert::create(array_merge($alertData, [
            'status' => 'active',
        ]));

        // Notify the farmer only if this alert severity is enabled.
        if ($this->notificationsEnabled($severity)) {
            $farmer = User::find($pond->farmer_id);

            $farmer?->notify(
                new PondAlertNotification($alert)
            );
        }
    }

    /**
     * Check whether notifications are enabled for a severity.
     */
    private function notificationsEnabled(string $severity): bool
    {
        $settingKey = $severity === 'critical'
            ? 'critical_notifications'
            : 'warning_notifications';

        return SystemSetting::getValue($settingKey, '1') === '1';
    }
}
