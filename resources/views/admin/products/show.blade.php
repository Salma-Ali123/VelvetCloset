@extends('layouts.admin')

@section('title', $product->name)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="h4">Product Details</h2>
    <div>
        <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-warning rounded-pill">
            <i class="fas fa-edit"></i> Edit
        </a>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary rounded-pill">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body text-center">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid rounded-3">
                @else
                    <div class="bg-light rounded-3 p-5">
                        <i class="fas fa-image fa-3x text-muted"></i>
                        <p class="text-muted mt-2">No image available</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <div class="col-md-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <h3 class="fw-bold">{{ $product->name }}</h3>
                <div class="mb-3">
                    @if($product->category)
                        <span class="badge bg-light text-dark">{{ $product->category->name }}</span>
                    @endif
                    @if($product->is_featured)
                        <span class="badge bg-gold">Featured</span>
                    @endif
                </div>
                
                <p class="text-muted">{{ $product->description }}</p>
                
                <hr>
                
                <div class="row">
                    <div class="col-md-6">
                        <p><strong>Price:</strong> ${{ number_format($product->price, 2) }}</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Stock:</strong> {{ $product->stock }} units</p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Slug:</strong> <code>{{ $product->slug }}</code></p>
                    </div>
                    <div class="col-md-6">
                        <p><strong>Created:</strong> {{ $product->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .bg-gold {
        background-color: #c4a747;
        color: white;
    }
</style>
@endsection