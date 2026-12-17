<?php

namespace App\Http\Controllers;

use App\Models\Venta;
use App\Http\Requests\StoreVentaRequest;
use App\Http\Requests\UpdateVentaRequest;
use App\Http\Requests\VentaRequest;
use App\Models\Cliente;
use App\Models\Empleado;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;


class VentaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'fecha'    => ['nullable', 'date_format:Y-m-d'],
            'estado'   => ['nullable', Rule::in(Venta::ESTADOS)],
            'vendedor' => ['nullable', 'integer'],
            'buscar'   => ['nullable', 'string', 'max:80'],
        ]);

        $ventas = Venta::query()
            ->visiblesPara($request->user())
            ->with(['cliente', 'empleado'])
            ->when(
                $request->filled('fecha'),
                fn($q) => $q->delDia(Carbon::parse($request->input('fecha')))
            )
            ->when(
                $request->filled('estado'),
                fn($q) => $q->where('estado', $request->input('estado'))
            )
            ->when(
                $request->filled('vendedor'),
                fn($q) => $q->where('empleado_id', $request->input('vendedor'))
            )
            ->when($request->filled('buscar'), function ($q) use ($request) {
                $buscar = trim($request->input('buscar'));
                $q->whereHas('cliente', function ($c) use ($buscar) {
                    $c->where(function ($c) use ($buscar) {
                        $c->where('apellidos', 'ilike', "%$buscar%")
                            ->orWhere('dni', 'like', "$buscar%");
                    });
                });
            })
            ->orderByDesc('fecha_hora')
            ->paginate(15)
            ->withQueryString();

        return view('ventas.index', [
            'ventas'    => $ventas,
            'empleados' => Empleado::orderBy('apellidos')->get(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreVentaRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Venta $venta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Venta $venta)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateVentaRequest $request, Venta $venta)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
}
