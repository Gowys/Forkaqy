<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forkaqy Admin | @yield('title')</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

    <!-- Custom CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #B31A1A;
            --primary-light: #E74C3C;
            --primary-dark: #7B0C00;
            --secondary-color: #FFFFFF;
            --text-dark: #2C3E50;
            --text-light: #ECF0F1;
            --bg-light: #F8F9FA;
            --border-color: #E0E0E0;
            --sidebar-width: 280px;
            --topbar-height: 60px;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Sidebar */
        #sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            background: var(--primary-color);
            color: var(--secondary-color);
            box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            transition: all 0.3s;
        }

        .sidebar-header {
            padding: 20px;
            background: var(--primary-dark);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            height: var(--topbar-height);
            display: flex;
            align-items: center;
        }

        .sidebar-menu {
            padding: 20px 0;
            height: calc(100vh - var(--topbar-height));
            overflow-y: auto;
        }

        .sidebar-menu li {
            margin: 5px 15px;
            border-radius: 6px;
            transition: all 0.3s;
        }

        .sidebar-menu li:hover {
            background: var(--primary-light);
        }

        .sidebar-menu li.active {
            background: var(--primary-light);
            position: relative;
        }

        .sidebar-menu li.active::after {
            content: '';
            position: absolute;
            right: 0;
            top: 0;
            height: 100%;
            width: 3px;
            background: var(--secondary-color);
        }

        .sidebar-menu li a {
            color: var(--secondary-color);
            text-decoration: none;
            padding: 12px 15px;
            display: flex;
            align-items: center;
            font-weight: 500;
        }

        .sidebar-menu li i {
            width: 24px;
            text-align: center;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Main Content */
        #content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            min-height: 100vh;
            transition: all 0.3s;
        }

        /* Top Bar */
        .topbar {
            background: var(--secondary-color);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 15px 25px;
            margin: -25px -25px 25px -25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .page-title h2 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0;
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-profile img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            margin-right: 10px;
            object-fit: cover;
        }

        /* Cards */
        .admin-card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            margin-bottom: 25px;
            transition: all 0.3s;
            background: var(--secondary-color);
        }

        .admin-card:hover {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-3px);
        }

        .card-header {
            background: var(--primary-color);
            color: var(--secondary-color);
            border-radius: 10px 10px 0 0 !important;
            padding: 15px 20px;
            font-weight: 600;
            border: none;
        }

        .card-body {
            padding: 20px;
        }

        /* Buttons */
        .btn-forkaqy {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-forkaqy:hover {
            background-color: var(--primary-light);
            color: white;
            transform: translateY(-2px);
        }

        .btn-outline-forkaqy {
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
            background: transparent;
        }

        .btn-outline-forkaqy:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Tables */
        .table th {
            background-color: var(--primary-color);
            color: white;
            font-weight: 500;
            padding: 12px 15px;
        }

        .table td {
            padding: 12px 15px;
            vertical-align: middle;
        }

        /* Form Elements */
        .form-control,
        .form-select {
            border-radius: 6px;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.25rem rgba(179, 26, 26, 0.25);
        }

        /* Badges */
        .badge-forkaqy {
            background: var(--primary-light);
            color: white;
            padding: 5px 10px;
            border-radius: 20px;
            font-weight: 500;
        }

        /* Responsive */
        @media (max-width: 768px) {
            #sidebar {
                margin-left: -280px;
            }

            #sidebar.active {
                margin-left: 0;
            }

            #content {
                margin-left: 0;
            }

            .sidebar-toggle {
                display: block !important;
            }
        }

        /* Dropdown account */
        .user-profile {
            cursor: pointer;
            transition: all 0.3s;
        }

        .user-profile:hover {
            opacity: 0.8;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .dropdown-item {
            padding: 8px 15px;
            transition: all 0.2s;
        }

        .dropdown-item:hover {
            background-color: #f8f9fa;
            color: var(--primary-color);
        }

        /* Custom Modal Styles */
        #changePasswordModal .modal-content {
            border-radius: 10px;
            overflow: hidden;
        }

        #changePasswordModal .modal-header {
            border-bottom: 2px solid rgba(255, 255, 255, 0.1);
        }

        #changePasswordModal .input-group-text {
            border-right: none;
        }

        #changePasswordModal .form-control {
            border-left: none;
            padding: 10px 15px;
        }

        #changePasswordModal .form-control:focus {
            box-shadow: 0 0 0 0.25rem rgba(179, 26, 26, 0.15);
            border-color: #ced4da;
        }

        #changePasswordModal .btn-outline-danger:hover {
            color: #fff;
            background-color: #B31A1A;
        }

        /* Password toggle button */
        #changePasswordModal .toggle-password {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            transition: all 0.3s;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <div id="sidebar">
        <div class="sidebar-header">
            @if ($logoSetting && $logoSetting->logo_path)
                <img src="{{ asset('storage/' . $logoSetting->logo_path) }}" alt="Forkaqy Logo" style="height: 30px;">
            @else
                <img src="{{ asset('images/default-logo.png') }}" alt="Default Logo" style="height: 30px;">
            @endif
        </div>
        <ul class="sidebar-menu list-unstyled">
            <li class="{{ request()->is('admin') ? 'active' : '' }}">
                <a href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/navigation') ? 'active' : '' }}">
                <a href="{{ route('admin.navigation') }}">
                    <i class="fas fa-bars"></i>
                    <span>Logo Setting</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/landing-page') ? 'active' : '' }}">
                <a href="{{ route('admin.landing-page') }}">
                    <i class="fas fa-home"></i>
                    <span>Landing Page</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/about') ? 'active' : '' }}">
                <a href="{{ route('admin.about') }}">
                    <i class="fas fa-info-circle"></i>
                    <span>About</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/category') ? 'active' : '' }}">
                <a href="{{ route('admin.category') }}">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Category</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/musthaveitem') ? 'active' : '' }}">
                <a href="{{ route('admin.musthaveitem') }}">
                    <i class="fas fa-shopping-bag"></i>
                    <span>Must Have Item</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/faq') ? 'active' : '' }}">
                <a href="{{ route('admin.faq') }}">
                    <i class="fas fa-question-circle"></i>
                    <span>FAQ</span>
                </a>
            </li>
            <li class="{{ request()->is('admin/contact-us') ? 'active' : '' }}">
                <a href="{{ route('admin.contact-us') }}">
                    <i class="fas fa-envelope"></i>
                    <span>Contact Us</span>
                </a>
            </li>
            {{-- <li>
                <a href="#" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                    <i class="fas fa-key"></i>
                    <span>Change Password</span>
                </a>
            </li> --}}
            {{-- <li>
                <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </li> --}}
        </ul>
    </div>

    <!-- Change Password Modal -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <!-- Modal Header -->
                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title fs-5 fw-bold" id="changePasswordModalLabel">
                        <i class="fas fa-key me-2"></i>Change Password
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"
                        aria-label="Close"></button>
                </div>

                <!-- Modal Body -->
                <form action="{{ route('admin.password.change') }}" method="POST">
                    @csrf
                    <div class="modal-body bg-white">
                        <!-- Current Password -->
                        <div class="mb-4">
                            <label for="current_password" class="form-label fw-medium text-dark">Current
                                Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-danger"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" id="current_password"
                                    name="current_password" required placeholder="Enter current password">
                                <button class="btn btn-outline-danger toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <!-- New Password -->
                        <div class="mb-4">
                            <label for="new_password" class="form-label fw-medium text-dark">New Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-danger"></i>
                                </span>
                                <input type="password" class="form-control border-start-0" id="new_password"
                                    name="new_password" required placeholder="Enter new password">
                                <button class="btn btn-outline-danger toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="form-text text-muted small mt-1">Minimum 8 characters</div>
                        </div>

                        <!-- Confirm New Password -->
                        <div class="mb-4">
                            <label for="new_password_confirmation" class="form-label fw-medium text-dark">Confirm New
                                Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light">
                                    <i class="fas fa-lock text-danger"></i>
                                </span>
                                <input type="password" class="form-control border-start-0"
                                    id="new_password_confirmation" name="new_password_confirmation" required
                                    placeholder="Confirm new password">
                                <button class="btn btn-outline-danger toggle-password" type="button">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Footer -->
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Cancel
                        </button>
                        <button type="submit" class="btn btn-danger px-4">
                            <i class="fas fa-save me-2"></i>Update Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Bar -->
        <div class="topbar">
            <button class="btn btn-sm d-md-none sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="page-title">
                <h2>@yield('title')</h2>
            </div>
            <div class="user-profile dropdown">
                <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle"
                    id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ asset('images/logo.png') }}" alt="Admin" class="rounded-circle me-2"
                        width="40" height="40">
                    <div>
                        <div class="fw-bold">Admin User</div>
                        <small class="text-muted">Super Admin</small>
                    </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#" data-bs-toggle="modal"
                            data-bs-target="#changePasswordModal">
                            <i class="fas fa-key me-2"></i> Change Password
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item" href="#" onclick="confirmLogout()">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </a>
                        <form id="logout-form" action="{{ route('admin.logout') }}" method="POST"
                            style="display: none;">
                            @csrf
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Content -->
        @yield('content')
    </div>

    <!-- JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    {{-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> --}}
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    {{-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script> --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>

    <script>
        // Configure Toastr defaults
        toastr.options = {
            "closeButton": true,
            "debug": false,
            "newestOnTop": true,
            "progressBar": true,
            "positionClass": "toast-top-right",
            "preventDuplicates": false,
            "onclick": null,
            "showDuration": "300",
            "hideDuration": "1000",
            "timeOut": "5000",
            "extendedTimeOut": "1000",
            "showEasing": "swing",
            "hideEasing": "linear",
            "showMethod": "fadeIn",
            "hideMethod": "fadeOut"
        };
    </script>

    <script>
        // Toggle sidebar on mobile
        $('.sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('active');
        });

        // Initialize DataTables
        $(document).ready(function() {
            // Handle semua DataTables di halaman
            $('.data-table').each(function() {
                var tableId = $(this).attr('id');

                if ($.fn.DataTable.isDataTable('#' + tableId)) {
                    $('#' + tableId).DataTable().destroy();
                }

                $('#' + tableId).DataTable({
                    responsive: true,
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search...",
                    }
                });
            });

            // Highlight active menu item
            const current = location.pathname;
            $('.sidebar-menu li a').each(function() {
                const $this = $(this);
                if ($this.attr('href') === current) {
                    $this.parent().addClass('active');
                }
            });
        });
    </script>

    <script>
        // Toggle sidebar on mobile
        $('.sidebar-toggle').click(function() {
            $('#sidebar').toggleClass('active');
        });

        // Initialize DataTables
        $(document).ready(function() {
            // Setup AJAX headers dengan CSRF token
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $('.data-table').DataTable({
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                }
            });

            // Highlight active menu item
            const current = location.pathname;
            $('.sidebar-menu li a').each(function() {
                const $this = $(this);
                if ($this.attr('href') === current) {
                    $this.parent().addClass('active');
                }
            });
        });

        // Toggle password visibility for all password fields
        document.querySelectorAll('.toggle-password').forEach(function(button) {
            button.addEventListener('click', function() {
                const input = this.previousElementSibling;
                const icon = this.querySelector('i');

                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.remove('fa-eye');
                    icon.classList.add('fa-eye-slash');
                } else {
                    input.type = 'password';
                    icon.classList.remove('fa-eye-slash');
                    icon.classList.add('fa-eye');
                }
            });
        });

        // function confirmLogout() {
        //     Swal.fire({
        //         title: 'Are you sure?',
        //         text: "You will be logged out of the system!",
        //         icon: 'warning',
        //         showCancelButton: true,
        //         confirmButtonColor: '#B31A1A',
        //         cancelButtonColor: '#6c757d',
        //         confirmButtonText: 'Yes, logout!'
        //     }).then((result) => {
        //         if (result.isConfirmed) {
        //             document.getElementById('logout-form').submit();
        //         }
        //     });
        // }

        function confirmLogout() {
            // Create custom modal elements
            const modal = document.createElement('div');
            modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        justify-content: center;
        align-items: center;
        z-index: 9999;
        animation: fadeIn 0.3s ease-out;
    `;

            const modalContent = document.createElement('div');
            modalContent.style.cssText = `
        background: white;
        padding: 2rem;
        border-radius: 10px;
        width: 90%;
        max-width: 400px;
        text-align: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    `;

            modalContent.innerHTML = `
        <i class="fas fa-sign-out-alt" style="font-size:3rem;color:#B31A1A;margin-bottom:1rem"></i>
        <h3 style="color:#333;margin-bottom:1rem">Confirm Logout</h3>
        <p style="color:#666;margin-bottom:2rem">Are you sure you want to logout?</p>
        <div style="display:flex;justify-content:center;gap:1rem">
            <button id="cancelLogout" style="
                padding: 0.5rem 1.5rem;
                background: #f0f0f0;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.3s;
            ">Cancel</button>
            <button id="confirmLogout" style="
                padding: 0.5rem 1.5rem;
                background: #B31A1A;
                color: white;
                border: none;
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.3s;
            ">Logout</button>
        </div>
    `;

            modal.appendChild(modalContent);
            document.body.appendChild(modal);

            // Add animations
            const style = document.createElement('style');
            style.textContent = `
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes fadeOut {
            from { opacity: 1; }
            to { opacity: 0; }
        }
        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        #confirmLogout:hover {
            background: #8a0000 !important;
            box-shadow: 0 4px 8px rgba(179, 26, 26, 0.3) !important;
        }
    `;
            document.head.appendChild(style);

            // Handle button clicks
            return new Promise((resolve) => {
                modalContent.querySelector('#confirmLogout').addEventListener('click', () => {
                    modal.style.animation = 'fadeOut 0.2s ease-in';
                    setTimeout(() => {
                        document.body.removeChild(modal);
                        document.head.removeChild(style);
                        document.getElementById('logout-form').submit();
                    }, 200);
                });

                modalContent.querySelector('#cancelLogout').addEventListener('click', () => {
                    modal.style.animation = 'fadeOut 0.2s ease-in';
                    setTimeout(() => {
                        document.body.removeChild(modal);
                        document.head.removeChild(style);
                        resolve(false);
                    }, 200);
                });
            });
        }
    </script>

    @yield('scripts')
</body>

</html>
