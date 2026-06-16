<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Parking System')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #f0f0f0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: white;
            padding: 30px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            cursor: pointer;
        }

        .sidebar-logo-icon {
            width: 40px;
            height: 40px;
            background: transparent;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 20px;
        }

        .sidebar-logo-text {
            font-weight: bold;
            font-size: 16px;
            color: #333;
        }

        .sidebar-nav {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 15px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #666;
            text-decoration: none;
            font-size: 15px;
        }

        .nav-item:hover {
            background: #f5f5f5;
            color: #333;
        }

        .nav-item.active {
            background: #e91e63;
            color: white;
        }

        .nav-item i {
            width: 20px;
        }

        .sidebar-section-title {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            margin-top: 20px;
            margin-bottom: 10px;
            font-weight: 600;
            padding-left: 15px;
        }

        /* Main Content */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 40px;
        }

        .breadcrumb-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .breadcrumb-text {
            color: #999;
            font-size: 14px;
        }

        .breadcrumb-text strong {
            color: #333;
        }

        .page-title {
            font-size: 28px;
            font-weight: 600;
            color: #e91e63;
            margin-bottom: 30px;
        }

        .search-add-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            gap: 20px;
        }

        .search-box {
            flex: 1;
            max-width: 400px;
            position: relative;
        }

        .search-box input {
            width: 100%;
            padding: 12px 15px 12px 40px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .search-box input:focus {
            outline: none;
            border-color: #e91e63;
            box-shadow: 0 0 0 3px rgba(233, 30, 99, 0.1);
        }

        .search-box i {
            position: absolute;
            left: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #999;
        }

        .btn-add {
            background: #e91e63;
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-add:hover {
            background: #c2185b;
            text-decoration: none;
            color: white;
        }

        /* Table */
        .table-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            overflow: hidden;
        }

        .table {
            margin: 0;
        }

        .table thead {
            background: #fdf4f8;
            border-bottom: 2px solid #e91e63;
        }

        .table thead th {
            color: #e91e63;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            padding: 15px;
            border: none;
        }

        .table tbody td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            color: #555;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #fafafa;
        }

        .btn-edit {
            background: #2196F3;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-edit:hover {
            background: #0d47a1;
        }

        .btn-delete {
            background: #f44336;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-delete:hover {
            background: #d32f2f;
        }

        .btn-group-actions {
            display: flex;
            gap: 10px;
        }

        /* Footer */
        .footer {
            text-align: center;
            padding: 30px;
            color: #999;
            font-size: 13px;
            background: white;
            border-top: 1px solid #eee;
            margin-top: 40px;
        }

        .footer a {
            color: #e91e63;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        /* Alert */
        .alert-container {
            margin-bottom: 20px;
        }

        .alert {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
        }

        .alert-success {
            background: #e8f5e9;
            color: #2e7d32;
        }

        .alert-danger {
            background: #ffebee;
            color: #c62828;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 80px;
                padding: 20px 10px;
            }

            .sidebar-logo-text {
                display: none;
            }

            .nav-item {
                justify-content: center;
                padding: 12px;
            }

            .main-content {
                margin-left: 80px;
                padding: 20px;
            }

            .search-add-section {
                flex-direction: column;
                align-items: stretch;
            }

            .search-box {
                max-width: 100%;
            }

            .btn-add {
                width: 100%;
            }
        }
    </style>
    @yield('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <a href="/" class="sidebar-logo" style="text-decoration: none;">
            <div class="sidebar-logo-text">SIJA PARKING</div>
        </a>
        

        <div class="sidebar-nav">
            <a href="{{ route('locations.index') }}" class="nav-item @if(request()->routeIs('locations.*')) active @endif">
                <i class="fas fa-map-marker-alt"></i>
                <span>Location</span>
            </a>
            <a href="{{ route('transactions.index') }}" class="nav-item @if(request()->routeIs('transactions.*')) active @endif">
                <i class="fas fa-receipt"></i>
                <span>Transaction</span>
            </a>
            <a href="{{ route('vehicle-types.index') }}" class="nav-item @if(request()->routeIs('vehicle-types.*')) active @endif">
                <i class="fas fa-car"></i>
                <span>Vehicle Type</span>
            </a>

            <div class="sidebar-section-title">REPORTS</div>
            <a href="#" class="nav-item">
                <i class="fas fa-chart-bar"></i>
                <span>Location Report</span>
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-chart-line"></i>
                <span>Transaction Report</span>
            </a>
        </div>
    </div>
    
    <div class="main-content">
        @if($message = Session::get('success'))
            <div class="alert-container">
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <strong>Success!</strong> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @if($message = Session::get('error'))
            <div class="alert-container">
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Error!</strong> {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        @endif

        @yield('content')

        <div class="footer">
            © 2025, made with <i class="fas fa-heart" style="color:#e91e63; margin:0 6px;"></i> by Coding Lover for ASAS Ganjil Web And Mobile Development - SMKN 1 Cibinong.
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Good Job',
                    text: @json(session('success')),
                    icon: 'success',
                    confirmButtonColor: '#e91e63',
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'swal2-popup',
                        title: 'swal2-title'
                    }
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    title: 'Error',
                    text: @json(session('error')),
                    icon: 'error',
                    confirmButtonColor: '#e91e63',
                    confirmButtonText: 'OK'
                });
            });
        </script>
    @endif

    @yield('scripts')
</body>
</html>
