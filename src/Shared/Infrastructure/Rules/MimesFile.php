<?php

namespace Src\Shared\Infrastructure\Rules;

use Closure;
use Illuminate\Support\Facades\Storage;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Contracts\Validation\ValidatorAwareRule;
use Illuminate\Validation\Validator;

class MimesFile implements ValidationRule, ValidatorAwareRule
{
    /**
     * The validator instance.
     *
     * @var \Illuminate\Validation\Validator
     */
    protected $validator;
    public $implicit = true;

    /**
     * @param string[] $mimes
     * @param string $disk
     */
    public function __construct(
        public array $mimes,
        public string $disk = 'local',
    ) {
    }
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!in_array(Storage::disk($this->disk)->mimeType($value['key']), $this->mimes)) {
            $fail('El :attribute no tiene el formato correcto. Solo se permiten los tipos :types');
        }
    }
    /**
     * Set the current validator.
     */
    public function setValidator(Validator $validator): static
    {
        $this->validator = $validator;

        return $this;
    }
}
