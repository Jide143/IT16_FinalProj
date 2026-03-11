<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Kostal Beach Management System</title>
    @vite('resources/css/app.css')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --ocean-blue: #0E6BA8;
            --aqua-green: #07C4A8;
            --white: #FFFFFF;
            --light-gray: #F4F4F4;
            --dark-gray: #1A1A1A;
            --shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 4px 16px rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Poppins', 'Inter', sans-serif;
            background-color: var(--light-gray);
            color: var(--dark-gray);
        }

        .container-full {
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Navigation */
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, var(--ocean-blue) 0%, #0a4a7d 100%);
            color: white;
            padding: 25px 15px;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            box-shadow: var(--shadow-lg);
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo-area {
           min-height: auto;
           display: flex;
           align-items: center;
           justify-content: center;
           margin-bottom: 25px;
           padding: 0px 10px 10px 10px;
           border-bottom: 2px solid rgba(255, 255, 255, 0.25);
        }

        .sidebar-logo {
            font-size: 16px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
            letter-spacing: 0.5px;
        }
        
        .sidebar-logo span {
            font-size: 20px;
            font-weight: 800;
            letter-spacing: 1px;
            text-transform: uppercase;
            font-family: 'Georgia', 'Garamond', serif;
            color: #FFFFFF;
            text-shadow: 0 0 15px rgba(7, 196, 168, 0.6), 0 2px 8px rgba(0, 0, 0, 0.3);
        }

        .sidebar-menu {
            list-style: none;
            flex: 1;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
           margin-bottom: 8px;
        }

        .sidebar-menu a {
           display: flex;
           align-items: center;
           gap: 14px;
           padding: 13px 16px;
           border-radius: 12px;
           color: rgba(255, 255, 255, 0.85);
           text-decoration: none;
           transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
           font-size: 14px;
           font-weight: 500;
           position: relative;
        }

        .sidebar-menu a:hover {
           background: rgba(255, 255, 255, 0.2);
           color: white;
           transform: translateX(4px);
        }

        .sidebar-menu a.active {
           background: rgba(255, 255, 255, 0.25);
           color: white;
           box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);
        }

        .sidebar-menu a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            opacity: 0.95;
        }

        .sidebar-logout {
            margin-top: auto;
            padding-top: 25px;
            border-top: 2px solid rgba(255, 255, 255, 0.25);
        }

        .sidebar-logout form button a {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 13px 16px;
            border-radius: 12px;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.35s cubic-bezier(0.4, 0, 0.2, 1);
            font-size: 14px;
            font-weight: 500;
        }

        .sidebar-logout form button a:hover {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateX(4px);
        }

        .sidebar-logout form button a i {
            width: 20px;
            text-align: center;
            font-size: 16px;
            opacity: 0.95;
        }

        /* Main Content */
        .main-content {
            margin-left: 250px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Top Bar */
        .topbar {
            background: white;
            padding: 15px 30px;
            box-shadow: var(--shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-title {
            font-size: 22px;
            font-weight: 600;
            color: var(--ocean-blue);
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: 30px;
        }

        .notification-icon,
        .profile-icon {
            cursor: pointer;
            font-size: 20px;
            color: var(--dark-gray);
            transition: color 0.3s ease;
        }

        .notification-icon:hover,
        .profile-icon:hover {
            color: var(--ocean-blue);
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 16px;
            background: var(--light-gray);
            border-radius: 25px;
            cursor: pointer;
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--ocean-blue);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .user-info {
            font-size: 12px;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark-gray);
        }

        .user-role {
            color: #999;
            font-size: 11px;
        }

        /* User Profile Dropdown */
        .user-profile {
            position: relative;
        }

        .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            min-width: 200px;
            z-index: 1000;
            margin-top: 8px;
            border: 1px solid #eee;
        }

        .dropdown-menu.show {
            display: block;
        }

        .dropdown-menu a,
        .dropdown-menu button {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
            padding: 12px 16px;
            color: var(--dark-gray);
            text-decoration: none;
            border: none;
            background: none;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s ease;
        }

        .dropdown-menu a:hover,
        .dropdown-menu button:hover {
            background-color: var(--light-gray);
        }

        .dropdown-menu a:first-child,
        .dropdown-menu button:first-child {
            border-radius: 8px 8px 0 0;
        }

        .dropdown-menu a:last-child,
        .dropdown-menu button:last-child {
            border-radius: 0 0 8px 8px;
        }

        .dropdown-menu button {
            font-family: inherit;
            font-weight: 500;
        }

        .dropdown-menu i {
            width: 18px;
            text-align: center;
            color: var(--ocean-blue);
        }

        /* Content Area */
        .content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .page-title {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark-gray);
        }

        .page-actions {
            display: flex;
            gap: 10px;
        }

        /* Cards */
        .card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: var(--shadow);
            margin-bottom: 20px;
        }

        .card-header {
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 15px;
            color: var(--dark-gray);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            color: var(--dark-gray);
        }

        /* Summary Cards */
        .summary-cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 15px;
            margin-bottom: 30px;
        }

        .summary-card {
            background: white;
            border-radius: 10px;
            padding: 16px;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--ocean-blue);
        }

        .summary-card.green {
            border-left-color: var(--aqua-green);
        }

        .summary-card.red {
            border-left-color: #E74C3C;
        }

        .summary-card.yellow {
            border-left-color: #F39C12;
        }

        .summary-card-label {
            font-size: 11px;
            color: #999;
            text-transform: uppercase;
            margin-bottom: 8px;
            font-weight: 600;
        }

        .summary-card-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--ocean-blue);
        }

        .summary-card-icon {
            font-size: 28px;
            float: right;
            color: var(--ocean-blue);
            opacity: 0.2;
        }

        /* Tables */
        .table-container {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: var(--light-gray);
        }

        th {
            padding: 15px;
            text-align: center;
            font-weight: 600;
            color: var(--dark-gray);
            border-bottom: 2px solid #ddd;
        }

        td {
            padding: 15px;
            border-bottom: 1px solid #eee;
            text-align: center;
        }

        tr:hover {
            background: #f9f9f9;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-primary {
            background: #E3F2FD;
            color: var(--ocean-blue);
        }

        .badge-success {
            background: #E8F5E9;
            color: var(--aqua-green);
        }

        .badge-danger {
            background: #FFEBEE;
            color: #E74C3C;
        }

        .badge-warning {
            background: #FFF3E0;
            color: #F39C12;
        }

        .badge-info {
            background: #E0F2F1;
            color: #1A1A1A;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--ocean-blue);
            color: white;
        }

        .btn-primary:hover {
            background: #0a4a7d;
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-success {
            background: var(--aqua-green);
            color: white;
        }

        .btn-success:hover {
            background: #059b86;
        }

        .btn-danger {
            background: #E74C3C;
            color: white;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .btn-warning {
            background: #F39C12;
            color: white;
        }

        .btn-warning:hover {
            background: #d68910;
        }

        .btn-secondary {
            background: var(--light-gray);
            color: var(--dark-gray);
        }

        .btn-secondary:hover {
            background: #ddd;
        }

        .btn-sm {
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-group {
            display: flex;
            gap: 8px;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--dark-gray);
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--ocean-blue);
            box-shadow: 0 0 0 3px rgba(14, 107, 168, 0.1);
        }

        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        /* Alert Messages */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .alert-success {
            background: #E8F5E9;
            color: var(--aqua-green);
            border-left: 4px solid var(--aqua-green);
        }

        .alert-error {
            background: #FFEBEE;
            color: #E74C3C;
            border-left: 4px solid #E74C3C;
        }

        .alert-warning {
            background: #FFF3E0;
            color: #F39C12;
            border-left: 4px solid #F39C12;
        }

        .alert-info {
            background: #E3F2FD;
            color: var(--ocean-blue);
            border-left: 4px solid var(--ocean-blue);
        }

        /* Modal */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal.show {
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            width: 90%;
            max-width: 500px;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: #999;
        }

        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 20px;
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 12px;
            margin-top: 20px;
            justify-content: center;
            flex-wrap: wrap;
            list-style: none;
            padding: 0;
        }

        .pagination li {
            list-style: none;
            margin: 0;
        }

        .pagination a,
        .pagination span,
        .pagination .page-link {
            display: inline-block;
            padding: 12px 20px;
            border: 1px solid #D0D0D0;
            border-radius: 6px;
            color: var(--dark-gray);
            text-decoration: none;
            font-weight: 500;
            font-size: 15px;
            transition: all 0.3s ease;
            background: white;
            text-align: center;
            cursor: pointer;
        }

        .pagination a:hover,
        .pagination .page-link:hover {
            background: #F5F5F5;
            color: var(--ocean-blue);
            border-color: var(--ocean-blue);
        }

        .pagination .active,
        .pagination .page-item.active .page-link {
            background: var(--ocean-blue);
            color: white;
            border-color: var(--ocean-blue);
        }

        .pagination .disabled span,
        .pagination .page-item.disabled .page-link {
            color: #999;
            cursor: not-allowed;
            opacity: 0.5;
            background: white;
        }

        .d-flex {
            display: flex;
        }

        .justify-content-center {
            justify-content: center;
        }

        /* Hide numbered pagination, show only Previous/Next */
        .pagination .page-item:not(:first-child):not(:last-child) {
            display: none;
        }

        .pagination .page-item:first-child .page-link,
        .pagination .page-item:last-child .page-link {
            padding: 12px 24px;
            border: 1px solid #D0D0D0;
            border-radius: 8px;
            min-width: auto;
        }

        /* Status Grid */
        .room-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 15px;
        }

        .room-card {
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

        .room-card:hover {
            transform: scale(1.05);
        }

        .room-card.available {
            background: var(--aqua-green);
        }

        .room-card.reserved {
            background: var(--ocean-blue);
        }

        .room-card.occupied {
            background: #E74C3C;
        }

        .room-card.cleaning {
            background: #F39C12;
        }

        .room-card.maintenance {
            background: #9B59B6;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .sidebar {
                width: 200px;
            }

            .main-content {
                margin-left: 200px;
            }

            .content {
                padding: 20px;
            }
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .main-content {
                margin-left: 0;
            }

            .summary-cards {
                grid-template-columns: 1fr;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .topbar {
                flex-direction: column;
                gap: 10px;
                height: auto;
            }
        }

        /* Utility Classes */
        .text-center {
            text-align: center;
        }

        .mt-20 {
            margin-top: 20px;
        }

        .mb-20 {
            margin-bottom: 20px;
        }

        .p-20 {
            padding: 20px;
        }

        .flex {
            display: flex;
        }

        .gap-10 {
            gap: 10px;
        }

        .justify-between {
            justify-content: space-between;
        }

        .items-center {
            align-items: center;
        }
    </style>
</head>
<body>
    <div class="container-full">
        <!-- Sidebar -->
        @auth
             <aside class="sidebar">
                 <div class="sidebar-logo-area">
                     <div class="sidebar-logo" style="flex-direction: column; gap: 6px;">
                        <img src="{{ asset('images/logo.png') }}" alt="Kostal Beach Logo" style="max-width: 150px; max-height: 150px; object-fit: contain;">
                         <span>Kostal Beach</span>
                     </div>
                 </div>

                 <ul class="sidebar-menu">
                     @if(Auth::user()->isAdmin())
                         <!-- Admin Menu -->
                         <li>
                             <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                 <i class="fas fa-chart-line"></i>
                                 Dashboard
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                                 <i class="fas fa-calendar-alt"></i>
                                 Reservations
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                                 <i class="fas fa-door-open"></i>
                                 Rooms
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('dining.index') }}" class="{{ request()->routeIs('dining.*') ? 'active' : '' }}">
                                 <i class="fas fa-utensils"></i>
                                 Dining Orders
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('maintenance.index') }}" class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                                 <i class="fas fa-wrench"></i>
                                 Housekeeping
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('financial.dashboard') }}" class="{{ request()->routeIs('financial.*') ? 'active' : '' }}">
                                 <i class="fas fa-chart-pie"></i>
                                 Reports & Analytics
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('settings.activity-logs') }}" class="{{ request()->routeIs('settings.*') && request()->routeIs('*.activity*') ? 'active' : '' }}">
                                 <i class="fas fa-history"></i>
                                 Staff Activity
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('settings.index') }}" class="{{ request()->routeIs('settings.index') ? 'active' : '' }}">
                                 <i class="fas fa-cog"></i>
                                 Settings
                             </a>
                         </li>
                     @else
                         <!-- Staff Menu -->
                         <li>
                             <a href="{{ route('staff.dashboard') }}" class="{{ request()->routeIs('staff.dashboard') ? 'active' : '' }}">
                                 <i class="fas fa-home"></i>
                                 Dashboard
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('reservations.index') }}" class="{{ request()->routeIs('reservations.*') ? 'active' : '' }}">
                                 <i class="fas fa-calendar-alt"></i>
                                 Reservations
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('rooms.index') }}" class="{{ request()->routeIs('rooms.*') ? 'active' : '' }}">
                                 <i class="fas fa-door-open"></i>
                                 Rooms
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('dining.index') }}" class="{{ request()->routeIs('dining.*') ? 'active' : '' }}">
                                 <i class="fas fa-utensils"></i>
                                 Dining Orders
                             </a>
                         </li>
                         <li>
                             <a href="{{ route('maintenance.index') }}" class="{{ request()->routeIs('maintenance.*') ? 'active' : '' }}">
                                 <i class="fas fa-wrench"></i>
                                 Maintenance
                             </a>
                         </li>
                     @endif
                 </ul>

                 <div class="sidebar-logout">
                     <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                         @csrf
                         <button type="submit" style="width: 100%; text-align: left; background: none; border: none; color: inherit; cursor: pointer;">
                             <a style="cursor: pointer; display: flex; align-items: center; gap: 12px; padding: 12px 15px; border-radius: 10px; color: rgba(255, 255, 255, 0.8); text-decoration: none; transition: all 0.3s ease;">
                                 <i class="fas fa-sign-out-alt"></i>
                                 Logout
                             </a>
                         </button>
                     </form>
                 </div>
             </aside>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Top Bar -->
                <div class="topbar">
                    <div class="topbar-left">
                    </div>

                    <div class="topbar-right">
                         <i class="notification-icon fas fa-bell"></i>
                         <div class="user-profile" onclick="toggleDropdown(event)">
                             <div class="user-avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
                             <div class="user-info">
                                 <div class="user-name">{{ Auth::user()->name }}</div>
                                 <div class="user-role">{{ ucfirst(Auth::user()->role) }}</div>
                             </div>
                             <div class="dropdown-menu" id="userDropdown">
                                 @if(Auth::user()->isAdmin())
                                     <a href="{{ route('settings.index') }}">
                                         <i class="fas fa-user-circle"></i>
                                         Settings
                                     </a>
                                 @else
                                     <a href="{{ route('settings.staff-profile') }}">
                                         <i class="fas fa-user-circle"></i>
                                         My Profile
                                     </a>
                                 @endif
                                 <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                                     @csrf
                                     <button type="submit">
                                         <i class="fas fa-sign-out-alt"></i>
                                         Logout
                                     </button>
                                 </form>
                             </div>
                         </div>
                     </div>
                </div>

                <!-- Content Area -->
                <div class="content">
                    @if($errors->any())
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            <div>
                                <strong>Validation Errors:</strong>
                                <ul>
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ session('error') }}
                        </div>
                    @endif

                    @yield('content')
                </div>
            </div>
        @else
            @yield('content')
        @endauth
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Close alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(alert => {
                setTimeout(() => {
                    alert.style.display = 'none';
                }, 5000);
            });
        });

        // User Profile Dropdown Toggle
        function toggleDropdown(event) {
            event.stopPropagation();
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const userProfile = event.target.closest('.user-profile');
            
            if (!userProfile && dropdown.classList.contains('show')) {
                dropdown.classList.remove('show');
            }
        });
    </script>
</body>
</html>
