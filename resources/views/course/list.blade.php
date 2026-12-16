
@extends('layouts.app')

@section('title', 'Courses')

@section('content')

    <!-- Page Heading -->
    <div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <h2 class="text-3xl font-bold text-gray-900">
            Courses
        </h2>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center bg-blue-600 text-white font-semibold px-5 py-3 rounded-lg shadow-md border border-blue-700 hover:bg-blue-800 hover:shadow-lg transition duration-200">
            + Create New Course
        </a>
    </div>

    <!-- Course Search -->
    <div class="mb-6">
        <label for="course-search"
               class="block text-sm font-medium text-gray-700 mb-2">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full sm:max-w-md border border-gray-300 rounded-md px-4 py-3 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
        >
    </div>

    <!-- Course Table -->
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">

        <!-- Horizontal scrolling for mobile -->
        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-sm text-left text-gray-700">

                <thead class="bg-gray-100 text-gray-700 uppercase text-xs">
                    <tr>
                        <th class="px-6 py-4">ID</th>
                        <th class="px-6 py-4">Name</th>
                        <th class="px-6 py-4">Duration</th>
                        <th class="px-6 py-4">Fee</th>
                        <th class="px-6 py-4">Difficulty</th>
                        <th class="px-6 py-4">Active</th>
                        <th class="px-6 py-4">Actions</th>
                    </tr>
                </thead>

                <tbody id="course-results" class="divide-y divide-gray-200">

                    @forelse($courses as $course)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4">
                                {{ $course->id }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $course->name }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->duration }} weeks
                            </td>

                            <td class="px-6 py-4">
                                Rs. {{ $course->fee }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->difficulty }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $course->is_active ? 'Yes' : 'No' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">

                                    <a href="{{ route('courses.show', $course) }}"
                                       class="inline-flex items-center bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition font-medium">
                                        View
                                    </a>

                                    <a href="{{ route('courses.edit', $course) }}"
                                       class="inline-flex items-center bg-amber-500 text-white px-3 py-2 rounded-md hover:bg-amber-600 transition font-medium">
                                        Edit
                                    </a>

                                    <x-delete-form :action="route('courses.destroy', $course)" />

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="px-6 py-6 text-center text-gray-500">
                                No courses found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>
        </div>
    </div>


    <!-- JavaScript -->
    <script>

        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');

        let searchTimeout;
        let courseController = null;


        // Search courses using Fetch API
        async function searchCourses(search) {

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
                    throw new Error('Failed to search courses');
                }

                const courses = await response.json();

                courseResults.innerHTML = courses.length
                    ? courses.map(course => buildTableRow(course)).join('')
                    : '<tr><td colspan="7" class="px-6 py-6 text-center text-gray-500">No courses found.</td></tr>';

            } catch (error) {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error('Search error:', error);

                courseResults.innerHTML =
                    '<tr><td colspan="7" class="px-6 py-6 text-center text-red-600">Something went wrong. Please try again.</td></tr>';

            }
        }


        // Build course table row
        function buildTableRow(course) {

            const csrfToken = document.querySelector('meta[name="csrf-token"]')
                ?.getAttribute('content');

            return `
                <tr class="hover:bg-gray-50">

                    <td class="px-6 py-4">
                        ${course.id}
                    </td>

                    <td class="px-6 py-4 font-medium text-gray-900">
                        ${escapeHtml(course.name)}
                    </td>

                    <td class="px-6 py-4">
                        ${course.duration} weeks
                    </td>

                    <td class="px-6 py-4">
                        Rs. ${Number(course.fee).toFixed(2)}
                    </td>

                    <td class="px-6 py-4">
                        ${escapeHtml(course.difficulty)}
                    </td>

                    <td class="px-6 py-4">
                        ${course.is_active ? 'Yes' : 'No'}
                    </td>

                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">

                            <a href="/courses/${course.id}"
                               class="inline-flex items-center bg-blue-600 text-white px-3 py-2 rounded-md hover:bg-blue-700 transition font-medium">
                                View
                            </a>

                            <a href="/courses/${course.id}/edit"
                               class="inline-flex items-center bg-amber-500 text-white px-3 py-2 rounded-md hover:bg-amber-600 transition font-medium">
                                Edit
                            </a>

                            <form action="/courses/${course.id}" method="POST"
                                  class="inline"
                                  onsubmit="return confirm('Are you sure you want to delete this record?')">

                                <input type="hidden" name="_token"
                                       value="${csrfToken}" autocomplete="off">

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

            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                searchCourses(this.value);
            }, 500);

        });

    </script>

@endsection
