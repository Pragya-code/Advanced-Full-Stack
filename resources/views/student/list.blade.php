
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

<div class="max-w-7xl mx-auto px-6 py-10">

    <!-- Page heading -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

        <div>
            <h1 class="text-3xl font-bold text-slate-800">
                Students
            </h1>

            <p class="text-slate-500 mt-2">
                Manage registered students.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-3 rounded-lg shadow transition">
            + Add New Student
        </a>

    </div>

    <!-- Search -->
    <div class="bg-white p-5 rounded-xl shadow-sm border border-slate-200 mb-6">

        <label for="student-search"
               class="block text-sm font-semibold text-slate-700 mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by name, email or phone..."
            class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >

    </div>

    <!-- Student table -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-slate-100 text-slate-700 uppercase text-xs">

                    <tr>
                        <th class="px-5 py-4">ID</th>
                        <th class="px-5 py-4">Name</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">Phone</th>
                        <th class="px-5 py-4">Actions</th>
                    </tr>

                </thead>

                <tbody id="student-table-body"
                       class="divide-y divide-slate-200">

                    <tr>
                        <td colspan="5"
                            class="px-5 py-10 text-center text-slate-500">
                            Loading students...
                        </td>
                    </tr>

                </tbody>

            </table>

        </div>

    </div>

    <!-- Pagination -->
    <div id="student-pagination"
         class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-6">

        <span id="student-page"
              class="text-sm text-slate-600">
            Page 1
        </span>

        <div class="flex gap-3">

            <button
                type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 hover:bg-slate-100 disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Previous
            </button>

            <button
                type="button"
                id="student-next"
                disabled
                class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-40 disabled:cursor-not-allowed"
            >
                Next
            </button>

        </div>

    </div>

</div>

<script>

    // Student pagination state
    let currentStudentPage = 1;

    let lastStudentPage = 1;

    let studentController = null;

    let studentSearchTimeout;

    // Escape HTML before displaying student values
    function escapeStudentHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    // Render student records inside the table
    function renderStudents(data) {

        let rows = '';

        if (data.students.length === 0) {

            rows = `
                <tr>
                    <td colspan="5"
                        class="px-5 py-10 text-center text-slate-500">
                        No students found.
                    </td>
                </tr>
            `;

        } else {

            data.students.forEach(student => {

                rows += `
                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-5 py-4 text-slate-600">
                            ${student.id}
                        </td>

                        <td class="px-5 py-4 font-semibold text-slate-800">
                            ${escapeStudentHtml(student.name)}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            ${escapeStudentHtml(student.email)}
                        </td>

                        <td class="px-5 py-4 text-slate-600">
                            ${escapeStudentHtml(student.phone)}
                        </td>

                        <td class="px-5 py-4">
                            <div class="flex items-center gap-3">

                                <a href="/students/${student.id}"
                                   class="text-blue-600 hover:text-blue-800 font-medium">
                                    View
                                </a>

                                <a href="/students/${student.id}/edit"
                                   class="text-amber-600 hover:text-amber-800 font-medium">
                                    Edit
                                </a>

                                <form
                                    action="/students/${student.id}"
                                    method="POST"
                                    onsubmit="return confirm('Are you sure you want to delete this student?')"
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
                `;

            });

        }

        document.querySelector('#student-table-body').innerHTML = rows;
    }

    // Update pagination buttons and page number
    function updateStudentPagination(currentPage, lastPage) {

        const previousButton =
            document.querySelector('#student-previous');

        const nextButton =
            document.querySelector('#student-next');

        const pageLabel =
            document.querySelector('#student-page');

        previousButton.disabled = currentPage === 1;

        nextButton.disabled = currentPage === lastPage;

        pageLabel.textContent =
            `Page ${currentPage} of ${lastPage}`;
    }

    // Load student data using Fetch API
    async function loadStudents(page = 1) {

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const search =
            document.querySelector('#student-search').value;

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        try {

            const response = await fetch(
                `{{ route('students.data') }}?${params}`,
                {
                    signal: studentController.signal
                }
            );

            if (!response.ok) {
                throw new Error('Server error while loading students.');
            }

            const data = await response.json();

            renderStudents(data);

            currentStudentPage = data.current_page;

            lastStudentPage = data.last_page;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            document.querySelector('#student-table-body').innerHTML = `
                <tr>
                    <td colspan="5"
                        class="px-5 py-10 text-center text-red-600">
                        Unable to load students. Please try again.
                    </td>
                </tr>
            `;

            console.error(error);
        }
    }

    // Debounced student search
    document.querySelector('#student-search')
        .addEventListener('input', function () {

            clearTimeout(studentSearchTimeout);

            studentSearchTimeout = setTimeout(() => {
                loadStudents(1);
            }, 300);

        });

    // Previous page button
    document.querySelector('#student-previous')
        .addEventListener('click', function () {

            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }

        });

    // Next page button
    document.querySelector('#student-next')
        .addEventListener('click', function () {

            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }

        });

    // Load the first page
    loadStudents(1);

</script>

@endsection
