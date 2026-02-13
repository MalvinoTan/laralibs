<?php

namespace PsiMikroskil\Laralibs\Auth;

use Illuminate\Http\Request;
use Tymon\JWTAuth\Blacklist;
use Tymon\JWTAuth\Contracts\JWTSubject;
use Tymon\JWTAuth\Factory;
use Tymon\JWTAuth\Http\Parser\Parser;
use Tymon\JWTAuth\JWTAuth;
use Tymon\JWTAuth\Manager;
use Tymon\JWTAuth\Payload;
use Tymon\JWTAuth\Token;

/**
 * @method static JWTAuth       attempt(array $credentials)
 * @method static JWTSubject|false authenticate()
 * @method static JWTSubject|false toUser()
 * @method static JWTSubject user()
 * @method static string fromSubject(JWTSubject $subject)
 * @method static string fromUser(JWTSubject $user)
 * @method static string refresh(bool $forceForever = false, bool $resetClaims = false)
 * @method static \Tymon\JWTAuth\JWT invalidate(bool $forceForever = false)
 * @method static Payload checkOrFail()
 * @method static Payload|bool check(bool $getPayload = false)
 * @method static Token|null getToken()
 * @method static \Tymon\JWTAuth\JWT parseToken()
 * @method static Payload getPayload()
 * @method static Payload payload()
 * @method static mixed getClaim(string $claim)
 * @method static Payload makePayload(JWTSubject $subject)
 * @method static bool checkSubjectModel(string|object $model)
 * @method static \Tymon\JWTAuth\JWT setToken(Token|string $token)
 * @method static \Tymon\JWTAuth\JWT unsetToken()
 * @method static \Tymon\JWTAuth\JWT setRequest(Request $request)
 * @method static \Tymon\JWTAuth\JWT lockSubject(bool $lock)
 * @method static Manager manager()
 * @method static Parser parser()
 * @method static Factory factory()
 * @method static Blacklist blacklist()
 * @method static \Tymon\JWTAuth\JWT customClaims(array $customClaims)
 * @method static \Tymon\JWTAuth\JWT claims(array $customClaims)
 * @method static array getCustomClaims()
 *
 * @deprecated JWTAuth is pretty much deprecated
 * @see JWTAuth
 */
class Jwt extends JWTAuth
{

}