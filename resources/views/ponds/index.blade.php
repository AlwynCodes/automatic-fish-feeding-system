
<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800">
                Pond Management
            </h2>

            <a href="{{ route('ponds.create') }}"
               class="bg-blue-600 text-white px-4 py-2 rounded">
                + Register Pond
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white shadow rounded-lg overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-gray-100">
                        <tr>
                            <th class="p-4">Pond Name</th>
                            <th class="p-4">Farmer</th>
                            <th class="p-4">Fish Species</th>
                            <th class="p-4">Location</th>
                            <th class="p-4">Status</th>
                            <th class="p-4">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ponds as $pond)
                            <tr class="border-t">
                                <td class="p-4">{{ $pond->pond_name }}</td>
                                <td class="p-4">{{ $pond->farmer->name }}</td>
                                <td class="p-4">{{ $pond->fish_species ?? 'Not specified' }}</td>
                                <td class="p-4">{{ $pond->location ?? 'Not specified' }}</td>
                                <td class="p-4">{{ ucfirst($pond->status) }}</td>

                                <td class="p-4">
                                    <a href="{{ route('ponds.show', $pond) }}"
                                       class="text-blue-600 mr-2">View</a>

                                    <a href="{{ route('ponds.edit', $pond) }}"
                                       class="text-green-600 mr-2">Edit</a>

                                    @if($pond->status !== 'inactive')
                                        <form method="POST"
                                              action="{{ route('ponds.deactivate', $pond) }}"
                                              class="inline">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                onclick="return confirm('Deactivate this pond?')"
                                                class="text-red-600">
                                                Deactivate
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-gray-500">
                                    No ponds registered yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $ponds->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
