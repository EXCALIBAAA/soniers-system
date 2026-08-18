<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Membership Plans — Sonier's Fitness Gym</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/member.css') ?>"><?php // Requirements: 2.2, 5.1 ?>
</head>
<body>
<nav class="appnav">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="links">
      <a href="<?= base_url('homepage') ?>">Home</a>
      <a href="<?= base_url('membership-plans') ?>" class="active">Membership Plans</a>
      <a href="<?= base_url('community') ?>">Community</a>
      <a href="<?= base_url('profile') ?>">Profile</a>
      <a href="<?= base_url('attendance-history') ?>">Attendance</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Your plan &amp; pricing</div>
    <h1>Membership Plans</h1>
    <p>One simple monthly plan — ₱500 unlimited access, no lock-in contracts.</p>
  </div>

  <div class="current-plan">
    <div class="plate-mini"><span>500</span></div>
    <div class="current-info">
      <h3>Monthly Unlimited</h3>
      <div class="meta">RENEWS · AUG 14, 2026 &nbsp;·&nbsp; ₱500 / MONTH</div>
      <span class="badge">● Active</span>
    </div>
    <div class="countdown">
      <div class="count-num">12</div>
      <div class="count-label">days left</div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Plan details</div>
    <div class="plans-grid">
      <div class="plan-card selected">
        <div class="plan-header">
          <div class="plan-name">Monthly</div>
          <div class="plan-badge">Current</div>
        </div>
        <div class="plan-price"><span class="currency">₱</span>500<span class="period">/mo</span></div>
        <div class="plan-desc">Unlimited gym access</div>
        <ul class="plan-features">
          <li>Full gym floor access</li>
          <li>Male &amp; female sections</li>
          <li>Coach on the floor</li>
          <li>Eligible for monthly promos</li>
        </ul>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Billing &amp; renewal</div>
    <div class="panel-grid">
      <div class="box">
        <h3>Payment Method</h3>
        <div class="field"><label>Cardholder / GCash Name</label><input type="text" value="Juan Dela Cruz"></div>
        <div class="row2">
          <div class="field"><label>Payment Method</label><input type="text" value="GCash"></div>
          <div class="field"><label>Reference No.</label><input type="text" value="•••• 4471"></div>
        </div>
        <div class="field"><label>Promo Code</label><input type="text" placeholder="Enter promo code"></div>
        <button class="btn btn-solid" id="saveBillingBtn">Save Billing Info</button>
      </div>
      <div class="box">
        <h3>Renewal Settings</h3>
        <div class="toggle-row">
          <div><div class="lbl">Auto-renew monthly</div><div class="sub">Charges automatically on Aug 14</div></div>
          <div class="switch on" id="autoRenewToggle" onclick="this.classList.toggle('on')"></div>
        </div>
        <div class="toggle-row">
          <div><div class="lbl">Renewal reminder</div><div class="sub">Get notified 3 days before renewal</div></div>
          <div class="switch on" onclick="this.classList.toggle('on')"></div>
        </div>
        <div class="toggle-row">
          <div><div class="lbl">Promo notifications</div><div class="sub">Hear about monthly discounts</div></div>
          <div class="switch" onclick="this.classList.toggle('on')"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="actions-row">
    <div class="danger-zone">
      <div class="lbl">Danger Zone</div>
      <button class="btn btn-danger" onclick="alert('This is a prototype — cancellation isn\'t connected yet. In a live version this would confirm and end your membership at the end of the current cycle.')">Cancel Membership</button>
    </div>
    <a class="btn" href="<?= base_url('profile') ?>">Back to Profile</a>
  </div>

  <div class="faq">
    <div class="eyebrow">Questions</div>
    <div class="faq-item">
      <h3>Is there a sign-up fee?</h3>
      <p>No. You pay ₱500 for the month — nothing extra on top.</p>
    </div>
    <div class="faq-item">
      <h3>Are there ongoing promos?</h3>
      <p>Yes, promos run most months on the monthly plan. Ask the coach at the front desk when you sign up.</p>
    </div>
    <div class="faq-item">
      <h3>When does my membership start?</h3>
      <p>Your membership starts immediately after you sign up. You'll have full access to the gym floor right away.</p>
    </div>
    <div class="faq-item">
      <h3>What's the best time to train?</h3>
      <p>10AM–2PM is quietest. After 4PM the floor fills up fast since the space is compact.</p>
    </div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>

<script>
  document.getElementById('saveBillingBtn').addEventListener('click', function(){
    alert('Billing info saved (prototype only — not connected to a payment processor yet).');
  });
</script>
</body>
</html>
