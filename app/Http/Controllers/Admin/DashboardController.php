<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $company = auth()->user()->company;

        $today = Carbon::today();

        $todayAttendances = Attendance::with('user')
            ->where('company_id', $company->id)
            ->whereDate('work_date', $today)
            ->orderByDesc('check_in_at')
            ->get();

        $stats = [
            'total_staff' => $company->staff()->count(),
            'checked_in_now' => $todayAttendances->whereNull('check_out_at')->count(),
            'checked_in_today' => $todayAttendances->count(),
            'checked_out_today' => $todayAttendances->whereNotNull('check_out_at')->count(),
        ];

        return view('admin.dashboard', compact('company', 'todayAttendances', 'stats'));
    }
}
