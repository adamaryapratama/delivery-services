<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }}</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR */
        .sidebar {
            width: 240px;
            background: #343a40;
            color: white;
            transition: width 0.3s ease;
            overflow: hidden;
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar .nav-link {
            color: #cfd3d8;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar .nav-link i {
            font-size: 18px;
        }

        .sidebar .nav-link span {
            transition: opacity 0.2s;
            white-space: nowrap;
        }

        .sidebar.collapsed .nav-link span {
            opacity: 0;
            pointer-events: none;
        }

        .sidebar.collapsed h4 {
            opacity: 0;
        }

        /* CONTENT WRAPPER */
        .content-wrapper {
            flex-grow: 1;
            background: #f8f9fa;
        }

        .content {
            padding: 20px;
        }
        .submenu-arrow {
            transition: transform 0.3s;
        }

        .submenu-open .submenu-arrow {
            transform: rotate(180deg);
        }

        .submenu-list a {
            font-size: 14px;
        }

    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <nav id="sidebar" class="sidebar d-flex flex-column p-3">
        <h4 class="text-white mb-3">Admin Panel</h4>

        <ul class="nav nav-pills flex-column mb-auto">

            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('dashboard') }}"
                class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <!-- SUBMENU SKU -->
            <li class="nav-item">
                <button class="nav-link d-flex align-items-center justify-content-between w-100 text-start submenu-toggle"
                        data-bs-target="#submenuSKU">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-boxes"></i>
                        <span>SKU</span>
                    </div>
                    <i class="bi bi-chevron-down submenu-arrow"></i>
                </button>

                <ul id="submenuSKU" class="nav flex-column ms-4 submenu-list" style="display: none;">
                    <li>
                        <a href="#"
                        class="nav-link {{ request()->is('skus*') ? 'active' : '' }}">
                            <i class="bi bi-box"></i>
                            <span>SKU Tunggal</span>
                        </a>
                    </li>

                    <li>
                        <a href="#"
                        class="nav-link {{ request()->is('sku-paket*') ? 'active' : '' }}">
                            <i class="bi bi-collection"></i>
                            <span>SKU Paket</span>
                        </a>
                    </li>
                </ul>
            </li>

            <!-- USER MANAGEMENT (Superadmin Only) -->
            @if(auth()->user()->role === 'superadmin')
            <li>
                <a href="{{ route('users.index') }}"
                class="nav-link {{ request()->is('users*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i>
                    <span>User Management</span>
                </a>
            </li>
            @endif
        </ul>

        <hr>

        <div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-outline-light btn-sm w-100">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </nav>


    <!-- MAIN CONTENT -->
    <div class="content-wrapper">

        <!-- TOP NAVBAR -->
        <nav class="navbar navbar-light bg-white border-bottom px-3 d-flex align-items-center">
            <button id="toggleSidebar" class="btn btn-outline-secondary me-3">
                <i class="bi bi-list"></i>
            </button>

            <span class="navbar-brand mb-0 h5">Hi, {{ auth()->user()->name }}</span>
        </nav>

        <!-- PAGE CONTENT -->
        <div class="content">
            @yield('content')
        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Sidebar Toggle Script -->
    <script>
        // Sidebar collapse
        const sidebar = document.getElementById('sidebar');
        const toggleBtn = document.getElementById('toggleSidebar');
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('collapsed');
        });
    
        // Submenu toggles
        document.querySelectorAll(".submenu-toggle").forEach(btn => {
            btn.addEventListener("click", () => {
                const target = document.querySelector(btn.dataset.bsTarget);
                const arrow = btn.querySelector(".submenu-arrow");
    
                const isOpen = target.style.display === "block";
    
                // close all other submenus
                document.querySelectorAll(".submenu-list").forEach(list => list.style.display = "none");
                document.querySelectorAll(".submenu-arrow").forEach(a => a.style.transform = "rotate(0)");
    
                if (!isOpen) {
                    target.style.display = "block";
                    arrow.style.transform = "rotate(180deg)";
                }
            });
        });
    </script>    

</body>
</html>
