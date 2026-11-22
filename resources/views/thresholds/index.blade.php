
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Pond Threshold Management
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-800 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6">
                <h3 class="text-lg font-semibold text-gray-800">
                    Sensor Safety Configuration
                </h3>
                <p class="text-sm text-gray-500 mt-1">
                    Configure warning and critical limits for each pond.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                @forelse ($ponds as $pond)
                    <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">

                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h4 class="text-lg font-bold text-gray-800">
                                    {{ $pond->pond_name }}
                                </h4>

                                <p class="text-sm text-gray-500">
                                    {{ $pond->location ?? 'No location specified' }}
                                </p>
                            </div>

                            <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700">
                                {{ ucfirst($pond->status) }}
                            </span>
                        </div>

                        @foreach ([
                            'dissolved_oxygen' => 'Dissolved Oxygen',
                            'water_temperature' => 'Water Temperature'
                        ] as $type => $label)

                            @php
                                $threshold = $pond->thresholds
                                    ->firstWhere('sensor_type', $type);
                            @endphp

                            <div class="border-t border-gray-100 py-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <p class="font-semibold text-gray-700">
                                            {{ $label }}
                                        </p>

                                        @if ($threshold)
                                            <p class="text-xs text-gray-500 mt-1">
                                                Warning:
                                                {{ $threshold->warning_min ?? '—' }}
                                                to
                                                {{ $threshold->warning_max ?? '—' }}

                                                <br>

                                                Critical:
                                                {{ $threshold->critical_min ?? '—' }}
                                                to
                                                {{ $threshold->critical_max ?? '—' }}
                                            </p>
                                        @else
                                            <p class="text-xs text-orange-600 mt-1">
                                                Thresholds not configured
                                            </p>
                                        @endif
                                    </div>

                                    <a
                                        href="{{ route('thresholds.edit', ['pond' => $pond, 'sensorType' => $type]) }}"
                                        class="text-sm text-indigo-600 hover:text-indigo-800 font-semibold"
                                    >
                                        Configure
                                    </a>
                                </div>
                            </div>

                        @endforeach

                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-xl p-8 text-center">
                        <p class="text-gray-500">
                            No ponds available.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>
