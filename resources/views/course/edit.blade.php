
@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

    <h2>Edit Course</h2>

    <form method="POST" action="{{ route('courses.update', $course) }}">
        @csrf
        @method('PUT')

        @include('course._form')

        <br>

<button type="submit"
        class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition cursor-pointer">
    Update Course
</button>

</form>

<br>

<a href="{{ route('courses.index') }}"
   class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
    Back to Courses
</a>
@endsection