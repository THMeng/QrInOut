@extends('layouts.app')
@section('title', 'Scan Kiosk')
@section('content')
<div class="max-w-md mx-auto text-center">
    <h1 class="text-xl font-semibold text-slate-800 mb-1">Scan your QR code</h1>
    <p class="text-sm text-slate-500 mb-6">Point your QR code at the camera to check in or out.</p>

    <div id="reader" class="bg-white rounded-xl shadow-sm overflow-hidden"></div>

    <div id="result" class="mt-6 hidden rounded-xl p-5 shadow-sm">
        <p id="result-icon" class="text-4xl mb-2"></p>
        <p id="result-message" class="font-medium"></p>
    </div>

    <p id="status" class="text-xs text-slate-400 mt-4">Starting camera...</p>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html5-qrcode/2.3.8/html5-qrcode.min.js"></script>
<script>
const resultBox = document.getElementById('result');
const resultIcon = document.getElementById('result-icon');
const resultMessage = document.getElementById('result-message');
const statusEl = document.getElementById('status');

let isProcessing = false;
let lastToken = null;
let lastTime = 0;

const scanner = new Html5Qrcode('reader');

function onScanSuccess(decodedText) {
    const now = Date.now();
    // Debounce: ignore identical scans within 5 seconds so it doesn't double-fire
    if (isProcessing || (decodedText === lastToken && now - lastTime < 5000)) {
        return;
    }
    lastToken = decodedText;
    lastTime = now;
    isProcessing = true;
    statusEl.textContent = 'Processing...';

    fetch(@json(route('api.scan')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json',
        },
        body: JSON.stringify({ token: decodedText }),
    })
    .then(r => r.json())
    .then(data => {
        resultBox.classList.remove('hidden');
        if (data.ok) {
            const isIn = data.action === 'check_in';
            resultBox.className = 'mt-6 rounded-xl p-5 shadow-sm ' + (isIn ? 'bg-green-50' : 'bg-slate-100');
            resultIcon.textContent = isIn ? '✅' : '👋';
            resultMessage.textContent = data.message;
            resultMessage.className = 'font-medium ' + (isIn ? 'text-green-700' : 'text-slate-700');
        } else {
            resultBox.className = 'mt-6 rounded-xl p-5 shadow-sm bg-red-50';
            resultIcon.textContent = '⚠️';
            resultMessage.textContent = data.message || 'Something went wrong.';
            resultMessage.className = 'font-medium text-red-700';
        }
        statusEl.textContent = 'Ready for next scan...';
    })
    .catch(() => {
        statusEl.textContent = 'Network error, try again.';
    })
    .finally(() => {
        isProcessing = false;
    });
}

Html5Qrcode.getCameras().then(cameras => {
    if (!cameras || !cameras.length) {
        statusEl.textContent = 'No camera found on this device.';
        return;
    }
    const cameraId = cameras[cameras.length - 1].id; // prefer back camera on mobile
    scanner.start(
        cameraId,
        { fps: 10, qrbox: { width: 240, height: 240 } },
        onScanSuccess
    ).then(() => {
        statusEl.textContent = 'Camera ready — show a QR code.';
    }).catch(err => {
        statusEl.textContent = 'Could not start camera: ' + err;
    });
}).catch(err => {
    statusEl.textContent = 'Camera permission denied or unavailable.';
});
</script>
@endsection
