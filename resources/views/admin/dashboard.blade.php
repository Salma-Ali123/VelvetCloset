@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #6B241E 0%, #8B3A32 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label text-white-50 mb-2">Total Products</div>
                            <div class="stat-number text-white fs-2 fw-bold">{{ $totalProducts }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-tshirt fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #6B241E 0%, #8B3A32 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label text-white-50 mb-2">Orders</div>
                            <div class="stat-number text-white fs-2 fw-bold">{{ $totalOrders }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-shopping-bag fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #6B241E 0%, #8B3A32 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label text-white-50 mb-2">Customers</div>
                            <div class="stat-number text-white fs-2 fw-bold">{{ $totalCustomers }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-users fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card card-stats border-0 shadow-sm rounded-4" style="background: linear-gradient(135deg, #6B241E 0%, #8B3A32 100%);">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="stat-label text-white-50 mb-2">Messages</div>
                            <div class="stat-number text-white fs-2 fw-bold">{{ $totalContacts }}</div>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-envelope fa-2x text-white-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Orders & Messages -->
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Orders</h5>
                        <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-gold rounded-pill">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentOrders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th class="border-0">Order #</th>
                                        <th class="border-0">Customer</th>
                                        <th class="border-0">Total</th>
                                        <th class="border-0">Date</th>
                                        <th class="border-0"></th>
                                    </thead>
                                <tbody>
                                    @foreach($recentOrders as $order)
                                     ox
                                        <td class="align-middle">#{{ $order->id }}</td>
                                        <td class="align-middle">{{ $order->customer_name }}</td>
                                        <td class="align-middle fw-bold" style="color: #6B241E;">${{ number_format($order->total, 2) }}</td>
                                        <td class="align-middle text-muted">{{ $order->created_at->format('M d, Y') }}</td>
                                        <td class="align-middle">
                                            <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-gold rounded-pill">
                                                <i class="fas fa-eye"></i> View
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-bag fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No orders yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="fw-bold mb-0">Recent Messages</h5>
                        <a href="{{ route('admin.contacts.index') }}" class="btn btn-sm btn-outline-gold rounded-pill">View All</a>
                    </div>
                </div>
                <div class="card-body p-0">
                    @if($recentContacts->count() > 0)
                        <div class="list-group list-group-flush">
                            @foreach($recentContacts as $contact)
                            <div class="list-group-item border-0 px-4 py-3">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <strong class="text-dark">{{ $contact->name }}</strong>
                                            <span class="text-muted small">({{ $contact->email }})</span>
                                        </div>
                                        <p class="mb-0 text-muted small">{{ Str::limit($contact->message, 80) }}</p>
                                        <small class="text-muted">{{ $contact->created_at->diffForHumans() }}</small>
                                    </div>
                                    <a href="{{ route('admin.contacts.show', $contact) }}" class="btn btn-sm btn-link text-gold text-decoration-none">
                                        Read <i class="fas fa-arrow-right ms-1"></i>
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
                            <p class="text-muted">No messages yet.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
    .card-stats {
        transition: transform 0.3s, box-shadow 0.3s;
    }
    
    .card-stats:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(107, 36, 30, 0.2) !important;
    }
    
    .text-gold {
        color: #c4a747;
    }
    
    .btn-outline-gold {
        border: 1px solid #c4a747;
        color: #c4a747;
        background: transparent;
        transition: all 0.3s;
    }
    
    .btn-outline-gold:hover {
        background: #c4a747;
        color: white;
        border-color: #c4a747;
    }
    
    .table-hover tbody tr:hover {
        background-color: #FFF5F0;
    }
    
    .list-group-item:hover {
        background-color: #FFF5F0;
    }
</style>
@endpush