<?php

namespace Src\Shared\Domain\Entities;

use Honeystone\DtoTools\Concerns\HasTransferableData;
use Honeystone\DtoTools\Contracts\Transferable;
use Src\Shared\Domain\Traits\ArrayConvertibleTrait;

class ActivityEntity implements Transferable
{
    use HasTransferableData;
    public function __construct(
        protected ?int $id,
        protected string $logName,
        protected string $description,
        protected string $event,
        protected object|array $properties = [],
    ) {}

    /**
     * Get the value of id
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Get the value of logName
     */
    public function getLogName(): string
    {
        return $this->logName;
    }

    /**
     * Get the value of description
     */
    public function getDescription(): string
    {
        return $this->description;
    }

    /**
     * Get the value of event
     */
    public function getEvent(): string
    {
        return $this->event;
    }


    /**
     * Get the value of properties
     */
    public function getProperties(): object|array
    {
        return $this->properties;
    }
}
