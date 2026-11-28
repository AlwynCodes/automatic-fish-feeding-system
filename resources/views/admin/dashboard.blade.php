
<x-app-layout>
    <style>
        .dashboard-wrapper {
            background: #f3f4f6;
            min-height: 100vh;
            padding: 32px 20px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: 0 auto;
        }

        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 30px;
        }

        .dashboard-title {
            font-size: 27px;
            font-weight: 700;
            color: #111827;
        }

        .dashboard-subtitle {
            color: #6b7280;
            font-size: 14px;
            margin-top: 5px;
        }

        .refresh-label {
            color: #9ca3af;
            font-size: 12px;
            margin-top: 8px;
        }

        .section-title {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            margin-bottom: 14px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }

        .sensor-stats-grid {
            display: grid;
            grid-template-columns: repeat(6, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 21px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03);
        }

        .stat-label {
            font-size: 13px;
            color: #6b7280;
        }

        .stat-value {
            font-size: 30px;
            font-weight: 700;
            margin-top: 7px;
            line-height: 1.2;
        }

        .stat-dark { color: #111827; }
        .stat-blue { color: #2563eb; }
        .stat-purple { color: #7c3aed; }
        .stat-green { color: #15803d; }
        .stat-red { color: #dc2626; }
        .stat-orange { color: #d97706; }
        .stat-yellow { color: #ca8a04; }
        .stat-gray { color: #6b7280; }

        .dashboard-panel {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 26px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03);
        }

        .panel-header {
            padding: 19px 21px;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .panel-title {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
        }

        .panel-description {
            font-size: 12px;
            color: #6b7280;
            margin-top: 4px;
        }

        .panel-link {
            color: #2563eb;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .panel-link:hover {
            color: #1d4ed8;
            text-decoration: underline;
        }

        .table-scroll {
            width: 100%;
            overflow-x: auto;
        }

        .dashboard-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            min-width: 650px;
        }

        .dashboard-table th {
            background: #f9fafb;
            color: #6b7280;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .04em;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .dashboard-table td {
            padding: 15px 16px;
            border-top: 1px solid #e5e7eb;
            font-size: 13px;
            color: #374151;
        }

        .dashboard-table tbody tr:hover {
            background: #f9fafb;
        }

        .table-primary {
            font-weight: 600;
            color: #111827 !important;
        }

        .table-muted {
            color: #6b7280 !important;
        }

        .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .status-inactive {
            background: #f3f4f6;
            color: #4b5563;
        }

        .status-maintenance {
            background: #fef3c7;
            color: #92400e;
        }

        .severity-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .severity-critical {
            background: #fee2e2;
            color: #991b1b;
        }

        .alert-row,
        .activity-row {
            padding: 17px 21px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .alert-row:last-child,
        .activity-row:last-child {
            border-bottom: none;
        }

        .alert-row:hover,
        .activity-row:hover {
            background: #fafafa;
        }

        .alert-title,
        .activity-title {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }

        .alert-details,
        .activity-details {
            font-size: 12px;
            color: #6b7280;
            margin-top: 5px;
            line-height: 1.5;
        }

        .alert-meta,
        .activity-meta {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 5px;
        }

        .alert-right {
            display: flex;
            align-items: center;
            gap: 9px;
            flex-shrink: 0;
        }

        .empty-state {
            padding: 28px 20px;
            text-align: center;
            color: #9ca3af;
            font-size: 13px;
        }

        @media (max-width: 1000px) {
            .sensor-stats-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .sensor-stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .dashboard-wrapper {
                padding: 22px 12px;
            }

            .dashboard-title {
                font-size: 23px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-value {
                font-size: 25px;
            }

            .alert-row,
            .activity-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .alert-right {
                align-self: flex-start;
            }
        }

        @media (max-width: 380px) {
            .stats-grid,
            .sensor-stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="dashboard-wrapper">
        <div class="dashboard-container">

            {{-- Dashboard Header --}}
            <div class="dashboard-header">
                <div>
                    <h1 class="dashboard-title">Administrator Dashboard</h1>
                    <p class="dashboard-subtitle">
                        Monitor your FeedSense system, ponds, sensors, and user activities.
                    </p>
                    <p class="refresh-label">
                        Last page refresh: {{ now()->format('F d, Y h:i A') }}
                    </p>
                </div>
            </div>

            {{-- User Overview --}}
            <h2 class="section-title">User Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Users', $totalUsers, 'stat-dark'],
                    ['Farmers', $totalFarmers, 'stat-blue'],
                    ['Administrators', $totalAdmins, 'stat-purple'],
                    ['Active Users', $activeUsers, 'stat-green'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Pond Overview --}}
            <h2 class="section-title">Pond Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Ponds', $totalPonds, 'stat-dark'],
                    ['Active Ponds', $activePonds, 'stat-green'],
                    ['Inactive Ponds', $inactivePonds, 'stat-gray'],
                    ['Maintenance', $maintenancePonds, 'stat-orange'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Sensor and Alert Overview --}}
            <h2 class="section-title">Sensor and Alert Monitoring</h2>

            <div class="sensor-stats-grid">
                @foreach ([
                    ['Total Sensors', $totalSensors, 'stat-dark'],
                    ['Online Sensors', $onlineSensors, 'stat-green'],
                    ['Offline Sensors', $offlineSensors, 'stat-red'],
                    ['Active Alerts', $activeAlerts, 'stat-orange'],
                    ['Warning Alerts', $warningAlerts, 'stat-yellow'],
                    ['Critical Alerts', $criticalAlerts, 'stat-red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Pond Monitoring --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Pond Monitoring Overview</h2>
                        <p class="panel-description">
                            Latest sensor readings for registered ponds.
                        </p>
                    </div>

                    <a href="{{ route('ponds.index') }}" class="panel-link">
                        View All Ponds →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND</th>
                                <th>FARMER</th>
                                <th>DISSOLVED OXYGEN</th>
                                <th>TEMPERATURE</th>
                                <th>POND STATUS</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($ponds as $pond)
                                @php
                                    $doSensor = $pond->sensors->firstWhere('sensor_type', 'dissolved_oxygen');
                                    $tempSensor = $pond->sensors->firstWhere('sensor_type', 'water_temperature');

                                    $doReading = $doSensor?->latestReading;
                                    $tempReading = $tempSensor?->latestReading;
                                @endphp

                                <tr>
                                    <td class="table-primary">{{ $pond->pond_name }}</td>

                                    <td>{{ $pond->farmer?->name ?? 'Unassigned' }}</td>

                                    <td>
                                        @if ($doReading)
                                            <strong>{{ number_format((float) $doReading->value, 2) }}</strong>
                                            {{ $doReading->unit }}
                                        @else
                                            <span class="table-muted">No readings</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($tempReading)
                                            <strong>{{ number_format((float) $tempReading->value, 2) }}</strong>
                                            {{ $tempReading->unit }}
                                        @else
                                            <span class="table-muted">No readings</span>
                                        @endif
                                    </td>

                                    <td>
                                        <span class="status-badge
                                            {{ $pond->status === 'active' ? 'status-active' : ($pond->status === 'maintenance' ? 'status-maintenance' : 'status-inactive') }}">
                                            {{ ucfirst($pond->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        No ponds have been registered.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent Alerts --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Recent Alerts</h2>
                        <p class="panel-description">
                            Latest pond monitoring alerts and their current status.
                        </p>
                    </div>

                    <a href="{{ route('alerts.index') }}" class="panel-link">
                        View All Alerts →
                    </a>
                </div>

                @forelse ($recentAlerts as $alert)
                    <div class="alert-row">
                        <div>
                            <p class="alert-title">{{ $alert->title }}</p>

                            <p class="alert-details">
                                {{ $alert->pond?->pond_name ?? 'Unknown pond' }}
                                · {{ ucfirst(str_replace('_', ' ', $alert->sensor_type)) }}
                                · {{ $alert->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <div class="alert-right">
                            <span class="status-badge {{ $alert->severity === 'critical' ? 'severity-critical' : 'severity-warning' }}">
                                {{ ucfirst($alert->severity) }}
                            </span>

                            <span class="table-muted" style="font-size: 12px;">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No alerts recorded yet.
                    </div>
                @endforelse
            </div>

            {{-- Latest Sensor Readings --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Latest Sensor Readings</h2>
                        <p class="panel-description">
                            Most recent measurements received from pond sensors.
                        </p>
                    </div>

                    <a href="{{ route('sensors.index') }}" class="panel-link">
                        View Sensors →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND</th>
                                <th>SENSOR TYPE</th>
                                <th>READING</th>
                                <th>DATE & TIME</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($recentReadings as $reading)
                                <tr>
                                    <td class="table-primary">
                                        {{ $reading->pond?->pond_name ?? 'Unknown pond' }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $reading->sensor?->sensor_type ?? 'Unknown')) }}
                                    </td>

                                    <td class="table-primary">
                                        {{ number_format((float) $reading->value, 2) }}
                                        {{ $reading->unit }}
                                    </td>

                                    <td class="table-muted">
                                        {{ $reading->measured_at->format('M d, Y h:i A') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-state">
                                        No sensor readings available.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Recent System Activities --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Recent System Activities</h2>
                        <p class="panel-description">
                            Latest recorded actions performed across FeedSense.
                        </p>
                    </div>

                    <a href="{{ route('admin.audit-logs.index') }}" class="panel-link">
                        View Audit Logs →
                    </a>
                </div>

                @forelse ($recentActivities as $activity)
                    <div class="activity-row">
                        <div>
                            <p class="activity-title">
                                {{ $activity->user?->name ?? 'System' }}
                                <span style="font-weight: 400; color: #6b7280;">
                                    · {{ ucfirst(str_replace('_', ' ', $activity->action)) }}
                                </span>
                            </p>

                            <p class="activity-details">
                                {{ $activity->description }}
                            </p>

                            <p class="activity-meta">
                                {{ $activity->created_at->format('M d, Y h:i A') }}
                                · {{ $activity->module }}
                            </p>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No system activities recorded.
                    </div>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>
