<?php
declare(strict_types=1);
namespace App\Controllers;

use App\Core\Auth;
use App\Core\Response;
use App\Core\CSRF;
use App\Repositories\AuctionRepo;

require_once __DIR__.'/../Core/Auth.php';
require_once __DIR__.'/../Core/Response.php';
require_once __DIR__.'/../Core/CSRF.php';
require_once __DIR__.'/../Repositories/AuctionRepo.php';

class AuctionController {
  public static function home(): void {
    $popular = AuctionRepo::listPopular(12);
    require __DIR__.'/../Views/home.php';
  }

  public static function dashboard(): void {
    Auth::requireLogin();
    require __DIR__.'/../Views/dashboard.php';
  }

  public static function showNew(): void {
    Auth::requireLogin();
    $csrf = CSRF::token();
    require __DIR__.'/../Views/auction_new.php';
  }

  public static function create(): void {
    Auth::requireLogin();
    if (!CSRF::check($_POST['_csrf'] ?? '')) Response::redirect('/ilan/yeni?e=csrf');

    $user = Auth::user();
    $baslik = trim($_POST['baslik'] ?? '');
    $acik   = trim($_POST['aciklama'] ?? '');
    $katId  = (int)($_POST['kategori_id'] ?? 1);
    $bfiyat = (float)($_POST['baslangic_fiyat'] ?? 0);
    $adim   = (float)($_POST['teklif_adim'] ?? 1);
    $il     = trim($_POST['konum_il'] ?? '');
    $ilce   = trim($_POST['konum_ilce'] ?? '');
    $bitis  = trim($_POST['bitis'] ?? ''); // Y-m-d H:i

    if ($baslik==='' || $bfiyat<=0 || $adim<=0 || $bitis==='') Response::redirect('/ilan/yeni?e=validation');

    $id = AuctionRepo::create([
      'kullanici_id' => (int)$user['id'],
      'kategori_id'  => $katId,
      'baslik'       => $baslik,
      'aciklama'     => $acik,
      'baslangic_fiyati_krs'=> (int)round($bfiyat*100),
      'teklif_adimi_krs'    => (int)round($adim*100),
      'konum_il'     => $il,
      'konum_ilce'   => $ilce,
      'bitis_tarihi' => $bitis,
    ]);

    Response::redirect('/ilan/'.$id);
  }

  public static function detail(int $id): void {
    $ilan = AuctionRepo::get($id);
    if (!$ilan) Response::redirect('/?e=notfound');
    $csrf = CSRF::token();
    require __DIR__.'/../Views/auction_detail.php';
  }

  public static function bid(int $id): void {
    Auth::requireLogin();
    if (!CSRF::check($_POST['_csrf'] ?? '')) Response::redirect('/ilan/'.$id.'?e=csrf');
    $tutar = (float)($_POST['tutar'] ?? 0);
    if ($tutar <= 0) Response::redirect('/ilan/'.$id.'?e=validation');

    $uid = (int)Auth::user()['id'];
    $tutarKrs = (int)round($tutar*100);

    try {
      AuctionRepo::addBid($id, $uid, $tutarKrs, $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0', $_SERVER['HTTP_USER_AGENT'] ?? '');
    } catch (\Throwable $e) {
      // Trigger hatası vs. mesajı kullanıcıya göster
      Response::redirect('/ilan/'.$id.'?e='.urlencode($e->getMessage()));
    }
    Response::redirect('/ilan/'.$id.'?ok=1');
  }
}
