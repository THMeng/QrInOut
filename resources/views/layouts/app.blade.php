<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Check-In System')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 min-h-screen">
@auth
    <nav class="bg-slate-900 text-white">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-14">
            <span class="font-semibold truncate">{{ auth()->user()->company->name ?? 'Check-In System' }}</span>

            <!-- Desktop links -->
            <div class="hidden md:flex items-center gap-6">
                @if(auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-300 hover:text-white">Dashboard</a>
                    <a href="{{ route('admin.staff.index') }}" class="text-sm text-slate-300 hover:text-white">Staff</a>
                    <a href="{{ route('admin.attendance.index') }}" class="text-sm text-slate-300 hover:text-white">Attendance</a>
                    <a href="{{ route('admin.org-qr') }}" class="text-sm text-slate-300 hover:text-white">Org QR</a>
                    <a href="{{ route('admin.settings.edit') }}" class="text-sm text-slate-300 hover:text-white">Settings</a>
                @endif
                <a href="{{ route('scan.kiosk') }}" class="text-sm text-slate-300 hover:text-white">Scan Kiosk</a>
                <span class="text-sm text-slate-400">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-slate-300 hover:text-white">Logout</button>
                </form>
            </div>

            <!-- Mobile hamburger -->
            <button id="nav-toggle" class="md:hidden p-2 -mr-2" aria-label="Menu">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile menu -->
        <div id="nav-menu" class="hidden md:hidden border-t border-slate-800 px-4 py-3 space-y-3">
            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block text-sm text-slate-300 hover:text-white">Dashboard</a>
                <a href="{{ route('admin.staff.index') }}" class="block text-sm text-slate-300 hover:text-white">Staff</a>
                <a href="{{ route('admin.attendance.index') }}" class="block text-sm text-slate-300 hover:text-white">Attendance</a>
                <a href="{{ route('admin.org-qr') }}" class="block text-sm text-slate-300 hover:text-white">Org QR</a>
                <a href="{{ route('admin.settings.edit') }}" class="block text-sm text-slate-300 hover:text-white">Settings</a>
            @endif
            <a href="{{ route('scan.kiosk') }}" class="block text-sm text-slate-300 hover:text-white">Scan Kiosk</a>
            <div class="flex items-center justify-between pt-2 border-t border-slate-800">
                <span class="text-sm text-slate-400">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-sm text-slate-300 hover:text-white">Logout</button>
                </form>
            </div>
        </div>
    </nav>
    <script>
        document.getElementById('nav-toggle')?.addEventListener('click', function () {
            document.getElementById('nav-menu').classList.toggle('hidden');
        });
    </script>
@endauth

<main class="max-w-6xl mx-auto px-4 py-6 md:py-8">
    @if(session('status'))
        <div class="mb-4 rounded-lg bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('status') }}</div>
    @endif
    @yield('content')
</main>
</body>
</html>
