<?php
declare(strict_types=1);
namespace App\Core;

require_once __DIR__.'/../Config/config.php';

class CSRF {
  public static function token(): string {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = hash_hmac('sha256', bin2hex(random_bytes(16)), CSRF_SECRET);
    }
    return $_SESSION['csrf_token'];
  }
  public static function check(string $token): bool {
    if (session_status() !== PHP_SESSION_ACTIVE) session_start();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
  }
}
