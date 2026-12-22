@extends('layouts.app')

@section('content')
    <div class="card p-4 mx-auto" style="max-width:600px">
        <h1>Edit product</h1>
        <form method="POST" action="{{ route('seller.products.update',$product) }}">
            @csrf
            @method('PATCH')
            @include('product.seller.form')
        </form>
    </div>
@endsection
