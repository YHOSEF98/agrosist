<div>
    <div
        wire:ignore
        x-data="graficoPluviometria(@js($data))"
        x-init="init()"
        class="w-full"
    >
        <div x-ref="chart" class="w-full min-h-[320px]"></div>
    </div>
</div>