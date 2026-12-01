<?php $__env->startSection('title','Iniciar sesión'); ?>
<?php $__env->startSection('content'); ?>
<div class="login-identities">
<img src="<?php echo e(asset('images/institucional/dideco-color.png')); ?>" class="login-dideco" alt="Municipalidad de Puerto Montt - DIDECO">
<div class="login-oln"><img src="<?php echo e(asset('images/institucional/oln-puerto-montt.png')); ?>" alt="Oficina Local de la Niñez de Puerto Montt"></div>
</div>
<div class="login-rule"></div>
<h1>Calendario Colaborativo MAIC</h1>
<p class="muted">Promoción territorial y coordinación interinstitucional · Puerto Montt</p>
<p>Accede con tu cuenta institucional autorizada.</p>
<form method="POST" action="<?php echo e(route('login.post')); ?>" class="stack">
<?php echo csrf_field(); ?>
<label>Correo institucional<input required type="email" name="email" value="<?php echo e(old('email')); ?>" autocomplete="username"></label>
<label>Contraseña<input required type="password" name="password" autocomplete="current-password"></label>
<button class="button" type="submit">Ingresar al calendario</button>
</form>
<p class="muted tiny login-note">Uso exclusivo para representantes autorizados. No registrar antecedentes personales de niños, niñas, adolescentes ni familias.</p>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\calendario-maic\resources\views/auth/login.blade.php ENDPATH**/ ?>