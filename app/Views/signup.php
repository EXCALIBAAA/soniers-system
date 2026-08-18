<?php
$title = "Sign Up — Sonier's Fitness Gym";

// Start output buffering to capture HTML
ob_start();
?>

<div style="max-width:600px;margin:0 auto;">
  <div style="margin-bottom:44px;text-align:center;">
    <p style="font-family:'JetBrains Mono',monospace;font-size:0.7rem;letter-spacing:0.2em;text-transform:uppercase;color:var(--plate-yellow);margin-bottom:16px;">NEW MEMBER</p>
    <h1 style="font-size:2.4rem;color:var(--chalk);margin-bottom:12px;">CREATE ACCOUNT</h1>
    <p style="color:var(--concrete-mid);font-size:0.95rem;">Join Sonier's — takes less than a minute.</p>
  </div>

  <div class="panel" style="padding:36px;">
    <form method="POST" action="<?= base_url('signup/process') ?>">
      <!-- Full Name -->
      <div class="form-group full" style="margin-bottom:20px;">
        <label for="fullName">FULL NAME</label>
        <input type="text" id="fullName" name="fullName" required placeholder="e.g. Juan Dela Cruz">
      </div>

      <!-- Email Address -->
      <div class="form-group full" style="margin-bottom:20px;">
        <label for="email">EMAIL ADDRESS</label>
        <input type="email" id="email" name="email" required placeholder="you@email.com">
      </div>

      <!-- Mobile Number -->
      <div class="form-group full" style="margin-bottom:28px;">
        <label for="phone">MOBILE NUMBER</label>
        <input type="tel" id="phone" name="phone" required placeholder="09XX XXX XXXX">
      </div>

      <!-- Create Password Section -->
      <div style="padding-bottom:28px;border-bottom:1px solid var(--line);margin-bottom:28px;">
        <h3 style="font-size:0.75rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--plate-yellow);margin-bottom:16px;">CREATE PASSWORD</h3>
        
        <div class="form-group full" style="margin-bottom:16px;">
          <label for="password">PASSWORD</label>
          <input type="password" id="password" name="password" required placeholder="••••••••">
        </div>

        <div class="form-group full">
          <label for="confirmPassword">CONFIRM PASSWORD</label>
          <input type="password" id="confirmPassword" name="confirmPassword" required placeholder="••••••••">
        </div>
      </div>

      <!-- Terms -->
      <div style="margin-bottom:28px;">
        <div class="form-group" style="flex-direction:row;align-items:flex-start;gap:12px;">
          <input type="checkbox" id="terms" name="terms" required style="margin-top:2px;cursor:pointer;">
          <label for="terms" style="margin:0;cursor:pointer;font-size:0.85rem;color:var(--chalk);">
            I agree to the Terms of Service and Privacy Policy
          </label>
        </div>
      </div>

      <!-- Submit Button -->
      <button type="submit" class="btn" style="width:100%;font-size:0.85rem;letter-spacing:0.12em;">SUBSCRIBE NOW</button>
    </form>
  </div>
</div>

<?php
// Capture the content
$content = ob_get_clean();

// Include layout
include 'layout.php';
?>
