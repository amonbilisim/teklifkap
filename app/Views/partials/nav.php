<?php $isLogged = !empty($user); ?>
<header class="brand-gradient text-white shadow">
  <div class="max-w-5xl mx-auto px-4 py-3 flex items-center gap-3">
    <a href="/" class="font-bold text-lg">TeklifKap</a>
    <nav class="ml-auto flex items-center gap-2">
      <a href="/" class="px-3 py-2 rounded hover:bg-white/10">Anasayfa</a>
      <?php if($isLogged): ?>
        <a href="/dashboard" class="px-3 py-2 rounded hover:bg-white/10">Panel</a>
        <a href="/ilan/yeni" class="px-3 py-2 rounded hover:bg-white/10">Yeni İlan</a>
        <a href="/logout" class="px-3 py-2 rounded hover:bg-white/10">Çıkış</a>
      <?php else: ?>
        <a href="/login" class="px-3 py-2 rounded hover:bg-white/10">Giriş</a>
        <a href="/register" class="px-3 py-2 rounded hover:bg-white/10">Kayıt</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
