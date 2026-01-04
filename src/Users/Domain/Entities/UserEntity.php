<?php

namespace Src\Users\Domain\Entities;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Mappers\SnakeCaseMapper;
use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Casts\DateTimeInterfaceCast;

#[MapInputName(SnakeCaseMapper::class)]
#[MapOutputName(SnakeCaseMapper::class)]
class UserEntity extends Data
{
    public function __construct(
        public ?int $id = null,
        public ?string $name = null,
        public ?string $lastname = null,
        public ?string $username = null,
        public ?string $empresa = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $status = null,
        public RoleEntity|array $roles  = [],
        #[WithCast(DateTimeInterfaceCast::class)]
        public string|Optional|null $createdAt,
        #[WithCast(DateTimeInterfaceCast::class)]
        public string|Optional|null $updatedAt,
    ) {}

    /**
     * Get the value of id
     */
    public function getId()
    {
        return $this->id;
    }

    /**
     * Get the value of name
     */
    public function getNames()
    {
        return $this->name;
    }

    /**
     * Get the value of username
     */
    public function getUsername()
    {
        return $this->username;
    }

    /**
     * Get the value of email
     */
    public function getEmail()
    {
        return $this->email;
    }

    /**
     * Get the value of status
     */
    public function getStatus()
    {
        return $this->status;
    }

    /**
     * Get the value of roles
     */
    public function getRole(): ?RoleEntity
    {
        return $this->roles[0] ?? null;
    }

    /**
     * Get the value of lastnames
     */
    public function getLastnames()
    {
        return $this->lastname;
    }

    /**
     * Get the value of phone
     */
    public function getPhone()
    {
        return $this->phone;
    }

     /**
     * Get the value of empresa
     */
    public function getEmpresa()
    {
        return $this->empresa;
    }
}
