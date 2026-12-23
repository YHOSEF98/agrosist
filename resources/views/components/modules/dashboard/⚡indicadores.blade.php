<?php

use Livewire\Component;
use App\Models\Invfruta;
use App\Models\Pluviometria;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public float $precipitacionAnual = 0;
    public int $frutaPendiente = 0;
    public float $pesoEstimado = 0;
    public int $registrosSinPeso = 0;
    public int $anio;

    public function mount(): void
    {
        $teamId = Auth::user()?->currentTeam?->id;

        abort_unless($teamId, 403, 'No hay un equipo activo.');

        $this->anio = now()->year;

        // 1. Precipitación acumulada del año actual.
        $this->precipitacionAnual = (float) Pluviometria::query()
            ->whereHas('pluviometro.finca', function ($query) use ($teamId) {
                $query->where('team_id', $teamId);
            })
            ->whereBetween('fecha', [
                Carbon::create($this->anio, 1, 1)->toDateString(),
                Carbon::create($this->anio, 12, 31)->toDateString(),
            ])
            ->sum('cantidad');

        // Consulta base: fruta que todavía tiene racimos pendientes.
        $inventarioPendiente = Invfruta::query()
            ->join('lotes', 'lotes.id', '=', 'invfrutas.lote_id')
            ->join('fincas', 'fincas.id', '=', 'lotes.finca_id')
            ->where('fincas.team_id', $teamId)
            ->whereColumn('invfrutas.cantidad', '>', 'invfrutas.cantidad_cargada');

        // 2. Cantidad de racimos pendientes.
        $this->frutaPendiente = (int) (clone $inventarioPendiente)
            ->sum(DB::raw('invfrutas.cantidad - invfrutas.cantidad_cargada'));

        // 3. Peso estimado pendiente, convertido de kg a toneladas.
        $this->pesoEstimado = (float) (clone $inventarioPendiente)
            ->sum(DB::raw(
                '(invfrutas.cantidad - invfrutas.cantidad_cargada) * COALESCE(lotes.peso_prom, 0)'
            )) / 1000;

        // Registros pendientes cuyos lotes no tienen peso promedio configurado.
        $this->registrosSinPeso = (int) (clone $inventarioPendiente)
            ->whereNull('lotes.peso_prom')
            ->count();
    }
};
?>

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

    {{-- Precipitación acumulada --}}
    <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">
                    Precipitación acumulada
                </p>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-white">
                    {{ number_format($precipitacionAnual, 1, ',', '.') }}
                    <span class="text-base font-medium text-neutral-500">mm</span>
                </p>

                <p class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">
                    Acumulado durante el año {{ $anio }}
                </p>
            </div>

            <div class="rounded-lg bg-violet-100 p-3 text-violet-700 dark:bg-violet-500/15 dark:text-violet-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3.5c-2.2 3.2-6 7.2-6 11a6 6 0 0 0 12 0c0-3.8-3.8-7.8-6-11Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 15a3 3 0 0 0 3 3"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Fruta pendiente --}}
    <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">
                    Fruta pendiente de cargar
                </p>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-white">
                    {{ number_format($frutaPendiente, 0, ',', '.') }}
                    <span class="text-base font-medium text-neutral-500">racimos</span>
                </p>

                <p class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">
                    Racimos disponibles en inventario
                </p>
            </div>

            <div class="rounded-lg bg-amber-100 p-3 text-amber-700 dark:bg-amber-500/15 dark:text-amber-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 7v5c0 4.5 3.2 7.5 7.5 9 4.3-1.5 7.5-4.5 7.5-9V7L12 3Z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v5m0 3h.01"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Peso estimado --}}
    <div class="relative overflow-hidden rounded-xl border border-neutral-200 bg-white p-5 shadow-sm dark:border-neutral-700 dark:bg-neutral-900">
        <div class="flex items-start justify-between">
            <div>
                <p class="text-sm font-medium text-neutral-500 dark:text-neutral-400">
                    Peso estimado por cargar
                </p>

                <p class="mt-3 text-3xl font-semibold tracking-tight text-neutral-900 dark:text-white">
                    {{ number_format($pesoEstimado, 2, ',', '.') }}
                    <span class="text-base font-medium text-neutral-500">ton</span>
                </p>

                <p class="mt-2 text-xs text-neutral-500 dark:text-neutral-400">
                    Estimación según peso promedio por racimo
                </p>
            </div>

            <div class="rounded-lg bg-emerald-100 p-3 text-emerald-700 dark:bg-emerald-500/15 dark:text-emerald-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v18m-6-15h12M6 6l-3 5h6L6 6Zm12 0-3 5h6l-3-5ZM5 19h14"/>
                </svg>
            </div>
        </div>

        @if ($registrosSinPeso > 0)
            <p class="mt-3 text-xs text-amber-600 dark:text-amber-400">
                Hay {{ $registrosSinPeso }} registros pendientes cuyos lotes no tienen peso promedio configurado.
            </p>
        @endif
    </div>

</div>