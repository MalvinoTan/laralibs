<?php

namespace PsiMikroskil\Laralibs\Database\Models\UserRoles;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $id_individu
 * @property int $id_tipe_individu
 * @property int $id_user_account
 * @property string $akun_miso
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class PeranIndividu extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'peran_individu';
    /**
     * @var array
     */
    protected $fillable = [
        'id_individu',
        'id_tipe_individu',
        'id_user_account',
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
}
