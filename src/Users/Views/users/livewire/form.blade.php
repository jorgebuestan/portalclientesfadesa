<div>
    @if ($editMode)
        <x-slot:title>
            - Actualizar Usuario
        </x-slot:title>
    @else
        <x-slot:title>
            - Crear Usuario
        </x-slot:title>
    @endif
    <x-slot:breadcrumbs>
        <x-breadcrumb.li-active icon="fa-users" route="{{ route('users.index') }}" title="Usuarios" />
        <x-breadcrumb.li :title="($editMode ? 'Actualizar' : 'Crear') . ' Usuario'" />
    </x-slot:breadcrumbs>
    <div id="crear-usuario">
        <x-ui.card-design title="Datos Personales" description="Información personal del usuario" icon="fas fa-user">
            <div class="grid gap-3 md:grid-cols-3">
                <x-input label="Nombres" required wire:model='userForm.name' placeholder="Nombres"
                    error="userForm.name" />
                <x-input label="Apellidos" required wire:model='userForm.lastname' placeholder="Apellidos"
                    error="userForm.lastname" />
                <x-input label="Empresa" required wire:model='userForm.empresa' placeholder="Empresa"
                    error="userForm.empresa" />
                <x-input label="Correo" required wire:model="userForm.email" placeholder="Correo electrónico"
                    error="userForm.email" />
                <x-input label="Usuario" required wire:model="userForm.username" placeholder="Usuario"
                    error="userForm.username" />
                <x-input label="Teléfono" wire:model='userForm.phone' placeholder="Teléfono" x-mask="9999999999"
                    error="userForm.phone" />
                @if (!$editMode)
                    <x-input label="Contraseña" required wire:model="userForm.password" type="password"
                        error="userForm.password" />
                @endif
                <x-select label="Rol" required wire:model='userForm.role_id' error="userForm.role_id"
                    disabled="{{ $userForm->role_id === 1 }}">
                    <option value="" selected>-- Seleccionar --</option>
                    @foreach ($roles as $rolModel)
                        <option value="{{ $rolModel['id'] }}">{{ $rolModel['description'] }}</option>
                    @endforeach
                </x-select>
                <x-select label="Estado" required wire:model='userForm.status' error="userForm.status">
                    <option value="" selected>-- Seleccionar --</option>
                    <option value="activo">Activo</option>
                    <option value="inactivo">Inactivo</option>
                </x-select>
            </div>
        </x-ui.card-design>
        <x-ui.button-form :submit-name="$editMode ? 'Actualizar' : 'Crear'" :action-submit="$editMode ? 'questionEdit' : 'questionStore'" href="{{ route('users.index') }}" />
    </div>
</div>
