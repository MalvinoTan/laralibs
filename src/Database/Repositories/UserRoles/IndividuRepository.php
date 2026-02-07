<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\UserRoles;

use PsiMikroskil\Laralibs\Database\Repository;

class IndividuRepository extends Repository
{
    public function findUserIdByAkunMiso(string $akun_miso): ?int
    {
        $result = $this->builderShouldBuilt()->builder()
            ->where('peran_individu.akun_miso', $akun_miso)
            ->join($this->connection_name . 'peran_individu', 'peran_individu.id_individu', 'individu.id')
            ->distinct()
            ->first('individu.id');

        return $result->id ?? null;
    }
}