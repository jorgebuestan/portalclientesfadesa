<div>
    <x-ui.card-form title="Agendamiento de turno" description="Aquí podrás agendar tu turno"
        icon="fad fa-calendar-check">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <x-select2 label="Seleccione localidad" id="locationSelect" required wire:model="appointmentForm.location_id"
                wire:change='changeLocation' error="appointmentForm.location_id">
                <option value="" selected>-- Seleccionar --</option>
                @foreach ($locations as $location)
                    <option value="{{ $location->id }}">{{ $location->city->name }} - {{ $location->name }}</option>
                @endforeach
            </x-select2>
            <x-select label="Seleccione andem" id="andemForm" required wire:model.live="appointmentForm.platform_id"
                error="appointmentForm.platform_id">
                <option value="" selected>-- Seleccionar --</option>
                @foreach ($platforms as $platform)
                    <option value="{{ $platform['id'] }}">{{ $platform['name'] }}</option>
                @endforeach
            </x-select>
            <x-input wire:model="appointmentForm.date" label="Selecione fecha" type="date"
                disabled="{{ $appointmentForm->platform_id == '' }}" wire:change='changeDate' />
            <div class="col-span-2">
                <x-label>Seleccione horario</x-label>
                <div class="grid grid-cols-3 gap-4">
                    @foreach ($slots as $time)
                        <button type="button" class="rounded-full btn btn-outline-primary"
                            wire:click='selectTime({{ $time }})'>{{ $time }}</button>
                    @endforeach
                    {{-- <button type="button" class="rounded-full btn btn-outline-primary">Primary</button> --}}
                </div>
            </div>
        </div>
    </x-ui.card-form>
</div>
@push('js')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"
        integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
@endpush
