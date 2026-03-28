@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <!-- Profile Card -->
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5 text-center">
                    <!-- Avatar -->
                    <div class="mb-4">
                        <div class="avatar-circle mx-auto">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </div>
                    </div>
                    
                    <!-- User Info -->
                    <h2 class="fw-bold mb-1">{{ Auth::user()->name }}</h2>
                    <p class="text-muted mb-3">{{ Auth::user()->email }}</p>
                    
                    <div class="row mt-4 pt-3">
                        <div class="col-6">
                            <div class="stat-box">
                                <i class="fas fa-calendar-alt fa-2x mb-2" style="color: #c4a747;"></i>
                                <h5 class="fw-bold mb-0">{{ Auth::user()->created_at->format('M Y') }}</h5>
                                <small class="text-muted">Member Since</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="stat-box">
                                <i class="fas fa-shopping-bag fa-2x mb-2" style="color: #c4a747;"></i>
                                <h5 class="fw-bold mb-0">{{ Auth::user()->orders()->count() }}</h5>
                                <small class="text-muted">Total Orders</small>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <!-- Quick Links -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('orders.index') }}" class="btn btn-outline-gold rounded-pill">
                            <i class="fas fa-shopping-bag me-2"></i> My Orders
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .avatar-circle {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #c4a747, #9e7e3a);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        font-weight: bold;
        color: white;
    }
    
    .stat-box {
        text-align: center;
        padding: 15px;
        background: #fefaf5;
        border-radius: 16px;
    }
    
    .btn-outline-gold {
        border: 1px solid #c4a747;
        color: #c4a747;
        background: transparent;
        transition: all 0.3s;
        padding: 10px;
    }
    
    .btn-outline-gold:hover {
        background: #c4a747;
        color: white;
    }
    
    hr {
        border-top: 1px solid #e0d5c0;
    }
</style>
@endsection