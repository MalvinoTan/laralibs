<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $id_parent
 * @property int $id_child
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 * /
 */
class RoleHierarchy extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'role_hierarchy';

    /**
     * @var array
     */
    protected $fillable = [
        'id_parent',
        'id_child',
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
