@extends('layouts.app')

@section('content')
    <div class="card p-4 mx-auto" style="max-width:420px">
        <h1 class="h3">Login</h1>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control mb-3" required>
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control mb-3" required>
            <button class="btn btn-primary w-100">Login</button>
        </form>
        <a class="mt-3" href="{{ route('register') }}">Create an account</a>
    </div>
@endsection
