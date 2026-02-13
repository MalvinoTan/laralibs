<?php

namespace PsiMikroskil\Laralibs\Auth\Traits;

trait CanAuditUser
{
    public function getIdIndividuPelaku(): int
    {
        if (method_exists($this, 'getIdIndividuSuperUser')) {
            return $this->getIdIndividuSuperUser() ?? $this->getIdIndividu();
        }

        return $this->getIdIndividu();
    }

    public function getIdIndividu(): int
    {
        return $this->id_individu;
    }

    public function getIdUserAccount(): int
    {
        return $this->id_user_account;
    }

    public function getIdIndividuSuperUser(): ?int
    {
        return $this->id_individu_super_user ?? null;
    }

    public function getIdAccountSuperUser(): ?int
    {
        return $this->id_account_super_user ?? null;
    }
}