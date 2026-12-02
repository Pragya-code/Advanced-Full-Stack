
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
    <h1>Create Student</h1>

    @include('partials.errors')

    <form action="{{ route('students.store') }}" method="POST">
        @csrf

        <div>
            <label>Name:</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label>Phone:</label>
            <input type="text" name="phone" value="{{ old('phone') }}">
        </div>

        <div>
            <label>Address:</label>
            <textarea name="address">{{ old('address') }}</textarea>
        </div>

        <div>
            <label>Date of Birth:</label>
            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}">
        </div>

        <button type="submit">Save Student</button>
    </form>

    <a href="{{ route('students.index') }}">Back to Students</a>
@endsection
