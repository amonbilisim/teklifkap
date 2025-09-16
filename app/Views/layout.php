<?php
require_once __DIR__.'/../Config/config.php';
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$user = $_SESSION['user'] ?? null;
?>
<!doctype html>
<html lang="tr">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title><?= APP_BRAND_NAME ?><?= isset($page_title) ? ' · '.$page_title : '' ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="data:,">
  <style>
    .brand-gradient { background: linear-gradient(135deg,#6366F1 0%, #8B5CF6 100%); }
  </style>
</head>
<body class="bg-slate-50 text-slate-800">
  <!-- NAV -->
  <?php include __DIR__.'/partials/nav.php'; ?>

  <!-- CONTENT -->
  <main class="max-w-5xl mx-auto px-4 py-6">
    <?= $content ?? '' ?>
  </main>

  <!-- FOOTER -->
  <footer class="mt-10 border-t border-slate-200">
    <div class="max-w-5xl mx-auto px-4 py-6 text-sm text-slate-500 flex flex-col md:flex-row gap-2 md:items-center md:justify-between">
      <div>© <?= date('Y') ?> <?= APP_BRAND_NAME ?> · Tüm hakları saklıdır.</div>
      <div>Yazılım Geliştiricisi <strong>Özgür Aysu</strong> · <a class="text-indigo-600 hover:underline" href="https://ozguraysu.com.tr" target="_blank" rel="noopener">ozguraysu.com.tr</a></div>
    </div>
  </footer>
</body>
</html>
