<?php ob_start(); $page_title='Yönetici Girişi'; ?>
<div class="max-w-md mx-auto">
  <h1 class="text-2xl font-bold mb-4">Yönetici Girişi</h1>
  <div class="bg-white rounded-xl border border-slate-200 p-4">
    <p>Yönetici modülü daha sonra eklenecek (JWT/Guard).</p>
  </div>
</div>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
