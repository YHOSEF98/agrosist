<?php

namespace App\Http\Controllers;

use App\Models\Pluviometria;
use App\Models\Pluviometro;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class PluviometriaController extends Controller
{
    
    public function index(Request $request)
    {
        $teamId = Auth::user()?->currentTeam?->id;

        abort_unless($teamId, 403, 'No hay un equipo activo.');

        // Año seleccionado
        $anio = (int) $request->input('anio', now()->year);

        if ($anio < 1900 || $anio > now()->year + 1) {
            $anio = now()->year;
        }

        // Período seleccionado
        $inicio = Carbon::create($anio, 1, 1)->startOfDay();
        $fin = Carbon::create($anio, 12, 31)->endOfDay();

        /*
        |--------------------------------------------------------------------------
        | Consulta base: únicamente registros del Team activo
        |--------------------------------------------------------------------------
        */

        $consulta = Pluviometria::query()
            ->whereHas('pluviometro.finca', function ($query) use ($teamId) {
                $query->where('team_id', $teamId);
            })
            ->whereBetween('fecha', [$inicio, $fin]);

        /*
        |--------------------------------------------------------------------------
        | Indicadores
        |--------------------------------------------------------------------------
        */

        $totalAnual = (clone $consulta)->sum('cantidad');

        $totalReportes = (clone $consulta)->count();

        $promedioMensual = $totalAnual / 12;

        /*
        |--------------------------------------------------------------------------
        | Años disponibles del Team activo
        |--------------------------------------------------------------------------
        */

        $aniosDisponibles = Pluviometria::query()
            ->whereHas('pluviometro.finca', function ($query) use ($teamId) {
                $query->where('team_id', $teamId);
            })
            ->select('fecha')
            ->distinct()
            ->orderByDesc('fecha')
            ->pluck('fecha')
            ->map(fn ($fecha) => Carbon::parse($fecha)->year)
            ->unique()
            ->values();

        $aniosDisponibles->push(now()->year);

        $aniosDisponibles = $aniosDisponibles
            ->unique()
            ->sortDesc()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Tabla de reportes
        |--------------------------------------------------------------------------
        */

        $pluviometrias = (clone $consulta)
            ->with('pluviometro')
            ->orderByDesc('fecha')
            ->paginate(15)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Retornar vista
        |--------------------------------------------------------------------------
        */

        return view('modules.pluviometria.index', compact(
            'anio',
            'aniosDisponibles',
            'totalAnual',
            'totalReportes',
            'promedioMensual',
            'pluviometrias'
        ));
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $pluviometria = null;
        $pluviometros = Pluviometro::all();
        return view('modules.pluviometria.create', compact('pluviometros', 'pluviometria'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, string $current_team)
    {
        $validated = $request->validate([
            'pluviometro_id' => 'required|exists:pluviometros,id',
            'fecha' => 'required|date',
            'cantidad' => 'required|numeric',
        ]);

        Pluviometria::create($validated);

        return redirect()->route('pluviometria.index')
            ->with('success', 'Registro de pluviometría creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Pluviometria $pluviometria)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $current_team, Pluviometria $pluviometria)
    {
        $pluviometros = Pluviometro::all();
        return view('modules.pluviometria.create', compact('pluviometria', 'pluviometros'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $current_team, Pluviometria $pluviometria)
    {
        $validated = $request->validate([
            'pluviometro_id' => 'required|exists:pluviometros,id',
            'fecha' => 'required|date',
            'cantidad' => 'required|numeric',
        ]);

        $pluviometria->update($validated);

        return redirect()->route('pluviometria.index')
            ->with('success', 'Registro de pluviometría actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $current_team, Pluviometria $pluviometria)
    {
        $pluviometria->delete();

        return redirect()->route('pluviometria.index')
            ->with('success', 'Registro de pluviometría eliminado exitosamente.');
    }
}
