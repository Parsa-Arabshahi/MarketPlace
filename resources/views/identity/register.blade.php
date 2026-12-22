@extends('layouts.app')

@section('content')
    <div class="card p-4 mx-auto" style="max-width:480px">
        <h1 class="h3">Register</h1>
        <form method="POST" action="{{ route('register') }}">
            @csrf
            <label class="form-label" for="name">Name</label>
            <input id="name" name="name" value="{{ old('name') }}" class="form-control mb-3" required>
            <label class="form-label" for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" class="form-control mb-3" required>
            <label class="form-label" for="password">Password</label>
            <input id="password" name="password" type="password" class="form-control mb-3" required minlength="8">
            <label class="form-label" for="password_confirmation">Confirm password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" class="form-control mb-3" required>
            <label for="role">Account type</label>
            <select id="role" name="role" class="form-select mb-3">
                <option value="user" @selected(old('role')==='user')>User</option>
                <option value="seller" @selected(old('role')==='seller')>Seller</option>
            </select>
            <div id="seller-fields">
                <label for="shop_name">Shop name</label>
                <input id="shop_name" name="shop_name" value="{{ old('shop_name') }}" class="form-control mb-3">
                <label for="description">Shop description</label>
                <textarea id="description" name="description" class="form-control mb-3">{{ old('description') }}</textarea>
            </div>
            <button class="btn btn-primary w-100">Register</button>
        </form>
    </div>
    <script>
        const role=document.getElementById('role');
        const fields=document.getElementById('seller-fields');
        
        function toggle() {
            fields.hidden=role.value!=='seller';
            fields.querySelectorAll('input,textarea').forEach(el=>el.disabled=fields.hidden);
            document.getElementById('shop_name').required=!fields.hidden;
        }
        
        role.addEventListener('change',toggle);
        toggle();
    </script>
@endsection
