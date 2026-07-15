@extends('paciente.layout')

@section('title', 'Mi Panel - Paciente')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Bienvenido, {{ Auth::user()->nombres ?? Auth::user()->name }}!</h1>
        <a href="{{ route('paciente.solicitar-cita') }}" class="btn btn-success">
            <i class="fas fa-calendar-plus me-2"></i>
            Solicitar Cita
        </a>
    </div>

    <div class="row mb-4">
        <div class="col-md-4">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Total Citas</h6>
                        <h3 class="mb-0">{{ $citas->count() }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-calendar-check text-success fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Pendientes</h6>
                        <h3 class="mb-0">{{ $citas->where('estado', 'programada')->count() }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-clock text-warning fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Completadas</h6>
                        <h3 class="mb-0">{{ $citas->where('estado', 'completada')->count() }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-check-circle text-info fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card patient-card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-user-circle text-success me-2"></i>
                        Mis Datos Personales
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-id-card me-2"></i>DNI:</strong> {{ Auth::user()->dni }}</p>
                            <p><strong><i class="fas fa-user me-2"></i>Nombre:</strong> {{ Auth::user()->nombres }} {{ Auth::user()->apellidos }}</p>
                            <p><strong><i class="fas fa-envelope me-2"></i>Email:</strong> {{ Auth::user()->email }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong><i class="fas fa-phone me-2"></i>Teléfono:</strong> {{ Auth::user()->telefono }}</p>
                            <p><strong><i class="fas fa-birthday-cake me-2"></i>Fecha Nacimiento:</strong> 
                                {{ Auth::user()->fecha_nacimiento ? \Carbon\Carbon::parse(Auth::user()->fecha_nacimiento)->format('d/m/Y') : '-' }}</p>
                            <p><strong><i class="fas fa-venus-mars me-2"></i>Género:</strong> 
                                {{ Auth::user()->genero == 'M' ? 'Masculino' : (Auth::user()->genero == 'F' ? 'Femenino' : 'Otro') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card patient-card">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-map-marker-alt text-primary me-2"></i>
                        Dirección
                    </h5>
                </div>
                <div class="card-body">
                    <p class="mb-0">{{ Auth::user()->direccion }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="card patient-card mt-4">
        <div class="card-header bg-white">
            <h5 class="card-title mb-0">
                <i class="fas fa-calendar-check text-info me-2"></i>
                Mis Citas Recientes
            </h5>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Fecha</th>
                            <th>Hora</th>
                            <th>Doctor</th>
                            <th>Especialidad</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($citas as $cita)
                            <tr>
                                <td>{{ $cita->fecha_hora->format('d/m/Y') }}</td>
                                <td>{{ $cita->fecha_hora->format('H:i') }}</td>
                                <td>{{ $cita->doctor->nombres }} {{ $cita->doctor->apellidos }}</td>
                                <td>{{ $cita->doctor->especialidad }}</td>
                                <td>
                                    <span class="badge bg-{{ $cita->estado === 'programada' ? 'warning' : ($cita->estado === 'completada' ? 'success' : 'danger') }}">
                                        {{ ucfirst($cita->estado) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No tienes citas registradas</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection