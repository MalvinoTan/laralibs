<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property string $description
 * @property string $ip_address
 * @property string $mac_address
 * @property boolean $status
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class DHCPMacWhitelist extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dhcp_mac_whitelist';

    /**
     * @var array
     */
    protected $fillable = [
        'description',
        'id_individu',
        'ip_address',
        'mac_address',
        'status',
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
