
<x-app-layout>
    <div style="max-width: 1000px; margin: 0 auto; padding: 25px;">

        {{-- Header --}}
        <div style="margin-bottom: 25px;">
            <a href="{{ route('feeding.index') }}"
               style="color: #2563eb; text-decoration: none; font-size: 14px;">
                ← Back to Feeding Management
            </a>

            <h1 style="font-size: 28px; font-weight: 700; color: #1f2937; margin-top: 12px;">
                Edit Feeding Schedule
            </h1>

            <p style="color: #6b7280; margin-top: 5px;">
                Update the feeding plan for your selected fishpond.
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

        {{-- Edit Form --}}
        <form action="{{ route('feeding.schedules.update', $schedule) }}"
              method="POST"
              style="background: white; padding: 25px; border: 1px solid #e5e7eb; border-radius: 10px;">

            @csrf
            @method('PUT')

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
                            {{ old('pond_id', $schedule->pond_id) == $pond->id ? 'selected' : '' }}>
                            {{ $pond->pond_name }} - {{ $pond->fish_species }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Schedule Name --}}
            <div style="margin-bottom: 22px;">
                <label for="schedule_name" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Schedule Name *
                </label>

                <input type="text" name="schedule_name" id="schedule_name"
                       value="{{ old('schedule_name', $schedule->schedule_name) }}"
                       required maxlength="255"
                       style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
            </div>

            {{-- Feed Type and Amount --}}
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 22px;">

                <div>
                    <label for="feed_type" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                        Feed Type *
                    </label>

                    <input type="text" name="feed_type" id="feed_type"
                           value="{{ old('feed_type', $schedule->feed_type) }}"
                           required maxlength="255"
                           style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

                <div>
                    <label for="feed_amount_kg" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                        Feed Amount (kg) *
                    </label>

                    <input type="number" name="feed_amount_kg" id="feed_amount_kg"
                           value="{{ old('feed_amount_kg', $schedule->feed_amount_kg) }}"
                           min="0.001" step="0.001" required
                           style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
                </div>

            </div>

            {{-- Feeding Time --}}
            <div style="margin-bottom: 22px;">
                <label for="scheduled_time" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Feeding Time *
                </label>

                <input type="time" name="scheduled_time" id="scheduled_time"
                       value="{{ old('scheduled_time', substr($schedule->scheduled_time, 0, 5)) }}"
                       required
                       style="width: 100%; max-width: 350px; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">
            </div>

            {{-- Feeding Days --}}
            <div style="margin-bottom: 22px;">
                <label style="display: block; font-weight: 600; margin-bottom: 10px; color: #374151;">
                    Feeding Days
                </label>

                @php
                    $days = [
                        'Monday',
                        'Tuesday',
                        'Wednesday',
                        'Thursday',
                        'Friday',
                        'Saturday',
                        'Sunday'
                    ];

                    $selectedDays = old('days_of_week', $schedule->days_of_week ?? []);
                @endphp

                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(130px, 1fr)); gap: 12px;">
                    @foreach($days as $day)
                        <label style="display: flex; align-items: center; gap: 8px; padding: 10px; border: 1px solid #e5e7eb; border-radius: 6px; cursor: pointer;">
                            <input type="checkbox" name="days_of_week[]" value="{{ $day }}"
                                   {{ in_array($day, $selectedDays) ? 'checked' : '' }}>
                            <span style="font-size: 14px; color: #374151;">{{ $day }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Active Status --}}
            <div style="margin-bottom: 22px; padding: 15px; background: #f9fafb; border-radius: 7px;">
                <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                    <input type="hidden" name="is_active" value="0">

                    <input type="checkbox" name="is_active" value="1"
                           {{ old('is_active', $schedule->is_active) ? 'checked' : '' }}>

                    <span style="font-weight: 600; color: #374151;">
                        Active Schedule
                    </span>
                </label>

                <p style="font-size: 13px; color: #6b7280; margin: 7px 0 0 27px;">
                    Disable this option to deactivate the feeding schedule.
                </p>
            </div>

            {{-- Notes --}}
            <div style="margin-bottom: 25px;">
                <label for="notes" style="display: block; font-weight: 600; margin-bottom: 8px; color: #374151;">
                    Notes (Optional)
                </label>

                <textarea name="notes" id="notes" rows="4"
                          style="width: 100%; padding: 11px; border: 1px solid #d1d5db; border-radius: 6px;">{{ old('notes', $schedule->notes) }}</textarea>
            </div>

            {{-- Actions --}}
            <div style="display: flex; justify-content: flex-end; gap: 10px; flex-wrap: wrap; border-top: 1px solid #e5e7eb; padding-top: 20px;">

                <a href="{{ route('feeding.index') }}"
                   style="padding: 11px 20px; border: 1px solid #d1d5db; border-radius: 6px; text-decoration: none; color: #374151; font-weight: 600;">
                    Cancel
                </a>

                <button type="submit"
                        style="background: #2563eb; color: white; border: none; padding: 11px 22px; border-radius: 6px; font-weight: 600; cursor: pointer;">
                    Update Schedule
                </button>

            </div>

        </form>
    </div>
</x-app-layout>
