<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class DashboardController extends Controller
{
    public function dashboard()
    {
  $totalUsers = User::count();
        $activeUsers = User::where('status', 'active')->count();
        $holdUsers = User::where('status', 'hold')->count();
        $waitingUsers = User::where('status', 'waiting')->count();

        $usersByDate = User::selectRaw('DATE(created_at) as date, count(*) as total')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $dates = $usersByDate->pluck('date');
        $counts = $usersByDate->pluck('total');

        $statusCounts = [
            $activeUsers,
            $holdUsers,
            $waitingUsers,
        ];

        $pendingUsers = User::where('status', 'hold')->latest()->take(5)->get();

        return view('admin.dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'holdUsers',
            'waitingUsers',
            'dates',
            'counts',
            'statusCounts',
            'pendingUsers'
        ));
    }

    public function logout()
    {
        Auth::guard('web')->logout();


        return redirect('login');

    }
}
