<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Response;
use App\Core\CSRF;
use App\Core\Auth;
use App\Repositories\UserRepo;
use App\Services\NetgsmService;

require_once __DIR__.'/../Core/CSRF.php';
require_once __DIR__.'/../Core/Auth.php';
require_once __DIR__.'/../Core/Response.php';
require_once __DIR__.'/../Repositories/UserRepo.php';
require_once __DIR__.'/../Services/NetgsmService.php';

class AuthController {
  public static function showRegister(): void {
    $csrf = CSRF::token();
    require __DIR__.'/../Views/auth_register.php';
  }

  public static function register(): void {
    if (!CSRF::check($_POST['_csrf'] ?? '')) { Response::redirect('/register?e=csrf'); }
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '') ?: null;
    $phone = preg_replace('/\D+/', '', $_POST['phone'] ?? '');
    $pass  = (string)($_POST['password'] ?? '');

    if ($name==='' || $phone==='' || strlen($pass)<6) { Response::redirect('/register?e=validation'); }

    $user = UserRepo::findByPhone($phone);
    if (!$user) {
      $uid = UserRepo::create($name, $email, $phone, password_hash($pass, PASSWORD_BCRYPT));
      $user = UserRepo::findByPhone($phone);
    }
    $userId = (int)$user['id'];

    // OTP üret & kaydet
    $otp = self::generateOtp();
    $otpHash = password_hash($otp, PASSWORD_BCRYPT);
    UserRepo::createOtp($userId, $otpHash, self::ip(), self::ua(), OTP_TTL_SECONDS);

    // SMS gönder
    $msg = "TeklifKap dogrulama kodunuz: {$otp} (".(int)(OTP_TTL_SECONDS/60)." dk). Kodu kimseyle paylaşmayınız.";
    NetgsmService::sendSMS($phone, $msg);

    // Verify sayfasına
    Response::redirect('/verify?phone='.$phone);
  }

  public static function showVerify(): void {
    $csrf = CSRF::token();
    $phone = preg_replace('/\D+/', '', $_GET['phone'] ?? '');
    require __DIR__.'/../Views/auth_verify.php';
  }

  public static function verify(): void {
    if (!CSRF::check($_POST['_csrf'] ?? '')) { Response::redirect('/verify?e=csrf'); }
    $phone = preg_replace('/\D+/', '', $_POST['phone'] ?? '');
    $code  = trim($_POST['code'] ?? '');

    $user = UserRepo::findByPhone($phone);
    if (!$user) Response::redirect('/register?e=user');

    $otpRow = UserRepo::getLastActiveOtp((int)$user['id']);
    if (!$otpRow) Response::redirect('/verify?phone='.$phone.'&e=nootp');

    if (strtotime($otpRow['son_kullanma']) < time()) {
      Response::redirect('/verify?phone='.$phone.'&e=expired');
    }
    if ((int)$otpRow['deneme_sayisi'] >= OTP_MAX_ATTEMPTS) {
      Response::redirect('/verify?phone='.$phone.'&e=maxtry');
    }

    if (!password_verify($code, $otpRow['otp_hash'])) {
      UserRepo::increaseOtpAttempt((int)$otpRow['id']);
      Response::redirect('/verify?phone='.$phone.'&e=wrong');
    }

    // Başarılı
    UserRepo::consumeOtp((int)$otpRow['id']);
    UserRepo::activatePhone((int)$user['id']);
    Auth::login($user); // session’a koy
    Response::redirect('/dashboard');
  }

  public static function showLogin(): void {
    $csrf = CSRF::token();
    require __DIR__.'/../Views/auth_login.php';
  }

  public static function login(): void {
    if (!CSRF::check($_POST['_csrf'] ?? '')) { Response::redirect('/login?e=csrf'); }
    $phone = preg_replace('/\D+/', '', $_POST['phone'] ?? '');
    $pass  = (string)($_POST['password'] ?? '');

    $user = UserRepo::findByPhone($phone);
    if (!$user || !UserRepo::verifyPassword($user, $pass)) {
      Response::redirect('/login?e=creds');
    }
    if ($user['durum'] !== 'aktif') {
      Response::redirect('/login?e=notactive');
    }
    \App\Core\Auth::login($user);
    Response::redirect('/dashboard');
  }

  public static function logout(): void {
    \App\Core\Auth::logout();
    Response::redirect('/');
  }

  private static function generateOtp(): string {
    $d=''; for($i=0;$i<OTP_LENGTH;$i++) $d.=random_int(0,9);
    return $d;
  }
  private static function ip(): string { return $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0'; }
  private static function ua(): string { return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 250); }
}
