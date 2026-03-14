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

    public function getUserRbacDataURI(): ?int
    {
        return $this->user_rbac_uri ?? null;
    }

    public function getUserAccountDataURI(): ?int
    {
        return $this->user_account_uri ?? null;
    }
}