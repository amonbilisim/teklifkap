<?php ob_start(); $page_title='Yönetim Paneli'; ?>
<h1 class="text-2xl font-bold mb-4">Yönetim Paneli</h1>
<p>İlanlar, kullanıcılar, paketler, raporlar burada listelenecek.</p>
<?php $content = ob_get_clean(); include __DIR__.'/layout.php'; ?>
