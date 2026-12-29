<?php $admin = auth()->user()->isAdmin(); ?>
<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo $__env->yieldContent('title'); ?> | ReviewHub</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/portal.css')); ?>">
</head><body>
<div id="app">
 <aside class="sb glass" id="sb">
  <div class="brand"><span class="logo">★</span><span>ReviewHub</span></div>
  <?php if($admin): ?>
  <a class="nav <?php echo e(request()->routeIs('dashboard') ? 'on' : ''); ?>" href="<?php echo e(route('dashboard')); ?>"><svg viewBox="0 0 24 24"><path d="M3 3h7v7H3zM14 3h7v7h-7zM3 14h7v7H3zM14 14h7v7h-7z"/></svg>Dashboard</a>
  <?php endif; ?>
  <a class="nav <?php echo e(request()->routeIs('reviews.index','reviews.show','reviews.edit') ? 'on' : ''); ?>" href="<?php echo e(route('reviews.index')); ?>"><svg viewBox="0 0 24 24"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg><?php echo e($admin ? 'All reviews' : 'My reviews'); ?></a>
  <a class="nav <?php echo e(request()->routeIs('reviews.create') ? 'on' : ''); ?>" href="<?php echo e(route('reviews.create')); ?>"><svg viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></svg>Add review</a>
  <div class="me"><div class="av"><?php echo e(substr(auth()->user()->username, 0, 1)); ?></div><div><b><?php echo e(auth()->user()->username); ?></b><small><?php echo e(auth()->user()->role); ?> panel</small></div></div>
  <form method="POST" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?>
   <button class="nav"><svg viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4M16 17l5-5-5-5M21 12H9"/></svg>Logout</button></form>
 </aside>
 <section class="main">
  <div class="top"><button class="btn sec sm burger" onclick="document.getElementById('sb').classList.toggle('open')">Menu</button>
   <h1><?php echo $__env->yieldContent('heading'); ?></h1><?php echo $__env->yieldContent('actions'); ?></div>
  <?php if(session('ok')): ?><div class="flash"><?php echo e(session('ok')); ?></div><?php endif; ?>
  <?php echo $__env->yieldContent('content'); ?>
 </section>
</div></body></html>
<?php /**PATH E:\laragon\www\review-portal-project\resources\views/layouts/app.blade.php ENDPATH**/ ?>