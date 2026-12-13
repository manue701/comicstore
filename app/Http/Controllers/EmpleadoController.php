<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use App\Http\Requests\StoreEmpleadoRequest;
use App\Http\Requests\UpdateEmpleadoRequest;
use Illuminate\Http\Request;
use App\Models\User;

class EmpleadoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));
        $cargo  = $request->input('cargo');
        $estado = $request->input('estado', 'activos');

        $empleados = Empleado::query()
            ->deCargo($cargo)
            ->when($estado === 'activos', fn($q) => $q->activos())
            ->when($estado === 'inactivos', fn($q) => $q->where('activo', false))
            ->when($buscar, function ($q, $buscar) {
                $q->where(function ($q) use ($buscar) {
                    $q->where('apellidos', 'ilike', "%$buscar%")
                        ->orWhere('dni', 'like', "$buscar%");
                });
            })
            ->withCount('ventas')
            ->orderBy('apellidos')
            ->paginate(10)
            ->withQueryString();

        return view(
            'empleados.index',
            compact('empleados', 'buscar', 'cargo', 'estado')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('empleados.create', [
            'empleado' => new Empleado(),
            'cuentas'  => $this->cuentasDisponibles(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEmpleadoRequest $request)
    {
        Empleado::create($request->validated());

        return redirect()->route('empleados.index')
            ->with('ok', 'Empleado registrado correctamente.');
    }

    /**
     * Display the specified resource.
     */

    // Cuentas sin ficha, más la del propio empleado cuando se edita
    private function cuentasDisponibles(?Empleado $empleado = null)
    {
        return User::whereIn('rol', Empleado::ROLES_DE_CUENTA)
            ->where(function ($q) use ($empleado) {
                $q->whereDoesntHave('empleado');
                if ($empleado?->user_id) {
                    $q->orWhere('id', $empleado->user_id);
                }
            })
            ->orderBy('name')
            ->get();
    }
    public function show(Empleado $empleado)
    {
        $ventas = $empleado->ventas()
            ->with('cliente')
            ->latest('fecha_hora')
            ->take(10)
            ->get();

        return view('empleados.show', [
            'empleado' => $empleado->load('user'),
            'ventas'   => $ventas,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Empleado $empleado)
    {
        return view('empleados.edit', [
            'empleado' => $empleado,
            'cuentas'  => $this->cuentasDisponibles($empleado),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEmpleadoRequest $request, Empleado $empleado)
    {
        $empleado->update($request->validated());

        return redirect()->route('empleados.show', $empleado)
            ->with('ok', 'Datos del empleado actualizados.');
    }


    public function cambiarEstado(Empleado $empleado)
    {
        $empleado->update(['activo' => ! $empleado->activo]);

        if ($empleado->activo) {
            return back()->with('ok', 'Empleado activado.');
        }

        $pendientes = $empleado->ventas()
            ->where('estado', 'pendiente')
            ->count();

        $aviso = 'Empleado desactivado: no podrá registrar nuevas ventas (RN04).';
        if ($pendientes > 0) {
            $aviso .= " Tiene $pendientes ventas pendientes por revisar.";
        }

        return back()->with('ok', $aviso);
    }
}
