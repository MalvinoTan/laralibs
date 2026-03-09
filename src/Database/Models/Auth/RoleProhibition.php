<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $id_tipe_individu
 * @property int $id_permission
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class RoleProhibition extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_prohibition';

    /**
     * @var array
     */
    protected $fillable = [
        'id_tipe_individu',
        'id_permission',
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
