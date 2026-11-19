
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Pond Details
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <h3 class="text-2xl font-bold mb-6">
                    {{ $pond->pond_name }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <div>
                        <p class="text-gray-500">Farmer</p>
                        <p class="font-semibold">{{ $pond->farmer->name }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Location</p>
                        <p class="font-semibold">{{ $pond->location ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Fish Species</p>
                        <p class="font-semibold">{{ $pond->fish_species ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Pond Size</p>
                        <p class="font-semibold">
                            {{ $pond->size ? $pond->size . ' ' . $pond->size_unit : 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-gray-500">Stocking Capacity</p>
                        <p class="font-semibold">{{ $pond->stocking_capacity ?? 'Not specified' }}</p>
                    </div>

                    <div>
                        <p class="text-gray-500">Status</p>
                        <p class="font-semibold">{{ ucfirst($pond->status) }}</p>
                    </div>

                </div>

                <div class="mt-6">
                    <p class="text-gray-500">Description</p>
                    <p>{{ $pond->description ?? 'No description provided.' }}</p>
                </div>

                <div class="mt-8 flex gap-3">
                    <a href="{{ route('ponds.edit', $pond) }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded">
                        Edit Pond
                    </a>

                    <a href="{{ route('ponds.index') }}"
                       class="bg-gray-200 px-5 py-2 rounded">
                        Back
                    </a>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
