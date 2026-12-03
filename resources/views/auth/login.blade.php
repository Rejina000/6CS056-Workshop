
@extends('layouts.app')

@section('title', 'Login')

@section('content')

    <h2>Login</h2>

    <form action="{{ url('/login') }}" method="POST">
        @csrf

        <div class="form-group">
            <label>Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label>Password:</label>
            <input type="password" name="password" required>
            @error('email')
                <p>{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="btn">Login</button>
       

<p>
    Don't have an account?
    <a href="{{ url('/register') }}">Register here</a>
</p>

    </form>

@endsection
