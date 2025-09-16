<?php ob_start(); $page_title='Panel'; ?>
<h1 class="text-2xl font-bold mb-4">Merhaba, <?= htmlspecialchars($user['ad_soyad'] ?? 'Kullanıcı') ?></h1>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
  <a href="/ilan/yeni" class="block bg-white rounded-xl border border-slate-200 p-4 hover:shadow">
    <div class="font-semibold">Yeni İlan</div>
    <div class="text-sm text-slate-600">Hızlıca yeni bir müzayede başlat</div>
  </a>
  <a href="/" class="block bg-white rounded-xl border border-slate-200 p-4 hover:shadow">
    <div class="font-semibold">Popüler İlanlar</div>
    <div class="text-sm text-slate-600">En çok ilgi görenler</div>
  </a>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
