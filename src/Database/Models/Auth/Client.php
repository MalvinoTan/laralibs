<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $secret
 * @property string $icon
 * @property string $callback_path
 * @property string $entrypoint_path
 * @property string $action_path
 * @property boolean $status
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 *
 * @property Collection $scope
 * @property Collection $clientEndpoint
 * @property Collection $clientAction
 */
class Client extends ModelWithTimeStamp
{
    protected $table = 'client';

    protected $connection = 'auth';

    protected $hidden = [
        'secret'
    ];

    protected $fillable = [
        'name',
        'description',
        'secret',
        'icon',
        'callback_path',
        'entrypoint_path',
        'action_path',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];

    public function clientEndpoint(): HasMany
    {
        return $this->hasMany(ClientEndpoint::class, 'client_id', 'id');
    }

    public function clientAction(): HasMany
    {
        return $this->hasMany(ClientAction::class, 'client_id', 'id');
    }

    public function scope(): BelongsToMany
    {
        return $this->belongsToMany(Scope::class, 'client_scope', 'client_id', 'id_scope');
    }
}
