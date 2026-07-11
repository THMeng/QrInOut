@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="max-w-md mx-auto mt-16 bg-white p-8 rounded-xl shadow-sm">
    <h1 class="text-xl font-semibold mb-6 text-slate-800">Sign in</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 text-red-700 px-4 py-3 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember"> Remember me
        </label>
        <button class="w-full bg-slate-900 text-white rounded-lg py-2.5 font-medium hover:bg-slate-800">
            Sign in
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6">
        New organization? <a href="{{ route('register') }}" class="text-slate-900 underline">Register your company</a>
    </p>
</div>
@endsection
