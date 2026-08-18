<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile — Sonier's Fitness Gym</title>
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
      <a href="<?= base_url('membership-plans') ?>">Membership Plans</a>
      <a href="<?= base_url('community') ?>">Community</a>
      <a href="<?= base_url('profile') ?>" class="active">Profile</a>
      <a href="<?= base_url('attendance-history') ?>">Attendance</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<div class="wrap">
  <div class="head">
    <div class="avatar">JD</div>
    <div>
      <div class="eyebrow">Member Profile</div>
      <h1>Juan Dela Cruz</h1>
      <div class="sub">MEMBER ID · SFG-00142 &nbsp;·&nbsp; JOINED JAN 2026</div>
      <span class="status-pill">● Active Member</span>
    </div>
  </div>

  <div class="grid">
    <div class="panel">
      <h3>Contact Details</h3>
      <div class="field"><label>Full Name</label><input type="text" value="Juan Dela Cruz"></div>
      <div class="field"><label>Email</label><input type="email" value="juan.delacruz@email.com"></div>
      <div class="field"><label>Mobile Number</label><input type="tel" value="+63 917 000 0000"></div>
      <div class="field"><label>Emergency Contact</label><input type="text" value="Maria Dela Cruz — +63 918 111 2222"></div>
      <div class="actions">
        <button class="btn btn-solid" id="saveBtn">Save Changes</button>
        <button class="btn" type="button">Cancel</button>
      </div>
      <div class="saved-note" id="savedNote">Changes saved.</div>
    </div>

    <div class="panel">
      <h3>Membership Details</h3>
      <div class="meta-row"><span>Plan</span><span>Monthly Unlimited</span></div>
      <div class="meta-row"><span>Rate</span><span>₱500 / month</span></div>
      <div class="meta-row"><span>Started</span><span>Jan 14, 2026</span></div>
      <div class="meta-row"><span>Renews</span><span>Aug 14, 2026</span></div>
      <div class="meta-row"><span>Status</span><span>Active</span></div>

      <div class="progress-wrap">
        <div class="progress-track"><div class="progress-fill"></div></div>
        <div class="progress-label"><span>18 days into cycle</span><span>12 days left</span></div>
      </div>
      <div class="actions">
        <a class="btn btn-solid" href="<?= base_url('membership-plans') ?>">Manage Plan</a>
      </div>
    </div>
  </div>

  <div class="visits">
    <h3>Visits — Last 6 Months <a href="<?= base_url('attendance-history') ?>" style="float:right;font-family:'JetBrains Mono',monospace;font-size:0.65rem;letter-spacing:0.06em;text-transform:uppercase;color:var(--plate-yellow);">View full history →</a></h3>
    <div class="visit-bars">
      <div class="vbar" style="height:40%"></div>
      <div class="vbar" style="height:55%"></div>
      <div class="vbar hi" style="height:75%"></div>
      <div class="vbar" style="height:60%"></div>
      <div class="vbar hi" style="height:90%"></div>
      <div class="vbar hi" style="height:80%"></div>
    </div>
    <div class="visit-labels"><span>FEB</span><span>MAR</span><span>APR</span><span>MAY</span><span>JUN</span><span>JUL</span></div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>

<script>
  document.getElementById('saveBtn').addEventListener('click', function(){
    const note = document.getElementById('savedNote');
    note.classList.add('show');
    setTimeout(function(){ note.classList.remove('show'); }, 2200);
  });
</script>
</body>
</html>
