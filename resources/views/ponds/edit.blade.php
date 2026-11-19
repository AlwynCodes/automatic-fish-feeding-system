
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Edit Pond: {{ $pond->pond_name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('ponds.update', $pond) }}" method="POST">
                    @csrf
                    @method('PUT')

                    @if(auth()->user()->isAdmin())
                        <div class="mb-4">
                            <label class="block font-medium mb-2">Farmer</label>
                            <select name="farmer_id" class="w-full border-gray-300 rounded" required>
                                @foreach($farmers as $farmer)
                                    <option value="{{ $farmer->id }}"
                                        @selected(old('farmer_id', $pond->farmer_id) == $farmer->id)>
                                        {{ $farmer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('farmer_id') <p class="text-red-500">{{ $message }}</p> @enderror
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Pond Name</label>
                        <input type="text" name="pond_name"
                               value="{{ old('pond_name', $pond->pond_name) }}"
                               class="w-full border-gray-300 rounded" required>
                        @error('pond_name') <p class="text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Location</label>
                        <input type="text" name="location"
                               value="{{ old('location', $pond->location) }}"
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Fish Species</label>
                        <input type="text" name="fish_species"
                               value="{{ old('fish_species', $pond->fish_species) }}"
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium mb-2">Pond Size</label>
                            <input type="number" step="0.01" min="0.01" name="size"
                                   value="{{ old('size', $pond->size) }}"
                                   class="w-full border-gray-300 rounded">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Size Unit</label>
                            <select name="size_unit" class="w-full border-gray-300 rounded">
                                @foreach(['sqm' => 'Square meters', 'hectare' => 'Hectares', 'acre' => 'Acres'] as $value => $label)
                                    <option value="{{ $value }}"
                                        @selected(old('size_unit', $pond->size_unit) == $value)>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Stocking Capacity</label>
                        <input type="number" min="1" name="stocking_capacity"
                               value="{{ old('stocking_capacity', $pond->stocking_capacity) }}"
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border-gray-300 rounded">{{ old('description', $pond->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Status</label>
                        <select name="status" class="w-full border-gray-300 rounded">
                            @foreach(['active', 'inactive', 'maintenance'] as $status)
                                <option value="{{ $status }}"
                                    @selected(old('status', $pond->status) == $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    
<div style="display: flex; gap: 12px; margin-top: 24px;">

    <button type="submit"
        style="background-color: #2563eb;
               color: white;
               padding: 10px 24px;
               border-radius: 6px;
               border: none;
               font-weight: 600;
               cursor: pointer;">
        SAVE CHANGES
    </button>

    <a href="{{ route('ponds.index') }}"
       style="background-color: #e5e7eb;
              color: #111827;
              padding: 10px 24px;
              border-radius: 6px;
              text-decoration: none;">
        CANCEL
    </a>

</div>
</form>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>
