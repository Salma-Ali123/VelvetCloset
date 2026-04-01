@extends('layouts.app')
@section('headTitle' , 'Wishlist')
@section('content')
<div class="container my-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Wishlist</h1>
            
            @if($wishlist->count() > 0)
                <div class="row g-4">
                    @foreach($wishlist as $item)
                        <div class="col-md-4 col-lg-3">
                            <div class="card h-100">
                                <img src="{{ asset('storage/'.$item->product->image) }}" 
                                     class="card-img-top" 
                                     alt="{{ $item->product->name }}"
                                     style="height: 250px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $item->product->name }}</h5>
                                    <p class="card-text text-gold fw-bold">${{ number_format($item->product->price, 2) }}</p>
                                    <div class="d-flex gap-2">
                                        <form action="{{ route('cart.add', $item->product->id) }}" method="POST" class="flex-grow-1">
                                            @csrf
                                            <button type="submit" class="btn btn-gold w-100 btn-sm">
                                                <i class="fas fa-shopping-cart"></i> Add to Cart
                                            </button>
                                        </form>
                                        <form action="{{ route('wishlist.remove', $item->product) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="far fa-heart fa-4x text-muted mb-3"></i>
                    <h3>Your wishlist is empty</h3>
                    <p class="text-muted">Save your favorite items here!</p>
                    <a href="{{ route('products.index') }}" class="btn btn-gold mt-3">
                        Start Shopping
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    .text-gold {
        color: #c4a747;
    }
    .btn-gold {
        background: #c4a747;
        color: white;
        border: none;
    }
    .btn-gold:hover {
        background: #9e7e3a;
    }
    .btn-outline-danger:hover {
        background: #dc3545;
        color: white;
    }
</style>
@endpush