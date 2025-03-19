 @props(['cancelName' => 'Cancelar', 'submitName' => 'Guardar', 'href' => null, 'actionSubmit' => 'questionStore'])
 <div class="flex flex-col justify-end space-x-1 lg:flex-row">
     <a href="{{ $href }}" class="mt-6 btn btn-danger">
         <i class="mx-1 fas fa-window-close"></i>
         {{ $cancelName }}
     </a>
     <x-form.primary-button wire:click.prevent="{{ $actionSubmit }}" type="submit" icon="fas fa-save"
         class="mt-6 btn">{{ $submitName }}</x-form.primary-button>
 </div>
