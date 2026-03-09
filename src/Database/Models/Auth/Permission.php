<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PsiMikroskil\Laralibs\Database\Model;
use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 *
 * @property Collection $client
 * @property Collection $clientPermission
 */
class Permission extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'permission';

    /**
     * @var array
     */
    protected $fillable = [
        'name',
        'description',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'auth';

    public function client(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, 'client_permission', 'id_permission', 'client_id');
    }

    public function clientPermission(): HasMany
    {
        return $this->hasMany(ClientPermission::class, 'id_permission', 'id');
    }
}
