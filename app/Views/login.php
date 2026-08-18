<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Log In — Sonier's Fitness Gym</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/login.css') ?>">
</head>
<body>
<div class="texture"></div>
<div class="bg-plates"><div class="bg-plate a"></div><div class="bg-plate b"></div></div>

<nav>
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <a class="back-link" href="<?= base_url('/') ?>">← Back to site</a>
  </div>
</nav>

<main>
  <div class="card">
    <div class="eyebrow">Member Access</div>
    <h1>Log In</h1>
    <p class="sub">Check your membership status, renewal date, and gym updates.</p>

    <div id="formError" class="error">Enter both your username and password to continue.</div>

    <form id="loginForm" action="<?= base_url('login') ?>" method="post">
      <?= csrf_field() ?>
      <div class="field">
        <label for="username">Username or Email</label>
        <input id="username" name="username" type="text" placeholder="e.g. juan.delacruz" autocomplete="username">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <input id="password" name="password" type="password" placeholder="••••••••" autocomplete="current-password">
      </div>
      <div class="row-between">
        <label class="chk"><input type="checkbox" name="remember" checked> Remember me</label>
        <a href="#">Forgot password?</a>
      </div>
      <button type="submit" class="btn" id="loginBtn">
        <span class="spinner"></span><span class="btn-label">Log In</span>
      </button>
    </form>

    <div class="divider"><div class="line"></div><span>NEW HERE</span><div class="line"></div></div>
    <a href="<?= base_url('signup') ?>" class="btn" style="width:100%;background:none;border:1px solid var(--chalk);color:var(--chalk);text-align:center;margin-top:0;display:block;">
      Create Account
    </a>

    <div style="margin-top:20px;">
      <p class="foot-note">Already a member? <a href="<?= base_url('homepage') ?>">Skip straight to your home page →</a></p>
      <p class="foot-note">Staff? <a href="<?= base_url('admin') ?>">Skip straight to the admin page →</a></p>
    </div>
  </div>
</main>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>

<script>
  const form = document.getElementById('loginForm');
  const btn = document.getElementById('loginBtn');
  const err = document.getElementById('formError');
  form.addEventListener('submit', function(e){
    const u = document.getElementById('username').value.trim();
    const p = document.getElementById('password').value.trim();
    if(!u || !p){
      e.preventDefault();
      err.classList.add('show');
      return;
    }
    err.classList.remove('show');
    btn.classList.add('loading');
    btn.disabled = true;
    btn.querySelector('.btn-label').textContent = 'Signing in…';
  });
</script>
</body>
</html>
