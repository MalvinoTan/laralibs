<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\Auth;

use PsiMikroskil\Laralibs\Database\Repository;

class UserAccountRepository extends Repository
{
    public function findAccountIdByEmailOutlook(string $email_outlook): ?int
    {
        $result = $this->builderShouldBuilt()->builder()
            ->where($this->table_name . '.email_outlook', $email_outlook)
            ->distinct()
            ->first($this->table_name . '.id');

        return $result->id ?? null;
    }

    public function findAccountIdByUsernameMiso(string $username_miso): ?int
    {
        $result = $this->builderShouldBuilt()->builder()
            ->where($this->table_name . '.username_miso', $username_miso)
            ->distinct()
            ->first($this->table_name . '.id');

        return $result->id ?? null;
    }

    public function validateIdUserAccountAndIdIndividu(int $id_user_account, int $id_individu): bool
    {
        return $this->builderShouldBuilt()->builder()
            ->where($this->table_name . '.id', $id_user_account)
            ->where($this->table_name . '.id_individu', $id_individu)
            ->exists();
    }
}