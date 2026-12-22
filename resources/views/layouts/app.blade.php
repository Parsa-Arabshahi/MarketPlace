<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>
            @yield('title','Marketplace')
        </title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body class="bg-light">
        <nav class="navbar navbar-dark bg-dark">
            <div class="container gap-3">
                <a class="navbar-brand" href="{{ route('products.index') }}">Marketplace</a>
                <div class="d-flex flex-wrap gap-3 align-items-center">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a class="text-white" href="{{ route('admin.orders.index') }}">All orders</a>
                        @elseif(auth()->user()->isSeller())
                            <a class="text-white" href="{{ route('seller.products.index') }}">My products</a>
                            <a class="text-white" href="{{ route('seller.orders.index') }}">Received orders</a>
                        @else
                            <a class="text-white" href="{{ route('products.index') }}">Products</a>
                            <a class="text-white" href="{{ route('orders.index') }}">My orders</a>
                            <a class="text-white" href="{{ route('cart.index') }}">Cart</a>
                            <a class="text-white" href="{{ route('cart.history') }}">Purchase history</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    @else
                        <a class="text-white" href="{{ route('login') }}">Login</a>
                        <a class="text-white" href="{{ route('register') }}">Register</a>
                    @endauth
                </div>
            </div>
        </nav>
        <main class="container py-4">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </main>
    </body>
</html>
