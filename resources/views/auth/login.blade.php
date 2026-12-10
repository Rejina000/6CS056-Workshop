
@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <div class="max-w-md mx-auto mt-10">

        <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-8">

            <h2 class="text-3xl font-bold text-gray-900 text-center mb-2">
                Welcome Back
            </h2>

            <p class="text-gray-500 text-center mb-8">
                Login to your account
            </p>

            <form action="{{ url('/login') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Email Address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                    @error('email')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
                    >

                    @error('password')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white py-2.5 rounded-md hover:bg-blue-700 transition cursor-pointer font-medium">
                    Login
                </button>

                <p class="text-center text-sm text-gray-600 mt-6">
                    Don't have an account?
                    <a href="{{ url('/register') }}"
                       class="text-blue-600 hover:text-blue-800 font-medium">
                        Register here
                    </a>
                </p>

            </form>

        </div>

    </div>

@endsection
