<?php

namespace Src\Shared\Infrastructure\Traits;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

trait RequestFailedValidation
{
    protected function failedValidation(Validator $validator)
    {
        $errores = collect($this->validator->errors())
            ->undot();

        throw new HttpResponseException(response()
            ->json([
                'status' => 422,
                'message' => $this->validator->errors()->first() ?? 'Hubo un error de validación',
                'errors' =>  $errores->toArray()
            ], 422));
    }
}
