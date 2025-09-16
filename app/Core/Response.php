<?php
declare(strict_types=1);
namespace App\Core;

class Response {
  public static function json(array $data, int $code=200): void {
    http_response_code($code);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
  }
  public static function redirect(string $path): void {
    header("Location: {$path}");
    exit;
  }
}
