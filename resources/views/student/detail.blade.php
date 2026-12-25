
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Student Details</h1>
        <p class="text-slate-500 mt-2">View student information.</p>
    </div>

    <div class="bg-white border border-slate-200 shadow-sm rounded-xl p-6 space-y-5">

        <div>
            <p class="text-sm text-slate-500">Student ID</p>
            <p class="font-semibold text-slate-800">{{ $student->id }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Name</p>
            <p class="font-semibold text-slate-800">{{ $student->name }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Email</p>
            <p class="text-slate-800">{{ $student->email }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Phone</p>
            <p class="text-slate-800">{{ $student->phone }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Address</p>
            <p class="text-slate-800">{{ $student->address ?? 'Not available' }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Date of Birth</p>
            <p class="text-slate-800">{{ $student->date_of_birth?->format('Y-m-d') ?? 'Not available' }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Age</p>
            <p class="text-slate-800">{{ $student->age ?? 'Not available' }}</p>
        </div>

        <div class="flex flex-wrap gap-3 pt-4">
            <a href="{{ route('students.edit', $student->id) }}"
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-lg transition">
                Back to Students
            </a>
        </div>

    </div>

</div>

@endsection
