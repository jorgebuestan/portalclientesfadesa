<?php

namespace Src\Users\Application\Dtos;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;

#[MapInputName(SnakeCaseMapper::class)]
class UserDTO extends Data
{
    public function __construct(
        public ?string $name = null,
        public ?string $lastname = null,
        public ?string $empresa = null,
        public ?string $username = null,
        public ?string $password = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $status = null,
        public ?string $roleId  = null,
    ) {}

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'lastname' => $this->lastname,
            'empresa' => $this->empresa,
            'username' => $this->username,
            'password' => $this->password,
            'email' => $this->email,
            'phone' => $this->phone,
            'status' => $this->status,
            'role_id' => $this->roleId
        ];
    }
}
