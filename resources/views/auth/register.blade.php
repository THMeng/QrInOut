@extends('layouts.app')
@section('title', 'Register Organization')
@section('content')
<div class="max-w-md mx-auto mt-12 bg-white p-8 rounded-xl shadow-sm">
    <h1 class="text-xl font-semibold mb-1 text-slate-800">Register your organization</h1>
    <p class="text-sm text-slate-500 mb-6">Creates a new company/shop, isolated from other organizations, with you as its admin.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 text-red-700 px-4 py-3 text-sm">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-slate-600 mb-1">Company / Shop name</label>
            <input type="text" name="company_name" value="{{ old('company_name') }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Your name (admin)</label>
            <input type="text" name="admin_name" value="{{ old('admin_name') }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Confirm password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <button class="w-full bg-slate-900 text-white rounded-lg py-2.5 font-medium hover:bg-slate-800">
            Create organization
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6">
        Already have an account? <a href="{{ route('login') }}" class="text-slate-900 underline">Sign in</a>
    </p>
</div>
@endsection
