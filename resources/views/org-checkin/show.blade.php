@extends('layouts.app')
@section('title', 'Check In')
@section('content')
<div class="max-w-sm mx-auto text-center mt-6">
    <h1 class="text-xl font-semibold text-slate-800 mb-1">{{ $company->name }}</h1>
    <p class="text-sm text-slate-500 mb-8">Hi {{ auth()->user()->name }}, tap below to {{ $checkedIn ? 'check out' : 'check in' }}.</p>

    @if ($errors->any())
        <div class="mb-6 rounded-lg bg-red-100 text-red-700 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('org.checkin.toggle', $company) }}">
        @csrf
        @if($checkedIn)
            <button class="w-full py-8 rounded-2xl bg-slate-800 text-white text-xl font-semibold shadow-sm hover:bg-slate-700">
                👋 Check Out
            </button>
        @else
            <button class="w-full py-8 rounded-2xl bg-green-600 text-white text-xl font-semibold shadow-sm hover:bg-green-700">
                ✅ Check In
            </button>
        @endif
    </form>

    <p class="text-xs text-slate-400 mt-6">
        Not you? <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="underline">Sign out</a>
    </p>
    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">@csrf</form>
</div>
@endsection
