
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Course Details</h1>
        <p class="text-slate-500 mt-2">View course information.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 rounded-lg p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="bg-white border border-slate-200 shadow-sm rounded-xl p-6 space-y-5">

        <div>
            <p class="text-sm text-slate-500">Course ID</p>
            <p class="font-semibold text-slate-800">{{ $course->id }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Course Name</p>
            <p class="font-semibold text-slate-800">{{ $course->name }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Description</p>
            <p class="text-slate-700">{{ $course->description }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Duration</p>
            <p class="text-slate-800">{{ $course->duration }} weeks</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Fee</p>
            <p class="text-slate-800">{{ $course->fee }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500">Difficulty</p>
            <p class="text-slate-800">{{ $course->difficulty }}</p>
        </div>

        <div>
            <p class="text-sm text-slate-500 mb-1">Status</p>
            @if($course->is_active)
                <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">Active</span>
            @else
                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">Inactive</span>
            @endif
        </div>

        <div class="flex flex-wrap gap-3 pt-4">
            <a href="/courses/{{ $course->id }}/edit"
               class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                Edit Course
            </a>

            <a href="/courses"
               class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-lg transition">
                Back to Courses
            </a>
        </div>

    </div>

</div>

@endsection
