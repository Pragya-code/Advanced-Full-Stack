
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Page heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Courses
            </h1>

            <p class="text-slate-500 mt-2">
                Manage all training courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-3 rounded-lg shadow transition">
            + Create Course
        </a>

    </div>

    <!-- Search -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">

        <label for="course-search"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search courses..."
            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >

    </div>

    <!-- Course table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-100 text-slate-700 uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-5 py-4">Duration</th>
                        <th class="px-5 py-4">Fee</th>
                        <th class="px-5 py-4">Difficulty</th>
                        <th class="px-5 py-4">Status</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>

                </thead>

                <tbody id="course-results" class="divide-y divide-slate-200">

                    @forelse($courses as $course)

                        <tr class="hover:bg-slate-50 transition">

                            <td class="px-5 py-4 text-slate-600">
                                {{ $course->id }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-800">
                                {{ $course->name }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $course->fee }}
                            </td>

                            <td class="px-5 py-4 text-slate-600">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-5 py-4">

                                @if($course->is_active)
                                    <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Active
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-xs font-semibold">
                                        Inactive
                                    </span>
                                @endif

                            </td>

                            <td class="px-5 py-4">

                                <div class="flex items-center gap-3">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="text-amber-600 hover:text-amber-800 font-medium">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('courses.destroy', $course) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this course?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="text-red-600 hover:text-red-800 font-medium">
                                            Delete
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<script>
    const searchInput = document.querySelector('#course-search');

    const courseResults = document.querySelector('#course-results');

    let searchTimeout;

    let courseController = null;

    // Escape HTML to safely display course values
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    // Search courses using Fetch API
    async function searchCourses(search) {

        // Cancel previous request
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        const params = new URLSearchParams({
            search: search
        });

        try {

            const response = await fetch(
                `{{ route('courses.search') }}?${params}`,
                {
                    signal: courseController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Server error while searching courses.');
            }

            const courses = await response.json();

            if (courses.length === 0) {

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-slate-500">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML = courses.map(course => `
                <tr class="hover:bg-slate-50 transition">

                    <td class="px-5 py-4 text-slate-600">
                        ${course.id}
                    </td>

                    <td class="px-5 py-4 font-semibold text-slate-800">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-5 py-4 text-slate-600">
                        ${escapeHtml(course.duration)} weeks
                    </td>

                    <td class="px-5 py-4 text-slate-600">
                        ${escapeHtml(course.fee)}
                    </td>

                    <td class="px-5 py-4 text-slate-600">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-5 py-4">
                        <span class="${course.is_active
                            ? 'bg-green-100 text-green-700'
                            : 'bg-red-100 text-red-700'
                        } px-3 py-1 rounded-full text-xs font-semibold">
                            ${course.is_active ? 'Active' : 'Inactive'}
                        </span>
                    </td>

                    <td class="px-5 py-4">
                        <div class="flex items-center gap-3">

                            <a href="/courses/${course.id}"
                               class="text-blue-600 hover:text-blue-800 font-medium">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="text-amber-600 hover:text-amber-800 font-medium">
                                Edit
                            </a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this course?')"
                            >
                                <input
                                    type="hidden"
                                    name="_token"
                                    value="${document.querySelector('meta[name=csrf-token]').content}"
                                >

                                <input
                                    type="hidden"
                                    name="_method"
                                    value="DELETE"
                                >

                                <button type="submit"
                                        class="text-red-600 hover:text-red-800 font-medium">
                                    Delete
                                </button>
                            </form>

                        </div>
                    </td>

                </tr>
            `).join('');

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-5 py-10 text-center text-red-600">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;

            console.error(error);
        }
    }

    // Debounced search
    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);

    });
</script>

@endsection
