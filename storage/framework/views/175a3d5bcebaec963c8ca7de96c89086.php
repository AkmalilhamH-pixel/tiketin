<?php $__env->startSection('title', 'E-Tiket — TIKETIN'); ?>
<?php $__env->startSection('content'); ?>
<div class="wrap"><div class="row" style="padding:24px 0"><a href="<?php echo e(route('tickets')); ?>" class="mut" style="font-weight:600">← Kembali ke Tiket Saya</a><span class="sp"></span><button class="btn p" onclick="print()">Unduh E-Tiket</button></div></div>
<div class="card tk" style="margin-top:0">
  <div class="h"><div><b style="font-size:18px">TIKETIN E-TIKET RESMI</b><div class="sm" style="opacity:.85">Tunjukkan kode QR ini kepada petugas di pintu masuk</div></div><span class="badge ok">Tiket Aktif • Valid</span></div>
  <div class="bd">
    <div>
      <?php echo $__env->make('partials.poster', ['e' => $order->event, 'class' => 'pimg tkposter', 'lazy' => 'eager'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
      <div class="row"><div><span class="pri sm"><?php echo e($order->event->category); ?></span><h2 style="font-size:26px;line-height:1.25"><?php echo e($order->event->title); ?></h2></div></div>
      <div class="kv"><div><small>Nama Pemegang Tiket</small><b><?php echo e($order->buyer_name); ?></b></div><div><small>Nomor Pesanan</small><span class="mono"><?php echo e($order->code); ?></span></div>
        <div><small>Kategori Tiket</small><b class="pri"><?php echo e($order->seats->pluck('tier.name')->unique()->join(', ')); ?> (<?php echo e($order->seats->count()); ?> tiket)</b></div>
        <div><small>Tanggal & Waktu</small><?php echo e($order->event->starts_at->translatedFormat('l, j F Y')); ?> • 19:00 WIB</div></div>
      <div class="kv"><div><small>Tempat Duduk</small><b><?php echo e($order->seat_summary); ?></b></div><div><small>Lokasi Venue</small><?php echo e($order->event->venue); ?>, <?php echo e($order->event->city); ?></div></div>
    </div>
    <div class="qr"><div data-qr="<?php echo e($order->code); ?>"></div><div class="mono" style="margin-top:12px"><?php echo e($order->code); ?></div><div class="sm mut">Pindai kode QR saat memasuki area event</div></div>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/ticket.blade.php ENDPATH**/ ?>