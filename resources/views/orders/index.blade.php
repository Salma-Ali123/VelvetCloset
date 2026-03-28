@extends('layouts.app')


@section('headTitle' , 'My Orders')

@section('content')
<div class="container my-5">
    <div class="text-center py-5">
        <h1>My Orders</h1>
        <p class="text-muted">Coming soon! You'll be able to view your order history here.</p>
        <a href="{{ route('home') }}" class="btn btn-gold rounded-pill mt-3">Back to Home</a>
    </div>
</div>
@endsection