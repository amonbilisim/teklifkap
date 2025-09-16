<?php
declare(strict_types=1);
namespace App\Services;

use SoapClient;
use Exception;

require_once __DIR__.'/../Config/config.php';

class NetgsmService {
  public static function sendSMS(string $toGsm, string $message, ?string $startDateDMYHi=null): bool {
    $MesajGorevTarihi = $startDateDMYHi ?? date('dmYHi'); // örnekle uyumlu
    try {
      $client = new SoapClient(NETGSM_WSDL, ['trace'=>false, 'exceptions'=>true]);
      $result = $client->sms_gonder_1n([
        'username'  => NETGSM_USER,
        'password'  => NETGSM_PASS,
        'company'   => NETGSM_COMPANY,
        'header'    => NETGSM_HEADER,
        'msg'       => $message,
        'gsm'       => $toGsm,
        'encoding'  => 'TR',
        'startdate' => $MesajGorevTarihi,
        'stopdate'  => $MesajGorevTarihi,
      ]);
      // Başarılı/başarısız kontrol: Netgsm SOAP dönüş biçimine göre log tutabilirsiniz.
      // Basitçe true döndürelim.
      return true;
    } catch (Exception $e) {
      // error log
      error_log('NETGSM ERROR: '.$e->getMessage());
      return false;
    }
  }
}
