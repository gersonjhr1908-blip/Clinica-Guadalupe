<!DOCTYPE html>
<html lang="es">
<head>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clínica Guadalupe - Admin')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- ✅ Token CSRF -->
    <style>
        :root {
            --sidebar-bg: #2c3e50;
            --sidebar-hover: #34495e;
            --sidebar-active: #3498db;
            --main-bg: #f8f9fa;
            --text-light: #ecf0f1;
            --border-color: #dee2e6;
        }
        
        body {
            background-color: var(--main-bg);
            color: #2c3e50;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding-top: 0;
            margin: 0;
        }
        
        .wrapper {
            display: flex;
            width: 100%;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 250px;
            background-color: var(--sidebar-bg);
            color: var(--text-light);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        
        .sidebar-brand {
            padding: 1.5rem 1rem;
            background-color: rgba(0,0,0,0.2);
            border-bottom: 1px solid var(--border-color);
        }
        
        .sidebar-nav {
            padding: 1rem 0;
        }
        
        .sidebar-nav a {
            color: var(--text-light);
            text-decoration: none;
            display: block;
            padding: 0.75rem 1.5rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav a:hover {
            background-color: var(--sidebar-hover);
            border-left-color: var(--sidebar-active);
        }
        
        .sidebar-nav a.active {
            background-color: var(--sidebar-active);
            border-left-color: #fff;
        }
        
        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 2rem;
            min-height: 100vh;
        }
        
        .navbar-top {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 2rem;
            margin-bottom: 2rem;
            border-radius: 8px;
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid var(--sidebar-active);
            margin-bottom: 1rem;
        }
        
        .card-dashboard {
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border: none;
        }
    </style>
</head>
<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand">
                <h5 class="mb-0">
                    <i class="fas fa-clinic-medical me-2"></i>
                    Clínica Guadalupe
                </h5>
            </div>
            <nav class="sidebar-nav">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                </a>
                <a href="{{ route('admin.doctores') }}" class="{{ request()->routeIs('admin.doctores') ? 'active' : '' }}">
                    <i class="fas fa-user-md me-2"></i> Doctores
                </a>
                <a href="{{ route('admin.pacientes') }}" class="{{ request()->routeIs('admin.pacientes') ? 'active' : '' }}">
                    <i class="fas fa-users me-2"></i> Pacientes
                </a>
                <a href="{{ route('admin.citas') }}" class="{{ request()->routeIs('admin.citas') ? 'active' : '' }}">
                    <i class="fas fa-calendar-check me-2"></i> Citas
                </a>
                <a href="{{ route('admin.consultorios') }}" class="{{ request()->routeIs('admin.consultorios') ? 'active' : '' }}">
                    <i class="fas fa-building me-2"></i> Consultorios
                </a>
                <hr class="mx-3 mt-3 mb-1" style="border-color: var(--border-color);">
                <form action="{{ route('logout') }}" method="POST" class="mx-3 mt-2">
                    @csrf <!-- ✅ Token CSRF en el formulario de logout -->
                    <button type="submit" class="btn btn-outline-light w-100 text-start">
                        <i class="fas fa-sign-out-alt me-2"></i> Cerrar sesión
                    </button>
                </form>
            </nav>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Top Navbar -->
            <div class="navbar-top">
                <div class="d-flex justify-content-between align-items-center">
                    <h1 class="h4 mb-0">@yield('title', 'Dashboard')</h1>
                    <span class="text-muted">
                        Bienvenido, {{ Auth::user()->nombres ?? Auth::user()->name }}
                    </span>
                </div>
            </div>

            <!-- Page Content -->
            @yield('content')
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>