@extends('layouts.app')
@section('title', 'Staff')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-6">
    <h1 class="text-2xl font-semibold text-slate-800">Staff / Members</h1>
    <a href="{{ route('admin.staff.create') }}" class="bg-slate-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-slate-800">
        + Add staff
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm overflow-hidden overflow-x-auto">
    <table class="w-full text-sm min-w-[560px]">
        <thead class="bg-slate-50 text-slate-500">
            <tr>
                <th class="text-left px-5 py-2">Name</th>
                <th class="text-left px-5 py-2">Email</th>
                <th class="text-left px-5 py-2">Status</th>
                <th class="text-left px-5 py-2">QR</th>
                <th class="text-left px-5 py-2"></th>
            </tr>
        </thead>
        <tbody>
        @forelse($staff as $s)
            <tr class="border-t">
                <td class="px-5 py-2">{{ $s->name }}</td>
                <td class="px-5 py-2">{{ $s->email }}</td>
                <td class="px-5 py-2">
                    @if($s->is_active)
                        <span class="px-2 py-0.5 rounded-full bg-green-100 text-green-700 text-xs">Active</span>
                    @else
                        <span class="px-2 py-0.5 rounded-full bg-red-100 text-red-700 text-xs">Disabled</span>
                    @endif
                </td>
                <td class="px-5 py-2">
                    <a href="{{ route('admin.staff.qrcode', $s) }}" class="text-slate-900 underline">View QR</a>
                </td>
                <td class="px-5 py-2 text-right space-x-3">
                    <form action="{{ route('admin.staff.toggle-active', $s) }}" method="POST" class="inline">
                        @csrf
                        <button class="text-slate-500 hover:text-slate-900">{{ $s->is_active ? 'Disable' : 'Enable' }}</button>
                    </form>
                    <form action="{{ route('admin.staff.destroy', $s) }}" method="POST" class="inline"
                          onsubmit="return confirm('Remove this staff member?')">
                        @csrf @method('DELETE')
                        <button class="text-red-500 hover:text-red-700">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="px-5 py-6 text-center text-slate-400">No staff yet.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $staff->links() }}</div>
@endsection
