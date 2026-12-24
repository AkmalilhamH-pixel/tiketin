<?php $__env->startSection('title', 'Masuk — TIKETIN'); ?>
<?php $__env->startSection('content'); ?>
<div class="wrap">
  <div style="text-align:center;margin-top:48px"><h1 style="font-size:30px">Selamat Datang di TIKETIN</h1><p class="mut">Masuk ke akun Anda atau daftar akun baru untuk mulai membeli tiket event favorit.</p></div>
  <div class="auth">
    <form class="card pad" method="POST" action="<?php echo e(route('login')); ?>" style="align-self:start"><?php echo csrf_field(); ?>
      <h2>Masuk</h2><p class="mut sm">Demo: risma@email.com / password</p>
      <div class="fld"><label>Email</label><input class="inp" type="email" name="email" required value="<?php echo e(old('email')); ?>" placeholder="nama@email.com"></div>
      <div class="fld"><label>Kata Sandi</label><input class="inp" type="password" name="password" required placeholder="Masukkan kata sandi"></div>
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><p class="sm" style="color:var(--er);margin-top:8px"><?php echo e($message); ?></p><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
      <div class="row" style="margin:14px 0"><label class="row sm mut"><input type="checkbox" name="remember" value="1"> Ingat saya</label></div>
      <button class="btn p w">Masuk</button>
    </form>
    <form class="card pad" method="POST" action="<?php echo e(route('register')); ?>"><?php echo csrf_field(); ?>
      <h2>Daftar Akun Baru</h2><p class="mut sm">Buat akun TIKETIN untuk akses cepat ke e-tiket Anda.</p>
      <?php $__currentLoopData = ['name' => ['Nama Lengkap', 'text'], 'email' => ['Email', 'email'], 'phone' => ['Nomor Telepon', 'text'], 'password' => ['Kata Sandi (min. 8 karakter)', 'password']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f => [$l, $t]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="fld"><label><?php echo e($l); ?></label><input class="inp" type="<?php echo e($t); ?>" name="<?php echo e($f); ?>" required value="<?php echo e($t === 'password' ? '' : old($f)); ?>">
          <?php if($errors->register->has($f)): ?><p class="sm" style="color:var(--er)"><?php echo e($errors->register->first($f)); ?></p><?php endif; ?></div>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      <button class="btn p w" style="margin-top:18px">Daftar</button>
    </form>
  </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/rismasafina/Downloads/tiketin 2/resources/views/auth.blade.php ENDPATH**/ ?>