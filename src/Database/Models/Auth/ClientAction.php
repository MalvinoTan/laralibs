<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $client_id
 * @property string $name
 * @property string $hook
 * @property bool $status
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class ClientAction extends ModelWithTimeStamp
{
    protected $table = 'client_action';

    protected $connection = 'auth';

    protected $fillable = [
        'client_id',
        'name',
        'hook',
        'status',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];
}
