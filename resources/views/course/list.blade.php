
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <h1>Courses</h1>

    <!-- Create Course Button -->
    <div class="course-actions">
        <a href="{{ route('courses.create') }}" class="btn">
            + Create New Course
        </a>
    </div>

    <!-- Course Search -->
    <div class="form-group course-search">
        <label for="course-search">Search Courses</label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <!-- Course Table -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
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
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a> |
                        <a href="{{ route('courses.edit', $course) }}">Edit</a> |

                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- JavaScript -->
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;

        // Search courses using Fetch API
        async function searchCourses(search) {

            // Abort previous request
            if (courseController) {
                courseController.abort();
            }

            // Create new AbortController
            courseController = new AbortController();

            // Build URL with search parameter
            const params = new URLSearchParams({
                search: search
            });

            try {
                // Send Fetch request
                const response = await fetch(
                    `{{ route('courses.search') }}?${params}`,
                    {
                        signal: courseController.signal
                    }
                );

                // Check response
                if (!response.ok) {
                    throw new Error('Failed to search courses');
                }

                // Convert response to JSON
                const courses = await response.json();

                // Display matching courses
                courseResults.innerHTML = courses.length
                    ? courses.map(course => buildTableRow(course)).join('')
                    : '<tr><td colspan="7">No courses found.</td></tr>';

            } catch (error) {

                // Ignore cancelled requests
                if (error.name === 'AbortError') {
                    return;
                }

                // Handle other errors
                console.error('Search error:', error);

                courseResults.innerHTML =
                    '<tr><td colspan="7">Something went wrong. Please try again.</td></tr>';
            }
        }

        // Build course table row
        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr>
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration} weeks</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Yes' : 'No'}</td>

                    <td>
                        <a href="/courses/${course.id}">View</a> |
                        <a href="/courses/${course.id}/edit">Edit</a> |

                        <form action="/courses/${course.id}" method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this record?')">

                            <input type="hidden" name="_token"
                                value="${csrfToken}" autocomplete="off">

                            <input type="hidden" name="_method" value="DELETE">

                            <button type="submit" class="btn">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        }

        // Escape HTML characters
        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        // Debouncing
        searchInput.addEventListener('input', function() {

            // Clear previous timeout
            clearTimeout(searchTimeout);

            // Wait 500 milliseconds before searching
            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);

        });

    </script>

@endsection
