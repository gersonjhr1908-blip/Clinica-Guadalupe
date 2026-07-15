@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Editar Doctor</h2>
        <a href="{{ route('admin.doctores') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.doctores.update', $doctor->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni" value="{{ old('dni', $doctor->dni) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="licencia_medica" class="form-label">Licencia Médica</label>
                            <input type="text" class="form-control" id="licencia_medica" name="licencia_medica" value="{{ old('licencia_medica', $doctor->licencia_medica) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" value="{{ old('nombres', $doctor->nombres) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" value="{{ old('apellidos', $doctor->apellidos) }}" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $doctor->email) }}" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" value="{{ old('telefono', $doctor->telefono) }}" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="especialidad" class="form-label">Especialidad</label>
                    <select class="form-control" id="especialidad" name="especialidad" required>
                        <option value="">Seleccione una especialidad</option>
                        <option value="Cardiología" {{ old('especialidad', $doctor->especialidad) == 'Cardiología' ? 'selected' : '' }}>Cardiología</option>
                        <option value="Dermatología" {{ old('especialidad', $doctor->especialidad) == 'Dermatología' ? 'selected' : '' }}>Dermatología</option>
                        <option value="Endocrinología" {{ old('especialidad', $doctor->especialidad) == 'Endocrinología' ? 'selected' : '' }}>Endocrinología</option>
                        <option value="Gastroenterología" {{ old('especialidad', $doctor->especialidad) == 'Gastroenterología' ? 'selected' : '' }}>Gastroenterología</option>
                        <option value="Ginecología" {{ old('especialidad', $doctor->especialidad) == 'Ginecología' ? 'selected' : '' }}>Ginecología</option>
                        <option value="Hematología" {{ old('especialidad', $doctor->especialidad) == 'Hematología' ? 'selected' : '' }}>Hematología</option>
                        <option value="Infectología" {{ old('especialidad', $doctor->especialidad) == 'Infectología' ? 'selected' : '' }}>Infectología</option>
                        <option value="Neurología" {{ old('especialidad', $doctor->especialidad) == 'Neurología' ? 'selected' : '' }}>Neurología</option>
                        <option value="Oftalmología" {{ old('especialidad', $doctor->especialidad) == 'Oftalmología' ? 'selected' : '' }}>Oftalmología</option>
                        <option value="Ortopedia" {{ old('especialidad', $doctor->especialidad) == 'Ortopedia' ? 'selected' : '' }}>Ortopedia</option>
                        <option value="Otorrinolaringología" {{ old('especialidad', $doctor->especialidad) == 'Otorrinolaringología' ? 'selected' : '' }}>Otorrinolaringología</option>
                        <option value="Pediatría" {{ old('especialidad', $doctor->especialidad) == 'Pediatría' ? 'selected' : '' }}>Pediatría</option>
                        <option value="Psiquiatría" {{ old('especialidad', $doctor->especialidad) == 'Psiquiatría' ? 'selected' : '' }}>Psiquiatría</option>
                        <option value="Radiología" {{ old('especialidad', $doctor->especialidad) == 'Radiología' ? 'selected' : '' }}>Radiología</option>
                        <option value="Urología" {{ old('especialidad', $doctor->especialidad) == 'Urología' ? 'selected' : '' }}>Urología</option>
                        <option value="Medicina General" {{ old('especialidad', $doctor->especialidad) == 'Medicina General' ? 'selected' : '' }}>Medicina General</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Actualizar Doctor</button>
            </form>
        </div>
    </div>
@endsection