
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}">Create Course</a>

    <br><br>

    <input
        type="search"
        id="course-search"
        placeholder="Search courses..."
    >

    <br><br>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">

            @forelse($courses as $course)

                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <form
                            action="{{ route('courses.destroy', $course) }}"
                            method="POST"
                            style="display:inline"
                        >
                            @csrf
                            @method('DELETE')

                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>

            @endforelse

        </tbody>
    </table>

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
                            <td colspan="7">No courses found.</td>
                        </tr>
                    `;

                    return;
                }

                courseResults.innerHTML = courses.map(course => `
                    <tr>
                        <td>${course.id}</td>
                        <td>${escapeHtml(course.name)}</td>
                        <td>${escapeHtml(course.duration)} weeks</td>
                        <td>${escapeHtml(course.fee)}</td>
                        <td>${escapeHtml(course.difficulty)}</td>
                        <td>${course.is_active ? 'Active' : 'Inactive'}</td>

                        <td>
                            <a href="/courses/${course.id}">View</a>

                            <a href="/courses/${course.id}/edit">Edit</a>

                            <form
                                action="/courses/${course.id}"
                                method="POST"
                                style="display:inline"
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

                                <button type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                `).join('');

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7">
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
