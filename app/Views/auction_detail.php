<?php
ob_start(); 
$page_title='İlan #'.(int)$ilan['ilan_id'];
$minBid = (max((int)$ilan['son_teklif_krs'], (int)$ilan['baslangic_fiyati_krs']) + (int)$ilan['teklif_adimi_krs'])/100;
?>
<div class="grid lg:grid-cols-3 gap-6">
  <div class="lg:col-span-2 space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
      <div class="aspect-video bg-slate-100 rounded-lg mb-3"></div>
      <div class="text-sm text-indigo-600 font-medium mb-1">Kategori #<?= (int)$ilan['kategori_id'] ?></div>
      <h1 class="text-2xl font-bold mb-2"><?= htmlspecialchars($ilan['baslik']) ?></h1>
      <p class="text-slate-600"><?= nl2br(htmlspecialchars($ilan['aciklama'] ?? '')) ?></p>
    </div>
  </div>
  <div class="space-y-4">
    <div class="bg-white rounded-xl border border-slate-200 p-4">
      <div class="flex items-center justify-between">
        <div class="text-slate-600">Son Teklif</div>
        <div class="text-2xl font-bold text-emerald-600"><?= number_format(((int)$ilan['son_teklif_krs'])/100,2,',','.') ?> ₺</div>
      </div>
      <div class="flex items-center justify-between mt-2">
        <div class="text-slate-600">Teklif Adımı</div>
        <div class="font-semibold"><?= number_format(((int)$ilan['teklif_adimi_krs'])/100,2,',','.') ?> ₺</div>
      </div>
      <div class="mt-4 text-sm text-orange-600">Bitiş: <?= date('d.m.Y H:i', strtotime($ilan['bitis_tarihi'])) ?></div>
      <form action="/ilan/<?= (int)$ilan['ilan_id'] ?>/teklif" method="post" class="mt-4 space-y-2">
        <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
        <div>
          <label class="block text-sm font-medium mb-1">Teklif Tutarı (min: <?= number_format($minBid,2,',','.') ?> ₺)</label>
          <input name="tutar" type="number" step="0.01" min="<?= htmlspecialchars((string)$minBid) ?>" class="w-full border rounded-lg px-3 py-2" required>
        </div>
        <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Teklif Ver</button>
        <?php if (!empty($_GET['e'])): ?>
          <div class="text-red-600 text-sm mt-2"><?= htmlspecialchars($_GET['e']) ?></div>
        <?php elseif (!empty($_GET['ok'])): ?>
          <div class="text-emerald-600 text-sm mt-2">Teklifiniz kaydedildi.</div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
