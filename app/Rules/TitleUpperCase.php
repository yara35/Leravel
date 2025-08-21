<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class TitleUpperCase implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // if (strtoupper($value) !== $value) {
        //     $fail('The :attribute must be in uppercase.');
        // }
        if (!preg_match('/^[A-Z\s]+$/', $value)) {
            $fail ('The :attribute must be in uppercase and contain only letters and spaces.');
        }
    }
}
