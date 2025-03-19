<?php

namespace Src\Shared\Infrastructure\Validations;

use Src\Shared\Infrastructure\Rules\NameRule;
use Illuminate\Validation\InvokableValidationRule;

class NameValidation
{
    public function validate($attribute, $value, $parameters, $validator)
    {
        $rule = InvokableValidationRule::make(new NameRule());
        $rule->setValidator($validator);
        return $rule->passes($attribute, $value);
    }
    public function replace($message, $attribute)
    {
        return str_replace(':attribute', $attribute, $message);
    }
}
