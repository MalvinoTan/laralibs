<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\UserRoles;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use PsiMikroskil\Laralibs\Database\Repository;

class PeranIndividuRepository extends Repository
{
    public function findByIdUserAccount(string $id_user_account): Collection
    {
        return $this->builderShouldBuilt()->builder()
            ->join($this->connection_name . '.tipe_individu', 'tipe_individu.id', 'peran_individu.id_tipe_individu')
            ->select('tipe_individu.*')
            ->where('id_user_account', $id_user_account)
            ->get();
    }

    public function findAllRoleDescendantIds(array $roles, string $auth_connection_name = 'auth'): array
    {
        if (empty($roles)) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($roles), '?'));
        $connection_name = $this->getDefaultConnectionName();

        $query = <<<SQL
                WITH RECURSIVE role_descendants (id) AS (
                    SELECT id
                    FROM $connection_name.tipe_individu
                    WHERE id IN ($placeholders)
                    UNION ALL
                    SELECT rh.id_child
                    FROM $auth_connection_name.role_hierarchy rh
                    JOIN role_descendants rd ON rh.id_parent = rd.id
                )
                SELECT DISTINCT id FROM role_descendants
                SQL;

        $results = DB::connection($connection_name)->select($query, $roles);

        return array_map(fn($item) => $item->id, $results);
    }
}