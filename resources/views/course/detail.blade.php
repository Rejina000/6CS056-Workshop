@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Course Details</h2>
        <p class="text-gray-500 mt-1">View the course information and curriculum details.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 mb-1">Course ID</p>
                <p class="font-semibold text-gray-900">{{ $course->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Course Name</p>
                <p class="font-semibold text-gray-900">{{ $course->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Duration</p>
                <p class="font-semibold text-gray-900">{{ $course->duration }} weeks</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Fee</p>
                <p class="font-semibold text-gray-900">{{ $course->fee }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Difficulty</p>
                <p class="font-semibold text-gray-900">{{ $course->difficulty ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Status</p>
                <p class="font-semibold text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-1">Description</p>
                <p class="font-semibold text-gray-900">{{ $course->description ?: 'Not provided' }}</p>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-6 pt-6 flex flex-wrap gap-3">

            <a href="{{ route('courses.edit', $course) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                Back to Courses
            </a>

        </div>

    </div>

@endsection