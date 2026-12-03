
<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-size: 20px; font-weight: 700; color: #1f2937;">
                Audit Logs
            </h2>
            <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                Monitor and review activities performed across the FeedSense system.
            </p>
        </div>
    </x-slot>

    <div style="padding: 24px; max-width: 1500px; margin: auto;">

        {{-- Statistics --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 24px;">

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="font-size: 13px; color: #6b7280;">Total Activities</p>
                <h3 style="font-size: 28px; font-weight: 700; color: #1f2937; margin-top: 8px;">
                    {{ number_format($totalLogs) }}
                </h3>
                <p style="font-size: 12px; color: #9ca3af; margin-top: 4px;">Recorded system activities</p>
            </div>

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="font-size: 13px; color: #6b7280;">Today's Activities</p>
                <h3 style="font-size: 28px; font-weight: 700; color: #2563eb; margin-top: 8px;">
                    {{ number_format($todayLogs) }}
                </h3>
                <p style="font-size: 12px; color: #9ca3af; margin-top: 4px;">Activities recorded today</p>
            </div>

        </div>

        {{-- Filters --}}
        <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 24px;">

            <h3 style="font-size: 16px; font-weight: 700; color: #1f2937; margin-bottom: 16px;">
                Search and Filter Activities
            </h3>

            <form method="GET" action="{{ route('admin.audit-logs.index') }}"
                  style="display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 12px; align-items: end;">

                <div>
                    <label for="search" style="display: block; font-size: 12px; font-weight: 600; color: #4b5563; margin-bottom: 6px;">
                        Search
                    </label>
                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="User, activity, module..."
                        style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 13px;">
                </div>

                <div>
                    <label for="module" style="display: block; font-size: 12px; font-weight: 600; color: #4b5563; margin-bottom: 6px;">
                        Module
                    </label>
                    <select id="module" name="module"
                            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 13px;">
                        <option value="">All Modules</option>
                        @foreach ($modules as $module)
                            <option value="{{ $module }}" @selected(request('module') == $module)>
                                {{ $module }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="action" style="display: block; font-size: 12px; font-weight: 600; color: #4b5563; margin-bottom: 6px;">
                        Action
                    </label>
                    <select id="action" name="action"
                            style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 13px;">
                        <option value="">All Actions</option>
                        @foreach ($actions as $action)
                            <option value="{{ $action }}" @selected(request('action') == $action)>
                                {{ ucfirst(str_replace('_', ' ', $action)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="date" style="display: block; font-size: 12px; font-weight: 600; color: #4b5563; margin-bottom: 6px;">
                        Date
                    </label>
                    <input
                        type="date"
                        id="date"
                        name="date"
                        value="{{ request('date') }}"
                        style="width: 100%; padding: 10px; border: 1px solid #d1d5db; border-radius: 7px; font-size: 13px;">
                </div>

                <div style="display: flex; gap: 8px;">
                    <button type="submit"
                            style="background: #2563eb; color: white; padding: 10px 16px; border: none; border-radius: 7px; font-size: 13px; font-weight: 600; cursor: pointer;">
                        Apply Filters
                    </button>

                    <a href="{{ route('admin.audit-logs.index') }}"
                       style="background: #f3f4f6; color: #374151; padding: 10px 16px; border-radius: 7px; font-size: 13px; font-weight: 600; text-decoration: none;">
                        Reset
                    </a>
                </div>

            </form>
        </div>

        {{-- Audit Logs Table --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow: hidden;">

            <div style="padding: 20px 22px; border-bottom: 1px solid #e5e7eb;">
                <h3 style="font-size: 16px; font-weight: 700; color: #1f2937;">
                    Activity History
                </h3>
                <p style="font-size: 12px; color: #6b7280; margin-top: 4px;">
                    A chronological record of system activities.
                </p>
            </div>

            <div style="overflow-x: auto;">
                <table style="width: 100%; border-collapse: collapse; min-width: 850px;">

                    <thead style="background: #f9fafb;">
                        <tr>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">USER</th>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">ACTION</th>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">MODULE</th>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">DESCRIPTION</th>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">IP ADDRESS</th>
                            <th style="padding: 13px 16px; text-align: left; font-size: 11px; color: #6b7280;">DATE & TIME</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($logs as $log)
                            <tr style="border-top: 1px solid #e5e7eb;">

                                <td style="padding: 15px 16px;">
                                    <p style="font-size: 13px; font-weight: 600; color: #1f2937;">
                                        {{ $log->user?->name ?? 'System' }}
                                    </p>
                                    <p style="font-size: 11px; color: #9ca3af;">
                                        {{ $log->user?->email ?? 'Automated activity' }}
                                    </p>
                                </td>

                                <td style="padding: 15px 16px;">
                                    <span style="display: inline-block; padding: 5px 9px; background: #eff6ff; color: #1d4ed8; border-radius: 20px; font-size: 11px; font-weight: 600;">
                                        {{ ucfirst(str_replace('_', ' ', $log->action)) }}
                                    </span>
                                </td>

                                <td style="padding: 15px 16px; font-size: 12px; color: #374151;">
                                    {{ $log->module }}
                                </td>

                                <td style="padding: 15px 16px; font-size: 12px; color: #4b5563; max-width: 300px;">
                                    {{ $log->description }}
                                </td>

                                <td style="padding: 15px 16px; font-size: 12px; color: #6b7280;">
                                    {{ $log->ip_address ?? 'N/A' }}
                                </td>

                                <td style="padding: 15px 16px; font-size: 12px; color: #4b5563; white-space: nowrap;">
                                    {{ $log->created_at->timezone('Asia/Manila')->format('M d, Y') }}
                                    <br>
                                    <span style="color: #9ca3af;">
                                        {{ $log->created_at->timezone('Asia/Manila')->format('h:i A') }}
                                    </span>
                                </td>

                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 45px 20px; text-align: center;">
                                    <p style="font-size: 15px; font-weight: 600; color: #4b5563;">
                                        No audit activities found
                                    </p>
                                    <p style="font-size: 12px; color: #9ca3af; margin-top: 6px;">
                                        Activities will appear here once the audit logging service is integrated.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            @if ($logs->hasPages())
                <div style="padding: 18px 22px; border-top: 1px solid #e5e7eb;">
                    {{ $logs->links() }}
                </div>
            @endif

        </div>

    </div>
</x-app-layout>
