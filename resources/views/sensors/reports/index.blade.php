
    <x-app-layout>
        <x-slot name="header">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                        Sensor Reports & Analytics
                    </h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Historical dissolved oxygen and water temperature analysis
                    </p>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('sensors.index') }}"
                    class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm font-medium">
                        Back to Sensors
                    </a>

                    <button onclick="window.print()"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                        Print Report
                    </button>
                </div>
            </div>
        </x-slot>

        <div class="py-8">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

                <!-- Filters -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Report Filters
                    </h3>

                    <form method="GET" action="{{ route('sensors.reports.index') }}"
                        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Fishpond
                            </label>

                            <select name="pond_id"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="">All Fishponds</option>

                                @foreach($ponds as $pond)
                                    <option value="{{ $pond->id }}"
                                        {{ request('pond_id') == $pond->id ? 'selected' : '' }}>
                                        {{ $pond->pond_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Sensor Type
                            </label>

                            <select name="sensor_type"
                                    class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="dissolved_oxygen"
                                    {{ $sensorType === 'dissolved_oxygen' ? 'selected' : '' }}>
                                    Dissolved Oxygen
                                </option>

                                <option value="water_temperature"
                                    {{ $sensorType === 'water_temperature' ? 'selected' : '' }}>
                                    Water Temperature
                                </option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                Start Date
                            </label>

                            <input type="date"
                                name="start_date"
                                value="{{ $startDate }}"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                End Date
                            </label>

                            <input type="date"
                                name="end_date"
                                value="{{ $endDate }}"
                                class="w-full rounded-lg border-gray-300 text-sm">
                        </div>

                        <div class="flex items-end gap-2">
                            <button type="submit"
                                    class="flex-1 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-medium">
                                Apply Filters
                            </button>

                            <a href="{{ route('sensors.reports.index') }}"
                            class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg text-sm">
                                Reset
                            </a>
                        </div>
                    </form>
                </div>

                <!-- Report Summary -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">

                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <p class="text-sm text-gray-500">Total Readings</p>
                        <h3 class="text-3xl font-bold text-gray-800 mt-2">
                            {{ number_format($totalReadings) }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">Recorded sensor readings</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <p class="text-sm text-gray-500">Average Reading</p>
                        <h3 class="text-3xl font-bold text-blue-600 mt-2">
                            {{ $averageReading !== null ? number_format($averageReading, 2) : '--' }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">{{ $unit }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <p class="text-sm text-gray-500">Minimum Reading</p>
                        <h3 class="text-3xl font-bold text-orange-500 mt-2">
                            {{ $minimumReading !== null ? number_format($minimumReading, 2) : '--' }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">{{ $unit }}</p>
                    </div>

                    <div class="bg-white rounded-xl shadow-sm p-5">
                        <p class="text-sm text-gray-500">Maximum Reading</p>
                        <h3 class="text-3xl font-bold text-green-600 mt-2">
                            {{ $maximumReading !== null ? number_format($maximumReading, 2) : '--' }}
                        </h3>
                        <p class="text-xs text-gray-400 mt-2">{{ $unit }}</p>
                    </div>

                </div>

                <!-- Sensor Reading Trend -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-5 gap-2">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Sensor Reading Trend
                            </h3>

                            <p class="text-sm text-gray-500">
                                {{ $sensorType === 'dissolved_oxygen' ? 'Dissolved Oxygen' : 'Water Temperature' }}
                                over the selected period
                            </p>
                        </div>

                        <span class="text-sm font-medium text-gray-500">
                            Unit: {{ $unit }}
                        </span>
                    </div>

                    <div class="relative h-80">
                        <canvas id="sensorTrendChart"></canvas>
                    </div>

                    @if($totalReadings === 0)
                        <p class="text-center text-gray-500 text-sm mt-4">
                            No sensor readings found for the selected filters.
                        </p>
                    @endif
                </div>

                <!-- Pond Summary -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">
                        Reading Summary by Pond
                    </h3>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Fishpond
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Total Readings
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Average
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Minimum
                                    </th>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Maximum
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($pondSummaries as $summary)
                                    <tr>
                                        <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                            {{ $summary['pond_name'] }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $summary['total_readings'] }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ number_format($summary['average'], 2) }} {{ $unit }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ number_format($summary['minimum'], 2) }} {{ $unit }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ number_format($summary['maximum'], 2) }} {{ $unit }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            No pond reading summaries available.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Detailed Reading History -->
                <div class="bg-white rounded-xl shadow-sm p-6">
                    <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center mb-5 gap-2">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-800">
                                Detailed Sensor Reading History
                            </h3>

                            <p class="text-sm text-gray-500">
                                Individual readings recorded during the selected period
                            </p>
                        </div>

                        <span class="text-sm text-gray-500">
                            {{ $totalReadings }} records
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Date & Time
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Fishpond
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Sensor
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Reading
                                    </th>

                                    <th class="px-4 py-3 text-left text-xs font-semibold text-gray-500 uppercase">
                                        Unit
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @forelse($readings->sortByDesc('measured_at') as $reading)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-600 whitespace-nowrap">
                                            {{ \Carbon\Carbon::parse($reading->measured_at)->setTimezone('Asia/Manila')->format('M d, Y h:i A') }}
                                        </td>

                                        <td class="px-4 py-3 text-sm font-medium text-gray-800">
                                            {{ $reading->pond->pond_name }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $reading->sensor->sensor_code }}
                                        </td>

                                        <td class="px-4 py-3 text-sm font-semibold text-gray-800">
                                            {{ number_format($reading->value, 2) }}
                                        </td>

                                        <td class="px-4 py-3 text-sm text-gray-600">
                                            {{ $reading->unit }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                            No sensor reading records found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const labels = {{ Illuminate\Support\Js::from($chartLabels) }};
                const values = {{ Illuminate\Support\Js::from($chartValues) }};

                const ctx = document.getElementById('sensorTrendChart');

                new Chart(ctx, {
                    type: 'line',

                    data: {
                        labels: labels,

                        datasets: [{
                            label: '{{ $sensorType === "dissolved_oxygen" ? "Dissolved Oxygen" : "Water Temperature" }} ({{ $unit }})',
                            data: values,
                            borderColor: '#2563eb',
                            backgroundColor: 'rgba(37, 99, 235, 0.10)',
                            borderWidth: 2,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 3,
                            pointHoverRadius: 6
                        }]
                    },

                    options: {
                        responsive: true,
                        maintainAspectRatio: false,

                        interaction: {
                            intersect: false,
                            mode: 'index'
                        },

                        plugins: {
                            legend: {
                                display: true,
                                position: 'top'
                            }
                        },

                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Date and Time'
                                }
                            },

                            y: {
                                beginAtZero: false,

                                title: {
                                    display: true,
                                    text: '{{ $unit }}'
                                }
                            }
                        }
                    }
                });
            });
        </script>

        <style>
            @media print {
                nav,
                button,
                form,
                a {
                    display: none !important;
                }

                body {
                    background: white !important;
                }

                .shadow-sm {
                    box-shadow: none !important;
                }

                .py-8 {
                    padding-top: 0 !important;
                }
            }
        </style>
    </x-app-layout>
