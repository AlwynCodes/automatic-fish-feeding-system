
<x-app-layout>
    <div style="max-width: 1400px; margin: 0 auto; padding: 30px 24px;">

        {{-- Page Header --}}
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; margin-bottom: 28px;">
            <div>
                <h1 style="font-size: 26px; font-weight: 700; color: #111827;">
                    User Management
                </h1>
                <p style="color: #6b7280; margin-top: 5px;">
                    Manage administrator and farmer accounts.
                </p>
            </div>

            <a href="{{ route('admin.users.create') }}"
               style="background: #15803d; color: white; padding: 12px 20px; border-radius: 8px; text-decoration: none; font-weight: 600;">
                + Add New User
            </a>
        </div>

        {{-- Success and Error Messages --}}
        @if (session('success'))
            <div style="background: #dcfce7; border: 1px solid #86efac; color: #166534; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div style="background: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 14px 18px; border-radius: 8px; margin-bottom: 20px;">
                {{ session('error') }}
            </div>
        @endif

        {{-- Statistics --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; margin-bottom: 28px;">

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 14px;">Total Users</p>
                <h2 style="font-size: 28px; font-weight: 700; color: #111827;">
                    {{ $totalUsers }}
                </h2>
            </div>

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 14px;">Farmers</p>
                <h2 style="font-size: 28px; font-weight: 700; color: #2563eb;">
                    {{ $totalFarmers }}
                </h2>
            </div>

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 14px;">Administrators</p>
                <h2 style="font-size: 28px; font-weight: 700; color: #7c3aed;">
                    {{ $totalAdmins }}
                </h2>
            </div>

            <div style="background: white; padding: 22px; border-radius: 12px; border: 1px solid #e5e7eb;">
                <p style="color: #6b7280; font-size: 14px;">Active Users</p>
                <h2 style="font-size: 28px; font-weight: 700; color: #15803d;">
                    {{ $activeUsers }}
                </h2>
            </div>

        </div>

        {{-- Search and Filters --}}
        <div style="background: white; padding: 22px; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 22px;">

            <form method="GET" action="{{ route('admin.users.index') }}"
                  style="display: flex; flex-wrap: wrap; gap: 12px; align-items: end;">

                <div style="flex: 2; min-width: 200px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #374151;">
                        Search Users
                    </label>
                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Search name or email..."
                        style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 7px;"
                    >
                </div>

                <div style="flex: 1; min-width: 140px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #374151;">
                        Role
                    </label>
                    <select name="role"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                        <option value="">All Roles</option>
                        <option value="admin" @selected(request('role') === 'admin')>Administrator</option>
                        <option value="farmer" @selected(request('role') === 'farmer')>Farmer</option>
                    </select>
                </div>

                <div style="flex: 1; min-width: 140px;">
                    <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 7px; color: #374151;">
                        Account Status
                    </label>
                    <select name="status"
                            style="width: 100%; padding: 10px 12px; border: 1px solid #d1d5db; border-radius: 7px;">
                        <option value="">All Statuses</option>
                        <option value="1" @selected(request('status') === '1')>Active</option>
                        <option value="0" @selected(request('status') === '0')>Inactive</option>
                    </select>
                </div>

                <button type="submit"
                        style="background: #1f2937; color: white; padding: 11px 20px; border: none; border-radius: 7px; font-weight: 600; cursor: pointer;">
                    Search
                </button>

                <a href="{{ route('admin.users.index') }}"
                   style="background: #e5e7eb; color: #374151; padding: 11px 18px; border-radius: 7px; text-decoration: none; font-weight: 600;">
                    Reset
                </a>

            </form>
        </div>

        {{-- Users Table --}}
        <div style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; overflow-x: auto;">

            <div style="padding: 20px 22px; border-bottom: 1px solid #e5e7eb;">
                <h2 style="font-size: 18px; font-weight: 700; color: #111827;">
                    Registered Accounts
                </h2>
                <p style="font-size: 13px; color: #6b7280; margin-top: 4px;">
                    Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }}
                    of {{ $users->total() }} users
                </p>
            </div>

            <table style="width: 100%; border-collapse: collapse; min-width: 850px;">

                <thead style="background: #f9fafb;">
                    <tr>
                        <th style="padding: 14px 18px; text-align: left; font-size: 12px; color: #6b7280;">USER</th>
                        <th style="padding: 14px 18px; text-align: left; font-size: 12px; color: #6b7280;">ROLE</th>
                        <th style="padding: 14px 18px; text-align: center; font-size: 12px; color: #6b7280;">PONDS</th>
                        <th style="padding: 14px 18px; text-align: left; font-size: 12px; color: #6b7280;">STATUS</th>
                        <th style="padding: 14px 18px; text-align: left; font-size: 12px; color: #6b7280;">REGISTERED</th>
                        <th style="padding: 14px 18px; text-align: center; font-size: 12px; color: #6b7280;">ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr style="border-top: 1px solid #e5e7eb;">

                            <td style="padding: 16px 18px;">
                                <div style="font-weight: 600; color: #111827;">
                                    {{ $user->name }}
                                    @if (auth()->id() === $user->id)
                                        <span style="font-size: 11px; color: #2563eb;">(You)</span>
                                    @endif
                                </div>
                                <div style="font-size: 13px; color: #6b7280;">
                                    {{ $user->email }}
                                </div>
                            </td>

                            <td style="padding: 16px 18px;">
                                @if ($user->role === 'admin')
                                    <span style="background: #ede9fe; color: #6d28d9; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Administrator
                                    </span>
                                @else
                                    <span style="background: #dbeafe; color: #1d4ed8; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Farmer
                                    </span>
                                @endif
                            </td>

                            <td style="padding: 16px 18px; text-align: center; color: #374151;">
                                {{ $user->ponds_count }}
                            </td>

                            <td style="padding: 16px 18px;">
                                @if ($user->is_active)
                                    <span style="background: #dcfce7; color: #166534; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Active
                                    </span>
                                @else
                                    <span style="background: #fee2e2; color: #991b1b; padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td style="padding: 16px 18px; color: #6b7280; font-size: 13px;">
                                {{ $user->created_at->format('M d, Y') }}
                            </td>

                            <td style="padding: 16px 18px; text-align: center; white-space: nowrap;">

                                <a href="{{ route('admin.users.edit', $user) }}"
                                   style="display: inline-block; background: #dbeafe; color: #1d4ed8; padding: 7px 11px; border-radius: 6px; text-decoration: none; font-size: 12px; font-weight: 600;">
                                    Edit
                                </a>

                                @if (auth()->id() !== $user->id)
                                    <form method="POST"
                                          action="{{ route('admin.users.toggle-status', $user) }}"
                                          style="display: inline-block;"
                                          onsubmit="return confirm('Are you sure you want to {{ $user->is_active ? 'deactivate' : 'activate' }} this account?');">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                style="background: {{ $user->is_active ? '#fee2e2' : '#dcfce7' }}; color: {{ $user->is_active ? '#991b1b' : '#166534' }}; padding: 7px 11px; border: none; border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;">
                                            {{ $user->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>
                                @endif

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="padding: 35px; text-align: center; color: #6b7280;">
                                No user accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>

            <div style="padding: 18px 22px; border-top: 1px solid #e5e7eb;">
                {{ $users->links() }}
            </div>

        </div>

    </div>
</x-app-layout>
