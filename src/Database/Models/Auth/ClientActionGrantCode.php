<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $client_id
 * @property int $id_client_action
 * @property int $id_client_endpoint
 * @property int $id_user_account
 * @property string $code
 * @property bool $revoked
 * @property string $waktu_expired
 * @property string $waktu_buat
 * @property string $waktu_ubah
 * @property int $pelaku
 */
class ClientActionGrantCode extends ModelWithTimeStamp
{
    protected $table = 'client_action_grant_code';

    protected $connection = 'auth';

    protected $fillable = [
        'client_id',
        'id_client_action',
        'id_client_endpoint',
        'id_user_account',
        'code',
        'revoked',
        'waktu_expired',
        'waktu_buat',
        'waktu_ubah',
        'pelaku'
    ];
}
