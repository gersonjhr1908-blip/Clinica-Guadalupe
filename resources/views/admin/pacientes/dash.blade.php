@extends('admin.layout') {{-- Usamos la misma plantilla para mantener estilo, pero podemos crear una separada después si quieres. --}}

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Bienvenido, {{ Auth::user()->nombres }}!</h2>
        <a href="{{ route('paciente.solicitar-cita') }}" class="btn btn-success">Solicitar Cita</a>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Mis Datos</h5>
                    <p><strong>DNI:</strong> {{ Auth::user()->dni }}</p>
                    <p><strong>Fecha de Nacimiento:</strong> {{ Auth::user()->fecha_nacimiento ? \Carbon\Carbon::parse(Auth::user()->fecha_nacimiento)->format('d/m/Y') : '-' }}</p>
                    <p><strong>Género:</strong> {{ Auth::user()->genero == 'M' ? 'Masculino' : (Auth::user()->genero == 'F' ? 'Femenino' : 'Otro') }}</p>
                    <p><strong>Teléfono:</strong> {{ Auth::user()->telefono }}</p>
                    <p><strong>Dirección:</strong> {{ Auth::user()->direccion }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Estadísticas</h5>
                    <p><strong>Citas totales:</strong> {{ $citas->count() }}</p>
                    <p><strong>Citas programadas:</strong> {{ $citas->where('estado', 'programada')->count() }}</p>
                    <p><strong>Citas completadas:</strong> {{ $citas->where('estado', 'completada')->count() }}</p>
                    <p><strong>Citas canceladas:</strong> {{ $citas->where('estado', 'cancelada')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    <h3>Mis Citas</h3>
    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Doctor</th>
                    <th>Especialidad</th>
                    <th>Consultorio</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                        <td>{{ $cita->doctor->nombres }} {{ $cita->doctor->apellidos }}</td>
                        <td>{{ $cita->doctor->especialidad }}</td>
                        <td>{{ $cita->consultorio->numero }}</td>
                        <td>{{ $cita->motivo ?: '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $cita->estado === 'programada' ? 'warning' : ($cita->estado === 'completada' ? 'success' : 'danger') }}">
                                {{ ucfirst($cita->estado) }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No tienes citas programadas. <a href="{{ route('paciente.solicitar-cita') }}">Solicita una ahora</a>.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection