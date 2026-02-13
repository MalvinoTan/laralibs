<?php

namespace PsiMikroskil\Laralibs\Auth;

use Throwable;
use Tymon\JWTAuth\Facades\JWTAuth;

/**
 * @deprecated We pretty much don't need this class anymore aside for the legacy code
 */
class DeprecatedJwt
{
    /**
     * Active token that used to decoded
     *
     * @var string $token
     */
    protected string $token;

    /**
     * Decoded payload from jwt token
     *
     * @var array|null $payload
     */
    protected ?array $payload = null;

    /**
     * Load jwt token and decode it
     *
     * @param string $token
     * @return self
     */
    public static function load(string $token): self
    {
        $jwt = new self();
        $jwt->token = $token;
        $jwt->payload = JWTAuth::setToken($token)->getPayload()->toArray();

        return $jwt;
    }

    /**
     * Blacklist current token
     *
     * @return bool
     */
    public function blacklist(): bool
    {
        try {
            if (!$this->payload('jti')) {
                return false;
            }


            // Disable for now
//            $repository = new BlacklistedTokenRepository();
//            $repository->create([
//                'jti' => $this->payload('jti'),
//                'blacklisted_at' => now()
//            ]);

            return true;
        } catch (Throwable) {
            return false;
        }
    }

    /**
     * Get payload from jwt token
     *
     * @param string|null $key
     * @param mixed|null $fallback
     * @return mixed
     */
    public function payload(?string $key = null, mixed $fallback = null): mixed
    {
        return is_null($key) ? $this->payload : $this->payload[$key] ?? $fallback;
    }
}