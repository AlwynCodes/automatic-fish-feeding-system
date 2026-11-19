<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalUsers' => User::count(),
            'totalFarmers' => User::where('role', 'farmer')->count(),
            'totalAdmins' => User::where('role', 'admin')->count(),
            'activeUsers' => User::where('is_active', true)->count(),
        ]);
    }
}
