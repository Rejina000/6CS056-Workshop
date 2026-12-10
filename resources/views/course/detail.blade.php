
@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

    <h2>Course Details</h2>

    <p><strong>ID:</strong> {{ $course->id }}</p>
    <p><strong>Name:</strong> {{ $course->name }}</p>
    <p><strong>Description:</strong> {{ $course->description }}</p>
    <p><strong>Duration:</strong> {{ $course->duration }} weeks</p>
    <p><strong>Fee:</strong> {{ $course->fee }}</p>
    <p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
    <p><strong>Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

    <br>

    <div class="flex flex-wrap gap-3">

    <a href="{{ route('courses.edit', $course) }}"
       class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
        Edit Course
    </a>

    <a href="{{ route('courses.index') }}"
       class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
        Back to Courses
    </a>

</div>

@endsection
