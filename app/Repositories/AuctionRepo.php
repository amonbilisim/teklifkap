<?php
declare(strict_types=1);
namespace App\Repositories;
use App\Core\DB;

class AuctionRepo {
  public static function create(array $data): int {
    $pdo = DB::pdo();
    $st = $pdo->prepare("INSERT INTO ilanlar(
      kullanici_id, kategori_id, baslik, aciklama, baslangic_fiyati_krs, teklif_adimi_krs, para_birimi,
      konum_il, konum_ilce, durum, takip_sayisi, goruntulenme_sayisi, baslangic_tarihi, bitis_tarihi, olusturma_tarihi, guncelleme_tarihi
    ) VALUES (?,?,?,?,?,?, 'TRY', ?, ?, 'yayin', 0, 0, NOW(), ?, NOW(), NOW())");
    $st->execute([
      $data['kullanici_id'],
      $data['kategori_id'],
      $data['baslik'],
      $data['aciklama'],
      $data['baslangic_fiyati_krs'],
      $data['teklif_adimi_krs'],
      $data['konum_il'],
      $data['konum_ilce'],
      $data['bitis_tarihi'],
    ]);
    return (int)$pdo->lastInsertId();
  }

  public static function listPopular(int $limit=12): array {
    $pdo = DB::pdo();
    $st = $pdo->prepare("SELECT * FROM vw_ilan_ozet WHERE durum='yayin' ORDER BY teklif_sayisi DESC, bitis_tarihi ASC LIMIT ?");
    $st->bindValue(1, $limit, \PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
  }

  public static function get(int $id): ?array {
    $pdo = DB::pdo();
    $st = $pdo->prepare("SELECT * FROM vw_ilan_ozet WHERE ilan_id=? LIMIT 1");
    $st->execute([$id]);
    return $st->fetch() ?: null;
  }

  public static function addBid(int $ilanId, int $kullaniciId, int $tutarKrs, string $ip, string $ua): int {
    $pdo = DB::pdo();
    $st = $pdo->prepare("INSERT INTO teklifler(ilan_id, kullanici_id, tutar_krs, durum, ip, user_agent, olusturma_tarihi)
                         VALUES (?,?,?,'gecerli',?,?, NOW())");
    $st->execute([$ilanId, $kullaniciId, $tutarKrs, $ip, $ua]);
    return (int)$pdo->lastInsertId();
  }
}
