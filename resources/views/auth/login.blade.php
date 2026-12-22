@extends('layouts.app')

@section('title', 'Login — Kottra')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border border-slate-200">
    <h1 class="text-xl font-semibold mb-4">Login</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember">
            Remember me
        </label>

        <button type="submit" class="w-full py-2 rounded bg-indigo-600 text-white font-medium hover:bg-indigo-700">
            Sign in
        </button>
    </form>

    <p class="mt-4 text-sm text-center text-slate-600">
        No account yet?
        <a href="{{ route('register') }}" class="text-indigo-600 hover:underline">Register</a>
    </p>
</div>
@endsection