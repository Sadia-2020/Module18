@extends('layouts.app')

@section('content')
<div class="card" style="max-width: 500px; margin: 0 auto;">
    <h2>Login</h2>

    <form action="{{ route('login.submit') }}" method="POST">
        @csrf
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required>

        <label>Password</label>
        <input type="password" name="password" required>

        <div class="mt">
            <input type="checkbox" name="remember" id="remember" value="1" style="width:auto;">
            <label for="remember" style="display:inline; font-weight:400;">Remember me</label>
        </div>

        <button type="submit" class="mt">Login</button>
    </form>
</div>
@endsection
