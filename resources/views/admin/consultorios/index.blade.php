@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Consultorios</h2>
        <a href="#" class="btn btn-primary">Agregar Consultorio</a>
        <a href="{{ route('admin.doctores.create') }}" class="btn btn-primary">Agregar Doctor</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Número</th>
                    <th>Descripción</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($consultorios as $consultorio)
                    <tr>
                        <td>{{ $consultorio->numero }}</td>
                        <td>{{ $consultorio->descripcion ?: '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $consultorio->activo ? 'success' : 'danger' }}">
                                {{ $consultorio->activo ? 'Activo' : 'Inactivo' }}
                            </span>
                        </td>
                        <td>
                            <a href="#" class="btn btn-sm btn-info">Editar</a>
                            <a href="#" class="btn btn-sm btn-danger">Eliminar</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No hay consultorios registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection