<?php $__env->startSection('title','Dashboard'); ?> <?php $__env->startSection('heading','Dashboard'); ?>
<?php $__env->startSection('content'); ?>
<div class="stats"><?php $__currentLoopData = $stats; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="stat glass"><b><?php echo e($v); ?></b><span><?php echo e($label); ?></span></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
<div class="panel glass"><h3 style="margin-bottom:14px">Rating spread</h3><div class="bars">
 <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <?php $c = $spread[$n] ?? 0; $t = max($stats['Total reviews'],1); ?>
 <div class="bar"><span><?php echo e($n); ?> ★</span><div><i style="width:<?php echo e($c / $t * 100); ?>%"></i></div><span><?php echo e($c); ?></span></div>
 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div></div>
<div class="panel glass"><h3 style="margin-bottom:10px">Waiting for approval</h3>
 <?php echo $__env->make('reviews.table', ['reviews' => $pending], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\review-portal-project\resources\views/reviews/dashboard.blade.php ENDPATH**/ ?>