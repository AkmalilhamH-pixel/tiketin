<?php $__env->startSection('content'); ?>
<div class="band"><div class="wrap hero">
  <div>
    <span class="chip">Platform Tiket Event Resmi</span>
    <h1>Temukan Event Seru, Beli Tiketnya di TIKETIN</h1>
    <p class="mut" style="max-width:460px">Jelajahi konser, festival, seminar, hingga workshop kreatif di berbagai kota Indonesia — lengkap dengan pratinjau pandangan dari kursi dan antrean yang transparan.</p>
    <div class="row" style="margin-top:24px"><a class="btn p" href="<?php echo e(route('explore')); ?>">Jelajahi Semua Event</a><a class="btn" href="<?php echo e(route('tickets')); ?>">Tiket Saya</a></div>
  </div>
  <a class="img" href="<?php echo e(route('event', 1)); ?>">
    <?php if($hero = \App\Models\Event::find(1)): ?> <?php echo $__env->make('partials.poster', ['e' => $hero, 'lazy' => 'eager'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endif; ?>
    <div class="row" style="padding:16px 20px"><div><span class="pri sm" style="font-weight:600">Sorotan Utama • Mode War Tiket</span><div style="font-weight:600;font-size:17px">Simfoni Senja Jakarta 2026 — Balai Sarbini</div></div><span class="sp"></span><b class="pri">Mulai Rp 250.000</b></div>
  </a>
</div></div>

<section class="sec"><div class="wrap">
  <div class="hd"><h2>Kategori Event</h2><a href="<?php echo e(route('explore')); ?>">Lihat Semua Kategori</a></div>
  <div class="grid g6">
    <?php $__currentLoopData = ['Konser' => '♪', 'Festival' => '✦', 'Seminar' => '▣', 'Workshop' => '✎', 'Pameran' => '◐', 'Talkshow' => '◉']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c => $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <a class="card cat" href="<?php echo e(route('explore', ['c' => $c])); ?>"><i><?php echo e($i); ?></i><?php echo e($c); ?></a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
  </div>
</div></section>

<?php $__currentLoopData = ['Event Pilihan' => $pilihan, 'Event Terdekat' => $terdekat, 'Event Populer' => $populer, 'Event Terbaru' => $terbaru]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $judul => $list): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
  <section class="sec <?php echo e($loop->iteration == 3 ? 'alt' : ''); ?>"><div class="wrap">
    <div class="hd"><h2><?php echo e($judul); ?></h2><a href="<?php echo e(route('explore')); ?>">Lihat Semua</a></div>
    <div class="grid"><?php $__currentLoopData = $list; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php echo $__env->make('partials.card', ['e' => $e], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
  </div></section>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/home.blade.php ENDPATH**/ ?>