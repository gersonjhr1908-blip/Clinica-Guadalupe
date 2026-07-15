@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Solicitar Cita</h2>
        <a href="{{ route('paciente.dashboard') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('paciente.guardar-cita') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="doctor_id" class="form-label">Doctor</label>
                    <select class="form-control" id="doctor_id" name="doctor_id" required>
                        <option value="">Seleccione un doctor</option>
                        @foreach($doctores as $doctor)
                            <option value="{{ $doctor->id }}">
                                {{ $doctor->nombres }} {{ $doctor->apellidos }} - {{ $doctor->especialidad }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="consultorio_id" class="form-label">Consultorio</label>
                    <select class="form-control" id="consultorio_id" name="consultorio_id" required>
                        <option value="">Seleccione un consultorio</option>
                        @foreach($consultorios as $consultorio)
                            <option value="{{ $consultorio->id }}">
                                {{ $consultorio->numero }} - {{ $consultorio->descripcion ?: 'Sin descripción' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="fecha_hora" class="form-label">Fecha y Hora</label>
                    <input type="datetime-local" class="form-control" id="fecha_hora" name="fecha_hora" required>
                </div>

                <div class="mb-3">
                    <label for="motivo" class="form-label">Motivo de la consulta</label>
                    <textarea class="form-control" id="motivo" name="motivo" rows="3" placeholder="Describa brevemente su motivo de consulta..."></textarea>
                </div>

                <button type="submit" class="btn btn-primary">Solicitar Cita</button>
            </form>
        </div>
    </div>
@endsection