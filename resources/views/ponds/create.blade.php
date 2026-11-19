
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Register New Pond
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto px-6">
            <div class="bg-white shadow rounded-lg p-6">

                <form action="{{ route('ponds.store') }}" method="POST">
                    @csrf

                    @if(auth()->user()->isAdmin())
                        <div class="mb-4">
                            <label class="block font-medium mb-2">Farmer</label>
                            <select name="farmer_id"
                                    class="w-full border-gray-300 rounded"
                                    required>
                                <option value="">Select Farmer</option>
                                @foreach($farmers as $farmer)
                                    <option value="{{ $farmer->id }}"
                                        @selected(old('farmer_id') == $farmer->id)>
                                        {{ $farmer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('farmer_id')
                                <p class="text-red-500">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Pond Name</label>
                        <input type="text" name="pond_name"
                               value="{{ old('pond_name') }}"
                               class="w-full border-gray-300 rounded"
                               required>
                        @error('pond_name')
                            <p class="text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Location</label>
                        <input type="text" name="location"
                               value="{{ old('location') }}"
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Fish Species</label>
                        <input type="text" name="fish_species"
                               value="{{ old('fish_species') }}"
                               class="w-full border-gray-300 rounded"
                               placeholder="e.g. Tilapia">
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block font-medium mb-2">Pond Size</label>
                            <input type="number" step="0.01" min="0.01"
                                   name="size"
                                   value="{{ old('size') }}"
                                   class="w-full border-gray-300 rounded">
                        </div>

                        <div>
                            <label class="block font-medium mb-2">Size Unit</label>
                            <select name="size_unit"
                                    class="w-full border-gray-300 rounded">
                                <option value="sqm"
                                    @selected(old('size_unit', 'sqm') == 'sqm')>
                                    Square meters
                                </option>
                                <option value="hectare"
                                    @selected(old('size_unit') == 'hectare')>
                                    Hectares
                                </option>
                                <option value="acre"
                                    @selected(old('size_unit') == 'acre')>
                                    Acres
                                </option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">
                            Stocking Capacity
                        </label>
                        <input type="number" min="1"
                               name="stocking_capacity"
                               value="{{ old('stocking_capacity') }}"
                               class="w-full border-gray-300 rounded">
                    </div>

                    <div class="mb-4">
                        <label class="block font-medium mb-2">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full border-gray-300 rounded">{{ old('description') }}</textarea>
                    </div>

                    <input type="hidden" name="status" value="active">

                    
<div style="display: flex; gap: 12px; margin-top: 24px;">

    <button type="submit"
        style="background-color: #2563eb;
               color: white;
               padding: 10px 24px;
               border-radius: 6px;
               border: none;
               font-weight: 600;
               cursor: pointer;">
        SAVE POND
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

            </div>
        </div>
    </div>
</x-app-layout>
