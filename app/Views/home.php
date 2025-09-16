<?php ob_start(); $page_title='Popüler İlanlar'; ?>
<h1 class="text-2xl font-bold mb-4">Popüler İlanlar</h1>
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
<?php foreach($popular as $row): ?>
  <a href="/ilan/<?= (int)$row['ilan_id'] ?>" class="block bg-white rounded-xl border border-slate-200 p-4 hover:shadow-md transition">
    <div class="aspect-video bg-slate-100 rounded-lg mb-3 flex items-center justify-center text-slate-400">
      <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8"/></svg>
    </div>
    <div class="text-sm text-indigo-600 font-medium mb-1">Kategori #<?= (int)$row['kategori_id'] ?></div>
    <div class="font-semibold mb-1"><?= htmlspecialchars($row['baslik']) ?></div>
    <div class="text-sm text-slate-600 flex items-center justify-between">
      <span>Son Teklif: <strong><?= number_format(((int)$row['son_teklif_krs'])/100,2,',','.') ?> ₺</strong></span>
      <span class="text-orange-600">Bitiş: <?= date('d.m H:i', strtotime($row['bitis_tarihi'])) ?></span>
    </div>
  </a>
<?php endforeach; ?>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
