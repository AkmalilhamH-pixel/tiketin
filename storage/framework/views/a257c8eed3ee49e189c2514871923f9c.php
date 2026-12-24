<?php $__env->startSection('title', 'Pembayaran — TIKETIN'); ?>
<?php $__env->startSection('content'); ?>
<?php echo $__env->make('partials.steps', ['n' => 2, 'order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<div class="cl" style="margin-top:24px">
  <div class="card pad row" style="grid-column:1/-1">
    <div><span class="sm mut">Nomor Pesanan</span><div class="mono" style="font-size:16px"><?php echo e($order->code); ?></div></div><span class="sp"></span>
    <div style="text-align:right"><span class="sm mut">Batas Waktu Pembayaran</span><div style="font-weight:600"><?php echo e($order->expires_at->format('H:i')); ?> WIB</div></div><span class="badge wa">Menunggu Pembayaran</span></div>
  <form method="POST" action="<?php echo e(route('pay.confirm', $order)); ?>" id="payf" class="card pad"><?php echo csrf_field(); ?>
    <h3 style="font-size:20px">Pilih Metode Pembayaran</h3>
    <input type="hidden" name="method" id="method" value="bank">
    <div class="meth" id="mt"><button type="button" data-m="bank" class="on">Bank Transfer</button><button type="button" data-m="ewallet">E-Wallet</button><button type="button" data-m="qris">QRIS</button></div>
    <div class="ins" id="mi"></div>
  </form>
  <aside class="card pad"><h3 style="font-size:20px;margin-bottom:12px">Ringkasan Pembayaran</h3>
    <div class="row" style="padding-bottom:14px"><?php echo $__env->make('partials.poster', ['e' => $order->event, 'class' => 'thumb s'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><div><b><?php echo e($order->event->title); ?></b><div class="mut sm"><?php echo e($order->seat_summary); ?></div></div></div>
    <?php echo $__env->make('partials.lines', ['order' => $order], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <button class="btn p w" form="payf" style="margin-top:14px">Saya Sudah Membayar</button></aside>
</div>
<?php $__env->stopSection(); ?>
<?php $__env->startPush('js'); ?><script>TK.payMethods('<?php echo e($order->code); ?>')</script><?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/pay.blade.php ENDPATH**/ ?>