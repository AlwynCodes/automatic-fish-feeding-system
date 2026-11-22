
<x-app-layout>
    <div style="max-width: 1400px; margin: 0 auto; padding: 25px;">

        {{-- Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px;">
            <div>
                <a href="{{ route('feeding.index') }}" style="color: #2563eb; text-decoration: none; font-size: 14px;">
                    ← Back to Feeding Management
                </a>

                <h1 style="font-size: 28px; font-weight: 700; color: #1f2937; margin-top: 12px;">
                    Feeding Reports & Analytics
                </h1>

                <p style="color: #6b7280; margin-top: 5px;">
                    Analyze feed consumption and feeding activities across your fishponds.
                </p>
            </div>

            <button onclick="window.print()"
                    style="background: #2563eb; color: white; border: none; padding: 11px 18px; border-radius: 7px; font-weight: 600; cursor: pointer;">
                Print Report
            </button>
        </div>

        {{-- Filters --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 20px; margin-bottom: 25px;">
            <form method="GET" action="{{ route('feeding.reports.index') }}"
                  style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 15px; align-items: end;">

                <div>
                    <label for="pond_id" style="display: block; font-weight: 600; margin-bottom: 7px; font-size: 14px;">Fishpond</label>
                    <select name="pond_id" id="pond_id" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                        <option value="">All Fishponds</option>
                        @foreach($ponds as $pond)
                            <option value="{{ $pond->id }}" {{ request('pond_id') == $pond->id ? 'selected' : '' }}>
                                {{ $pond->pond_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="start_date" style="display: block; font-weight: 600; margin-bottom: 7px; font-size: 14px;">Start Date</label>
                    <input type="date" name="start_date" id="start_date" value="{{ $startDate }}"
                           style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

                <div>
                    <label for="end_date" style="display: block; font-weight: 600; margin-bottom: 7px; font-size: 14px;">End Date</label>
                    <input type="date" name="end_date" id="end_date" value="{{ $endDate }}"
                           style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

                <div>
                    <label for="period" style="display: block; font-weight: 600; margin-bottom: 7px; font-size: 14px;">Chart Grouping</label>
                    <select name="period" id="period" style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 6px;">
                        <option value="daily" {{ $period === 'daily' ? 'selected' : '' }}>Daily</option>
                        <option value="weekly" {{ $period === 'weekly' ? 'selected' : '' }}>Weekly</option>
                        <option value="monthly" {{ $period === 'monthly' ? 'selected' : '' }}>Monthly</option>
                    </select>
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit" style="flex: 1; background: #2563eb; color: white; border: none; padding: 10px; border-radius: 6px; font-weight: 600; cursor: pointer;">
                        Apply
                    </button>

                    <a href="{{ route('feeding.reports.index') }}" style="background: #f3f4f6; color: #374151; padding: 10px 14px; border-radius: 6px; text-decoration: none;">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- Summary Cards --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 25px;">

            <div style="background: white; padding: 22px; border: 1px solid #e5e7eb; border-radius: 10px;">
                <p style="color: #6b7280; font-size: 14px;">Total Feed Consumed</p>
                <h2 style="font-size: 29px; font-weight: 700; color: #2563eb; margin-top: 8px;">
                    {{ number_format((float) $totalFeed, 3) }} kg
                </h2>
            </div>

            <div style="background: white; padding: 22px; border: 1px solid #e5e7eb; border-radius: 10px;">
                <p style="color: #6b7280; font-size: 14px;">Feeding Activities</p>
                <h2 style="font-size: 29px; font-weight: 700; color: #7c3aed; margin-top: 8px;">
                    {{ $totalRecords }}
                </h2>
            </div>

            <div style="background: white; padding: 22px; border: 1px solid #e5e7eb; border-radius: 10px;">
                <p style="color: #6b7280; font-size: 14px;">Manual Feed Consumption</p>
                <h2 style="font-size: 29px; font-weight: 700; color: #059669; margin-top: 8px;">
                    {{ number_format((float) $manualFeed, 3) }} kg
                </h2>
                <p style="font-size: 12px; color: #6b7280;">{{ $manualCount }} activities</p>
            </div>

            <div style="background: white; padding: 22px; border: 1px solid #e5e7eb; border-radius: 10px;">
                <p style="color: #6b7280; font-size: 14px;">Automatic Feed Consumption</p>
                <h2 style="font-size: 29px; font-weight: 700; color: #d97706; margin-top: 8px;">
                    {{ number_format((float) $automaticFeed, 3) }} kg
                </h2>
                <p style="font-size: 12px; color: #6b7280;">{{ $automaticCount }} activities</p>
            </div>

        </div>

        {{-- Consumption Trend Chart --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 22px; margin-bottom: 25px;">
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">Feed Consumption Trend</h2>
            <p style="color: #6b7280; font-size: 13px; margin: 5px 0 20px;">
                Feed consumption grouped by {{ $period }}.
            </p>

            <div style="height: 320px; position: relative;">
                <canvas id="consumptionTrendChart"></canvas>
            </div>
        </div>

        {{-- Pond and Feed Type Charts --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px; margin-bottom: 25px;">

            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 22px;">
                <h2 style="font-size: 19px; font-weight: 700; color: #1f2937;">Consumption by Fishpond</h2>
                <div style="height: 280px; position: relative; margin-top: 15px;">
                    <canvas id="pondChart"></canvas>
                </div>
            </div>

            <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 22px;">
                <h2 style="font-size: 19px; font-weight: 700; color: #1f2937;">Manual vs Automatic</h2>
                <div style="height: 280px; position: relative; margin-top: 15px;">
                    <canvas id="methodChart"></canvas>
                </div>
            </div>

        </div>

        {{-- Feed Type Breakdown --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 22px; margin-bottom: 25px;">
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937; margin-bottom: 15px;">
                Feed Type Breakdown
            </h2>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 500px;">
                    <thead style="background: #f9fafb;">
                        <tr>
                            <th style="padding: 13px; text-align: left;">Feed Type</th>
                            <th style="padding: 13px; text-align: left;">Total Quantity</th>
                            <th style="padding: 13px; text-align: left;">Feeding Activities</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feedTypeSummaries as $summary)
                            <tr style="border-top: 1px solid #e5e7eb;">
                                <td style="padding: 13px;">{{ $summary['feed_type'] }}</td>
                                <td style="padding: 13px;">{{ number_format((float) $summary['total_feed'], 3) }} kg</td>
                                <td style="padding: 13px;">{{ $summary['feeding_count'] }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" style="padding: 25px; text-align: center; color: #6b7280;">
                                    No feed type data available for this period.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Detailed Feeding Records --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; padding: 22px;">
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937; margin-bottom: 15px;">
                Detailed Feeding Records
            </h2>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 750px;">
                    <thead style="background: #f9fafb;">
                        <tr>
                            <th style="padding: 13px; text-align: left;">Date and Time</th>
                            <th style="padding: 13px; text-align: left;">Fishpond</th>
                            <th style="padding: 13px; text-align: left;">Feed Type</th>
                            <th style="padding: 13px; text-align: left;">Quantity</th>
                            <th style="padding: 13px; text-align: left;">Method</th>
                            <th style="padding: 13px; text-align: left;">Recorded By</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($records as $record)
                            <tr style="border-top: 1px solid #e5e7eb;">
                                <td style="padding: 13px;">{{ $record->fed_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}</td>
                                <td style="padding: 13px;">{{ $record->pond->pond_name }}</td>
                                <td style="padding: 13px;">{{ $record->feed_type }}</td>
                                <td style="padding: 13px;">{{ number_format((float) $record->quantity_kg, 3) }} kg</td>
                                <td style="padding: 13px;">{{ ucfirst($record->feeding_method) }}</td>
                                <td style="padding: 13px;">{{ $record->recordedBy->name ?? 'System' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 25px; text-align: center; color: #6b7280;">
                                    No feeding records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const trendLabels = {{ Illuminate\Support\Js::from($trendLabels) }};
            const trendValues = {{ Illuminate\Support\Js::from($trendValues) }};

            const pondLabels = {{ Illuminate\Support\Js::from($pondSummaries->pluck('pond_name')) }};
            const pondValues = {{ Illuminate\Support\Js::from($pondSummaries->pluck('total_feed')) }};

            const methodValues = {{ Illuminate\Support\Js::from([$manualFeed, $automaticFeed]) }};

            // Feed consumption trend
            new Chart(document.getElementById('consumptionTrendChart'), {
                type: 'line',
                data: {
                    labels: trendLabels,
                    datasets: [{
                        label: 'Feed Consumed (kg)',
                        data: trendValues,
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.12)',
                        fill: true,
                        tension: 0.35
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            title: {
                                display: true,
                                text: 'Quantity (kg)'
                            }
                        }
                    }
                }
            });

            // Consumption by pond
            new Chart(document.getElementById('pondChart'), {
                type: 'bar',
                data: {
                    labels: pondLabels,
                    datasets: [{
                        label: 'Feed Consumed (kg)',
                        data: pondValues,
                        backgroundColor: '#0d9488',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true
                        }
                    }
                }
            });

            // Manual vs automatic feeding
            new Chart(document.getElementById('methodChart'), {
                type: 'doughnut',
                data: {
                    labels: ['Manual', 'Automatic'],
                    datasets: [{
                        data: methodValues,
                        backgroundColor: ['#059669', '#d97706'],
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        });
    </script>

    <style>
        @media print {
            nav, button, form, a {
                display: none !important;
            }

            body {
                background: white !important;
            }

            .max-w-7xl {
                max-width: 100% !important;
            }
        }
    </style>
</x-app-layout>
