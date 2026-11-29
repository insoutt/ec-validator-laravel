<?php

namespace Insoutt\EcValidatorLaravel\Rules;

use Illuminate\Contracts\Validation\ValidationRule;
use Insoutt\EcValidator\EcValidator;

class Cedula implements ValidationRule
{
    /**
     * Run the validation rule.
     */
    public function validate(string $attribute, mixed $value, \Closure $fail): void
    {
        $validator = EcValidator::make();

        if (! $validator->validateCedula($value)) {
            $fail('validation.ec_cedula')->translate();
        }
    }
}
