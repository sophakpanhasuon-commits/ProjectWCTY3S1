<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kottra')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
    </style>
</head>
<body class="bg-[#F3F1EC] text-[#141917] min-h-screen">
    <div class="min-h-screen flex flex-col md:flex-row">
        @auth
        {{-- Left Sidebar --}}
        <aside class="w-full md:w-60 bg-white border-b md:border-b-0 md:border-r border-[#E5E1D8] flex flex-col justify-between">
            <div class="p-5">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-2 mb-6">
                    <div class="w-8 h-8 rounded-lg bg-[#14453D] text-white flex items-center justify-center font-bold text-sm">K</div>
                    <div>
                        <div class="font-bold text-base tracking-tight leading-none">Kottra</div>
                        <div class="text-[11px] text-[#5C6460]">Debt &amp; តុងទីន Ledger</div>
                    </div>
                </a>

                <nav class="space-y-1 text-sm">
                    <a href="{{ route('dashboard') }}"
                       class="block px-3 py-2 rounded-lg {{ request()->routeIs('dashboard') ? 'bg-[#14453D] text-white font-medium' : 'text-[#5C6460] hover:bg-[#FAF9F6]' }}">
                        Overview
                    </a>
                    <a href="{{ route('debts.index') }}"
                       class="block px-3 py-2 rounded-lg {{ request()->routeIs('debts.*') ? 'bg-[#14453D] text-white font-medium' : 'text-[#5C6460] hover:bg-[#FAF9F6]' }}">
                        All Records
                    </a>
                    <a href="{{ route('people.index') }}"
                       class="block px-3 py-2 rounded-lg {{ request()->routeIs('people.*') ? 'bg-[#14453D] text-white font-medium' : 'text-[#5C6460] hover:bg-[#FAF9F6]' }}">
                        People Netting
                    </a>
                    <a href="{{ route('tontines.index') }}"
                       class="block px-3 py-2 rounded-lg {{ request()->routeIs('tontines.*') ? 'bg-[#14453D] text-white font-medium' : 'text-[#5C6460] hover:bg-[#FAF9F6]' }}">
                        Tontine Cycles (តុងទីន)
                    </a>
                </nav>
            </div>

            <div class="p-5 border-t border-[#E5E1D8] text-sm space-y-3">
                <div class="flex items-center justify-between text-xs text-[#5C6460]">
                    <span class="truncate font-medium text-[#141917]">{{ auth()->user()->name }}</span>
                    <span class="font-mono px-2 py-0.5 rounded bg-[#FAF9F6] border border-[#E5E1D8]">{{ auth()->user()->preferred_currency }}</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-1.5 rounded-lg border border-[#E5E1D8] text-[#5C6460] hover:bg-[#FAF9F6] text-xs font-medium">
                        Sign out
                    </button>
                </form>
            </div>
        </aside>
        @endauth

        {{-- Main Content --}}
        <main class="flex-1 p-5 md:p-8 max-w-6xl w-full mx-auto">
            @if (session('success'))
                <div class="mb-4 px-4 py-3 rounded-[10px] bg-[#CCFBF1] text-[#0F766E] text-sm font-medium border border-[#99F6E4]">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 px-4 py-3 rounded-[10px] bg-[#FEE2E2] text-[#B91C1C] text-sm border border-[#FECACA]">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>