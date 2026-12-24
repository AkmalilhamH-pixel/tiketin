<?php $__env->startSection('title', 'Jelajahi Event — TIKETIN'); ?>
<?php $__env->startSection('content'); ?>
<form method="GET" class="wrap">
  <div class="row" style="padding:36px 0 24px;border-bottom:1px solid var(--line);margin-bottom:32px">
    <div><h1 style="font-size:32px">Jelajahi Semua Event</h1><p class="mut">Menampilkan <?php echo e($events->total()); ?> event pilihan yang sedang tersedia di seluruh Indonesia.</p></div>
    <span class="sp"></span>
    <label class="mut sm">Urutkan:&nbsp;
      <select name="sort" class="inp" style="width:170px;display:inline-block" onchange="this.form.submit()">
        <?php $__currentLoopData = ['' => 'Terpopuler', 'd' => 'Terdekat', 'lo' => 'Harga terendah', 'hi' => 'Harga tertinggi']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <option value="<?php echo e($v); ?>" <?php if(request('sort') === $v): echo 'selected'; endif; ?>><?php echo e($l); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
    </label>
  </div>
  <input type="hidden" name="q" value="<?php echo e(request('q')); ?>">
  <div class="layout">
    <aside class="card filter">
      <div class="row"><h3>Filter Event</h3><span class="sp"></span><a href="<?php echo e(route('explore')); ?>" class="pri sm" style="font-weight:600">Reset</a></div>
      <h4>Kategori Event</h4>
      <?php $__currentLoopData = ['' => 'Semua Kategori', 'Konser' => 'Konser', 'Festival' => 'Festival', 'Seminar' => 'Seminar', 'Workshop' => 'Workshop', 'Pameran' => 'Pameran', 'Talkshow' => 'Talkshow']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label><input type="radio" name="c" value="<?php echo e($v); ?>" <?php if((string) request('c') === (string) $v): echo 'checked'; endif; ?> onchange="this.form.submit()"><?php echo e($l); ?></label>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <h4>Kota</h4>
      <select name="city" onchange="this.form.submit()"><option value="">Semua Kota</option>
        <?php $__currentLoopData = $cities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('city') === $c): echo 'selected'; endif; ?>><?php echo e($c); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </select>
      <h4>Harga Tiket</h4>
      <?php $__currentLoopData = ['' => 'Semua Harga', 'a' => 'Di bawah Rp 150.000', 'b' => 'Rp 150.000 – Rp 350.000', 'c' => 'Di atas Rp 350.000']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $v => $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <label><input type="radio" name="p" value="<?php echo e($v); ?>" <?php if((string) request('p') === (string) $v): echo 'checked'; endif; ?> onchange="this.form.submit()"><?php echo e($l); ?></label>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </aside>
    <div>
      <div class="grid g3">
        <?php $__empty_1 = true; $__currentLoopData = $events; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?> <?php echo $__env->make('partials.card', ['e' => $e], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="mut">Belum ada event yang cocok. Coba ubah filter atau kata kunci.</p> <?php endif; ?>
      </div>
      <?php if($events->lastPage() > 1): ?>
        <div class="pg"><?php $__currentLoopData = $events->getUrlRange(1, $events->lastPage()); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <a class="btn s <?php echo e($n == $events->currentPage() ? 'on' : ''); ?>" href="<?php echo e($url); ?>"><?php echo e($n); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
      <?php endif; ?>
    </div>
  </div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/explore.blade.php ENDPATH**/ ?>