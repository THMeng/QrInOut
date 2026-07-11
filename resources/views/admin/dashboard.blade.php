@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<h1 class="text-2xl font-semibold text-slate-800 mb-6">Dashboard</h1>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Total staff</p>
        <p class="text-2xl font-semibold text-slate-800">{{ $stats['total_staff'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Currently checked in</p>
        <p class="text-2xl font-semibold text-green-600">{{ $stats['checked_in_now'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Checked in today</p>
        <p class="text-2xl font-semibold text-slate-800">{{ $stats['checked_in_today'] }}</p>
    </div>
    <div class="bg-white rounded-xl p-5 shadow-sm">
        <p class="text-sm text-slate-500">Checked out today</p>
        <p class="text-2xl font-semibold text-slate-800">{{ $stats['checked_out_today'] }}</p>
    </div>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-5 py-4 border-b flex items-center justify-between">
        <h2 class="font-medium text-slate-800">Today's Activity</h2>
        <a href="{{ route('scan.kiosk') }}" class="text-sm text-slate-900 underline">Open scan kiosk</a>
    </div>
    <div class="overflow-x-auto">
    <table class="w-full text-sm min-w-[500px]">
        <thead class="bg-slate-50 text-slate-500">
            <tr>
                <th class="text-left px-5 py-2">Staff</th>
                <th class="text-left px-5 py-2">Check-in</th>
                <th class="text-left px-5 py-2">Check-out</th>
                <th class="text-left px-5 py-2">Status</th>
            </tr>
        </thead>
        <tbody>
        @forelse($todayAttendances as $a)
            <tr class="border-t">
                <td class="px-5 py-2">{{ $a->user->name }}</td>
                <td class="px-5 py-2">{{ $a->check_in_at?->format('H:i:s') ?? '-' }}</td>
                <td class="px-5 py-2">{{ $a->check_out_at?->format('H:i:s') ?? '-' }}</td>
                <td class="px-5 py-2">
                    @if($a->check_out_at)
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 text-xs">Checked out</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs">In progress</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="px-5 py-6 text-center text-slate-400">No activity yet today.</td></tr>
        @endforelse
        </tbody>
    </table>
    </div>
</div>
@endsection
