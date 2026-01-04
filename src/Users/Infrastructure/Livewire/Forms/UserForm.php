<?php

namespace Src\Users\Infrastructure\Livewire\Forms;

use Livewire\Form;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Validate;
use Src\Users\Application\Dtos\UserDTO;
use Src\Users\Domain\Entities\UserEntity;
use Src\Users\Application\Services\Users\{UserStoreService, UseUpdateService};

class UserForm extends Form
{
    public ?int $id = null;

    #[Validate('required', message: 'Los nombres son requerido', onUpdate: false)]
    #[Validate('regex:/^[\p{L}\s]+$/u', message: 'Los nombres sólo pueden contener letras', onUpdate: false)]
    #[Validate('max:150', message: 'El campo de nombres debe tener máximo 150 caracteres', onUpdate: false)]
    public ?string $name = '';

    #[Validate('required', message: 'Los apellidos son requerido', onUpdate: false)]
    #[Validate('regex:/^[\p{L}\s]+$/u', message: 'Los apellidos solo pueden contener letras', onUpdate: false)]
    #[Validate('max:150', message: 'El campo de apellidos debe tener.maxcdn 150 caracteres', onUpdate: false)]

    #[Validate('required', message: 'La empresa es requerida', onUpdate: false)]

    public ?string $empresa = null;
    public ?string $lastname = '';

    public ?string $username = '';

    public ?string $password = '';

    public ?string $email = '';

    public ?string $document = '';


    // #[Validate('nullable', message: 'El teléfono es requerido', onUpdate: false)]
    // #[Validate('numeric', message: 'El teléfono no tiene el formato adecuado', onUpdate: false)]
    // #[Validate('digits:10', message: 'El teléfono debe tener 10 dígitos', onUpdate: false)]
    public ?string $phone = '';

    #[Validate('required', message: 'El rol es requerido',  onUpdate: false)]
    public null|string|int $role_id = '';

    #[Validate('required', message: 'El estado es requerido',  onUpdate: false)]
    #[Validate('in:activo,inactivo', message: 'El estado sólo puede ser activo o inactivo',  onUpdate: false)]
    public string $status = 'activo';
    public function rules()
    {
        return [
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($this->id),
            ],
            'username' => [
                'required',
                Rule::unique('users', 'username')->ignore($this->id),
            ],
            'password' => ['required_if:id,null', 'nullable', 'min:8'],
        ];
    }
    public function messages()
    {
        return [
            'email.required' => 'El correo electrónico es requerido',
            'email.email' => 'El correo electrónico no tiene un formato válido',
            'email.unique' => 'Ya existe un usuario en nuestros registros con ese correo electrónico',
            'username.required' => 'El usuario es requerido',
            'username.unique' => 'Ya existe un usuario en nuestros registros con ese username',
            'password.required_if' => 'La contraseña es requerida',
            'password.min' => 'La contraseña debe tener al menos 8 caracteres',
        ];
    }
    public function setUser(UserEntity $user)
    {
        // dd($user);
        $this->id = $user->id;
        $this->name = $user->name;
        $this->lastname = $user->lastname;
        $this->empresa = $user->empresa; 
        $this->username = $user->username;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->status = $user->status;
        $this->role_id = $user->roles ? $user->roles[0]?->getId() ?? null : null;
    }
    public function store()
    {
        $service = app(UserStoreService::class);
        $request =  $this->except(['id']);
        $request['password'] = bcrypt($request['password']);
        $data = UserDTO::from($request);
        $service->execute($data);
    }
    public function update(): void
    {
        $service = app(UseUpdateService::class);
        $request =  $this->except(['id', 'password']);
        $data = UserDTO::from($request);
        $service->execute($this->id, $data);
    }
}
