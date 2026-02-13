<?php

namespace PsiMikroskil\Laralibs\Auth;

use Closure;
use Illuminate\Auth\AuthManager;
use Illuminate\Auth\SessionGuard;
use Illuminate\Auth\TokenGuard;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Contracts\Auth\Guard;
use Illuminate\Contracts\Auth\StatefulGuard;
use Illuminate\Contracts\Auth\UserProvider;
use Illuminate\Contracts\Cookie\QueueingFactory;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Contracts\Session\Session;
use Illuminate\Support\Facades\Auth as BaseAuth;
use Illuminate\Support\Timebox;
use PsiMikroskil\Laralibs\Auth\Contracts\AuditableUser;
use PsiMikroskil\Laralibs\Auth\Contracts\AuthorizableUser;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Tymon\JWTAuth\Contracts\JWTSubject;

/**
 * @method static Guard|StatefulGuard|static guard(string|null $name = null)
 * @method static SessionGuard createSessionDriver(string $name, array $config)
 * @method static TokenGuard createTokenDriver(string $name, array $config)
 * @method static string getDefaultDriver()
 * @method static void shouldUse(string $name)
 * @method static void setDefaultDriver(string $name)
 * @method static AuthManager viaRequest(string $driver, callable $callback)
 * @method static Closure userResolver()
 * @method static AuthManager resolveUsersUsing(Closure $userResolver)
 * @method static AuthManager extend(string $driver, Closure $callback)
 * @method static AuthManager provider(string $name, Closure $callback)
 * @method static bool hasResolvedGuards()
 * @method static AuthManager forgetGuards()
 * @method static AuthManager setApplication(Application $app)
 * @method static UserProvider|null createUserProvider(string|null $provider = null)
 * @method static string getDefaultUserProvider()
 * @method static bool check()
 * @method static bool guest()
 * @method static AuthorizableUser|Authenticatable|AuditableUser|JWTSubject|null user()
 * @method static int|string|null id()
 * @method static bool validate(array $credentials = [])
 * @method static bool hasUser()
 * @method static void setUser(Authenticatable $user)
 * @method static bool attempt(array $credentials = [], bool $remember = false)
 * @method static bool once(array $credentials = [])
 * @method static void login(Authenticatable $user, bool $remember = false)
 * @method static Authenticatable|bool loginUsingId(mixed $id, bool $remember = false)
 * @method static Authenticatable|bool onceUsingId(mixed $id)
 * @method static bool viaRemember()
 * @method static void logout()
 * @method static Response|null basic(string $field = 'email', array $extraConditions = [])
 * @method static Response|null onceBasic(string $field = 'email', array $extraConditions = [])
 * @method static bool attemptWhen(array $credentials = [], array|callable|null $callbacks = null, bool $remember = false)
 * @method static void logoutCurrentDevice()
 * @method static Authenticatable|null logoutOtherDevices(string $password, string $attribute = 'password')
 * @method static void attempting(mixed $callback)
 * @method static Authenticatable getLastAttempted()
 * @method static string getName()
 * @method static string getRecallerName()
 * @method static SessionGuard setRememberDuration(int $minutes)
 * @method static QueueingFactory getCookieJar()
 * @method static void setCookieJar(QueueingFactory $cookie)
 * @method static Dispatcher getDispatcher()
 * @method static void setDispatcher(Dispatcher $events)
 * @method static Session getSession()
 * @method static Authenticatable|null getUser()
 * @method static Request getRequest()
 * @method static SessionGuard setRequest(Request $request)
 * @method static Timebox getTimebox()
 * @method static Authenticatable authenticate()
 * @method static SessionGuard forgetUser()
 * @method static UserProvider getProvider()
 * @method static void setProvider(UserProvider $provider)
 * @method static void macro(string $name, object|callable $macro)
 * @method static void mixin(object $mixin, bool $replace = true)
 * @method static bool hasMacro(string $name)
 * @method static void flushMacros()
 *
 * @see AuthManager
 * @see SessionGuard
 */
class Auth extends BaseAuth
{

}