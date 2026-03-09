<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $name
 * @property string $description
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class Scope extends ModelWithTimeStamp
{
    protected $table = 'scope';

    protected $connection = 'auth';

    protected $fillable = [
        'name',
        'description',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];
}
