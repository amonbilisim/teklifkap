<?php ob_start(); $page_title='Yeni İlan'; ?>
<h1 class="text-2xl font-bold mb-4">Yeni İlan</h1>
<form action="/ilan" method="post" class="bg-white rounded-xl border border-slate-200 p-4 grid sm:grid-cols-2 gap-4">
  <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
  <div class="sm:col-span-2">
    <label class="block text-sm font-medium mb-1">Başlık</label>
    <input name="baslik" class="w-full border rounded-lg px-3 py-2" required>
  </div>
  <div class="sm:col-span-2">
    <label class="block text-sm font-medium mb-1">Açıklama</label>
    <textarea name="aciklama" rows="4" class="w-full border rounded-lg px-3 py-2"></textarea>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Kategori ID</label>
    <input name="kategori_id" type="number" class="w-full border rounded-lg px-3 py-2" value="1">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Başlangıç Fiyatı (₺)</label>
    <input name="baslangic_fiyat" type="number" step="0.01" class="w-full border rounded-lg px-3 py-2" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">Teklif Adımı (₺)</label>
    <input name="teklif_adim" type="number" step="0.01" class="w-full border rounded-lg px-3 py-2" required>
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">İl</label>
    <input name="konum_il" class="w-full border rounded-lg px-3 py-2">
  </div>
  <div>
    <label class="block text-sm font-medium mb-1">İlçe</label>
    <input name="konum_ilce" class="w-full border rounded-lg px-3 py-2">
  </div>
  <div class="sm:col-span-2">
    <label class="block text-sm font-medium mb-1">Bitiş (YYYY-MM-DD HH:MM)</label>
    <input name="bitis" class="w-full border rounded-lg px-3 py-2" placeholder="2025-12-31 23:59" required>
  </div>
  <div class="sm:col-span-2">
    <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Yayınla</button>
  </div>
</form>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
