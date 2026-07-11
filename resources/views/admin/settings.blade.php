@extends('layouts.app')
@section('title', 'Settings')
@section('content')
<h1 class="text-2xl font-semibold text-slate-800 mb-6">Settings</h1>

<div class="max-w-xl bg-white p-8 rounded-xl shadow-sm">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-5" id="settings-form">
        @csrf
        <div>
            <label class="block text-sm text-slate-600 mb-1">Organization name</label>
            <input type="text" name="name" value="{{ $company->name }}" required
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>

        <hr class="border-slate-100">

        <div>
            <h2 class="font-medium text-slate-800 mb-1">Telegram notifications</h2>
            <p class="text-xs text-slate-500 mb-4">
                Create a bot with <a href="https://t.me/BotFather" target="_blank" class="underline">@BotFather</a>,
                paste the token below, and add your chat/group id. Every check-in/check-out will be sent there.
            </p>
        </div>

        <div>
            <label class="block text-sm text-slate-600 mb-1">Bot token</label>
            <input type="text" name="telegram_bot_token" id="telegram_bot_token"
                   value="{{ $company->telegram_bot_token }}" placeholder="123456789:AAExampleTokenHere"
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
        </div>
        <div>
            <label class="block text-sm text-slate-600 mb-1">Chat ID</label>
            <input type="text" name="telegram_chat_id" id="telegram_chat_id"
                   value="{{ $company->telegram_chat_id }}" placeholder="-1001234567890"
                   class="w-full rounded-lg border-slate-300 focus:ring-slate-800 focus:border-slate-800">
            <p class="text-xs text-slate-400 mt-1">
                Tip: message your bot, then open
                <code>https://api.telegram.org/bot&lt;TOKEN&gt;/getUpdates</code> to find the chat id.
            </p>
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="telegram_enabled" value="1" @checked($company->telegram_enabled)>
            Enable Telegram notifications
        </label>

        <div class="flex gap-3">
            <button type="button" id="test-btn" class="border border-slate-300 text-sm px-4 py-2 rounded-lg hover:bg-slate-50">
                Test connection
            </button>
            <button class="bg-slate-900 text-white text-sm px-4 py-2 rounded-lg hover:bg-slate-800">
                Save settings
            </button>
        </div>
        <p id="test-result" class="text-sm"></p>
    </form>
</div>

<script>
document.getElementById('test-btn').addEventListener('click', async function () {
    const resultEl = document.getElementById('test-result');
    resultEl.textContent = 'Testing...';
    resultEl.className = 'text-sm text-slate-500';

    const res = await fetch(@json(route('admin.settings.test-telegram')), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': @json(csrf_token()),
            'Accept': 'application/json',
        },
        body: JSON.stringify({
            telegram_bot_token: document.getElementById('telegram_bot_token').value,
            telegram_chat_id: document.getElementById('telegram_chat_id').value,
        }),
    });
    const data = await res.json();

    if (data.ok) {
        resultEl.textContent = `Connected to @${data.bot_username}` + (data.message_sent ? ' — test message sent!' : ' (add a Chat ID to send a test message)');
        resultEl.className = 'text-sm text-green-600';
    } else {
        resultEl.textContent = 'Failed: ' + (data.error || 'invalid token');
        resultEl.className = 'text-sm text-red-600';
    }
});
</script>
@endsection
