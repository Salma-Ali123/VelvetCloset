@extends('layouts.app')

@section('headTitle' , 'Checkout')

@section('content')
    <div class="container my-5">
        <h1 class="mb-4">Checkout</h1>

        <div class="row">
            <div class="col-md-6">
                <h3>Order Summary</h3>
                <div class="card">
                    <ul class="list-group list-group-flush">
                        @foreach($cart as $id => $item)
                            <li class="list-group-item d-flex justify-content-between">
                                <span>{{ $item['name'] }} x {{ $item['quantity'] }}</span>
                                <span>${{ number_format($item['price'] * $item['quantity'], 2) }}</span>
                            </li>
                        @endforeach
                        <li class="list-group-item fw-bold d-flex justify-content-between">
                            <span>Total</span>
                            <span>${{ number_format($total, 2) }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="col-md-6">
                <h3>Your Details</h3>
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="name" class="form-label">Full Name *</label>
                        <input type="text" name="name" id="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email *</label>
                        <input type="email" name="email" id="email" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="text" name="phone" id="phone" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label for="address" class="form-label">Shipping Address *</label>
                        <textarea name="address" id="address" rows="3" class="form-control" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-warning w-100">Place Order</button>
                </form>
            </div>
        </div>
    </div>
@endsection