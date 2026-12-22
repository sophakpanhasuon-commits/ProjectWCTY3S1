<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Kottra')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg text-indigo-600">Kottra</a>

            <div class="flex items-center gap-4 text-sm">
                @auth
                    <span class="text-slate-600">
                        {{ auth()->user()->name }} ({{ auth()->user()->preferred_currency }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded bg-slate-100 hover:bg-slate-200 text-slate-800">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-700 hover:text-indigo-600">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1.5 rounded bg-indigo-600 text-white hover:bg-indigo-700">
                        Register
                    </a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        @yield('content')
    </main>
</body>
</html>