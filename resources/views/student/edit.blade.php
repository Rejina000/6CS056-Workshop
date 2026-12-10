
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Edit Student</h2>
        <p class="text-gray-500 mt-1">Update the student's information below.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

        <form method="POST" action="{{ route('students.update', $student) }}">
            @csrf
            @method('PUT')

            @include('student._form')

            <div class="mt-6 flex flex-wrap gap-3">

                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition cursor-pointer">
                    Update Student
                </button>

                <a href="{{ route('students.index') }}"
                   class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                    Back to Students
                </a>

            </div>
        </form>

    </div>

@endsection
