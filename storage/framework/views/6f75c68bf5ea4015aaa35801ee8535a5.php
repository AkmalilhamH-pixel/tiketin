<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title', 'TIKETIN — Tiket Event Tanpa Panik'); ?></title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/style.css')); ?>">
<script>document.documentElement.dataset.theme=localStorage.getItem('tk_theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light')</script>
</head>
<body>
<header class="top"><div class="wrap">
  <a class="logo" href="<?php echo e(route('home')); ?>"><i>▤</i>TIKETIN</a>
  <nav class="nav">
    <a href="<?php echo e(route('home')); ?>" class="<?php echo e(request()->routeIs('home') ? 'on' : ''); ?>">Beranda</a>
    <a href="<?php echo e(route('explore')); ?>" class="<?php echo e(request()->routeIs('explore') ? 'on' : ''); ?>">Jelajahi Event</a>
    <a href="<?php echo e(route('partnership')); ?>" class="<?php echo e(request()->routeIs('partnership') ? 'on' : ''); ?>">Kerjasama dengan Kami</a>
  </nav>
  <form class="search" action="<?php echo e(route('explore')); ?>"><input name="q" value="<?php echo e(request('q')); ?>" placeholder="Cari event yang ingin kamu kunjungi" aria-label="Cari event"></form>
  <div class="row" style="margin-left:auto">
    <button class="theme" id="th" aria-label="Ganti mode gelap/terang">☾</button>
    <?php if(auth()->guard()->check()): ?>
      <a class="row" href="<?php echo e(route('tickets')); ?>"><span class="av"><?php echo e(strtoupper(substr(auth()->user()->name, 0, 2))); ?></span><b><?php echo e(auth()->user()->name); ?></b></a>
    <?php else: ?>
      <a class="btn" href="<?php echo e(route('login')); ?>">Masuk</a><a class="btn p" href="<?php echo e(route('login')); ?>">Daftar</a>
    <?php endif; ?>
  </div>
</div></header>

<?php echo $__env->yieldContent('content'); ?>

<footer><div class="wrap">
  <div class="cols">
    <div><a class="logo" href="<?php echo e(route('home')); ?>"><i>▤</i>TIKETIN</a><p class="mut" style="margin-top:12px;max-width:340px">Platform penemuan dan pembelian tiket event resmi di Indonesia untuk konser, festival, seminar, workshop, pameran, dan talkshow.</p></div>
    <div><h4>About Us</h4><ul><li>Tentang TIKETIN</li><li><a href="<?php echo e(route('partnership')); ?>">Kerjasama dengan Kami</a></li><li>Karier</li></ul></div>
    <div><h4>Bantuan</h4><ul><li>Pusat Bantuan & FAQ</li><li>Cara Pembelian Tiket</li><li>Syarat & Ketentuan</li></ul></div>
    <div><h4>Kontak</h4><ul><li>halo@tiketin.id</li><li>+62 21 5088 1234</li></ul></div>
  </div>
  <div class="copy"><span>© 2026 TIKETIN Indonesia. Seluruh hak cipta dilindungi.</span>
    <?php if(auth()->guard()->check()): ?> <span class="row"><?php if(auth()->user()->is_admin): ?><a href="<?php echo e(route('admin')); ?>">Panel Admin</a><?php endif; ?>
      <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="btn s">Keluar</button></form></span> <?php endif; ?>
  </div>
</div></footer>

<div id="toast" role="status"></div>
<script>window.FLASH=<?php echo json_encode(session('err') ?? session('ok'), 15, 512) ?></script>
<script src="<?php echo e(asset('js/tiketin.js')); ?>"></script>
<?php echo $__env->yieldPushContent('js'); ?>
</body>
</html>
<?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/layouts/app.blade.php ENDPATH**/ ?>