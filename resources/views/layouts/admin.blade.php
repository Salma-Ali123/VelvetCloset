<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VELVET CLOSET Admin | @yield('headTitle' , 'Home')</title>
    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    {{--  Google Fonts  --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Playfair+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    {{-- Style Pages --}}
    <style>
        body {
            background-color: #FBFCEE; 
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .logo{
            height:65px;
        }
        .sidebar {
            background: #6B241E; 
            color: #FBFCEE;
            min-height: 100vh;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }
        .sidebar .nav-link {
            color: #FBFCEE;
            padding: 0.75rem 1rem;
            transition: all 0.2s;
            border-radius: 0;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background: #536A56; 
            color: white;
        }
        .sidebar .nav-link i {
            width: 1.75rem;
            margin-right: 0.5rem;
        }
        .title{
            color: #6B241E;
        }
        .brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: 1px;
            padding: 1rem;
            border-bottom: 1px solid #3e3c38;
            margin-bottom: 1rem;
        }
        .main-content {
            padding: 1.5rem;
        }
        .card-stats {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            transition: transform 0.2s;
        }
        .card-stats:hover {
            transform: translateY(-3px);
        }
        .card-stats .card-body {
            padding: 1.5rem;
        }
        .card-stats .stat-number {
            font-size: 2rem;
            font-weight: 700;
        }
        .stat-label {
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #7f8c8d;
        }
        .btn-amber {
            background-color: #536A56;
            border-color: #536A56;
            color: white;
        }
        .btn-amber:hover {
            background-color: #A79587;
            border-color: #A79587;
        }
        .table thead th {
            background-color: #fef3e8;
            border-bottom: 2px solid #e2e8f0;
            font-weight: 600;
        }
        .table-hover tbody tr:hover {
            background-color: #fffaf5;
        }
        .badge-status {
            background-color: #fef3e8;
            color: #536A56;
            padding: 0.35rem 0.75rem;
            border-radius: 2rem;
            font-weight: 500;
        }
        .footer {
            font-size: 0.8rem;
            color: #a0a0a0;
            text-align: center;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
        }
        .btn-amber {
            background-color: #536A56;
            border-color: #536A56;
            color: white;
        }
        .btn-amber:hover {
            background-color: #A79587;
            border-color: #A79587;
            color: white;
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-md-3 col-lg-2 sidebar">
                <div class="brand text-center py-3">
                   <img src="{{ asset('images/logo.png') }}" alt="logo" class="img-fluid logo"> VELVET CLOSET
                </div>
                <nav class="nav flex-column">
                    <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> Dashboard
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.products.*') ? 'active' : '' }}" href="{{ route('admin.products.index') }}">
                        <i class="fas fa-gem"></i> Products
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">
                        <i class="fas fa-tags"></i> Categories
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.orders.*') ? 'active' : '' }}" href="{{ route('admin.orders.index') }}">
                        <i class="fas fa-shopping-cart"></i> Orders
                    </a>
                    <a class="nav-link {{ request()->routeIs('admin.contacts.*') ? 'active' : '' }}" href="{{ route('admin.contacts.index') }}">
                        <i class="fas fa-envelope"></i> Messages
                    </a>
                </nav>
            </div>

            <!-- Main content -->
            <div class="col-md-9 col-lg-10 main-content">
                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom">
                    <h1 class="h2 title fw-bold">@yield('title', 'Dashboard')</h1>
                    <div class="dropdown">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" id="userMenu" data-bs-toggle="dropdown">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank">View Site</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>