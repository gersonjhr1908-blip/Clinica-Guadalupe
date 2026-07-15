<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Consultorio;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->role !== 'admin') {
                abort(403, 'Acceso no autorizado.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $totalPacientes = User::where('role', 'paciente')->count();
        $totalDoctores = Doctor::count();
        $totalCitas = Cita::count();
        $citasHoje = Cita::whereDate('fecha_hora', today())->count();
        $citasPendientes = Cita::where('estado', 'programada')->count();

        return view('admin.dashboard', compact(
            'totalPacientes',
            'totalDoctores',
            'totalCitas',
            'citasHoje',
            'citasPendientes'
        ));
    }

    public function doctores()
    {
        $doctores = Doctor::all();
        return view('admin.doctores.index', compact('doctores'));
    }

    public function pacientes()
    {
        $pacientes = User::where('role', 'paciente')->get();
        return view('admin.pacientes.index', compact('pacientes'));
    }

    public function citas()
    {
        $citas = Cita::with(['user', 'doctor', 'consultorio'])->orderBy('fecha_hora', 'desc')->get();
        return view('admin.citas.index', compact('citas'));
    }

    public function consultorios()
    {
        $consultorios = Consultorio::all();
        return view('admin.consultorios.index', compact('consultorios'));
    }

    // Métodos CRUD para Doctores
    public function createDoctor()
    {
        return view('admin.doctores.create');
    }

    public function storeDoctor(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:doctores,dni',
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email|unique:doctores,email',
            'telefono' => 'required',
            'especialidad' => 'required',
            'licencia_medica' => 'required|unique:doctores,licencia_medica'
        ]);

        Doctor::create($request->all());

        return redirect()->route('admin.doctores')->with('success', 'Doctor agregado correctamente.');
    }

    public function editDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        return view('admin.doctores.edit', compact('doctor'));
    }

    public function updateDoctor(Request $request, $id)
    {
        $request->validate([
            'dni' => 'required|unique:doctores,dni,' . $id,
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email|unique:doctores,email,' . $id,
            'telefono' => 'required',
            'especialidad' => 'required',
            'licencia_medica' => 'required|unique:doctores,licencia_medica,' . $id
        ]);

        $doctor = Doctor::findOrFail($id);
        $doctor->update($request->all());

        return redirect()->route('admin.doctores')->with('success', 'Doctor actualizado correctamente.');
    }

    public function destroyDoctor($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return redirect()->route('admin.doctores')->with('success', 'Doctor eliminado correctamente.');
    }
    public function createPaciente()
    {
        return view('admin.pacientes.create');
    }

    public function storePaciente(Request $request)
    {
        $request->validate([
            'dni' => 'required|unique:users,dni',
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email|unique:users,email',
            'telefono' => 'required',
            'direccion' => 'required',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:M,F,Otro'
        ]);

        User::create([
            'name' => $request->nombres . ' ' . $request->apellidos,
            'email' => $request->email,
            'role' => 'paciente',
            'dni' => $request->dni,
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
            'password' => bcrypt('12345678') // Contraseña temporal
        ]);

        return redirect()->route('admin.pacientes')->with('success', 'Paciente agregado correctamente.');
    }

    public function editPaciente($id)
    {
        $paciente = User::findOrFail($id);
        return view('admin.pacientes.edit', compact('paciente'));
    }

    public function updatePaciente(Request $request, $id)
    {
        $request->validate([
            'dni' => 'required|unique:users,dni,' . $id,
            'nombres' => 'required',
            'apellidos' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'telefono' => 'required',
            'direccion' => 'required',
            'fecha_nacimiento' => 'required|date',
            'genero' => 'required|in:M,F,Otro'
        ]);

        $paciente = User::findOrFail($id);
        $paciente->update([
            'name' => $request->nombres . ' ' . $request->apellidos,
            'email' => $request->email,
            'dni' => $request->dni,
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'genero' => $request->genero,
        ]);

        return redirect()->route('admin.pacientes')->with('success', 'Paciente actualizado correctamente.');
    }

    public function destroyPaciente($id)
    {
        $paciente = User::findOrFail($id);
        $paciente->delete();

        return redirect()->route('admin.pacientes')->with('success', 'Paciente eliminado correctamente.');
    }
}
