<?php

namespace PsiMikroskil\Laralibs\Validation\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class EmailOrArrayOfEmail implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param string $attribute
     * @param mixed $value
     * @param Closure $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = is_array($value) ? $value : [$value];

        foreach ($value as $email) {
            if (!$this->isValidEmail($email)) {
                $fail(trans('validation.fails.email_or_array_of_email'));
            }
        }
    }

    /**
     * @param $email
     * @return bool
     */
    private function isValidEmail($email): bool
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL);
    }

}