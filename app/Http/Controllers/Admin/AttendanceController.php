<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $companyId = auth()->user()->company_id;

        $from = $request->input('from') ?: now()->startOfMonth()->toDateString();
        $to = $request->input('to') ?: now()->toDateString();

        $query = Attendance::with('user')
            ->where('company_id', $companyId)
            ->whereBetween('work_date', [$from, $to]);

        if ($staffId = $request->input('staff_id')) {
            $query->where('user_id', $staffId);
        }

        $attendances = $query->orderByDesc('work_date')->orderByDesc('check_in_at')->paginate(20)->withQueryString();

        $staffList = auth()->user()->company->staff()->orderBy('name')->get();

        return view('admin.attendance.index', compact('attendances', 'from', 'to', 'staffList'));
    }
}
