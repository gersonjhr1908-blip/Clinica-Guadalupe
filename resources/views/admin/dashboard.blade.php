@extends('admin.layout')

@section('title', 'Dashboard - Administrador')

@section('content')
    <div class="row mb-4">
        <!-- Tarjetas estadísticas -->
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Pacientes</h6>
                        <h3 class="mb-0">{{ $totalPacientes }}</h3>
                    </div>
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-users text-primary fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Doctores</h6>
                        <h3 class="mb-0">{{ $totalDoctores }}</h3>
                    </div>
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-user-md text-success fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Citas Hoy</h6>
                        <h3 class="mb-0">{{ $citasHoje }}</h3>
                    </div>
                    <div class="bg-info bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-calendar-check text-info fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Pendientes</h6>
                        <h3 class="mb-0">{{ $citasPendientes }}</h3>
                    </div>
                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle">
                        <i class="fas fa-clock text-warning fa-lg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Gráfico de especialidades -->
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>
                        Doctores por Especialidad
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="especialidadesChart" height="200"></canvas>
                </div>
            </div>
        </div>

        <!-- Gráfico de citas mensuales -->
        <div class="col-md-6">
            <div class="card card-dashboard">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-chart-bar text-primary me-2"></i>
                        Citas por Mes
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="citasChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <!-- Últimas citas -->
        <div class="col-12">
            <div class="card card-dashboard">
                <div class="card-header bg-white">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-calendar-check text-info me-2"></i>
                        Próximas Citas
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Doctor</th>
                                    <th>Especialidad</th>
                                    <th>Fecha</th>
                                    <th>Hora</th>
                                    <th>Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($proximasCitas as $cita)
                                    <tr>
                                        <td>{{ $cita->user->nombres }} {{ $cita->user->apellidos }}</td>
                                        <td>{{ $cita->doctor->nombres }} {{ $cita->doctor->apellidos }}</td>
                                        <td>{{ $cita->doctor->especialidad }}</td>
                                        <td>{{ $cita->fecha_hora->format('d/m/Y') }}</td>
                                        <td>{{ $cita->fecha_hora->format('H:i') }}</td>
                                        <td>
                                            <a href="{{ route('admin.citas.edit', $cita->id) }}" class="btn btn-sm btn-primary">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">No hay citas próximas</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Gráfico de especialidades
        const especialidadesCtx = document.getElementById('especialidadesChart').getContext('2d');
        new Chart(especialidadesCtx, {
            type: 'doughnut',
            data: {
                labels: @json($especialidadesData->keys()),
                datasets: [{
                    data: @json($especialidadesData->values()),
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF', '#FF9F40'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Gráfico de citas mensuales
        const citasCtx = document.getElementById('citasChart').getContext('2d');
        new Chart(citasCtx, {
            type: 'bar',
            data: {
                labels: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
                datasets: [{
                    label: 'Citas por mes',
                    data: @json($citasMensuales),
                    backgroundColor: 'rgba(33, 150, 243, 0.7)',
                    borderColor: 'rgba(33, 150, 243, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
@endsection