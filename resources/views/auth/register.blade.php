@extends('layouts.app')

@section('title', 'Register')

@section('content')
    <h2>Register</h2>

    <form method="POST" action="{{ url('/register') }}">
        @csrf

        <div>
            <label>Name</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        @if($errors->any())
            <div>
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit">Register</button>
    </form>

    <p>Already registered? <a href="{{ route('login') }}">Login</a></p>
@endsection