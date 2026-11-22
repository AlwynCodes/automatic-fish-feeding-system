
<x-app-layout>
    <div style="max-width: 1000px; margin: 0 auto; padding: 25px;">

        {{-- Header --}}
        <div style="margin-bottom: 25px;">
            <a href="{{ route('feeding.index') }}"
               style="color: #2563eb; text-decoration: none; font-size: 14px;">
                ← Back to Feeding Management
            </a>

            <h1 style="font-size: 28px; font-weight: 700; color: #1f2937; margin-top: 12px;">
                Record Actual Feeding
            </h1>

            <p style="color: #6b7280; margin-top: 5px;">
                Record the feed quantity and details of an actual feeding activity.
            </p>
        </div>

        {{-- Validation Errors --}}
        @if($errors->any())
            <div style="background: #fee2e2; color: #991b1b; padding: 15px; border-radius: 8px; margin-bottom: 20px;">
                <strong>Please correct the following errors:</strong>
                <ul style="margin: 8px 0 0 20px;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form --}}
        <form action="{{ route('feeding.records.store') }}" method="POST"
              style="background: white; padding: 25px; border: 1px solid #e5e7eb; border-radius: 10px;">

            @csrf

            {{-- Pond Selection --}}
            <div style="margin-bottom: 22px;">
                <label for="pond_id" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Select Fishpond *
                </label>

                <select name="pond_id" id="pond_id" required
                        style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                    <option value="">Choose a pond</option>

                    @foreach($ponds as $pond)
                        <option value="{{ $pond->id }}"
                            {{ old('pond_id') == $pond->id ? 'selected' : '' }}>
                            {{ $pond->pond_name }} - {{ $pond->fish_species }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Optional Schedule --}}
            <div style="margin-bottom: 22px;">
                <label for="feeding_schedule_id" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Related Feeding Schedule (Optional)
                </label>

                <select name="feeding_schedule_id" id="feeding_schedule_id"
                        style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                    <option value="">No related schedule</option>
                </select>

                <p style="font-size: 13px; color: #6b7280; margin-top: 6px;">
                    Select a schedule belonging to the chosen pond, if applicable.
                </p>
            </div>

            {{-- Feed Type and Quantity --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 22px;">

                <div>
                    <label for="feed_type" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                        Feed Type *
                    </label>

                    <input type="text" name="feed_type" id="feed_type"
                           value="{{ old('feed_type') }}"
                           placeholder="e.g. Floating Pellets"
                           maxlength="255" required
                           style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

                <div>
                    <label for="quantity_kg" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                        Actual Quantity (kg) *
                    </label>

                    <input type="number" name="quantity_kg" id="quantity_kg"
                           value="{{ old('quantity_kg') }}"
                           placeholder="e.g. 2.500"
                           min="0.001" step="0.001" required
                           style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

            </div>

            {{-- Date and Time --}}
            <div style="margin-bottom: 22px;">
                <label for="fed_at" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Date and Time of Feeding *
                </label>

                <input type="datetime-local" name="fed_at" id="fed_at"
                       value="{{ old('fed_at') }}"
                       required
                       style="width: 100%; max-width: 400px; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
            </div>

            {{-- Feeding Method --}}
            <div style="margin-bottom: 22px;">
                <label for="feeding_method" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Feeding Method *
                </label>

                <select name="feeding_method" id="feeding_method" required
                        style="width: 100%; max-width: 400px; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                    <option value="">Choose feeding method</option>
                    <option value="manual" {{ old('feeding_method') == 'manual' ? 'selected' : '' }}>
                        Manual
                    </option>
                    <option value="automatic" {{ old('feeding_method') == 'automatic' ? 'selected' : '' }}>
                        Automatic
                    </option>
                </select>
            </div>

            {{-- Notes --}}
            <div style="margin-bottom: 25px;">
                <label for="notes" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Notes (Optional)
                </label>

                <textarea name="notes" id="notes" rows="4"
                          placeholder="Add observations or feeding remarks..."
                          style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('notes') }}</textarea>
            </div>

            {{-- Actions --}}
            <div style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; border-top: 1px solid #e5e7eb; padding-top: 20px;">

                <a href="{{ route('feeding.index') }}"
                   style="padding: 11px 20px; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; color: #374151; font-weight: 600;">
                    Cancel
                </a>

                <button type="submit"
                        style="background: #059669; color: white; border: none; padding: 11px 22px; border-radius: 6px; font-weight: 600; cursor: pointer;">
                    Save Feeding Record
                </button>

            </div>

        </form>
    </div>

    {{-- Schedule dropdown filtering --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const pondSelect = document.getElementById('pond_id');
            const scheduleSelect = document.getElementById('feeding_schedule_id');

        @php
            $availableSchedules = \App\Models\FeedingSchedule::whereIn(
                'pond_id',
                $ponds->pluck('id')
            )
            ->where('is_active', true)
            ->get([
                'id',
                'pond_id',
                'schedule_name',
                'feed_type',
                'feed_amount_kg'
            ]);
        @endphp

const schedules = {{ Illuminate\Support\Js::from($availableSchedules) }};

            const previousSchedule = @json(old('feeding_schedule_id'));

            function updateSchedules() {
                const selectedPond = pondSelect.value;

                scheduleSelect.innerHTML = '<option value="">No related schedule</option>';

                schedules
                    .filter(schedule => String(schedule.pond_id) === String(selectedPond))
                    .forEach(schedule => {
                        const option = document.createElement('option');

                        option.value = schedule.id;
                        option.textContent =
                            schedule.schedule_name + ' (' +
                            schedule.feed_type + ' - ' +
                            Number(schedule.feed_amount_kg).toFixed(3) + ' kg)';

                        if (String(schedule.id) === String(previousSchedule)) {
                            option.selected = true;
                        }

                        scheduleSelect.appendChild(option);
                    });
            }

            pondSelect.addEventListener('change', updateSchedules);
            updateSchedules();
        });
    </script>
</x-app-layout>
