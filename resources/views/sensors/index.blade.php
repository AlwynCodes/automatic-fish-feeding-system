<x-app-layout>

<x-slot name="header">
    <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 16px; width: 100%;">

        <div>
            <h2 style="font-size: 20px; font-weight: 600; color: #1f2937;">
                Sensor Monitoring
            </h2>

            <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                Monitor the dissolved oxygen and water temperature sensors assigned to your ponds.
            </p>
        </div>

        <a href="{{ route('sensors.reports.index') }}"
           style="display: inline-flex; align-items: center; justify-content: center; background-color: #2563eb; color: white; padding: 10px 18px; border-radius: 8px; font-size: 13px; font-weight: 600; text-decoration: none; white-space: nowrap;">
            Sensor Reports & Analytics
        </a>

    </div>
</x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-5">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

                <div class="bg-white shadow rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Ponds</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $ponds->count() }}
                    </h3>
                </div>

                <div class="bg-white shadow rounded-lg p-5">
                    <p class="text-sm text-gray-500">Registered Sensors</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        {{ $ponds->sum(fn ($pond) => $pond->sensors->count()) }}
                    </h3>
                </div>

                <div class="bg-white shadow rounded-lg p-5">
                    <p class="text-sm text-gray-500">Expected Sensors per Pond</p>
                    <h3 class="text-3xl font-bold text-gray-800 mt-2">
                        2
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Dissolved Oxygen + Water Temperature
                    </p>
                </div>

            </div>

            <!-- Pond Monitoring Cards -->
            @forelse($ponds as $pond)

                <div class="bg-white shadow rounded-lg mb-6 overflow-hidden">

                    <!-- Pond Header -->
                    <div class="bg-gray-50 border-b p-5">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">

                            <div>
                                <h3 class="text-lg font-semibold text-gray-800">
                                    {{ $pond->pond_name }}
                                </h3>

                                <p class="text-sm text-gray-500">
                                    {{ $pond->location ?: 'No location specified' }}
                                </p>
                            </div>

                            <div class="text-sm text-gray-600">
                                Pond Status:
                                <span class="font-semibold">
                                    {{ ucfirst($pond->status) }}
                                </span>
                            </div>

                        </div>
                    </div>

                    <div class="p-5">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            @foreach([
                                'dissolved_oxygen' => [
                                    'name' => 'Dissolved Oxygen',
                                    'unit' => 'mg/L',
                                    'description' => 'Measures the amount of oxygen dissolved in pond water.',
                                ],
                                'water_temperature' => [
                                    'name' => 'Water Temperature',
                                    'unit' => '°C',
                                    'description' => 'Measures the temperature of the pond water.',
                                ],
                            ] as $type => $details)

                                @php
                                    $sensor = $pond->sensors->firstWhere('sensor_type', $type);

                                    $sensorId = $sensor?->id;

                                    $connected = $sensor
                                        && $sensor->last_reading_at
                                        && $sensor->last_reading_at->greaterThan(now()->subMinutes(2))
                                        && $sensor->status === 'active';

                                    $statusText = !$sensor
                                        ? 'Not Assigned'
                                        : ($sensor->status === 'inactive'
                                            ? 'Inactive'
                                            : ($sensor->status === 'maintenance'
                                                ? 'Maintenance'
                                                : ($connected
                                                    ? 'Connected'
                                                    : ($sensor->last_reading_at ? 'Offline' : 'Not Connected'))));

                                    $statusClass = match ($statusText) {
                                        'Connected' => 'bg-green-100 text-green-700',
                                        'Offline' => 'bg-red-100 text-red-700',
                                        'Maintenance' => 'bg-yellow-100 text-yellow-700',
                                        default => 'bg-gray-200 text-gray-700',
                                    };
                                @endphp

                                <!-- Individual Sensor Card -->
                                <div class="border rounded-lg p-5">

                                    <div class="flex items-start justify-between gap-3">

                                        <div>
                                            <h4 class="font-semibold text-gray-800">
                                                {{ $details['name'] }}
                                            </h4>

                                            <p class="text-sm text-gray-500 mt-1">
                                                {{ $details['description'] }}
                                            </p>
                                        </div>

                                        <span
                                            @if($sensorId)
                                                id="sensor-status-{{ $sensorId }}"
                                            @endif
                                            class="px-3 py-1 text-xs rounded-full whitespace-nowrap {{ $statusClass }}"
                                        >
                                            {{ $statusText }}
                                        </span>

                                    </div>

                                    <!-- Latest Reading -->
                                    <div class="mt-6">

                                        <p class="text-sm text-gray-500">
                                            Latest Reading
                                        </p>

                                        <div class="flex items-baseline gap-2 mt-1">

                                            <span
                                                @if($sensorId)
                                                    id="sensor-value-{{ $sensorId }}"
                                                @endif
                                                class="text-3xl font-bold text-gray-800"
                                            >
                                                {{ $sensor?->latestReading?->value ?? '--' }}
                                            </span>

                                            <span class="text-sm text-gray-500">
                                                {{ $details['unit'] }}
                                            </span>

                                        </div>

                                        <p
                                            @if($sensorId)
                                                id="sensor-time-{{ $sensorId }}"
                                            @endif
                                            class="text-sm text-gray-500 mt-2"
                                        >
                                            @if($sensor?->latestReading)
                                                Recorded:
                                                {{ $sensor->latestReading->measured_at->format('M d, Y h:i:s A') }}
                                            @else
                                                Awaiting first sensor reading
                                            @endif
                                        </p>

                                    </div>

                                    <!-- Sensor Information -->
                                    <div class="border-t mt-5 pt-4 text-sm space-y-2">

                                        <div class="flex justify-between gap-2">
                                            <span class="text-gray-500">Sensor Code</span>

                                            <span class="font-medium text-gray-800">
                                                {{ $sensor?->sensor_code ?? 'Not assigned' }}
                                            </span>
                                        </div>

                                        <div class="flex justify-between gap-2">
                                            <span class="text-gray-500">Source</span>

                                            <span class="font-medium text-gray-800">
                                                {{ $sensor ? ($sensor->is_simulated ? 'Simulation' : 'ESP32 Hardware') : 'Not assigned' }}
                                            </span>
                                        </div>

                                        <div class="flex justify-between gap-2">
                                            <span class="text-gray-500">Last Communication</span>

                                            <span
                                                @if($sensorId)
                                                    id="sensor-communication-{{ $sensorId }}"
                                                @endif
                                                class="font-medium text-gray-800 text-right"
                                            >
                                                {{ $sensor?->last_reading_at?->format('M d, Y h:i A') ?? 'No communication yet' }}
                                            </span>
                                        </div>

                                    </div>

                                </div>

                            @endforeach

                        </div>

                        @if($pond->sensors->count() !== 2)
                            <div class="mt-4 bg-yellow-50 border border-yellow-200 text-yellow-800 rounded-lg p-3 text-sm">
                                This pond does not currently have both expected sensor records. Please check its sensor setup.
                            </div>
                        @endif

                    </div>
                </div>

            @empty

                <div class="bg-white shadow rounded-lg p-10 text-center">

                    <h3 class="text-lg font-semibold text-gray-800">
                        No Ponds Available
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Register a pond first. FeedSense will automatically assign its two supported sensors.
                    </p>

                    <a href="{{ route('ponds.create') }}"
                       class="inline-block mt-5 bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg">
                        Register a Pond
                    </a>

                </div>

            @endforelse

        </div>
    </div>

    <!-- Live Sensor Updates -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const liveDataUrl = @json(route('sensors.live-data'));

            async function updateSensorReadings() {

                try {

                    const response = await fetch(liveDataUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });

                    if (!response.ok) {
                        throw new Error('Unable to retrieve sensor readings.');
                    }

                    const data = await response.json();

                    data.sensors.forEach(sensor => {

                        const valueElement = document.getElementById(
                            `sensor-value-${sensor.id}`
                        );

                        const timeElement = document.getElementById(
                            `sensor-time-${sensor.id}`
                        );

                        const statusElement = document.getElementById(
                            `sensor-status-${sensor.id}`
                        );

                        const communicationElement = document.getElementById(
                            `sensor-communication-${sensor.id}`
                        );

                        // Update latest reading
                        if (valueElement) {
                            valueElement.textContent = sensor.value ?? '--';
                        }

                        // Update reading timestamp
                        if (timeElement) {
                            timeElement.textContent = sensor.measured_at
                                ? 'Recorded: ' + new Date(sensor.measured_at).toLocaleString('en-PH', {
                                    timeZone: 'Asia/Manila',
                                    dateStyle: 'medium',
                                    timeStyle: 'medium'
                                })
                                : 'Awaiting first sensor reading';
                        }

                        // Update connection status
                        if (statusElement) {

                            let statusText;
                            let statusClass;

                            if (sensor.status === 'inactive') {
                                statusText = 'Inactive';
                                statusClass = 'bg-gray-200 text-gray-700';

                            } else if (sensor.status === 'maintenance') {
                                statusText = 'Maintenance';
                                statusClass = 'bg-yellow-100 text-yellow-700';

                            } else if (sensor.connected) {
                                statusText = 'Connected';
                                statusClass = 'bg-green-100 text-green-700';

                            } else if (sensor.last_reading_at) {
                                statusText = 'Offline';
                                statusClass = 'bg-red-100 text-red-700';

                            } else {
                                statusText = 'Not Connected';
                                statusClass = 'bg-gray-200 text-gray-700';
                            }

                            statusElement.textContent = statusText;

                            statusElement.className =
                                'px-3 py-1 text-xs rounded-full whitespace-nowrap ' +
                                statusClass;
                        }

                        // Update last communication time
                        if (communicationElement) {

                            communicationElement.textContent = sensor.last_reading_at
                                ? new Date(sensor.last_reading_at).toLocaleString('en-PH', {
                                    timeZone: 'Asia/Manila',
                                    dateStyle: 'medium',
                                    timeStyle: 'short'
                                })
                                : 'No communication yet';
                        }

                    });

                } catch (error) {
                    console.error('FeedSense live update error:', error);
                }
            }

            // Load immediately when the page opens.
            updateSensorReadings();

            // Refresh sensor information every 10 seconds.
            setInterval(updateSensorReadings, 10000);

        });
    </script>

</x-app-layout>
