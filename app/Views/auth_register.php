<?php ob_start(); $page_title='Kayıt'; ?>
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Kayıt Ol</h1>
  <form action="/register" method="post" class="bg-white rounded-xl border border-slate-200 p-4 space-y-3">
    <input type="hidden" name="_csrf" value="<?= htmlspecialchars($csrf) ?>">
    <div>
      <label class="block text-sm font-medium mb-1">Ad Soyad</label>
      <input name="name" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">E-posta (opsiyonel)</label>
      <input name="email" type="email" class="w-full border rounded-lg px-3 py-2">
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Telefon (5xx...)</label>
      <input name="phone" class="w-full border rounded-lg px-3 py-2" required>
    </div>
    <div>
      <label class="block text-sm font-medium mb-1">Şifre</label>
      <input name="password" type="password" class="w-full border rounded-lg px-3 py-2" required minlength="6">
    </div>
    <button class="w-full bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700">Devam Et</button>
  </form>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
