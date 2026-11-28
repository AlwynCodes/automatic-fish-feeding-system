
<x-app-layout>
    <style>
        .farmer-dashboard {
            background: #f3f4f6;
            min-height: 100vh;
            padding: 32px 20px;
        }

        .dashboard-container {
            max-width: 1400px;
            margin: auto;
        }

        .dashboard-header {
            margin-bottom: 28px;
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

        .sensor-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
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
        }

        .dark { color: #111827; }
        .blue { color: #2563eb; }
        .green { color: #15803d; }
        .red { color: #dc2626; }
        .orange { color: #d97706; }
        .purple { color: #7c3aed; }
        .gray { color: #6b7280; }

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

        .alert-row {
            padding: 17px 21px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .alert-row:last-child {
            border-bottom: none;
        }

        .alert-row:hover {
            background: #fafafa;
        }

        .alert-title {
            font-size: 14px;
            font-weight: 600;
            color: #111827;
        }

        .alert-details {
            font-size: 12px;
            color: #6b7280;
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

        .welcome-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            padding: 22px;
            margin-bottom: 28px;
            box-shadow: 0 1px 2px rgba(0,0,0,.03);
        }

        @media (max-width: 900px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .farmer-dashboard {
                padding: 22px 12px;
            }

            .dashboard-title {
                font-size: 23px;
            }

            .sensor-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .stat-card {
                padding: 16px;
            }

            .stat-value {
                font-size: 25px;
            }

            .alert-row {
                align-items: flex-start;
                flex-direction: column;
            }

            .alert-right {
                align-self: flex-start;
            }
        }

        @media (max-width: 380px) {
            .stats-grid,
            .sensor-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="farmer-dashboard">
        <div class="dashboard-container">

            {{-- Dashboard Header --}}
            <div class="dashboard-header">
                <h1 class="dashboard-title">Farmer Dashboard</h1>
                <p class="dashboard-subtitle">
                    Monitor your fishponds, water quality, sensors, and alerts.
                </p>
            </div>

            {{-- Welcome Card --}}
            <div class="welcome-card">
                <h2 style="font-size: 20px; font-weight: 700; color: #111827;">
                    Welcome, {{ $farmer->name }}!
                </h2>

                <p style="font-size: 14px; color: #6b7280; margin-top: 7px;">
                    Here's an overview of your fishpond monitoring system.
                </p>
            </div>

            {{-- Pond Overview --}}
            <h2 class="section-title">My Pond Overview</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Total Ponds', $totalPonds, 'dark'],
                    ['Active Ponds', $activePonds, 'green'],
                    ['Inactive Ponds', $inactivePonds, 'gray'],
                    ['Maintenance', $maintenancePonds, 'orange'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Sensor Overview --}}
            <h2 class="section-title">Sensor Monitoring</h2>

            <div class="sensor-grid">
                @foreach ([
                    ['Total Sensors', $totalSensors, 'dark'],
                    ['Online Sensors', $onlineSensors, 'green'],
                    ['Offline Sensors', $offlineSensors, 'red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Alert Overview --}}
            
            {{-- Alert Overview --}}
            <h2 class="section-title">Alert Summary</h2>

            <div class="stats-grid">
                @foreach ([
                    ['Active Alerts', $activeAlerts, 'orange'],
                    ['Acknowledged Alerts', $acknowledgedAlerts, 'blue'],
                    ['Warning Alerts', $warningAlerts, 'orange'],
                    ['Critical Alerts', $criticalAlerts, 'red'],
                ] as [$label, $value, $color])
                    <div class="stat-card">
                        <p class="stat-label">{{ $label }}</p>
                        <p class="stat-value {{ $color }}">{{ $value }}</p>
                    </div>
                @endforeach
            </div>


            {{-- My Ponds --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">My Fishponds</h2>
                        <p class="panel-description">
                            Latest water quality measurements from your ponds.
                        </p>
                    </div>

                    <a href="{{ route('ponds.index') }}" class="panel-link">
                        View My Ponds →
                    </a>
                </div>

                <div class="table-scroll">
                    <table class="dashboard-table">
                        <thead>
                            <tr>
                                <th>POND NAME</th>
                                <th>FISH SPECIES</th>
                                <th>DISSOLVED OXYGEN</th>
                                <th>TEMPERATURE</th>
                                <th>STATUS</th>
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
                                    <td class="table-primary">
                                        {{ $pond->pond_name }}
                                    </td>

                                    <td>
                                        {{ $pond->fish_species }}
                                    </td>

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
                                        You haven't registered any fishponds yet.
                                        <a href="{{ route('ponds.create') }}"
                                           style="color: #2563eb; font-weight: 600;">
                                            Add your first pond
                                        </a>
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
                            Latest alerts generated by your pond sensors.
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
                            <span class="status-badge
                                {{ $alert->severity === 'critical' ? 'severity-critical' : 'severity-warning' }}">
                                {{ ucfirst($alert->severity) }}
                            </span>

                            <span style="font-size: 12px; color: #6b7280;">
                                {{ ucfirst($alert->status) }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        No alerts have been recorded for your ponds.
                    </div>
                @endforelse
            </div>

            {{-- Latest Sensor Readings --}}
            <div class="dashboard-panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Latest Sensor Readings</h2>
                        <p class="panel-description">
                            Your ten most recent sensor measurements.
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
                            @forelse ($latestReadings as $reading)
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
                                        No sensor readings are available yet.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
