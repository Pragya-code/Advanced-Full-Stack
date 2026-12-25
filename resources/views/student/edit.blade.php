
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Edit Student</h1>
        <p class="text-slate-500 mt-2">Update student information.</p>
    </div>

    @include('partials.errors')

    <form action="{{ route('students.update', $student->id) }}" method="POST"
          class="bg-white border border-slate-200 shadow-sm rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Name</label>
            <input type="text" name="name" value="{{ old('name', $student->name) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $student->email) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone</label>
            <input type="text" name="phone" value="{{ old('phone', $student->phone) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Address</label>
            <textarea name="address" rows="3"
                      class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('address', $student->address) }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-semibold text-slate-700 mb-2">Date of Birth</label>
            <input type="date" name="date_of_birth"
                   value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="flex flex-wrap gap-3 pt-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                Update Student
            </button>

            <a href="{{ route('students.index') }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-lg transition">
                Back to Students
            </a>
        </div>
    </form>

</div>

@endsection
