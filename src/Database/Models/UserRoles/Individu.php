<?php

namespace PsiMikroskil\Laralibs\Database\Models\UserRoles;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $nama
 * @property boolean $jenis_kelamin
 * @property string $tempat_lahir
 * @property string $tanggal_lahir
 * @property string $alamat
 * @property string $alamat_ktp
 * @property int $id_kota
 * @property int $id_kecamatan
 * @property string $kelurahan
 * @property string $kode_pos_alamat
 * @property int $agama
 * @property string $nomor_handphone
 * @property string $nomor_telepon
 * @property string $email
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class Individu extends ModelWithTimeStamp
{
    protected $table = 'individu';

    protected $connection = 'user_roles';
}
