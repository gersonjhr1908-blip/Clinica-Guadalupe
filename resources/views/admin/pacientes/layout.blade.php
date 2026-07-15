<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Clínica Guadalupe - Paciente')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
      <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- ✅ Token CSRF -->
      <style>
        :root {
            --patient-bg: #f8f9fa;
            --patient-header: #28a745;
            --patient-sidebar: #28a745;
            --patient-hover: #218838;
            --patient-active: #1e7e34;
        }
        
        body {
            background-color: var(--patient-bg);
            color: #2c3e50;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .patient-header {
            background-color: var(--patient-header);
            color: white;
        }
        
        .patient-sidebar {
            width: 220px;
            height: 100vh;
            background-color: var(--patient-sidebar);
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 3rem;
            z-index: 1000;
        }
        
        .patient-sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 0.8rem 1.5rem;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .patient-sidebar a:hover {
            background-color: var(--patient-hover);
            border-left-color: white;
        }
        
        .patient-sidebar a.active {
            background-color: var(--patient-active);
            border-left-color: white;
        }
        
        .content {
            margin-left: 220px;
            padding: 2rem 2rem 0 2rem;
        }
        
        .patient-card {
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: transform 0.2s ease;
        }
        
        .patient-card:hover {
            transform: translateY(-5px);
        }
        
        .stats-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-left: 4px solid var(--patient-header);
        }
    </style>
</head>
<body>
    <!-- Header -->
    <nav class="navbar patient-header navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand text-white" href="{{ route('paciente.dashboard') }}">
                <i class="fas fa-clinic-medical me-2"></i>
                Clínica Guadalupe - Paciente
            </a>
            <div class="navbar-nav ms-auto">
                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light">
                        <i class="fas fa-sign-out-alt me-1"></i> Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <div class="patient-sidebar">
        <nav class="sidebar-nav">
            <a href="{{ route('paciente.dashboard') }}" class="{{ request()->routeIs('paciente.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt me-2"></i> Dashboard
            </a>
            <a href="{{ route('paciente.solicitar-cita') }}" class="{{ request()->routeIs('paciente.solicitar-cita') ? 'active' : '' }}">
                <i class="fas fa-calendar-plus me-2"></i> Solicitar Cita
            </a>
        </nav>
    </div>

    <!-- Contenido principal -->
    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>