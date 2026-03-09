<?php

namespace PsiMikroskil\Laralibs\Database\Models\Auth;

use PsiMikroskil\Laralibs\Database\ModelWithTimeStamp;

/**
 * @property int $id
 * @property int $client_id
 * @property string $code
 * @property int id_user_account
 * @property int $id_super_user
 * @property ?string $nonce
 * @property string $scope
 * @property string $code_challenge
 * @property boolean $revoked
 * @property string $waktu_expired
 * @property string $waktu_buat
 * @property string $waktu_ubah
 */
class AuthCode extends ModelWithTimeStamp
{
    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'auth_code';

    /**
     * @var array
     */
    protected $fillable = [
        'client_id',
        'code',
        'id_user_account',
        'id_super_user',
        'nonce',
        'scope',
        'code_challenge',
        'revoked',
        'waktu_expired',
        'waktu_buat',
        'waktu_ubah',
    ];

    /**
     * The connection name for the model.
     *
     * @var string
     */
    protected $connection = 'auth';
}
