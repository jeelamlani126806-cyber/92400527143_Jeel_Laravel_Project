<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Product Review Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/portal.css')); ?>">
</head><body>
<main id="auth">
 <div class="card glass <?php echo e(old('_form') === 'register' ? 'r' : ''); ?>" id="card">
  
  <form class="pane" id="login" method="POST" action="<?php echo e(route('login.post')); ?>" novalidate>
   <?php echo csrf_field(); ?>
   <h2>Welcome back</h2><p class="sub">Sign in with your user name.</p>
   <div class="fld"><label>User name</label><input name="username" maxlength="10" value="<?php echo e(old('username')); ?>" autocomplete="username">
     <?php $__errorArgs = ['username'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
   <div class="fld"><label>Password</label><input type="password" name="password" maxlength="20" autocomplete="current-password">
     <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?></div>
   <?php $__errorArgs = ['login'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
   <button class="btn">Login</button>
   <div class="hint">Demo — Admin: <b>admin</b> / admin123 · User: <b>riya</b> / riya123</div>
   <button type="button" class="sw" data-go="r">New here? Create an account</button>
  </form>
  
  <form class="pane" id="reg" method="POST" action="<?php echo e(route('register.post')); ?>" novalidate>
   <?php echo csrf_field(); ?> <input type="hidden" name="_form" value="register">
   <h2>Create account</h2><p class="sub">Register to post product reviews.</p>
   <?php $__currentLoopData = [['username','User name (3–10)','text',10],['email','Email (max 15)','email',15],['password','Password (6–20)','password',20]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$n,$l,$t,$m]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
   <div class="fld"><label><?php echo e($l); ?></label><input type="<?php echo e($t); ?>" name="<?php echo e($n); ?>" maxlength="<?php echo e($m); ?>" value="<?php echo e($t !== 'password' && old('_form') === 'register' ? old($n) : ''); ?>">
     <?php if(old('_form') === 'register'): ?> <?php $__errorArgs = [$n];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="err"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?> <?php endif; ?></div>
   <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
   <button class="btn">Register</button>
   <button type="button" class="sw" data-go="l">Already registered? Login</button>
  </form>
  <aside class="ov">
   <div class="brand" style="padding:0"><span class="logo" style="background:rgba(255,255,255,.2)">★</span>ReviewHub</div>
   <h2 id="ovt">New to ReviewHub?</h2>
   <p id="ovp">Create an account to rate products and track whether your review is approved.</p>
   <button class="btn ghost" id="ovb" type="button" data-go="r">Register</button>
  </aside>
 </div>
</main>
<script>
const card=document.getElementById('card');
function go(r){card.classList.toggle('r',r);
 ovt.textContent=r?'Already a member?':'New to ReviewHub?';
 ovp.textContent=r?'Login with your user name to open your panel.':'Create an account to rate products and track whether your review is approved.';
 ovb.textContent=r?'Login':'Register';ovb.dataset.go=r?'l':'r'}
document.querySelectorAll('[data-go]').forEach(b=>b.onclick=()=>go(b.dataset.go==='r'));
if(card.classList.contains('r'))go(true);
</script>
</body></html>
<?php /**PATH E:\laragon\www\review-portal-project\resources\views/auth.blade.php ENDPATH**/ ?>