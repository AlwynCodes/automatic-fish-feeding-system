
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Alerts & Notifications
        </h2>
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

            {{-- Alert statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-6">

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Total Alerts</p>
                    <p class="text-3xl font-bold text-gray-800">
                        {{ $stats['total'] }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Active Alerts</p>
                    <p class="text-3xl font-bold text-red-600">
                        {{ $stats['active'] }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Critical Alerts</p>
                    <p class="text-3xl font-bold text-red-700">
                        {{ $stats['critical'] }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Acknowledged</p>
                    <p class="text-3xl font-bold text-yellow-600">
                        {{ $stats['acknowledged'] }}
                    </p>
                </div>

                <div class="bg-white rounded-lg shadow p-5">
                    <p class="text-sm text-gray-500">Resolved</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $stats['resolved'] }}
                    </p>
                </div>

            </div>

            {{-- Search and filters --}}
            <div class="bg-white rounded-lg shadow p-5 mb-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    Search and Filter Alerts
                </h3>

                <form method="GET" action="{{ route('alerts.index') }}">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">

                        {{-- Search --}}
                        <div>
                            <label for="search" class="block text-sm font-medium text-gray-700 mb-1">
                                Search
                            </label>
                            <input
                                type="text"
                                name="search"
                                id="search"
                                value="{{ $filters['search'] ?? '' }}"
                                placeholder="Pond name or sensor code"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                        </div>

                        {{-- Pond filter --}}
                        <div>
                            <label for="pond_id" class="block text-sm font-medium text-gray-700 mb-1">
                                Pond
                            </label>
                            <select
                                name="pond_id"
                                id="pond_id"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">All Ponds</option>

                                @foreach ($ponds as $pond)
                                    <option
                                        value="{{ $pond->id }}"
                                        @selected(($filters['pond_id'] ?? '') == $pond->id)
                                    >
                                        {{ $pond->pond_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Severity filter --}}
                        <div>
                            <label for="severity" class="block text-sm font-medium text-gray-700 mb-1">
                                Severity
                            </label>
                            <select
                                name="severity"
                                id="severity"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">All Severities</option>
                                <option value="warning" @selected(($filters['severity'] ?? '') === 'warning')>
                                    Warning
                                </option>
                                <option value="critical" @selected(($filters['severity'] ?? '') === 'critical')>
                                    Critical
                                </option>
                            </select>
                        </div>

                        {{-- Status filter --}}
                        <div>
                            <label for="status" class="block text-sm font-medium text-gray-700 mb-1">
                                Status
                            </label>
                            <select
                                name="status"
                                id="status"
                                class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            >
                                <option value="">All Statuses</option>
                                <option value="active" @selected(($filters['status'] ?? '') === 'active')>
                                    Active
                                </option>
                                <option value="acknowledged" @selected(($filters['status'] ?? '') === 'acknowledged')>
                                    Acknowledged
                                </option>
                                <option value="resolved" @selected(($filters['status'] ?? '') === 'resolved')>
                                    Resolved
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="flex flex-wrap gap-3 mt-5">
                        <button
                        type="submit"
                        style="background-color: #2563eb !important; color: #ffffff !important; display: inline-flex !important; visibility: visible !important; opacity: 1 !important; padding: 10px 20px; border-radius: 6px; font-size: 14px; font-weight: 600; cursor: pointer; border: none;"
                    >
                        Apply Filters
                    </button>
                        <a
                            href="{{ route('alerts.index') }}"
                            class="px-5 py-2 bg-gray-200 text-gray-700 text-sm font-semibold rounded-md hover:bg-gray-300"
                        >
                            Reset Filters
                        </a>
                    </div>
                </form>
            </div>

            {{-- Alerts table --}}
            <div class="bg-white shadow rounded-lg overflow-hidden">

                <div class="p-5 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-800">
                        Alert Records
                    </h3>
                    <p class="text-sm text-gray-500 mt-1">
                        Showing {{ $alerts->count() }} of {{ $alerts->total() }} matching alerts.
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
                                        {{-- Pond and sensor --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="font-medium text-gray-900">
                                                {{ $alert->pond->pond_name ?? 'Unknown Pond' }}
                                            </div>

                                            <div class="text-sm text-gray-500">
                                                {{ $alert->sensor->sensor_code ?? 'Unknown Sensor' }}
                                            </div>
                                        </td>

                                        {{-- Alert details --}}
                                        <td class="px-6 py-4">
                                            <div class="font-medium text-gray-900">
                                                {{ $alert->title }}
                                            </div>

                                            <div class="text-sm text-gray-500 max-w-xs">
                                                {{ $alert->message }}
                                            </div>
                                        </td>

                                        {{-- Reading --}}
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-semibold text-gray-800">
                                                {{ $alert->triggered_value }}
                                            </span>

                                            <span class="text-sm text-gray-500">
                                                {{ $alert->sensor_type === 'dissolved_oxygen' ? 'mg/L' : '°C' }}
                                            </span>
                                        </td>

                                        {{-- Severity --}}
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

                                        {{-- Status --}}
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

                                        {{-- Date --}}
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">
                                            {{ $alert->created_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}
                                        </td>

                                       {{-- Role-based actions --}}
                                            <td class="px-6 py-4 whitespace-nowrap">

                                                <div class="flex flex-col items-start gap-2">

                                                    {{-- View alert details --}}
                                                    <a href="{{ route('alerts.show', $alert) }}"
                                                    style="background-color: #2563eb; color: white; padding: 7px 12px; border-radius: 5px; font-size: 12px; font-weight: 600;">
                                                        View Details
                                                    </a>

                                                    @if (auth()->user()->isFarmer() && $alert->status === 'active')

                                                <form method="POST" action="{{ route('alerts.acknowledge', $alert) }}">
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-2 bg-blue-600 text-white text-xs font-semibold rounded hover:bg-blue-700"
                                                    >
                                                        Acknowledge
                                                    </button>
                                                </form>

                                            @elseif (auth()->user()->isAdmin() && in_array($alert->status, ['active', 'acknowledged']))

                                                <form
                                                    method="POST"
                                                    action="{{ route('alerts.resolve', $alert) }}"
                                                    onsubmit="return confirm('Are you sure you want to resolve this alert?')"
                                                >
                                                    @csrf

                                                    <button
                                                        type="submit"
                                                        class="px-3 py-2 bg-green-600 text-white text-xs font-semibold rounded hover:bg-green-700"
                                                    >
                                                        Resolve
                                                    </button>
                                                </form>

                                            @else
                                                <span class="text-sm text-gray-400">
                                                    No action
                                                </span>
                                                    @endif

                                                </div>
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
                            Try changing your search or filter settings.
                        </p>

                        <a
                            href="{{ route('alerts.index') }}"
                            class="inline-block mt-4 text-blue-600 hover:text-blue-800 font-semibold"
                        >
                            Clear filters
                        </a>
                    </div>

                @endif

            </div>

        </div>
    </div>
</x-app-layout>
