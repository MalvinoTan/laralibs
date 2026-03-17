<?php

namespace PsiMikroskil\Laralibs\Http;

use Illuminate\Foundation\Http\FormRequest;
use PsiMikroskil\Laralibs\Http\Contracts\EnforcerContract;
use PsiMikroskil\Laralibs\Http\Exceptions\InvalidEnforcerException;

class Request extends FormRequest
{
    protected ?string $enforcer;

    /**
     * @throws InvalidEnforcerException
     */
    public function authorize(): bool
    {
        if (isset($this->enforcer)) {
            $enforcer = new $this->enforcer();

            if ($enforcer instanceof EnforcerContract) {
                return $enforcer->handle($this);
            } else {
                throw new InvalidEnforcerException();
            }
        }

        return true;
    }
}