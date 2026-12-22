@extends('layouts.app')

@section('title', 'Register — Kottra')

@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg shadow-sm border border-slate-200">
    <h1 class="text-xl font-semibold mb-4">Create Account</h1>

    @if ($errors->any())
        <div class="mb-4 p-3 rounded bg-red-50 text-red-700 text-sm">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Preferred Currency</label>
            <select name="preferred_currency" required
                    class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
                <option value="USD" @selected(old('preferred_currency') === 'USD')>USD ($)</option>
                <option value="KHR" @selected(old('preferred_currency') === 'KHR')>KHR (៛)</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Confirm Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded border border-slate-300 px-3 py-2 text-sm">
        </div>

        <button type="submit" class="w-full py-2 rounded bg-indigo-600 text-white font-medium hover:bg-indigo-700">
            Register
        </button>
    </form>

    <p class="mt-4 text-sm text-center text-slate-600">
        Already have an account?
        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a>
    </p>
</div>
@endsection