<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
declare(strict_types=1);
require_once __DIR__.'/../app/Config/config.php';
require_once __DIR__.'/../app/Controllers/AuthController.php';
require_once __DIR__.'/../app/Controllers/AuctionController.php';
require_once __DIR__.'/../app/Controllers/AdminController.php';

use App\Controllers\AuthController;
use App\Controllers\AuctionController;
use App\Controllers\AdminController;

if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function route($method, $pattern, $callback) {
    static $routes = [];
    
    if ($callback !== null) {
        $routes[] = [$method, '#^'.$pattern.'$#', $callback];
        return;
    }
    
    global $uri;
    foreach ($routes as [$m, $regex, $cb]) {
        if ($m === $method && preg_match($regex, $uri, $matches)) {
            array_shift($matches);
            return $cb(...$matches);
        }
    }
    
    return null;
}

/* ROUTES */
// Home
route('GET','/', fn()=> AuctionController::home());
// Auth
route('GET','/register', fn()=> AuthController::showRegister());
route('POST','/register', fn()=> AuthController::register());
route('GET','/verify', fn()=> AuthController::showVerify());
route('POST','/verify', fn()=> AuthController::verify());
route('GET','/login', fn()=> AuthController::showLogin());
route('POST','/login', fn()=> AuthController::login());
route('GET','/logout', fn()=> AuthController::logout());
// Dashboard
route('GET','/dashboard', fn()=> AuctionController::dashboard());
// Auction
route('GET','/ilan/yeni', fn()=> AuctionController::showNew());
route('POST','/ilan', fn()=> AuctionController::create());
route('GET','/ilan/(\d+)', fn($id)=> AuctionController::detail((int)$id));
route('POST','/ilan/(\d+)/teklif', fn($id)=> AuctionController::bid((int)$id));
// Admin
route('GET','/admin/login', fn()=> AdminController::loginForm());
route('GET','/admin', fn()=> AdminController::dashboard());

// Dispatch
$result = route($method, $uri, null);

if ($result === null) {
    http_response_code(404);
    echo '404 - Sayfa bulunamadı';
}
?>