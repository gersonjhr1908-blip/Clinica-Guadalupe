@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Doctores</h2>
        <a href="{{ route('admin.doctores.create') }}" class="btn btn-primary">Agregar Doctor</a>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>Especialidad</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($doctores as $doctor)
                    <tr>
                        <td>{{ $doctor->nombres }} {{ $doctor->apellidos }}</td>
                        <td>{{ $doctor->especialidad }}</td>
                        <td>{{ $doctor->dni }}</td>
                        <td>{{ $doctor->email }}</td>
                        <td>{{ $doctor->telefono }}</td>
                        <td>
                            <a href="{{ route('admin.doctores.edit', $doctor->id) }}" class="btn btn-sm btn-info">Editar</a>
                            <form action="{{ route('admin.doctores.destroy', $doctor->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No hay doctores registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection