
<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Alerts & Notifications
            </h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success and error messages --}}
            @if (session('success'))
                <div class="mb-4 rounded-lg bg-green-100 border border-green-300 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Page introduction --}}
            <div class="mb-6">
                <h3 class="text-2xl font-bold text-gray-800">
                    Pond Monitoring Alerts
                </h3>
                <p class="text-gray-600 mt-1">
                    Monitor abnormal water conditions and review alert history.
                </p>
            </div>

            {{-- Alert summary --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Total Alerts</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ $alerts->total() }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Active Alerts</p>
                    <p class="text-3xl font-bold text-red-600">
                        {{ (clone $alerts)->where('status', 'active')->count() }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Acknowledged Alerts</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ (clone $alerts)->where('status', 'acknowledged')->count() }}
                    </p>
                </div>
            </div>

            {{-- Alerts table --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">
                <div class="p-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Alert Records
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Latest sensor alerts and their current status.
                    </p>
                </div>

                @if ($alerts->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Pond
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Alert
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Reading
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Severity
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Status
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Date
                                    </th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($alerts as $alert)
                                    <tr>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-medium text-gray-900">
                                                {{ $alert->pond->pond_name ?? 'Unknown Pond' }}
                                            </div>
                                            <div class="text-sm text-gray-500">
                                                {{ $alert->sensor->sensor_code ?? 'Unknown Sensor' }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">
                                                {{ $alert->title }}
                                            </div>
                                            <div class="text-sm text-gray-500 max-w-xs">
                                                {{ $alert->message }}
                                            </div>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold text-gray-800">
                                                {{ $alert->triggered_value }}
                                            </span>
                                            <span class="text-sm text-gray-500">
                                                {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                                            </span>
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($alert->severity === 'critical')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Critical
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Warning
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if ($alert->status === 'active')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">
                                                    Active
                                                </span>
                                            @elseif ($alert->status === 'acknowledged')
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                                    Acknowledged
                                                </span>
                                            @else
                                                <span class="px-3 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">
                                                    Resolved
                                                </span>
                                            @endif
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $alert->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                        </td>

                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if (auth()->user()->isFarmer() && $alert->status === 'active')
                                                <form method="POST" action="{{ route('alerts.acknowledge', $alert) }}">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-2 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700">
                                                        Acknowledge
                                                    </button>
                                                </form>
                                            @elseif (auth()->user()->isAdmin() && in_array($alert->status, ['active', 'acknowledged']))
                                                <form method="POST" action="{{ route('alerts.resolve', $alert) }}"
                                                    onsubmit="return confirm('Are you sure you want to resolve this alert?')">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-2 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700">
                                                        Resolve
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-sm text-gray-400">No action</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Pagination --}}
                    <div class="p-5 border-t border-gray-200">
                        {{ $alerts->links() }}
                    </div>
                @else
                    <div class="p-10 text-center">
                        <h4 class="text-lg font-semibold text-gray-700">
                            No alerts found
                        </h4>
                        <p class="text-gray-500 mt-2">
                            Your ponds currently have no recorded alerts.
                        </p>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
