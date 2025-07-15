<?php

namespace Src\Transportist\Infrastructure\Livewire\Transportist\Components;

use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Title;
use Src\Transportist\Application\Services\TransportistStoreService;
use Src\Transportist\Infrastructure\Eloquent\Models\Transportist;

#[Title('- Registrar transportista')]
class TransportistCreateComponent extends Component
{
    use WithFileUploads;

    public $codigo, $cedula, $nombre, $celular, $vehiculo, $placa_vehiculo;
    public $transporte, $destino, $observaciones, $foto;

    protected $rules = [
        'codigo' => 'required|exists:appointments,codigo|unique:transportists,codigo',
        'cedula' => 'required',
        'nombre' => 'required',
        'celular' => 'required',
        'vehiculo' => 'required',
        'placa_vehiculo' => 'required',
        'transporte' => 'required',
        'destino' => 'required',
        'foto' => 'nullable|image|max:1024'
    ];

    public function mount(?string $cedula = null, ?string $codigo = null)
    {
        if ($cedula) {
            $this->prellenarDesdeCedula($cedula);
        }

        if ($codigo) {
            $this->codigo = $codigo;
        }
    }

    public function updatedCedula($value)
    {
        $this->prellenarDesdeCedula($value);
    }

    public function buscarPorCedula()
    {
        $this->prellenarDesdeCedula($this->cedula);
    }

    private function prellenarDesdeCedula($cedula)
    {
        $last = Transportist::where('cedula', $cedula)->latest()->first();
        if ($last) {
            $this->nombre = $last->nombre;
            $this->celular = $last->celular;
            $this->vehiculo = $last->vehiculo;
            $this->placa_vehiculo = $last->placa_vehiculo;
            $this->transporte = $last->transporte;
            $this->destino = $last->destino;
            $this->observaciones = $last->observaciones;
        }
    }

    public function save(TransportistStoreService $service)
    {
        $this->codigo = trim($this->codigo);
        
        $this->validate();

        $path = $this->foto ? $this->foto->store('transportists', 'public') : null;

        $service->execute([
        'codigo'         => trim($this->codigo),
        'cedula'         => trim($this->cedula),
        'nombre'         => trim($this->nombre),
        'celular'        => trim($this->celular),
        'vehiculo'       => trim($this->vehiculo),
        'placa_vehiculo' => trim($this->placa_vehiculo),
        'transporte'     => trim($this->transporte),
        'destino'        => trim($this->destino),
        'observaciones'  => trim($this->observaciones),
            'foto' => $path,
        ]);

        session()->flash('success', 'Transportista registrado correctamente.');
        $this->reset();
    }

    public function render()
    {
        return view('transportists.livewire.create-component')
               ->layout('layouts.public');
    }
}