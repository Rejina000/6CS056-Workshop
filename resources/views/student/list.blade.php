
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

    <!-- Page Heading -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h2 class="text-3xl font-bold text-gray-900">
            Student List
        </h2>

        <a href="{{ route('students.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 text-white font-semibold px-5 py-3 rounded-lg shadow-md border border-blue-700 hover:bg-blue-800 hover:shadow-lg transition duration-200">
            + Create New Student
        </a>
    </div>

    <!-- Student Search -->
    <div class="mb-6">
        <label for="student-search"
               class="block text-sm font-medium text-gray-700 mb-2">
            Search Students
        </label>

        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
            class="w-full sm:max-w-md border border-gray-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >
    </div>

    <!-- Student Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <!-- Horizontal scrolling for mobile -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-sm text-left text-gray-700">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Phone</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-results" class="divide-y divide-gray-200">
                    <tr>
                        <td colspan="5" class="px-6 py-6 text-center text-gray-500">
                            Loading students...
                        </td>
                    </tr>
                </tbody>

            </table>
        </div>
    </div>

    <!-- Pagination -->
    <div id="pagination" class="mt-6 flex flex-wrap items-center gap-3"></div>


    <!-- JavaScript -->
    <script>

        const searchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const pagination = document.querySelector('#pagination');

        let searchTimeout;
        let studentController = null;

        // Load student data from the server
        async function loadStudents(search = '', page = 1) {

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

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
                    throw new Error('Failed to load students');
                }

                const data = await response.json();

                // Display students
                studentResults.innerHTML = data.students.length
                    ? data.students.map(student => buildStudentRow(student)).join('')
                    : '<tr><td colspan="5" class="px-6 py-6 text-center text-gray-500">No students found.</td></tr>';

                // Display pagination
                buildPagination(data, search);

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentResults.innerHTML =
                    '<tr><td colspan="5" class="px-6 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';

                pagination.innerHTML = '';
            }
        }


        // Build a student table row
        function buildStudentRow(student) {

            return `
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4">
                        ${student.id}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        ${escapeHtml(student.name)}
                    </td>

                    <td class="px-6 py-4">
                        ${escapeHtml(student.email)}
                    </td>

                    <td class="px-6 py-4">
                        ${escapeHtml(student.phone)}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">

                            <a href="/students/${student.id}"
                               class="inline-flex items-center bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition font-medium">
                                View
                            </a>

                            <a href="/students/${student.id}/edit"
                               class="inline-flex items-center bg-amber-500 text-white px-3 py-2 rounded-md hover:bg-amber-600 transition font-medium">
                                Edit
                            </a>

                            <form action="/students/${student.id}" method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this student?')">

                                <input type="hidden" name="_token"
                                       value="{{ csrf_token() }}">

                                <input type="hidden" name="_method"
                                       value="DELETE">

                                <button type="submit"
                                        class="bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 transition font-medium cursor-pointer">
                                    Delete
                                </button>

                            </form>

                        </div>
                    </td>

                </tr>
            `;
        }


        // Escape text before inserting it into HTML
        function escapeHtml(value) {

            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);

        }


        // Build pagination buttons
        function buildPagination(data, search) {

            pagination.innerHTML = '';

            // Previous button
            if (data.current_page > 1) {

                const previousButton = document.createElement('button');

                previousButton.textContent = 'Previous';

                previousButton.className =
                    'bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition cursor-pointer';

                previousButton.addEventListener('click', () => {
                    loadStudents(search, data.current_page - 1);
                });

                pagination.appendChild(previousButton);
            }


            // Current page information
            const pageInfo = document.createElement('span');

            pageInfo.textContent =
                `Page ${data.current_page} of ${data.last_page}`;

            pageInfo.className = 'text-sm text-gray-600';

            pagination.appendChild(pageInfo);


            // Next button
            if (data.current_page < data.last_page) {

                const nextButton = document.createElement('button');

                nextButton.textContent = 'Next';

                nextButton.className =
                    'bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition cursor-pointer';

                nextButton.addEventListener('click', () => {
                    loadStudents(search, data.current_page + 1);
                });

                pagination.appendChild(nextButton);
            }

        }


        // Search with debounce
        searchInput.addEventListener('input', function() {

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                loadStudents(this.value, 1);
            }, 500);

        });


        // Load students when the page opens
        loadStudents();

    </script>

@endsection
