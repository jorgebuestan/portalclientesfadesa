<?php

namespace Src\Users\Application\Dtos;

use Spatie\LaravelData\Data;

class RoleDTO implements Data
{
    public function __construct(
        private int|null $id = null,
        private ?string $name = null,
        private ?string $description = null,
        private array $permissions = []
    ) {}

    /**
     * Get the value of permissions
     */
    public function getPermissions()
    {
        return $this->permissions;
    }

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
    public function getName()
    {
        return $this->name;
    }

    /**
     * Get the value of description
     */
    public function getDescription()
    {
        return $this->description;
    }
}
