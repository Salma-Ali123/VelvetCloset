@extends('layouts.app')

@section('headTitle' , 'Products')

@section('content')
    <div class="container my-5">
        <div class="row">
            <div class="col-md-6">
                <img src="{{ asset('storage/' . $product->image) }}" class="img-fluid rounded" alt="{{ $product->name }}">
            </div>
            <div class="col-md-6">
                <h1>{{ $product->name }}</h1>
                <p class="h3 mb-3">E.G{{ number_format($product->price, 2) }}</p>
                <p class="text-muted">{{ $product->description }}</p>
                <form action="{{ route('cart.add', $product->id) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="quantity" class="form-label">Quantity:</label>
                        <input type="number" name="quantity" id="quantity" value="1" min="1" class="form-control w-25">
                    </div>
                    <button type="submit" class="btn btn-lg">Add to Cart</button>
                </form>
            </div>
        </div>
    </div>

    <style>
        .btn{
            background-color: #6B241E;
            color: #FBFCEE;
        }.h3{
            color: #6B241E;
        }
    </style>
@endsection