
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Administrator Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-6">

            <div class="bg-white p-6 shadow rounded">
                <h3>Total Users</h3>
                <p class="text-3xl font-bold">{{ $totalUsers }}</p>
            </div>

            <div class="bg-white p-6 shadow rounded">
                <h3>Total Farmers</h3>
                <p class="text-3xl font-bold">{{ $totalFarmers }}</p>
            </div>

            <div class="bg-white p-6 shadow rounded">
                <h3>Administrators</h3>
                <p class="text-3xl font-bold">{{ $totalAdmins }}</p>
            </div>

            <div class="bg-white p-6 shadow rounded">
                <h3>Active Users</h3>
                <p class="text-3xl font-bold">{{ $activeUsers }}</p>
            </div>

        </div>
    </div>
</x-app-layout>
