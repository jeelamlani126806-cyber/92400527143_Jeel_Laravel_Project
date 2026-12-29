<?php $admin = auth()->user()->isAdmin(); ?>
<?php $__env->startSection('title', $review ? 'Edit review' : 'Add review'); ?> <?php $__env->startSection('heading', $review ? 'Edit review' : 'Add review'); ?>
<?php $__env->startSection('content'); ?>
<form class="panel glass formbox" method="POST" novalidate
      action="<?php echo e($review ? route('reviews.update', $review->id) : route('reviews.store')); ?>">
 <?php echo csrf_field(); ?> <?php if($review): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>
 <div class="fld"><label>Product name</label><input name="product_name" maxlength="20" value="<?php echo e(old('product_name', $review->product_name ?? '')); ?>">
  <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 <div class="fld"><label>Reviewer name</label><input name="reviewer_name" maxlength="20" value="<?php echo e(old('reviewer_name', $review->reviewer_name ?? auth()->user()->username)); ?>" <?php echo e($admin ? '' : 'readonly'); ?>>
  <?php $__errorArgs = ['reviewer_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 <div class="fld"><label>Rating (1–5)</label>
  <div class="rate"><?php for($i = 5; $i >= 1; $i--): ?>
   <input type="radio" name="rating" id="s<?php echo e($i); ?>" value="<?php echo e($i); ?>" <?php if(old('rating', $review->rating ?? 0) == $i): echo 'checked'; endif; ?>><label for="s<?php echo e($i); ?>">★</label><?php endfor; ?></div>
  <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 <div class="fld"><label>Review comments</label><textarea name="review_comments" rows="4"><?php echo e(old('review_comments', $review->review_comments ?? '')); ?></textarea>
  <?php $__errorArgs = ['review_comments'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
 <?php if($admin): ?>
 <div class="fld"><label>Approval status</label><select name="approval_status">
  <?php $__currentLoopData = ['Pending','Approved','Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(old('approval_status', $review->approval_status ?? 'Pending') === $s): echo 'selected'; endif; ?>><?php echo e($s); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
 <?php endif; ?>
 <div class="act" style="margin-top:14px"><a class="btn sec" href="<?php echo e(route('reviews.index')); ?>">Cancel</a><button class="btn"><?php echo e($review ? 'Save changes' : 'Submit review'); ?></button></div>
</form>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH E:\laragon\www\review-portal-project\resources\views/reviews/form.blade.php ENDPATH**/ ?>