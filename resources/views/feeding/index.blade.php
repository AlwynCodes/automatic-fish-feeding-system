
<x-app-layout>
<div style="max-width: 1400px; margin: 0 auto; padding: 25px;">

    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 25px;">
        <div>
            <h1 style="font-size: 28px; font-weight: 700; color: #1f2937;">Feeding Management</h1>
            <p style="color: #6b7280; margin-top: 5px;">Manage feeding schedules and monitor feeding activities across your ponds.</p>
        </div>

        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('feeding.schedules.create') }}"
               style="background: #2563eb; color: white; padding: 11px 18px; border-radius: 7px; text-decoration: none; font-weight: 600;">
                + Create Schedule
            </a>

            <a href="{{ route('feeding.records.create') }}"
               style="background: #059669; color: white; padding: 11px 18px; border-radius: 7px; text-decoration: none; font-weight: 600;">
                + Record Feeding
            </a>
        </div>
    </div>

    @if(session('success'))
        <div style="background: #dcfce7; color: #166534; padding: 14px; border-radius: 7px; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div style="background: #fee2e2; color: #991b1b; padding: 14px; border-radius: 7px; margin-bottom: 20px;">
            <strong>Please check the following:</strong>
            <ul style="margin: 8px 0 0 20px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Overview Cards --}}
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 18px; margin-bottom: 30px;">

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 14px;">Total Ponds</p>
            <h2 style="font-size: 30px; font-weight: 700; color: #1f2937; margin-top: 8px;">
                {{ $ponds->count() }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 14px;">Total Schedules</p>
            <h2 style="font-size: 30px; font-weight: 700; color: #2563eb; margin-top: 8px;">
                {{ $schedules->count() }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 14px;">Active Schedules</p>
            <h2 style="font-size: 30px; font-weight: 700; color: #059669; margin-top: 8px;">
                {{ $schedules->where('is_active', true)->count() }}
            </h2>
        </div>

        <div style="background: white; padding: 22px; border-radius: 10px; border: 1px solid #e5e7eb;">
            <p style="color: #6b7280; font-size: 14px;">Feeding Records</p>
            <h2 style="font-size: 30px; font-weight: 700; color: #7c3aed; margin-top: 8px;">
                {{ $records->total() }}
            </h2>
        </div>

    </div>

    {{-- Feeding Schedules --}}
    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; margin-bottom: 30px; overflow: hidden;">

        <div style="padding: 20px; border-bottom: 1px solid #e5e7eb;">
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">Feeding Schedules</h2>
            <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">Your planned feeding activities.</p>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 750px;">
                <thead style="background: #f9fafb;">
                    <tr>
                        <th style="padding: 13px; text-align: left;">Schedule</th>
                        <th style="padding: 13px; text-align: left;">Pond</th>
                        <th style="padding: 13px; text-align: left;">Feed Type</th>
                        <th style="padding: 13px; text-align: left;">Amount</th>
                        <th style="padding: 13px; text-align: left;">Time</th>
                        <th style="padding: 13px; text-align: left;">Days</th>
                        <th style="padding: 13px; text-align: left;">Status</th>
                        <th style="padding: 13px; text-align: left;">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($schedules as $schedule)
                        <tr style="border-top: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $schedule->schedule_name }}</td>
                            <td style="padding: 14px;">{{ $schedule->pond->pond_name }}</td>
                            <td style="padding: 14px;">{{ $schedule->feed_type }}</td>
                            <td style="padding: 14px;">{{ number_format((float) $schedule->feed_amount_kg, 3) }} kg</td>
                            <td style="padding: 14px;">{{ \Illuminate\Support\Carbon::parse($schedule->scheduled_time)->format('h:i A') }}</td>
                            <td style="padding: 14px;">
                                {{ !empty($schedule->days_of_week) ? implode(', ', $schedule->days_of_week) : 'Not specified' }}
                            </td>
                            <td style="padding: 14px;">
                                @if($schedule->is_active)
                                    <span style="background: #dcfce7; color: #166534; padding: 5px 9px; border-radius: 20px; font-size: 12px;">Active</span>
                                @else
                                    <span style="background: #f3f4f6; color: #4b5563; padding: 5px 9px; border-radius: 20px; font-size: 12px;">Inactive</span>
                                @endif
                            </td>
                            <td style="padding: 14px; white-space: nowrap;">
                                <a href="{{ route('feeding.schedules.edit', $schedule) }}"
                                   style="color: #2563eb; text-decoration: none; font-weight: 600;">Edit</a>

                                <form action="{{ route('feeding.schedules.destroy', $schedule) }}" method="POST" style="display: inline; margin-left: 8px;"
                                      onsubmit="return confirm('Are you sure you want to delete this schedule?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: none; border: none; color: #dc2626; cursor: pointer; font-weight: 600;">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="padding: 30px; text-align: center; color: #6b7280;">
                                No feeding schedules yet. Create your first schedule to get started.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Feeding History --}}
    <div style="background: white; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;">

        <div style="padding: 20px; border-bottom: 1px solid #e5e7eb;">
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">Feeding History</h2>
            <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">A record of actual feeding activities.</p>
        </div>

        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; min-width: 700px;">
                <thead style="background: #f9fafb;">
                    <tr>
                        <th style="padding: 13px; text-align: left;">Pond</th>
                        <th style="padding: 13px; text-align: left;">Feed Type</th>
                        <th style="padding: 13px; text-align: left;">Quantity</th>
                        <th style="padding: 13px; text-align: left;">Date and Time</th>
                        <th style="padding: 13px; text-align: left;">Method</th>
                        <th style="padding: 13px; text-align: left;">Recorded By</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($records as $record)
                        <tr style="border-top: 1px solid #e5e7eb;">
                            <td style="padding: 14px;">{{ $record->pond->pond_name }}</td>
                            <td style="padding: 14px;">{{ $record->feed_type }}</td>
                            <td style="padding: 14px;">{{ number_format((float) $record->quantity_kg, 3) }} kg</td>
                            <td style="padding: 14px;">{{ $record->fed_at->timezone('Asia/Manila')->format('M d, Y h:i A') }}</td>
                            <td style="padding: 14px;">
                                {{ ucfirst($record->feeding_method) }}
                            </td>
                            <td style="padding: 14px;">
                                {{ $record->recordedBy->name ?? 'System' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 30px; text-align: center; color: #6b7280;">
                                No feeding records available yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="padding: 18px;">
            {{ $records->links() }}
        </div>
    </div>

</div>
</x-app-layout>
