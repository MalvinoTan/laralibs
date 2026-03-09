<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $client_id
 * @property int $id_scope
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class ClientScope extends ModelWithTimeStamp
{
    protected $table = 'client_scope';

    protected $connection = 'auth';

    protected $fillable = [
        'client_id',
        'id_scope',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];
}
