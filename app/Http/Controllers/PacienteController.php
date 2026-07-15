<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Consultorio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PacienteController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (!Auth::check() || Auth::user()->role !== 'paciente') {
                abort(403, 'Acceso no autorizado.');
            }
            return $next($request);
        });
    }

    public function dashboard()
    {
        $usuario = Auth::user();
        $citas = \App\Models\Cita::where('user_id', $usuario->id)
            ->with('doctor', 'consultorio')
            ->orderBy('fecha_hora', 'desc')
            ->get();

        return view('paciente.dashboard', compact('citas'));
    }

    public function solicitarCita()
    {
        $doctores = Doctor::all();
        $consultorios = Consultorio::where('activo', true)->get();
        return view('paciente.solicitar_cita', compact('doctores', 'consultorios'));
    }

    public function guardarCita(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctores,id',
            'consultorio_id' => 'required|exists:consultorios,id',
            'fecha_hora' => 'required|date|after:now',
            'motivo' => 'nullable|string|max:500'
        ]);

        Cita::create([
            'user_id' => Auth::id(),
            'doctor_id' => $request->doctor_id,
            'consultorio_id' => $request->consultorio_id,
            'fecha_hora' => $request->fecha_hora,
            'motivo' => $request->motivo,
            'estado' => 'programada'
        ]);

        return redirect()->route('paciente.dashboard')->with('success', 'Cita programada con éxito.');
    }
}
