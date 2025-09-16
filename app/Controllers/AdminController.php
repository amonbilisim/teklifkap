<?php
declare(strict_types=1);
namespace App\Controllers;
use App\Core\Response;
use App\Core\Auth;

class AdminController {
  public static function loginForm(): void {
    require __DIR__.'/../Views/admin_login.php';
  }
  public static function dashboard(): void {
    if (!Auth::isAdmin()) Response::redirect('/admin/login');
    require __DIR__.'/../Views/admin_dashboard.php';
  }
}
