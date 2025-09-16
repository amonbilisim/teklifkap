<?php
declare(strict_types=1);
namespace App\Core;

class Auth {
  public static function requireLogin(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['user'])) {
      Response::redirect('/login');
    }
  }

  public static function user(): ?array {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return $_SESSION['user'] ?? null;
  }

  public static function login(array $user): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    $_SESSION['user'] = $user;
  }

  public static function logout(): void {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    unset($_SESSION['user']);
  }

  public static function isAdmin(): bool {
    $u = self::user();
    return $u && (int)$u['rol_id'] === 1;
  }
}
