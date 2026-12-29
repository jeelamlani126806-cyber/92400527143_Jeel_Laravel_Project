<?php $__env->startSection('title','Reviews'); ?> <?php $__env->startSection('heading', auth()->user()->isAdmin() ? 'All product reviews' : 'My reviews'); ?>
<?php $__env->startSection('actions'); ?><a class="btn" href="<?php echo e(route('reviews.create')); ?>">+ Add review</a><?php $__env->stopSection(); ?>
<?php $__env->startSection('content'); ?>
<form class="fl" method="GET">
 <select name="product" onchange="this.form.submit()"><option value="">All products</option>
  <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('product') === $p): echo 'selected'; endif; ?>><?php echo e($p); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
 <select name="rating" onchange="this.form.submit()"><option value="">All ratings</option>
  <?php $__currentLoopData = [5,4,3,2,1]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($n); ?>" <?php if(request('rating') == $n): echo 'selected'; endif; ?>><?php echo e($n); ?> ★</option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
 <select name="status" onchange="this.form.submit()"><option value="">All statuses</option>
  <?php $__currentLoopData = ['Pending','Approved','Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(request('status') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select>
 <a class="btn sec sm" style="align-self:center" href="<?php echo e(route('reviews.index')); ?>">Clear</a>
</form>
<div class="panel glass"><?php echo $__env->make('reviews.table', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?></div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\review-portal-project\resources\views/reviews/index.blade.php ENDPATH**/ ?>