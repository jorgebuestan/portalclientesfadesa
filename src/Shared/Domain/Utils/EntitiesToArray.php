<?php

namespace Src\Shared\Domain\Utils;

use ReflectionClass;
use ReflectionProperty;
use Src\Shared\Domain\Casters\EntityCaster;

class EntitiesToArray
{
    protected iterable $entities;

    public function __construct($entities)
    {
        $this->entities = $entities;
    }

    public function execute(): array
    {
        $data = [];
        foreach ($this->entities as $entity) {
            $reflection = new ReflectionClass($entity);
            $propertiesWithAttributes = array_filter(
                $reflection->getProperties(),
                function (ReflectionProperty $property) {
                    return !empty($property->getAttributes(EntityCaster::class));
                }
            );
            foreach ($propertiesWithAttributes as $attribute) {
                $entityProperty = $attribute->getValue($entity);
                if (is_object($entityProperty) && method_exists($entityProperty, 'toArray')) {
                    $attribute->setValue($entity, $attribute->getValue($entity)->toStorableArray());
                }
            }
            $value = is_object($entity) && (method_exists($entity, 'toArray'))
                ? (method_exists($entity, 'toStorableArray') ? $entity->toStorableArray() : $entity->toArray())
                : $entity;

            array_push($data, $value);
        }
        return $data;
    }
}
