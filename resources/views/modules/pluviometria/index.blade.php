<x-layouts::app :title="__('Pluviometría')" :header="__('Pluviometría')">

    <div class="flex h-full w-full flex-1 flex-col gap-5">

        {{-- Alertas --}}
        @if (session('success'))
            <x-tarjeta-alerta tipo="success" :mensaje="session('success')" />
        @endif

        @if (session('error'))
            <x-tarjeta-alerta tipo="error" :mensaje="session('error')" />
        @endif

        @if (session('warning'))
            <x-tarjeta-alerta tipo="warning" :mensaje="session('warning')" />
        @endif

        {{-- ENCABEZADO --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold text-neutral-800 dark:text-white">
                    Reporte pluviométrico
                </h2>
                <p class="text-sm text-neutral-500 dark:text-neutral-400">
                    Seguimiento y registro de precipitaciones.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pluviometros.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-neutral-300 px-4 py-2 text-sm font-medium hover:bg-neutral-100 dark:border-neutral-700 dark:hover:bg-neutral-800">
                    <flux:icon.map-pin class="size-4" />
                    Pluviómetros
                </a>

                <x-button-create :href="route('pluviometria.create')" />
            </div>
        </div>

        {{-- FILTRO DE AÑO --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h3 class="font-semibold text-neutral-800 dark:text-white">
                    Resumen anual
                </h3>
                <p class="text-sm text-neutral-500">
                    Comportamiento de las precipitaciones durante el año.
                </p>
            </div>

            <form method="GET" action="{{ url()->current() }}">
                <select name="anio"
                    onchange="this.form.submit()"
                    class="rounded-lg border border-neutral-300 bg-white px-4 py-2 text-sm dark:border-neutral-700 dark:bg-neutral-900 dark:text-white">
                    @foreach ($aniosDisponibles as $anioDisponible)
                        <option value="{{ $anioDisponible }}"
                            @selected($anio == $anioDisponible)>
                            {{ $anioDisponible }}
                        </option>
                    @endforeach
                </select>
            </form>
        </div>

        {{-- INDICADORES --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">
                        Precipitación acumulada
                    </span>
                    <flux:icon.cloud class="size-5 text-violet-500" />
                </div>

                <div class="mt-3 text-2xl font-bold text-neutral-800 dark:text-white">
                    {{ number_format($totalAnual, 2, ',', '.') }}
                </div>

                <p class="mt-1 text-xs text-neutral-500">
                    Cantidad registrada en {{ $anio }}
                </p>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">
                        Reportes registrados
                    </span>
                    <flux:icon.clipboard class="size-5 text-violet-500" />
                </div>

                <div class="mt-3 text-2xl font-bold text-neutral-800 dark:text-white">
                    {{ number_format($totalReportes) }}
                </div>

                <p class="mt-1 text-xs text-neutral-500">
                    Registros durante el año
                </p>
            </div>

            <div class="rounded-xl border border-neutral-200 bg-white p-5 dark:border-neutral-700 dark:bg-neutral-900">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-neutral-500">
                        Promedio mensual
                    </span>
                    <flux:icon.chart-bar class="size-5 text-violet-500" />
                </div>

                <div class="mt-3 text-2xl font-bold text-neutral-800 dark:text-white">
                    {{ number_format($promedioMensual, 2, ',', '.') }}
                </div>

                <p class="mt-1 text-xs text-neutral-500">
                    Promedio por mes del año
                </p>
            </div>

        </div>

        {{-- GRÁFICO ANUAL --}}
        <div class="rounded-xl border border-neutral-200 bg-white p-4 dark:border-neutral-700 dark:bg-neutral-900 sm:p-6">

            <livewire:modules.pluviometria.grafico-anual
                :anio="$anio"
                :key="'grafico-pluviometria-'.$anio"
            />

        </div>

        {{-- TABLA DE REPORTES --}}
        <div class="overflow-hidden rounded-xl border border-neutral-200 dark:border-neutral-700">

            <div class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-200 px-4 py-4 dark:border-neutral-700">

                <div>
                    <h3 class="font-semibold text-neutral-800 dark:text-white">
                        Historial de reportes
                    </h3>
                    <p class="text-sm text-neutral-500">
                        Registros de pluviometría del año {{ $anio }}.
                    </p>
                </div>

                <span class="rounded-lg bg-violet-100 px-3 py-1.5 text-sm font-medium text-violet-700 dark:bg-violet-500/10 dark:text-violet-400">
                    {{ $totalReportes }} reportes
                </span>

            </div>

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-neutral-200 dark:divide-neutral-700">

                    <thead class="bg-neutral-50 dark:bg-neutral-800">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-500">
                                Fecha
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-500">
                                Pluviómetro
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-500">
                                Cantidad
                            </th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase text-neutral-500">
                                Observación
                            </th>
                            <th class="px-4 py-3 text-right text-xs font-semibold uppercase text-neutral-500">
                                Acciones
                            </th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-neutral-200 dark:divide-neutral-700">

                        @forelse ($pluviometrias as $pluviometria)

                            <tr class="hover:bg-neutral-50 dark:hover:bg-neutral-800/50">

                                <td class="whitespace-nowrap px-4 py-3 text-sm text-neutral-700 dark:text-neutral-200">
                                    {{ $pluviometria->fecha }}
                                </td>

                                <td class="px-4 py-3 text-sm text-neutral-700 dark:text-neutral-200">
                                    {{ $pluviometria->pluviometro->nombre }}
                                </td>

                                <td class="whitespace-nowrap px-4 py-3 text-sm font-semibold text-neutral-800 dark:text-white">
                                    {{ $pluviometria->cantidad }}
                                </td>

                                <td class="px-4 py-3 text-sm text-neutral-600 dark:text-neutral-300">
                                    {{ $pluviometria->observacion ?? 'Sin observación' }}
                                </td>

                                <td class="px-4 py-3">
                                    <div class="flex items-center justify-end gap-2">

                                        <a href="{{ route('pluviometria.edit', [
                                            'current_team' => request()->route('current_team'),
                                            'pluviometria' => $pluviometria->id,
                                        ]) }}"
                                            title="Editar"
                                            class="text-blue-600 hover:text-blue-800">
                                            <flux:icon.pencil-square class="size-5" />
                                        </a>

                                        <flux:button
                                            size="xs"
                                            variant="outline"
                                            color="red"
                                            icon="archive-box-x-mark"
                                            title="Eliminar"
                                            x-on:click="
                                                pluviometria = {
                                                    nombre: @js($pluviometria->fecha),
                                                    url: @js(route('pluviometria.destroy', [
                                                        'current_team' => request()->route('current_team'),
                                                        'pluviometria' => $pluviometria->id,
                                                    ]))
                                                };
                                                $flux.modal('delete-pluviometria').show();
                                            "
                                        />

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="px-4 py-10 text-center text-sm text-neutral-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <flux:icon.cloud class="size-8 text-neutral-400" />
                                        No hay reportes de pluviometría registrados para este año.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Paginación --}}
            @if (method_exists($pluviometrias, 'links'))
                <div class="border-t border-neutral-200 px-4 py-3 dark:border-neutral-700">
                    {{ $pluviometrias->links() }}
                </div>
            @endif

        </div>

        {{-- MODAL ELIMINAR --}}
        <div x-data="{ pluviometria: { nombre: '', url: '' } }">

            <flux:modal name="delete-pluviometria" class="min-w-[22rem]">

                <form method="POST" x-bind:action="pluviometria.url" class="space-y-6">

                    @csrf
                    @method('DELETE')

                    <div>
                        <flux:heading size="lg">
                            ¿Eliminar reporte pluviométrico?
                        </flux:heading>

                        <flux:text class="mt-2">
                            Está a punto de eliminar el reporte del
                            <strong x-text="pluviometria.nombre"></strong>.
                            Esta acción no se puede deshacer.
                        </flux:text>
                    </div>

                    <div class="flex justify-end gap-2">

                        <flux:modal.close>
                            <flux:button variant="ghost">
                                Cancelar
                            </flux:button>
                        </flux:modal.close>

                        <flux:button type="submit" variant="danger">
                            Eliminar reporte
                        </flux:button>

                    </div>

                </form>

            </flux:modal>

        </div>

    </div>

</x-layouts::app>
