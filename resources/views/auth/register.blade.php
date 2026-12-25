
@extends('layouts.app')

@section('title', 'Register')

@section('content')

<div class="max-w-md mx-auto px-6 py-12">

    <div class="text-center mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Create Account</h1>
        <p class="text-slate-500 mt-2">Register for the Training Institute.</p>
    </div>

    <div class="bg-white border border-slate-200 shadow-sm rounded-xl p-6">

        <form method="POST" action="{{ url('/register') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Name</label>
                <input type="text" name="name" value="{{ old('name') }}" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                <input type="password" name="password" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">Confirm Password</label>
                <input type="password" name="password_confirmation" required
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            @if($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                Register
            </button>

        </form>

        <p class="text-sm text-center text-slate-600 mt-6">
            Already registered?
            <a href="{{ route('login') }}" class="text-blue-600 hover:underline font-semibold">Login</a>
        </p>

    </div>

</div>

@endsection
