<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use SoapClient;

class PacienteController extends Controller
{
    private string $wsdl;

    public function __construct()
    {
        $this->wsdl = config('services.pacientes.wsdl');
    }

    private function client(): SoapClient
    {
        return new SoapClient($this->wsdl);
    }

    // RF-06: Inicio
    public function index()
    {
        return view('pacientes.index');
    }

    // RF-07: Form de creación
    public function create()
    {
        return view('pacientes.create');
    }

    // RF-01: Guardar paciente
    public function store(Request $request)
    {
        $request->validate([
            'cedula' => 'required',
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'fecha_nacimiento' => 'required|date',
        ]);

        try {
            $client = $this->client();

            $resultado = $client->RegistrarPaciente(
                $request->cedula,
                $request->nombres,
                $request->apellidos,
                $request->telefono,
                $request->fecha_nacimiento
            );

            return redirect()
                ->route('pacientes.index')
                ->with('status', $resultado);

        } catch (Exception $e) {
            return back()->withErrors('Error al registrar: ' . $e->getMessage());
        }
    }

    // RF-08: Listado
    public function list()
    {
        try {
            $client = $this->client();
            $pacientes = $client->ListarPacientes();
            $pacientes = json_decode(json_encode($pacientes), true);

            return view('pacientes.list', compact('pacientes'));
        } catch (Exception $e) {
            return view('pacientes.list')->withErrors('Error al listar: ' . $e->getMessage());
        }
    }

    // RF-09: Form edición (usa RF-02)
    public function edit(string $cedula)
    {
        try {
            $client = $this->client();
            $paciente = $client->BuscarPaciente($cedula);
            $paciente = json_decode(json_encode($paciente), true);

            if (!$paciente) {
                return redirect()->route('pacientes.list')
                    ->withErrors('Paciente no encontrado.');
            }

            return view('pacientes.edit', compact('paciente'));

        } catch (Exception $e) {
            return redirect()->route('pacientes.list')
                ->withErrors('Error al buscar: ' . $e->getMessage());
        }
    }

    // RF-04: Actualizar
    public function update(Request $request, string $cedula)
    {
        $request->validate([
            'nombres' => 'required',
            'apellidos' => 'required',
            'telefono' => 'required',
            'fecha_nacimiento' => 'required|date',
        ]);

        try {
            $client = $this->client();
            $resultado = $client->ActualizarPaciente(
                $cedula,
                $request->nombres,
                $request->apellidos,
                $request->telefono,
                $request->fecha_nacimiento
            );

            return redirect()
                ->route('pacientes.list')
                ->with('status', $resultado);

        } catch (Exception $e) {
            return back()->withErrors('Error al actualizar: ' . $e->getMessage());
        }
    }

    // RF-05 + RF-10: Eliminar con confirmación en el frontend
    public function destroy(string $cedula)
    {
        try {
            $client = $this->client();
            $resultado = $client->EliminarPaciente($cedula);

            return redirect()
                ->route('pacientes.list')
                ->with('status', $resultado);

        } catch (Exception $e) {
            return back()->withErrors('Error al eliminar: ' . $e->getMessage());
        }
    }
}
