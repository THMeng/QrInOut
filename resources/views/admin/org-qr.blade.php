@extends('layouts.app')
@section('title', 'Organization QR')
@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-xl shadow-sm text-center">
    <h1 class="text-xl font-semibold text-slate-800 mb-1">{{ $company->name }}</h1>
    <p class="text-sm text-slate-500 mb-6">
        One QR code for everyone. Staff scan this with their own phone, log in if needed,
        then tap Check In / Check Out.
    </p>

    <div id="qrcode" class="flex justify-center mb-6"></div>

    <p class="text-xs text-slate-400 break-all mb-6">{{ $checkinUrl }}</p>

    <button onclick="window.print()" class="bg-slate-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-slate-800">
        Print / Save poster
    </button>

    <p class="text-xs text-slate-400 mt-6">
        Print this and stick it at the entrance, break room, or anywhere staff pass by.
    </p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qrcode'), {
        text: @json($checkinUrl),
        width: 260,
        height: 260,
    });
</script>
@endsection
