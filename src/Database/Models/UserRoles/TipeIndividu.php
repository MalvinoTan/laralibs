<?php

namespace PsiMikroskil\Laralibs\Database\Models\UserRoles;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use PsiMikroskil\Laralibs\Database\Models\Auth\Permission;
use PsiMikroskil\Laralibs\Database\Models\Auth\RolePermission;
use PsiMikroskil\Laralibs\Database\Models\Auth\RoleProhibition;
use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $nama
 * @property string $keterangan
 * @property boolean $status_aktif
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 *
 * @property Collection $permission
 * @property Collection $rolePermission
 * @property Collection $prohibition
 * @property Collection $roleProhibition
 * @property Collection $child
 */
class TipeIndividu extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tipe_individu';

    /**
     * @var array
     */
    protected $fillable = [
        'nama',
        'keterangan',
        'status_aktif',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'user_roles';

    public function permission(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permission', 'id_tipe_individu', 'id_permission');
    }

    public function rolePermission(): HasMany
    {
        return $this->hasMany(RolePermission::class, 'id_tipe_individu', 'id');
    }

    public function prohibition(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_prohibition', 'id_tipe_individu', 'id_permission');
    }

    public function roleProhibition(): HasMany
    {
        return $this->hasMany(RoleProhibition::class, 'id_tipe_individu', 'id');
    }

    public function child(): BelongsToMany
    {
        return $this->belongsToMany(TipeIndividu::class, 'auth.role_hierarchy', 'id_parent', 'id_child');
    }

    public function allChild(): Collection
    {
        $children = $this->child()->get();

        return $children->flatMap(function ($child) {
            return collect([$child])->merge($child->allChild());
        })->unique('id')->values();
    }
}
