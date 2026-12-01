<!doctype html>
<html lang="es-CL">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title','Calendario MAIC'); ?> | Puerto Montt</title>
<link rel="stylesheet" href="<?php echo e(asset('css/maic.css')); ?>">
<?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>
<?php if(auth()->check()): ?>
<div class="shell">
<aside class="sidebar">
<div class="brand identity-sidebar">
<img class="dideco-sidebar-logo" src="<?php echo e(asset('images/institucional/dideco-blanco.png')); ?>" alt="Municipalidad de Puerto Montt, DIDECO">
<div class="oln-sidebar-wrap"><img class="oln-sidebar-logo" src="<?php echo e(asset('images/institucional/oln-puerto-montt.png')); ?>" alt="Oficina Local de la Niñez Puerto Montt"></div>
<div class="brand-heading"><b>Calendario MAIC</b><small>Promoción territorial · Puerto Montt</small></div>
</div>
<nav aria-label="Menú principal">
<a class="<?php echo e(request()->routeIs('dashboard')?'active':''); ?>" href="<?php echo e(route('dashboard')); ?>">▦ &nbsp; Panel principal</a>
<a class="<?php echo e(request()->routeIs('calendar')?'active':''); ?>" href="<?php echo e(route('calendar')); ?>">▣ &nbsp; Calendario</a>
<a class="<?php echo e(request()->routeIs('activities.*')?'active':''); ?>" href="<?php echo e(route('activities.index')); ?>">☷ &nbsp; Actividades</a>
<?php if(auth()->user()->canManageAll()): ?><a href="<?php echo e(route('institutions.index')); ?>">▤ &nbsp; Instituciones</a><?php endif; ?>
<?php if(auth()->user()->role==='admin'): ?><a href="<?php echo e(route('users.index')); ?>">♙ &nbsp; Usuarios</a><?php endif; ?>
</nav>
<div class="nav-foot"><small>Sesión: <?php echo e(auth()->user()->name); ?></small><small><?php echo e(auth()->user()->institution?->acronym ?? 'Coordinación MAIC'); ?> · <?php echo e(__('roles.'.auth()->user()->role)); ?></small><form method="post" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="button button-outline" type="submit">Cerrar sesión</button></form></div>
</aside>
<main class="main"><header class="topbar">
<div><strong><?php echo $__env->yieldContent('title','Panel principal'); ?></strong><span>Promoción territorial y articulación interinstitucional</span></div>
<div class="topbar-actions"><span class="header-institution">DIDECO · OLN Puerto Montt</span><a class="button" href="<?php echo e(route('activities.create')); ?>">+ Nueva actividad</a></div>
</header><div class="content">
<?php else: ?>
<div class="login-page"><div class="login-box">
<?php endif; ?>
<?php if(session('ok')): ?><div class="notice success"><?php echo e(session('ok')); ?></div><?php endif; ?>
<?php if($errors->any()): ?><div class="notice error"><strong>Revisa los siguientes datos:</strong><ul><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul></div><?php endif; ?>
<?php echo $__env->yieldContent('content'); ?>
<?php if(auth()->check()): ?></div></main></div><?php else: ?></div></div><?php endif; ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body></html>
<?php /**PATH C:\laragon\www\calendario-maic\resources\views/layouts/app.blade.php ENDPATH**/ ?>