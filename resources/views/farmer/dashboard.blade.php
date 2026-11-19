
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Farmer Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6">
            <div class="bg-white p-6 shadow rounded">
                <h3 class="text-xl font-bold">
                    Welcome, {{ $farmer->name }}!
                </h3>

                <p class="mt-2 text-gray-600">
                    Welcome to FeedSense. Monitor your fishponds,
                    water quality, feeding schedules, and alerts here.
                </p>
            </div>
        </div>
    </div>
</x-app-layout>
