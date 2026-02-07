<?php

namespace PsiMikroskil\Laralibs\Database\Repositories\Auth\Traits;

use Illuminate\Support\Collection;

trait RoleAuthorizerMethod
{
    public function findManyByManyRoleIds(array $roles, string $client_id, array $selects = []): Collection
    {
        if (empty($selects)) {
            $selects = $this->defaultSelect();
        }

        return $this->createBuilder()->addDefaultJoin()->builder()
            ->select($selects)
            ->whereIn('id_tipe_individu', $roles)
            ->where('client_id', $client_id)
            ->get();
    }

    protected function defaultSelect(): array
    {
        return [
            'permission.*'
        ];
    }

    public function addDefaultJoin(): static
    {
        $this->builder()->join('permission', 'permission.id', $this->getTableName() . '.id_permission');

        return $this;
    }
}