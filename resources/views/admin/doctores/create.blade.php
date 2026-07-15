@extends('admin.layout')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Agregar Doctor</h2>
        <a href="{{ route('admin.doctores') }}" class="btn btn-secondary">Volver</a>
    </div>

    <div class="row">
        <div class="col-md-8">
            <form action="{{ route('admin.doctores.store') }}" method="POST">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" class="form-control" id="dni" name="dni" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="licencia_medica" class="form-label">Licencia Médica</label>
                            <input type="text" class="form-control" id="licencia_medica" name="licencia_medica" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" class="form-control" id="nombres" name="nombres" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" class="form-control" id="apellidos" name="apellidos" required>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" class="form-control" id="telefono" name="telefono" required>
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="especialidad" class="form-label">Especialidad</label>
                    <select class="form-control" id="especialidad" name="especialidad" required>
                        <option value="">Seleccione una especialidad</option>
                        <option value="Cardiología">Cardiología</option>
                        <option value="Dermatología">Dermatología</option>
                        <option value="Endocrinología">Endocrinología</option>
                        <option value="Gastroenterología">Gastroenterología</option>
                        <option value="Ginecología">Ginecología</option>
                        <option value="Hematología">Hematología</option>
                        <option value="Infectología">Infectología</option>
                        <option value="Neurología">Neurología</option>
                        <option value="Oftalmología">Oftalmología</option>
                        <option value="Ortopedia">Ortopedia</option>
                        <option value="Otorrinolaringología">Otorrinolaringología</option>
                        <option value="Pediatría">Pediatría</option>
                        <option value="Psiquiatría">Psiquiatría</option>
                        <option value="Radiología">Radiología</option>
                        <option value="Urología">Urología</option>
                        <option value="Medicina General">Medicina General</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Guardar Doctor</button>
            </form>
        </div>
    </div>
@endsection