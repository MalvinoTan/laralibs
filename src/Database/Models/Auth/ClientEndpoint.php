<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $client_id
 * @property string $url
 * @property int $id_endpoint_type
 * @property string $description
 * @property boolean $status
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class ClientEndpoint extends ModelWithTimeStamp
{
    protected $table = 'client_endpoint';

    protected $connection = 'auth';

    protected $fillable = [
        'client_id',
        'url',
        'description',
        'id_endpoint_type',
        'status',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];

}
