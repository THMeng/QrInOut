@extends('layouts.app')
@section('title', 'Add Staff')
@section('content')
<div class="max-w-lg bg-white p-8 rounded-xl shadow-sm">
    <h1 class="text-xl font-semibold text-slate-800 mb-6">Add staff member</h1>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 text-red-700 px-4 py-3 text-sm">
            <ul class="list-disc pl-4">
                @foreach ($errors->all() as $e) <li>{{ $e }}</li> @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.staff.store') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm text-slate-600 mb-1">Full name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Phone (optional)</label>
            <input type="text" name="phone" value="{{ old('phone') }}"
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Temporary password</label>
            <input type="text" name="password" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <button class="w-full bg-slate-900 text-white rounded-lg py-2.5 font-medium hover:bg-slate-800">
            Create staff &amp; generate QR
        </button>
    </form>
</div>
@endsection
