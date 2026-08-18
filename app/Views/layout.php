<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? "Sonier's Fitness Gym" ?></title>
  
  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
  
  <!-- Styles -->
  <link rel="stylesheet" href="<?= base_url('css/design-tokens.css') ?>">
  <link rel="stylesheet" href="<?= base_url('css/components.css') ?>">
  <?php if(isset($additional_css)): ?>
    <?= $additional_css ?>
  <?php endif; ?>
</head>
<body>
  <!-- Navigation -->
  <nav class="nav">
    <div class="container">
      <div class="nav-container">
        <a href="<?= base_url('/') ?>" class="nav-brand">
          <span class="nav-brand-dot"></span>
          SONIER'S
        </a>
        
        <div class="nav-links">
          <a href="<?= base_url('/') ?>" class="nav-link">Home</a>
          <a href="<?= base_url('/membership') ?>" class="nav-link">Membership</a>
          <a href="<?= base_url('/community') ?>" class="nav-link">Community</a>
          <?php if(session()->get('user_id')): ?>
            <a href="<?= base_url('/dashboard') ?>" class="nav-link">Dashboard</a>
            <a href="<?= base_url('/logout') ?>" class="btn btn-outline btn-sm">Logout</a>
          <?php else: ?>
            <a href="<?= base_url('/login') ?>" class="nav-link">Login</a>
            <a href="<?= base_url('/signup') ?>" class="btn btn-primary btn-sm">Join Now</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main style="margin-top: 80px;">
    <?= $content ?>
  </main>

  <!-- Footer -->
  <footer class="section-sm" style="border-top: 1px solid var(--border-color); background: var(--primary-900);">
    <div class="container">
      <div class="flex justify-between items-center">
        <div class="nav-brand">
          <span class="nav-brand-dot"></span>
          SONIER'S
        </div>
        <div class="text-xs mono text-muted">
          CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS
        </div>
      </div>
    </div>
  </footer>

  <!-- Scripts -->
  <?php if(isset($additional_js)): ?>
    <?= $additional_js ?>
  <?php endif; ?>
</body>
</html>
