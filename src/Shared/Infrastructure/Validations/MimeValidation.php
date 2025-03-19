<?php

namespace Src\Shared\Infrastructure\Validations;

use Illuminate\Validation\InvokableValidationRule;
use Src\Shared\Infrastructure\Rules\MimesFile;

class MimeValidation
{
    public function validate($attribute, $value, $parameters, $validator)
    {
        $rule = InvokableValidationRule::make(new MimesFile($parameters, 's3'));
        $rule->setValidator($validator);
        return $rule->passes($attribute, $value);
    }
    public function replace($message, $attribute, $rule, $parameters)
    {
        return str_replace(':types', collect($parameters)->join(','), $message);
    }
}
