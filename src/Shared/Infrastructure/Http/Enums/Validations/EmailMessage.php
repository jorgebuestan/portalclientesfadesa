<?php

namespace Src\Shared\Infrastructure\Http\Enums\Validations;

enum EmailMessage: string
{
    case REQUIRED = 'El correo electrónico es obligatorio';
    case INVALID = 'El correo electrónico no tiene un formato válido';
    case UNIQUE = 'Ya existe un usuario en nuestros registros con ese correo electrónico';
    case EXISTS = 'El correo electrónico no existe en nuestros registros';
    case MAX = 'El correo electrónico debe tener como máximo 150 caracteres';
    case STRING = 'El correo electrónico debe ser un string';
}
