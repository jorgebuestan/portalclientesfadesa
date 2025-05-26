<?php

namespace Src\Transportist\Infrastructure\Livewire\Transportist\Components;

use Livewire\Component;
use Livewire\WithFileUploads;
use Src\Transportist\Application\Services\TransportistStoreService;
use Livewire\Attributes\Title;

#[Title('- Registrar transportista')]
class TransportistCreateComponent extends Component
{
    use WithFileUploads;

    public $cedula, $nombre, $celular, $vehiculo, $placa_vehiculo;
    public $transporte, $destino, $observaciones, $foto;

    protected $rules = [
        'cedula' => 'required',
        'nombre' => 'required',
        'celular' => 'required',
        'vehiculo' => 'required',
        'placa_vehiculo' => 'required',
        'transporte' => 'required',
        'destino' => 'required',
        'foto' => 'nullable|image|max:1024'
    ];

    public function save(TransportistStoreService $service)
    {
        $this->validate();

        $path = $this->foto ? $this->foto->store('transportists', 'public') : null;

        $service->execute([
            'cedula' => $this->cedula,
            'nombre' => $this->nombre,
            'celular' => $this->celular,
            'vehiculo' => $this->vehiculo,
            'placa_vehiculo' => $this->placa_vehiculo,
            'transporte' => $this->transporte,
            'destino' => $this->destino,
            'observaciones' => $this->observaciones,
            'foto' => $path
        ]);

        session()->flash('success', 'Transportista registrado.');
        $this->reset();
    }
 
    /*public function render()
    { 
        return view('transportists.livewire.create-component');
    }*/
    public function render()
    {
        // Si el usuario no ha iniciado sesión, usar layout público sin menú.
        // (Opcional: si se desea, podría verificarse Auth::check() para decidir el layout)
        return view('transportists.livewire.create-component')
               ->layout('layouts.public');  // Usar el layout "public" (diseño limpio sin barra ni menú)
    }
}
