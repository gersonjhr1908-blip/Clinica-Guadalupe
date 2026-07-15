@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Citas</h2>
        <a href="#" class="btn btn-success">Nueva Cita</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Paciente</th>
                    <th>Doctor</th>
                    <th>Consultorio</th>
                    <th>Fecha y Hora</th>
                    <th>Motivo</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($citas as $cita)
                    <tr>
                        <td>{{ $cita->user->nombres }} {{ $cita->user->apellidos }}</td>
                        <td>{{ $cita->doctor->nombres }} {{ $cita->doctor->apellidos }}</td>
                        <td>{{ $cita->consultorio->numero }}</td>
                        <td>{{ $cita->fecha_hora->format('d/m/Y H:i') }}</td>
                        <td>{{ $cita->motivo ?: '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $cita->estado === 'programada' ? 'warning' : ($cita->estado === 'completada' ? 'success' : 'danger') }}">
                                {{ ucfirst($cita->estado) }}
                            </span>
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-info">Ver</a>
                            <a href="#" class="btn btn-sm btn-warning">Editar</a>
                            <a href="#" class="btn btn-sm btn-danger">Eliminar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No hay citas registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection