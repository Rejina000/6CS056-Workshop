
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

    <div class="mb-6">
        <h2 class="text-3xl font-bold text-gray-900">Student Details</h2>
        <p class="text-gray-500 mt-1">View the student's personal information.</p>
    </div>

    <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <p class="text-sm text-gray-500 mb-1">Student ID</p>
                <p class="font-semibold text-gray-900">{{ $student->id }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                <p class="font-semibold text-gray-900">{{ $student->name }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Email Address</p>
                <p class="font-semibold text-gray-900">{{ $student->email }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                <p class="font-semibold text-gray-900">{{ $student->phone }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Address</p>
                <p class="font-semibold text-gray-900">{{ $student->address ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Date of Birth</p>
                <p class="font-semibold text-gray-900">{{ $student->date_of_birth ?: 'Not provided' }}</p>
            </div>

            <div>
                <p class="text-sm text-gray-500 mb-1">Age</p>
                <p class="font-semibold text-gray-900">{{ $student->age ?? 'Not provided' }}</p>
            </div>

        </div>

        <div class="border-t border-gray-200 mt-6 pt-6 flex flex-wrap gap-3">

            <a href="{{ route('students.edit', $student) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 transition">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-block bg-gray-200 text-gray-800 px-4 py-2 rounded-md hover:bg-gray-300 transition">
                Back to Students
            </a>

        </div>

    </div>

@endsection
