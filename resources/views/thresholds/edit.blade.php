
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Configure Pond Thresholds
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <h3 class="text-lg font-bold text-gray-800">
                    {{ $pond->pond_name }}
                </h3>

                <p class="text-sm text-gray-500">
                    Configure the warning and critical sensor limits for this pond.
                </p>
            </div>

            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-lg">
                    <p class="font-semibold mb-2">Please correct the following:</p>

                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- DISSOLVED OXYGEN CONFIGURATION --}}
            @if ($sensorType === 'dissolved_oxygen')

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Dissolved Oxygen
                    </h3>

                    <p class="text-sm text-gray-500 mt-1 mb-5">
                        Set the minimum oxygen levels that trigger warnings and critical alerts.
                        Unit: mg/L
                    </p>

                    <form method="POST" action="{{ route('thresholds.update', $pond) }}">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="sensor_type" value="dissolved_oxygen">

                        {{-- Maximum limits are not used for dissolved oxygen --}}
                        <input type="hidden" name="warning_max" value="">
                        <input type="hidden" name="critical_max" value="">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Warning Minimum (mg/L)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="warning_min"
                                    value="{{ old('warning_min', $threshold?->warning_min) }}"
                                    placeholder="Example: 5.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Critical Minimum (mg/L)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="critical_min"
                                    value="{{ old('critical_min', $threshold?->critical_min) }}"
                                    placeholder="Example: 3.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                        </div>

                        <div class="mt-5">
                            <input type="hidden" name="is_active" value="0">

                            <label class="inline-flex items-center">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ old('is_active', $threshold?->is_active ?? true) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                >

                                <span class="ml-2 text-sm text-gray-700">
                                    Enable dissolved oxygen threshold monitoring
                                </span>
                            </label>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button
                                type="submit"
                                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600;"
                            >
                                Save Oxygen Thresholds
                            </button>
                        </div>

                    </form>
                </div>

            @endif

            {{-- WATER TEMPERATURE CONFIGURATION --}}
            @if ($sensorType === 'water_temperature')

                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                    <h3 class="text-lg font-bold text-gray-800">
                        Water Temperature
                    </h3>

                    <p class="text-sm text-gray-500 mt-1 mb-5">
                        Set the minimum and maximum temperature limits for warnings and critical alerts.
                        Unit: °C
                    </p>

                    <form method="POST" action="{{ route('thresholds.update', $pond) }}">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="sensor_type" value="water_temperature">

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Warning Minimum (°C)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="warning_min"
                                    value="{{ old('warning_min', $threshold?->warning_min) }}"
                                    placeholder="Example: 24.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Warning Maximum (°C)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="warning_max"
                                    value="{{ old('warning_max', $threshold?->warning_max) }}"
                                    placeholder="Example: 32.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Critical Minimum (°C)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="critical_min"
                                    value="{{ old('critical_min', $threshold?->critical_min) }}"
                                    placeholder="Example: 20.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Critical Maximum (°C)
                                </label>

                                <input
                                    type="number"
                                    step="0.01"
                                    name="critical_max"
                                    value="{{ old('critical_max', $threshold?->critical_max) }}"
                                    placeholder="Example: 35.00"
                                    class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                >
                            </div>

                        </div>

                        <div class="mt-5">
                            <input type="hidden" name="is_active" value="0">

                            <label class="inline-flex items-center">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    {{ old('is_active', $threshold?->is_active ?? true) ? 'checked' : '' }}
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                                >

                                <span class="ml-2 text-sm text-gray-700">
                                    Enable water temperature threshold monitoring
                                </span>
                            </label>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button
                                type="submit"
                                style="background-color: #4f46e5; color: white; padding: 10px 20px; border-radius: 8px; font-weight: 600;"
                            >
                                Save Temperature Thresholds
                            </button>
                        </div>

                    </form>
                </div>

            @endif

            <div class="mt-6">
                <a
                    href="{{ route('thresholds.index') }}"
                    class="text-sm text-gray-600 hover:text-gray-900"
                >
                    ← Back to Threshold Management
                </a>
            </div>

        </div>
    </div>

</x-app-layout>
