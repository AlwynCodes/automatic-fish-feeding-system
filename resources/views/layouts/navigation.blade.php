
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
   @php
        $user = Auth::user();

        $unreadNotifications = $user->unreadNotifications()->count();

        $recentNotifications = $user->unreadNotifications()
            ->latest()
            ->take(5)
            ->get();
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}">
                        <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                    </a>
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                  @if(Auth::user()->isAdmin())
                    <x-nav-link
                        :href="route('admin.users.index')"
                        :active="request()->routeIs('admin.users.*')">
                        Users
                    </x-nav-link>
                    @endif

                    @if(Auth::user()->isAdmin())
                        <x-nav-link
                            :href="route('admin.audit-logs.index')"
                            :active="request()->routeIs('admin.audit-logs.*')">
                            Audit Logs
                        </x-nav-link>
                    @endif

                    <x-nav-link :href="route('ponds.index')" :active="request()->routeIs('ponds.*')">
                        Ponds
                    </x-nav-link>

                    <x-nav-link :href="route('sensors.index')" :active="request()->routeIs('sensors.index', 'sensors.live-data')">
                        Sensors
                    </x-nav-link>

                    <x-nav-link :href="route('thresholds.index')" :active="request()->routeIs('thresholds.*')">
                        Thresholds
                    </x-nav-link>

                    <x-nav-link :href="route('alerts.index')" :active="request()->routeIs('alerts.*')">
                        Alerts
                    </x-nav-link>

                    <x-nav-link
                        :href="route('feeding.index')"
                        :active="request()->routeIs('feeding.index', 'feeding.records.*', 'feeding.schedules.*')">
                        Feeding
                    </x-nav-link>

                    <x-nav-link
                        :href="route('feeding.reports.index')"
                        :active="request()->routeIs('feeding.reports.*')">
                        Reports
                    </x-nav-link>

                </div>
            </div>

            <!-- Right Navigation -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">

                
                <!-- Notification Bell Dropdown -->
                <div x-data="{ notificationOpen: false }" class="relative me-3">

                    <button
                        @click="notificationOpen = !notificationOpen"
                        @click.away="notificationOpen = false"
                        type="button"
                        class="relative inline-flex items-center justify-center p-2 text-gray-500 hover:text-blue-600 transition"
                        title="Notifications">

                        <svg xmlns="http://www.w3.org/2000/svg"
                            class="h-6 w-6"
                            fill="none"
                            viewBox="0 0 24 24"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <path stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>

                        @if($unreadNotifications > 0)
                            <span class="absolute top-0 right-0 min-w-[18px] h-[18px] px-1
                                flex items-center justify-center rounded-full
                                bg-red-600 text-white text-[10px] font-bold">
                                {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Panel -->
                    <div
                        x-cloak 
                        x-show="notificationOpen"
                        x-transition
                        style="width: 420px; max-width: calc(100vw - 2rem);"
                        class="absolute right-0 mt-3 bg-white rounded-xl shadow-lg border border-gray-200 z-50">

                        <div class="px-4 py-3 border-b border-gray-100 flex justify-between items-center">
                            <h3 class="font-semibold text-gray-800">
                                Notifications
                            </h3>

                            <span class="text-xs text-gray-500">
                                {{ $unreadNotifications }} unread
                            </span>
                        </div>

                        <div class="max-h-80 overflow-y-auto">

                            @forelse($recentNotifications as $notification)
                                @php
                                    $data = $notification->data;
                                    $severity = $data['severity'] ?? 'warning';
                                @endphp

                                <div class="px-4 py-3 border-b border-gray-100 hover:bg-gray-50">

                                    <div class="flex items-start gap-2">

                                        <span class="mt-1 h-2 w-2 rounded-full flex-shrink-0
                                            {{ $severity === 'critical' ? 'bg-red-600' : 'bg-yellow-500' }}">
                                        </span>

                                        <div class="flex-1 min-w-0">

                                            <p class="text-sm font-medium text-gray-800">
                                                {{ $data['title'] ?? 'Pond Alert' }}
                                            </p>

                                            <div class="flex items-center gap-2 mt-1">

                                                <span class="text-xs font-semibold
                                                    {{ $severity === 'critical' ? 'text-red-600' : 'text-yellow-600' }}">
                                                    {{ ucfirst($severity) }}
                                                </span>

                                                <span class="text-xs text-gray-400">
                                                    {{ $notification->created_at->diffForHumans() }}
                                                </span>

                                            </div>

                                        </div>
                                    </div>

                                </div>

                            @empty
                                <div class="px-4 py-8 text-center">
                                    <p class="text-sm text-gray-500">
                                        You're all caught up!
                                    </p>
                                </div>
                            @endforelse

                        </div>

                        <div class="border-t border-gray-100 p-3 text-center">
                            <a href="{{ route('notifications.index') }}"
                                class="text-sm font-semibold text-blue-600 hover:text-blue-800">
                                View Full Details
                            </a>
                        </div>

                    </div>
                </div>


                <!-- Settings Dropdown -->
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">

                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>

                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            Profile
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Mobile Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100">

                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open}"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />

                        <path :class="{'hidden': ! open, 'inline-flex': open}"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>

    <!-- Mobile Navigation -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            @if(Auth::user()->isAdmin())
                <x-responsive-nav-link
                    :href="route('admin.users.index')"
                    :active="request()->routeIs('admin.users.*')">
                    Users
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->isAdmin())
                <x-responsive-nav-link
                    :href="route('admin.audit-logs.index')"
                    :active="request()->routeIs('admin.audit-logs.*')">
                    Audit Logs
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('ponds.index')" :active="request()->routeIs('ponds.*')">
                Ponds
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('sensors.index')" :active="request()->routeIs('sensors.index', 'sensors.live-data')">
                Sensors
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('thresholds.index')" :active="request()->routeIs('thresholds.*')">
                Thresholds
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('alerts.index')" :active="request()->routeIs('alerts.*')">
                Alerts
            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('feeding.index')"
                :active="request()->routeIs('feeding.index', 'feeding.records.*', 'feeding.schedules.*')">
                Feeding
            </x-responsive-nav-link>

            <x-responsive-nav-link
                :href="route('feeding.reports.index')"
                :active="request()->routeIs('feeding.reports.*')">
                Reports
            </x-responsive-nav-link>

            <!-- Mobile Notifications -->
            <x-responsive-nav-link
                :href="route('notifications.index')"
                :active="request()->routeIs('notifications.*')">

                <span class="flex items-center justify-between w-full">
                    <span>Notifications</span>

                    @if($unreadNotifications > 0)
                        <span class="px-2 py-1 rounded-full bg-red-600 text-white text-xs font-bold">
                            {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                        </span>
                    @endif
                </span>

            </x-responsive-nav-link>

        </div>

        <!-- Responsive Settings -->
        <div class="pt-4 pb-1 border-t border-gray-200">

            <div class="px-4">
                <div class="font-medium text-base text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Profile
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                        Log Out
                    </x-responsive-nav-link>
                </form>

            </div>
        </div>

    </div>
</nav>
