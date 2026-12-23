<?php

use Livewire\Component;
use App\Models\Pluviometria;
use App\Models\Pluviometro;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

new class extends Component
{
    public int $anio;

    public string $pluviometroSeleccionado = 'todos';

    public array $pluviometros = [];

    public array $series = [];

    public array $meses = [
        'Ene', 'Feb', 'Mar', 'Abr',
        'May', 'Jun', 'Jul', 'Ago',
        'Sep', 'Oct', 'Nov', 'Dic',
    ];

    public function mount(int $anio): void
    {
        $this->anio = $anio;

        $this->cargarDatos();
    }

    public function updatedPluviometroSeleccionado(): void
    {
        $this->cargarDatos(true);
    }

    public function cargarDatos(bool $actualizarGrafico = false): void
    {
        $teamId = Auth::user()?->currentTeam?->id;

        abort_unless($teamId, 403, 'No hay un equipo activo.');

        $inicio = Carbon::create($this->anio, 1, 1)->startOfDay();
        $fin = Carbon::create($this->anio, 12, 31)->endOfDay();

        $todosLosPluviometros = Pluviometro::query()
            ->whereHas('finca', function ($query) use ($teamId) {
                $query->where('team_id', $teamId);
            })
            ->with([
                'pluviometria' => function ($query) use ($inicio, $fin) {
                    $query->whereBetween('fecha', [$inicio, $fin])
                        ->orderBy('fecha');
                }
            ])
            ->get();

        // Opciones del selector.
        $this->pluviometros = $todosLosPluviometros
            ->map(fn ($pluviometro) => [
                'id' => $pluviometro->id,
                'nombre' => $pluviometro->nombre,
            ])
            ->values()
            ->all();

        // Filtrar por el pluviómetro seleccionado.
        if ($this->pluviometroSeleccionado !== 'todos') {
            $todosLosPluviometros = $todosLosPluviometros
                ->where('id', (int) $this->pluviometroSeleccionado);
        }

        // Construir una serie independiente por pluviómetro.
        $this->series = $todosLosPluviometros
            ->map(function ($pluviometro) {

                $valores = array_fill(0, 12, null);

                foreach ($pluviometro->pluviometria as $registro) {
                    $mes = Carbon::parse($registro->fecha)->month - 1;

                    $valores[$mes] = ($valores[$mes] ?? 0)
                        + (float) $registro->cantidad;
                }

                return [
                    'name' => $pluviometro->nombre,
                    'data' => $valores,
                ];
            })
            ->values()
            ->all();

        // Actualizar el gráfico cuando cambia el selector.
        if ($actualizarGrafico) {
            $this->dispatch(
                'pluviometria-actualizada',
                series: $this->series,
                categories: $this->meses
            );
        }
    }
};
?>

<div>
    <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
        <div>
            <h3 class="text-base font-semibold text-zinc-900 dark:text-white">
                Precipitación anual
            </h3>
            <p class="text-sm text-zinc-500">
                Comparación de precipitaciones por pluviómetro.
            </p>
        </div>

        <div class="flex flex-wrap gap-2">
            

            <flux:select wire:model.live="pluviometroSeleccionado">
                <flux:select.option value="todos">
                    Todos los pluviómetros
                </flux:select.option>
            </flux:select>
        </div>
    </div>

    
    <div
        wire:ignore
        x-data="{
            chart: null,

            init() {
                const initial = @js([
                    'series' => $series,
                    'categories' => $meses,
                ]);

                this.chart = new window.ApexCharts(this.$refs.chart, {
                    chart: {
                        type: 'line',
                        height: 350,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },

                    series: initial.series,

                    xaxis: {
                        categories: initial.categories,
                        title: {
                            text: 'Mes'
                        }
                    },

                    yaxis: {
                        min: 0,
                        title: {
                            text: 'Precipitación (mm)'
                        },
                        labels: {
                            formatter: value => value + ' mm'
                        }
                    },

                    stroke: {
                        curve: 'smooth',
                        width: 3
                    },

                    markers: {
                        size: 4
                    },

                    colors: [
                        '#8b5cf6',
                        '#0d9488',
                        '#f59e0b',
                        '#3b82f6',
                        '#ec4899',
                        '#84cc16',
                        '#f97316'
                    ],

                    dataLabels: {
                        enabled: false
                    },

                    legend: {
                        position: 'bottom'
                    },

                    noData: {
                        text: 'No hay registros para mostrar'
                    }
                });

                this.chart.render();
            },

            actualizar(datos) {
                if (!this.chart) return;

                this.chart.updateOptions({
                    xaxis: {
                        categories: datos.categories
                    },
                    series: datos.series
                });
            },

            destroy() {
                if (this.chart) {
                    this.chart.destroy();
                    this.chart = null;
                }
            }
        }"
        x-on:pluviometria-actualizada.window="actualizar($event.detail)"
    >
        <div
            x-ref="chart"
            class="w-full min-h-[350px]"
        ></div>
    </div>

</div>
