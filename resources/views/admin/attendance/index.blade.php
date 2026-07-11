@extends('layouts.app')
@section('title', 'Attendance')
@section('content')
<h1 class="text-2xl font-semibold text-slate-800 mb-6">Attendance Report</h1>

<form method="GET" class="bg-white rounded-xl shadow-sm p-4 mb-6 flex flex-wrap gap-4 items-end">
    <div>
        <label class="block text-xs text-slate-500 mb-1">From</label>
        <input type="date" name="from" value="{{ $from }}" class="rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">To</label>
        <input type="date" name="to" value="{{ $to }}" class="rounded-lg border-slate-300 text-sm">
    </div>
    <div>
        <label class="block text-xs text-slate-500 mb-1">Staff</label>
        <select name="staff_id" class="rounded-lg border-slate-300 text-sm">
            <option value="">All staff</option>
            @foreach($staffList as $s)
                <option value="{{ $s->id }}" @selected(request('staff_id') == $s->id)>{{ $s->name }}</option>
            @endforeach
        </select>
    </div>
    <button class="bg-slate-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-slate-800">Filter</button>
</form>

<div class="bg-white rounded-xl shadow-sm overflow-hidden overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead class="bg-slate-50 text-slate-500">
            <tr>
                <th class="text-left px-5 py-2">Date</th>
                <th class="text-left px-5 py-2">Staff</th>
                <th class="text-left px-5 py-2">Check-in</th>
                <th class="text-left px-5 py-2">Check-out</th>
                <th class="text-left px-5 py-2">Duration</th>
            </tr>
        </thead>
        <tbody>
        @forelse($attendances as $a)
            <tr class="border-t">
                <td class="px-5 py-2">{{ $a->work_date->format('Y-m-d') }}</td>
                <td class="px-5 py-2">{{ $a->user->name }}</td>
                <td class="px-5 py-2">{{ $a->check_in_at?->format('H:i:s') ?? '-' }}</td>
                <td class="px-5 py-2">{{ $a->check_out_at?->format('H:i:s') ?? '-' }}</td>
                <td class="px-5 py-2">
                    @if($a->check_in_at && $a->check_out_at)
                        {{ $a->check_in_at->diff($a->check_out_at)->format('%hh %im') }}
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-5 py-6 text-center text-slate-400">No records for this range.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $attendances->links() }}</div>
@endsection
