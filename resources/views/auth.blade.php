<!DOCTYPE html>
<html lang="en"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login | Product Review Management System</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=DM+Sans:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head><body>
<main id="auth">
 <div class="card glass {{ old('_form') === 'register' ? 'r' : '' }}" id="card">
  {{-- LOGIN --}}
  <form class="pane" id="login" method="POST" action="{{ route('login.post') }}" novalidate>
   @csrf
   <h2>Welcome back</h2><p class="sub">Sign in with your user name.</p>
   <div class="fld"><label>User name</label><input name="username" maxlength="10" value="{{ old('username') }}" autocomplete="username">
     @error('username')<div class="err">{{ $message }}</div>@enderror</div>
   <div class="fld"><label>Password</label><input type="password" name="password" maxlength="20" autocomplete="current-password">
     @error('password')<div class="err">{{ $message }}</div>@enderror</div>
   @error('login')<div class="err">{{ $message }}</div>@enderror
   <button class="btn">Login</button>
   <div class="hint">Demo — Admin: <b>admin</b> / admin123 · User: <b>riya</b> / riya123</div>
   <button type="button" class="sw" data-go="r">New here? Create an account</button>
  </form>
  {{-- REGISTER --}}
  <form class="pane" id="reg" method="POST" action="{{ route('register.post') }}" novalidate>
   @csrf <input type="hidden" name="_form" value="register">
   <h2>Create account</h2><p class="sub">Register to post product reviews.</p>
   @foreach ([['username','User name (3–10)','text',10],['email','Email (max 15)','email',15],['password','Password (6–20)','password',20]] as [$n,$l,$t,$m])
   <div class="fld"><label>{{ $l }}</label><input type="{{ $t }}" name="{{ $n }}" maxlength="{{ $m }}" value="{{ $t !== 'password' && old('_form') === 'register' ? old($n) : '' }}">
     @if (old('_form') === 'register') @error($n)<div class="err">{{ $message }}</div>@enderror @endif</div>
   @endforeach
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
