@extends('layouts.app')


@section('headTitle' , 'My Orders')

@section('content')
<div class="container my-5">
    <div class="text-center py-5">
        <h1>My Orders</h1>
        <p class="text-muted">Coming soon! You'll be able to view your order history here.</p>
        <a href="{{ route('home') }}" class="btn btn-outline-bergandy mt-3">Back to Home</a>
    </div>
</div>

<style>
    .btn-outline-bergandy {
        border: 1px solid #7a281e;
        color: #7a281e;
        padding: 12px 35px;
        border-radius: 50px;
        text-decoration: none;
        font-family: 'Courier Prime', monospace;
        font-size: 0.75rem;
        transition: 0.3s ease;
    }.btn-outline-bergandy:hover {
        background: #7a281e;
        color: #fdfaf0;
    }
</style>
@endsection