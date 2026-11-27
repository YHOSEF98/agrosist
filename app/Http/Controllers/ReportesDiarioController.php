<?php

namespace App\Http\Controllers;

use App\Models\ReportesDiario;
use App\Models\Labore;
use App\Models\Lote;
use App\Models\Acopio;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ReportesDiarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reportesDiarios = ReportesDiario::whereDate('fecha', today())
            ->whereHas('cuadrilla', function ($query) {$query->where('team_id', Auth::user()->currentTeam->id);})->get();
        return view('modules.reporte_diario.index', compact('reportesDiarios'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $reporte = null;
        $lotes = Lote::all();
        $acopios = Acopio::whereHas('finca', function ($query) {$query->where('team_id', Auth::user()->currentTeam->id);})->get();
        $labores = Labore::all();
        return view('modules.reporte_diario.create', compact('labores', 'lotes', 'acopios','reporte'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        return view('modules.reporte_diario.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(ReportesDiario $reportesDiario)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $current_team, ReportesDiario $reportesDiario)
    {
    // Buscar el reporte por ID
    $reporte = ReportesDiario::with(['cuadrilla', 'detalles'])->findOrFail($reportesDiario->id);

    // Traer las colecciones necesarias para los selects
    $lotes = Lote::all();
    $acopios = Acopio::all();
    $labores = Labore::all();

    // Retornar la vista de edición con los datos cargados
    return view('modules.reporte_diario.create', compact('reporte', 'labores', 'lotes', 'acopios'));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReportesDiario $reportesDiario)
    {
        return view('modules.reporte_diario.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $current_team, ReportesDiario $reportesDiario)
    {
        $reportesDiario->delete();
        return redirect()->route('reportes-diarios.index')
            ->with('success', 'Reporte diario eliminado correctamente.');
    }
}
