
@extends('layouts.app')

@section('title', 'Create Student')

@section('content')

    <h2 class="text-2xl font-bold text-gray-900 mb-6">
        Create Student
    </h2>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        @include('student._form')

        <div class="flex flex-wrap items-center gap-4 mt-6">

            <button
                type="submit"
                class="inline-flex items-center justify-center bg-blue-600 text-white font-semibold px-6 py-3 rounded-lg shadow-md border border-blue-700 hover:bg-blue-800 hover:shadow-lg transition duration-200 cursor-pointer"
            >
                Create Student
            </button>

            <a
                href="{{ route('students.index') }}"
                class="inline-flex items-center justify-center bg-gray-200 text-gray-900 font-semibold px-6 py-3 rounded-lg shadow-md border border-gray-400 hover:bg-gray-300 hover:shadow-lg transition duration-200"
            >
                Back to Students
            </a>

        </div>
    </form>

@endsection
