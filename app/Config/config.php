<?php
declare(strict_types=1);

mb_internal_encoding('UTF-8');
date_default_timezone_set('Europe/Istanbul');

// ==== DOMAIN & PATHS ====
const APP_ENV       = 'dev'; // dev|prod
const BASE_URL      = 'https://teklifkap.com.tr'; // PROD
// Geliştirmede: 'http://localhost/teklifkap-php/public'

// ==== DATABASE ====
const DB_HOST       = 'localhost';
const DB_NAME       = 'qrkodburada_teklifkap';
const DB_USER       = 'qrkodburada_teklifk';
const DB_PASS       = 'eK;27!Vc]S$1zL,A';
const DB_CHARSET    = 'utf8mb4';

// ==== SECURITY ====
const JWT_SECRET    = 'change_this_in_prod_please_very_long_random';
const CSRF_SECRET   = 'csrf_secret_key_change_me';

// ==== NETGSM ====
const NETGSM_WSDL   = 'http://soap.netgsm.com.tr:8080/Sms_webservis/SMS?wsdl';
const NETGSM_USER   = '8508404754';      // Örnek — kendi hesabını yazdın
const NETGSM_PASS   = '147852369';       // Örnek
const NETGSM_COMPANY= '_200A011A_70';    // Örnek
const NETGSM_HEADER = '8508404754';      // Gönderici başlığı (onaylı)

// ==== OTP ====
const OTP_LENGTH            = 6;
const OTP_TTL_SECONDS       = 300;  // 5 dk
const OTP_RESEND_COOLDOWN   = 90;   // 90 sn
const OTP_MAX_ATTEMPTS      = 5;

// ==== UI ====
const APP_BRAND_NAME = 'TeklifKap';
