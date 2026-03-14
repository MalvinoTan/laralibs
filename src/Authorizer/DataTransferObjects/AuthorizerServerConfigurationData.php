<?php

namespace PsiMikroskil\Laralibs\Authorizer\DataTransferObjects;

final readonly class AuthorizerServerConfigurationData
{
    public function __construct(
        protected string $user_rbac_uri,
        protected string $user_account_uri,
    )
    {
    }

    public function getUserRbacDataURI(): ?string
    {
        return $this->user_rbac_uri ?? null;
    }

    public function getUserAccountDataURI(): ?string
    {
        return $this->user_account_uri ?? null;
    }

    public function toArray(): array
    {
        return [
            'user_rbac_uri' => $this->user_rbac_uri,
            'user_account_uri' => $this->user_account_uri,
        ];
    }
}