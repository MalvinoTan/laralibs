<?php

namespace PsiMikroskil\Laralibs\Authorizer\DataTransferObjects;

use Exception;

final readonly class AuthorizerUserAccountData
{
    public function __construct(
        protected int    $id_user_account,
        protected int    $id_individu,
        protected string $username_miso,
        protected string $email_outlook,
    )
    {
    }

    /**
     * @throws Exception
     */
    public static function fromArray(array $data): AuthorizerUserAccountData
    {
        if (
            !isset($data['id_user_account']) ||
            !isset($data['id_individu']) ||
            !isset($data['username_miso']) ||
            !isset($data['email_outlook'])
        ) {
            throw new Exception('Invalid User Account Data');
        }

        return new self(
            $data['id_user_account'],
            $data['id_individu'],
            $data['username_miso'],
            $data['email_outlook']
        );
    }

    public function toArray(): array
    {
        return [
            'id_user_account' => $this->id_user_account,
            'id_individu' => $this->id_individu,
            'username_miso' => $this->username_miso,
            'email_outlook' => $this->email_outlook
        ];
    }

    public function getIdUserAccount(): ?int
    {
        return $this->id_user_account ?? null;
    }

    public function getIdIndividu(): ?int
    {
        return $this->id_individu ?? null;
    }

    public function getUsernameMiso(): ?string
    {
        return $this->username_miso ?? null;
    }

    public function getEmailOutlook(): ?string
    {
        return $this->email_outlook ?? null;
    }
}