<?php ob_start(); $page_title='Telefon Doğrulama'; ?>
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Telefon Doğrulama</h1>
  <p class="text-slate-600 mb-3">Lütfen <strong><?= htmlspecialchars($phone) ?></strong> numarasına gelen kodu girin.</p>
  <form action="/verify" method="post" class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <input type="hidden" name="phone" value="<?= htmlspecialchars($phone) ?>">
    <div>
      <label class="block text-sm font-medium mb-1">Kod</label>
      <input name="code" class="w-full border rounded-lg px-3 py-2" maxlength="6" required>
    </div>
    <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Onayla</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
