<?php

namespace PsiMikroskil\Laralibs\Auth\Contracts;

interface AuditableUser
{
    public function getIdIndividuPelaku(): int;

    public function getIdIndividu(): int;

    public function getIdUserAccount(): int;

    public function getIdIndividuSuperUser(): ?int;

    public function getIdAccountSuperUser(): ?int;
}