<?php

namespace PsiMikroskil\Laralibs\Http\Traits;

use Illuminate\Contracts\Validation\Validator;
use PsiMikroskil\Laralibs\Auth\Exceptions\UnauthorizedException;
use PsiMikroskil\Laralibs\Validation\Exceptions\ValidationException;
use Symfony\Component\HttpFoundation\JsonResponse;

trait ApiRequest
{
    /**
     * Throw custom exception when user is unauthorized
     *
     * @return JsonResponse
     * @throws UnauthorizedException
     */
    public function failedAuthorization(): JsonResponse
    {
        throw new UnauthorizedException();
    }

    /**
     * Throw custom exception when validation fails
     *
     * @param Validator $validator
     * @return JsonResponse
     * @throws ValidationException
     */
    public function failedValidation(Validator $validator): JsonResponse
    {
        throw new ValidationException($validator->errors()->first(), 422);
    }

    /**
     * Force the request to be treated as if it expects a JSON response.
     *
     * This ensures that for actions like validation failures, the response
     * will be a JSON object containing errors instead of a redirect.
     *
     * @return bool
     */
    public function expectsJson(): bool
    {
        return true;
    }
}