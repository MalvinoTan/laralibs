<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $id_permission
 * @property int $client_id
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class ClientPermission extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'client_permission';

    /**
     * @var array
     */
    protected $fillable = [
        'id_permission',
        'client_id',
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
}
