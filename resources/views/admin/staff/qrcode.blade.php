@extends('layouts.app')
@section('title', 'Staff QR Code')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm text-center">
    <h1 class="text-xl font-semibold text-slate-800 mb-1">{{ $staff->name }}</h1>
    <p class="text-sm text-slate-500 mb-6">{{ $staff->email }}</p>

    <div id="qrcode" class="flex justify-center mb-6"></div>

    <p class="text-xs text-slate-400 mb-6 break-all">Token: {{ $staff->qr_token }}</p>

    <div class="flex gap-3 justify-center">
        <button onclick="window.print()" class="bg-slate-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-slate-800">
            Print / Save
        </button>
        <form action="{{ route('admin.staff.regenerate-qr', $staff) }}" method="POST"
              onsubmit="return confirm('This invalidates the current QR code. Continue?')">
            @csrf
            <button class="border border-slate-300 text-sm px-4 py-2 rounded-lg hover:bg-slate-50">
                Regenerate QR
            </button>
        </form>
    </div>

    <a href="{{ route('admin.staff.index') }}" class="block mt-6 text-sm text-slate-500 underline">Back to staff list</a>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qrcode'), {
        text: @json($staff->qr_token),
        width: 220,
        height: 220,
    });
</script>
@endsection
