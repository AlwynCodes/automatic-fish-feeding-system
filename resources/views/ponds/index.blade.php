
<x-app-layout>
    
<x-slot name="header">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; width: 100%;">
        <h2 style="font-size: 20px; font-weight: 600; color: #1f2937;">
            Pond Management
        </h2>

        <a href="{{ route('ponds.create') }}"
           style="display: inline-flex; align-items: center; justify-content: center; background-color: #2563eb; color: white; padding: 10px 18px; border-radius: 8px; font-size: 14px; font-weight: 600; text-decoration: none; white-space: nowrap;">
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
