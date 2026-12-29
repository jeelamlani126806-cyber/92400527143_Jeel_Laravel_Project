<?php $admin = auth()->user()->isAdmin(); ?>
<?php if($reviews->isEmpty()): ?>
 <div class="empty">No reviews found.</div>
<?php else: ?>
<div class="tw"><table>
 <thead><tr><th>Product</th><th>Reviewer</th><th>Rating</th><th>Date</th><th>Status</th><th>Actions</th></tr></thead>
 <tbody><?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
 <tr><td><b><?php echo e($r->product_name); ?></b></td><td><?php echo e($r->reviewer_name); ?></td>
  <td class="st"><?php echo e(str_repeat('★', $r->rating)); ?><span style="opacity:.25"><?php echo e(str_repeat('★', 5 - $r->rating)); ?></span></td>
  <td><?php echo e($r->review_date->format('d M Y')); ?></td><td><span class="badge <?php echo e($r->approval_status); ?>"><?php echo e($r->approval_status); ?></span></td>
  <td><div class="act">
   <a class="btn sm sec" href="<?php echo e(route('reviews.show', $r->id)); ?>">View</a>
   <a class="btn sm sec" href="<?php echo e(route('reviews.edit', $r->id)); ?>">Edit</a>
   <?php if($admin): ?>
    <?php if($r->approval_status !== 'Approved'): ?><form method="POST" action="<?php echo e(route('reviews.status', $r->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><input type="hidden" name="approval_status" value="Approved"><button class="btn sm ok">Approve</button></form><?php endif; ?>
    <?php if($r->approval_status !== 'Rejected'): ?><form method="POST" action="<?php echo e(route('reviews.status', $r->id)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?><input type="hidden" name="approval_status" value="Rejected"><button class="btn sm no">Reject</button></form><?php endif; ?>
   <?php endif; ?>
   <form method="POST" action="<?php echo e(route('reviews.destroy', $r->id)); ?>" onsubmit="return confirm('Delete this review?')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn sm sec">Delete</button></form>
  </div></td></tr>
 <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody></table></div>
<?php endif; ?>
<?php /**PATH E:\laragon\www\review-portal-project\resources\views/reviews/table.blade.php ENDPATH**/ ?>