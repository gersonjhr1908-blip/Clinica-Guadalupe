@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Pacientes</h2>
        <a href="{{ route('admin.pacientes.create') }}" class="btn btn-primary">Agregar Paciente</a>
    </div>

    <!-- Filtros y búsqueda -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="input-group">
                <span class="input-group-text"><i class="fas fa-search"></i></span>
                <input type="text" class="form-control" id="searchPacientes" placeholder="Buscar paciente...">
            </div>
        </div>
        <div class="col-md-3">
            <select class="form-select" id="filtroGenero">
                <option value="">Todos los géneros</option>
                <option value="M">Masculino</option>
                <option value="F">Femenino</option>
                <option value="Otro">Otro</option>
            </select>
        </div>
        <div class="col-md-3">
            <input type="date" class="form-control" id="filtroFecha">
        </div>
    </div>

    <!-- Tabla -->
    <div class="table-responsive">
        <table class="table table-bordered table-hover" id="tablaPacientes">
            <thead class="table-dark">
                <tr>
                    <th>Nombre</th>
                    <th>DNI</th>
                    <th>Email</th>
                    <th>Teléfono</th>
                    <th>Dirección</th>
                    <th>Fecha Nac.</th>
                    <th>Género</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pacientes as $paciente)
                    <tr data-nombre="{{ strtolower($paciente->nombres . ' ' . $paciente->apellidos) }}"
                        data-dni="{{ $paciente->dni }}"
                        data-genero="{{ $paciente->genero }}"
                        data-fecha="{{ $paciente->fecha_nacimiento }}">
                        <td>{{ $paciente->nombres }} {{ $paciente->apellidos }}</td>
                        <td>{{ $paciente->dni }}</td>
                        <td>{{ $paciente->email }}</td>
                        <td>{{ $paciente->telefono }}</td>
                        <td>{{ $paciente->direccion }}</td>
                        <td>{{ $paciente->fecha_nacimiento ? \Carbon\Carbon::parse($paciente->fecha_nacimiento)->format('d/m/Y') : '-' }}</td>
                        <td>{{ $paciente->genero == 'M' ? 'Masculino' : ($paciente->genero == 'F' ? 'Femenino' : 'Otro') }}</td>
                        <td>
                            <a href="{{ route('admin.pacientes.edit', $paciente->id) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.pacientes.destroy', $paciente->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" 
                                    onclick="return confirm('¿Estás seguro de eliminar a {{ $paciente->nombres }}?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">No hay pacientes registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        // Filtros en tiempo real
        document.getElementById('searchPacientes').addEventListener('keyup', function() {
            filterTable('searchPacientes', 'tablaPacientes', 'nombre');
        });

        document.getElementById('filtroGenero').addEventListener('change', function() {
            filterTable('filtroGenero', 'tablaPacientes', 'genero');
        });

        document.getElementById('filtroFecha').addEventListener('change', function() {
            filterTable('filtroFecha', 'tablaPacientes', 'fecha');
        });

        function filterTable(inputId, tableId, column) {
            const input = document.getElementById(inputId);
            const table = document.getElementById(tableId);
            const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
            const value = input.value.toLowerCase();

            for (let row of rows) {
                const cellValue = row.getAttribute('data-' + column);
                let show = true;

                if (inputId === 'searchPacientes') {
                    show = cellValue.includes(value);
                } else if (inputId === 'filtroGenero') {
                    show = value === '' || cellValue === value;
                } else if (inputId === 'filtroFecha') {
                    show = value === '' || cellValue === value;
                }

                row.style.display = show ? '' : 'none';
            }
        }
    </script>
@endsection