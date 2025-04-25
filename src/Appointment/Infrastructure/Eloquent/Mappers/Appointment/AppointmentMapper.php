<?php

namespace Src\Appointment\Infrastructure\Eloquent\Mappers\Appointment;

use Src\Appointment\Domain\Entities\Appointment\AppointmentEntity;
use Src\Shared\Infrastructure\Eloquent\Mappers\ModelMapperAbstract;

class AppointmentMapper extends ModelMapperAbstract
{
    public static function toEntity($model): AppointmentEntity
    {
        $appointment = self::modelToArray($model);
        return new AppointmentEntity(
            $appointment['id'],
            $appointment['platform_id'],
            $appointment['date'],
            $appointment['start_time'],
            $appointment['end_time'],
            $appointment['user_id'],
            $appointment['purchase_order'],
            $appointment['sku_customer'],
            $appointment['market'],
            $appointment['description'],
            $appointment['transport_company'],
            $appointment['driver_name'],
            $appointment['driver_document'],
            $appointment['plate'],
            $appointment['products'],
            $appointment['observations'],
            $appointment['status'],
        );
    }

    public static function toFillableArray($entity)
    {
        return [];
    }
}
