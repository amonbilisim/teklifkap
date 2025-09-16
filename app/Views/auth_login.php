<?php ob_start(); $page_title='Giriş Yap'; ?>
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Giriş Yap</h1>
  <form action="/login" method="post" class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div>
      <label class="block text-sm font-medium mb-1">Telefon</label>
      <input name="phone" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Şifre</label>
      <input name="password" type="password" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Giriş</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
