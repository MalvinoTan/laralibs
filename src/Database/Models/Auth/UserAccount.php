<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PsiMikroskil\Laralibs\Database\Models\UserRoles\Individu;
use PsiMikroskil\Laralibs\Database\Models\UserRoles\TipeIndividu;
use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $id_individu
 * @property string $email_outlook
 * @property string $username_miso
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 *
 * @property Collection $permission
 * @property Collection $userPermission
 * @property Collection $prohibition
 * @property Collection $userProhibition
 * @property Collection $role
 * @property Collection $dhcpMacWhitelist
 * @property Individu $individu
 */
class UserAccount extends ModelWithTimeStamp
{
    protected $table = 'user_account';

    protected $connection = 'auth';

    public function permission(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_permission', 'id_user_account', 'id_permission');
    }

    public function userPermission(): HasMany
    {
        return $this->hasMany(UserPermission::class, 'id_user_account', 'id');
    }

    public function prohibition(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'user_prohibition', 'id_user_account', 'id_permission');
    }

    public function userProhibition(): HasMany
    {
        return $this->hasMany(UserProhibition::class, 'id_user_account', 'id');
    }

    public function role(): BelongsToMany
    {
        return $this->belongsToMany(TipeIndividu::class, 'user_roles.peran_individu', 'id_user_account', 'id_tipe_individu');
    }

    public function dhcpMacWhitelist(): HasMany
    {
        return $this->hasMany(DHCPMacWhitelist::class, 'id_user_account', 'id');
    }

    public function individu(): BelongsTo
    {
        return $this->belongsTo(Individu::class, 'id_individu', 'id');
    }
}
