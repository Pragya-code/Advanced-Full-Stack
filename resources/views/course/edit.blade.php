
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="max-w-3xl mx-auto px-6 py-10">

    <div class="mb-8">
        <h1 class="text-3xl font-bold text-slate-800">Edit Course</h1>
        <p class="text-slate-500 mt-2">Update the course information.</p>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-4 mb-6">
            <h3 class="font-semibold mb-2">Please fix the following errors:</h3>
            <ul class="list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/courses/{{ $course->id }}" method="POST"
          class="bg-white border border-slate-200 shadow-sm rounded-xl p-6 space-y-5">
        @csrf
        @method('PUT')

        <div>
            <label for="name" class="block text-sm font-semibold text-slate-700 mb-2">Course Name</label>
            <input type="text" id="name" name="name"
                   value="{{ old('name', $course->name) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label for="description" class="block text-sm font-semibold text-slate-700 mb-2">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $course->description) }}</textarea>
        </div>

        <div>
            <label for="duration" class="block text-sm font-semibold text-slate-700 mb-2">Duration (Weeks)</label>
            <input type="number" id="duration" name="duration"
                   value="{{ old('duration', $course->duration) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label for="fee" class="block text-sm font-semibold text-slate-700 mb-2">Fee</label>
            <input type="number" step="0.01" id="fee" name="fee"
                   value="{{ old('fee', $course->fee) }}"
                   class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div>
            <label for="difficulty" class="block text-sm font-semibold text-slate-700 mb-2">Difficulty</label>
            <select id="difficulty" name="difficulty"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}"
                        {{ old('difficulty', $course->difficulty) == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="is_active" class="block text-sm font-semibold text-slate-700 mb-2">Course Status</label>
            <select id="is_active" name="is_active"
                    class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <option value="1" {{ old('is_active', $course->is_active) == '1' ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('is_active', $course->is_active) == '0' ? 'selected' : '' }}>Inactive</option>
            </select>
        </div>

        <div class="flex flex-wrap gap-3 pt-3">
            <button type="submit"
                    class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-5 py-3 rounded-lg transition">
                Update Course
            </button>

            <a href="/courses"
               class="bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold px-5 py-3 rounded-lg transition">
                Back to Courses
            </a>
        </div>
    </form>

</div>

@endsection
