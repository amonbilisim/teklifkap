<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Core\DB;
use PDO;

class UserRepo {
  public static function findByPhone(string $phone): ?array {
    $pdo = DB::pdo();
    $st = $pdo->prepare("SELECT * FROM kullanicilar WHERE telefon=? LIMIT 1");
    $st->execute([$phone]);
    return $st->fetch() ?: null;
  }

  public static function create(string $name, ?string $email, string $phone, string $passwordHash): int {
    $pdo = DB::pdo();
    $st = $pdo->prepare("INSERT INTO kullanicilar(ad_soyad, eposta, telefon, sifre_hash, durum, rol_id, olusturma_tarihi, guncelleme_tarihi)
      VALUES (?,?,?,?, 'beklemede', 2, NOW(), NOW())");
    $st->execute([$name,$email,$phone,$passwordHash]);
    return (int)$pdo->lastInsertId();
  }

  public static function activatePhone(int $userId): void {
    $pdo = DB::pdo();
    $pdo->prepare("UPDATE kullanicilar SET durum='aktif', telefon_dogrulama_tarihi=NOW() WHERE id=?")->execute([$userId]);
  }

  public static function verifyPassword(array $user, string $pass): bool {
    return password_verify($pass, $user['sifre_hash'] ?? '');
  }

  // OTP kayıtları
  public static function createOtp(int $userId, string $otpHash, string $ip, string $ua, int $ttlSeconds): void {
    $pdo = DB::pdo();
    $pdo->prepare("INSERT INTO kullanici_telefon_otp(kullanici_id, otp_hash, son_kullanma, deneme_sayisi, yeniden_gonderim_sayisi, son_gonderim, ip, user_agent, kullanildi, olusturma_tarihi)
      VALUES (?,?,?,?,0, NOW(), ?, ?, 0, NOW())")
      ->execute([$userId, $otpHash, date('Y-m-d H:i:s', time()+$ttlSeconds), 0, $ip, $ua]);
  }

  public static function getLastActiveOtp(int $userId): ?array {
    $pdo = DB::pdo();
    $st = $pdo->prepare("SELECT * FROM kullanici_telefon_otp WHERE kullanici_id=? AND kullanildi=0 ORDER BY id DESC LIMIT 1");
    $st->execute([$userId]);
    return $st->fetch() ?: null;
  }

  public static function increaseOtpAttempt(int $otpId): void {
    DB::pdo()->prepare("UPDATE kullanici_telefon_otp SET deneme_sayisi = deneme_sayisi+1 WHERE id=?")->execute([$otpId]);
  }

  public static function consumeOtp(int $otpId): void {
    DB::pdo()->prepare("UPDATE kullanici_telefon_otp SET kullanildi=1 WHERE id=?")->execute([$otpId]);
  }
}
