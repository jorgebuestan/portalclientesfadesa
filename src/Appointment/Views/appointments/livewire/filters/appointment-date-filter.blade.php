<div class="panel p-4 mb-3">
    <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">

        <div class="md:col-span-3">
            <label class="form-label">Desde</label>
            <input type="date" class="form-input w-full" wire:model.lazy="fechaDesde">
        </div>

        <div class="md:col-span-3">
            <label class="form-label">Hasta</label>
            <input type="date" class="form-input w-full" wire:model.lazy="fechaHasta">
        </div>

        <div class="md:col-span-6 flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('hoy')">Hoy</button>
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('semana')">Última semana</button>
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('4semanas')">Últimas 4 semanas</button>
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('mes')">Este mes</button>
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('mes_anterior')">Mes anterior</button>
            <button type="button" class="btn btn-outline-primary" wire:click="setRango('anio')">Último año</button>

            <button type="button" class="btn btn-secondary"
                wire:click="limpiarRango">
                Limpiar
            </button>
        </div>

    </div>
</div>
