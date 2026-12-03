
@extends('layouts.app')

@section('title', 'Student List')

@section('content')

    <h2>Student List</h2>

    <a href="{{ route('students.create') }}" class="btn">
        + Create New Student
    </a>

    <br><br>

    <!-- Student Search -->
    <div class="form-group student-search">
        <label for="student-search">Search Students</label>
        <input
            type="search"
            id="student-search"
            placeholder="Search by student name..."
        >
    </div>

    <br>

    <!-- Student Table -->
    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-results">
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <br>

    <!-- Pagination -->
    <div id="pagination"></div>

    <!-- JavaScript -->
    <script>
        const searchInput = document.querySelector('#student-search');
        const studentResults = document.querySelector('#student-results');
        const pagination = document.querySelector('#pagination');

        let searchTimeout;
        let studentController = null;

        // Load student data from the server
        async function loadStudents(search = '', page = 1) {

            // Abort previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            // Build URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            try {
                // Send Fetch request
                const response = await fetch(
                    `{{ route('students.data') }}?${params}`,
                    {
                        signal: studentController.signal
                    }
                );

                // Check response status
                if (!response.ok) {
                    throw new Error('Failed to load students');
                }

                // Convert response into JSON
                const data = await response.json();

                // Display students
                studentResults.innerHTML = data.students.length
                    ? data.students.map(student => buildStudentRow(student)).join('')
                    : '<tr><td colspan="5">No students found.</td></tr>';

                // Display pagination buttons
                buildPagination(data, search);

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Student loading error:', error);

                studentResults.innerHTML =
                    '<tr><td colspan="5">Something went wrong. Please try again.</td></tr>';

                pagination.innerHTML = '';
            }
        }

        // Build a student table row
        function buildStudentRow(student) {

            return `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a> |
                        <a href="/students/${student.id}/edit">Edit</a> |
                        <form action="/students/${student.id}" method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input type="hidden" name="_token"
                                value="{{ csrf_token() }}">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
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
                previousButton.className = 'btn';

                previousButton.addEventListener('click', () => {
                    loadStudents(search, data.current_page - 1);
                });

                pagination.appendChild(previousButton);
            }

            // Show current page
            const pageInfo = document.createElement('span');
            pageInfo.textContent =
                ` Page ${data.current_page} of ${data.last_page} `;

            pagination.appendChild(pageInfo);

            // Next button
            if (data.current_page < data.last_page) {
                const nextButton = document.createElement('button');

                nextButton.textContent = 'Next';
                nextButton.className = 'btn';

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
