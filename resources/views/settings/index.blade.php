@extends('layout')

@section('title', 'Settings')
@section('page-title', 'System Settings')

@section('content')
    <style>
        .settings-nav {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .settings-nav a {
            position: relative;
            transition: all 0.3s ease;
        }

        .settings-nav a.active {
            background: linear-gradient(135deg, #0a4a7d 0%, #0E6BA8 100%) !important;
            box-shadow: 0 4px 12px rgba(14, 107, 168, 0.3);
            transform: translateY(-2px);
        }

        .settings-nav a.active::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 3px;
            background: #0E6BA8;
            border-radius: 2px;
        }
    </style>

    <!-- Settings Navigation -->
    <div class="settings-nav">
        <a href="#users" class="btn btn-primary settings-nav-link active" data-section="users">
            <i class="fas fa-users"></i> User Management
        </a>
        <a href="#rooms" class="btn btn-primary settings-nav-link" data-section="rooms">
            <i class="fas fa-door-open"></i> Rooms
        </a>
        <a href="{{ route('menu.index') }}" class="btn btn-primary">
            <i class="fas fa-utensils"></i> Menu Items
        </a>
        <a href="{{ route('settings.archives.index') }}" class="btn btn-primary">
            <i class="fas fa-archive"></i> Archives
        </a>
        <a href="{{ route('settings.activity-logs') }}" class="btn btn-primary">
            <i class="fas fa-history"></i> Activity Logs
        </a>
        <a href="{{ route('settings.index-add-ons') }}" class="btn btn-primary">
            <i class="fas fa-gift"></i> Room Add-ons
        </a>
    </div>

    <!-- User Management Section -->
    <div class="card settings-section" id="users" data-section="users">
        <div class="card-header">
            <span>User Management</span>
            <a href="{{ route('settings.create-user') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add User
            </a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>
                                    <span class="badge badge-primary">
                                        {{ ucfirst($user->role) }}
                                    </span>
                                </td>
                                <td>{{ $user->phone }}</td>
                                <td>
                                    <span class="badge badge-{{ $user->status === 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($user->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('settings.edit-user', $user) }}" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('settings.delete-user', $user) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No users found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">
                {{ $users->links() }}
            </div>
        </div>
    </div>

    <!-- Rooms Section (Combined) -->
    <div class="card settings-section" id="rooms" data-section="rooms" style="margin-top: 30px; display: none;">
        
        <!-- Add Room Card -->
        <div class="card-header" style="margin-bottom: 20px;">
            <span>Rooms</span>
            <a href="{{ route('settings.create-room') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add Room
            </a>
        </div>
        <div class="card-body">
            <p style="color: #666; text-align: center; padding: 40px 20px;">
                <i class="fas fa-info-circle" style="margin-right: 10px;"></i>
                To view and manage rooms, please go to <a href="{{ route('rooms.index') }}" style="color: #0E6BA8; font-weight: 700;">Rooms Management</a>
            </p>
        </div>

        <!-- Room Types Card -->
        <div class="card-header" style="margin-top: 0; margin-bottom: 0;">
            <span>Room Types</span>
            <a href="{{ route('settings.create-room-type') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus"></i> Add Room Type
            </a>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Capacity</th>
                            <th>Price/Night</th>
                            <th>Extra Person Rate</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roomTypes as $type)
                            <tr>
                                <td>{{ $type->name }}</td>
                                <td>{{ $type->capacity }} guests</td>
                                <td>₱{{ number_format($type->price_per_night, 2) }}</td>
                                <td>₱{{ number_format($type->extra_person_rate, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $type->status === 'active' ? 'success' : 'danger' }}">
                                        {{ ucfirst($type->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group">
                                        <a href="{{ route('settings.edit-room-type', $type) }}" class="btn btn-sm btn-secondary">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('settings.delete-room-type', $type) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center">No room types found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const navLinks = document.querySelectorAll('.settings-nav-link');
            const sections = document.querySelectorAll('.settings-section');
            
            navLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    
                    // Remove active class from all links
                    navLinks.forEach(l => l.classList.remove('active'));
                    
                    // Add active class to clicked link
                    this.classList.add('active');
                    
                    // Hide all sections
                    sections.forEach(section => {
                        section.style.display = 'none';
                    });
                    
                    // Show selected section
                    const sectionId = this.getAttribute('href').substring(1);
                    const section = document.getElementById(sectionId);
                    if (section) {
                        section.style.display = 'block';
                        section.scrollIntoView({ behavior: 'smooth' });
                    }
                });
            });
        });
    </script>
@endsection
