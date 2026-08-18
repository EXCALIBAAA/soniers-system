<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Home — Sonier's Fitness Gym</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">
</head>
<body>
<nav class="appnav">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S<span class="admin-tag">ADMIN</span></div>
    <div class="links">
      <a href="<?= base_url('admin') ?>" class="active">Home</a>
      <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
      <a href="<?= base_url('admin/postings') ?>">Postings</a>
      <a href="<?= base_url('admin/members') ?>">Manage Members</a>
      <a href="<?= base_url('admin/membership-history') ?>">Membership History</a>
      <a href="<?= base_url('admin/attendance-history') ?>">Attendance History</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<main class="wrap">
  <div class="greet">
    <div class="eyebrow">Staff Overview</div>
    <h1>Hey, Admin.</h1>
    <p>Here's what's happening on the floor today and what needs your attention.</p>
  </div>

  <div class="kpi-grid">
    <div class="kpi"><div class="lbl">Active Members</div><div class="num">86</div><div class="delta up">▲ 4 this month</div></div>
    <div class="kpi"><div class="lbl">Visits Today</div><div class="num">31</div><div class="delta up">▲ vs 24 avg</div></div>
    <div class="kpi"><div class="lbl">Renewing This Week</div><div class="num">7</div><div class="delta down">▼ 2 lapsed last wk</div></div>
    <div class="kpi"><div class="lbl">Revenue This Month</div><div class="num">₱24.6k</div><div class="delta up">▲ 9% vs June</div></div>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Needs your attention</div>
    </div>
    <div class="todo-list">
      <div class="todo-row"><div class="todo-dot"></div><div class="todo-text">3 memberships expire in the next 2 days — Anna L., Ramon T., Kim S.</div><div class="todo-meta">View in Manage Members →</div></div>
      <div class="todo-row"><div class="todo-dot low"></div><div class="todo-text">2 new community posts awaiting review before they go public.</div><div class="todo-meta">View in Postings →</div></div>
      <div class="todo-row"><div class="todo-dot"></div><div class="todo-text">Restroom maintenance announcement is still live — remove once fixed.</div><div class="todo-meta">Edit in Postings →</div></div>
    </div>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Live gym announcements</div>
      <a class="link-more" href="<?= base_url('admin/postings') ?>">Manage all →</a>
    </div>
    <div class="announce">
      <div class="announce-item">
        <div>
          <div class="announce-tag">Promo</div>
          <h4>July sign-up promo still running</h4>
          <p>Ask the coach at the front desk — monthly plans are discounted for a limited time.</p>
        </div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div>
          <div class="announce-tag">Notice</div>
          <h4>Peak hours after 4PM</h4>
          <p>The floor gets tight in the late afternoon. Come in between 10AM–2PM for more space.</p>
        </div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div>
          <div class="announce-tag">Facility</div>
          <h4>Women's area restroom maintenance</h4>
          <p>Minor fixture repairs this week. Coaches on hand to help if you need anything.</p>
        </div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
    </div>
  </div>

  <div class="quicklinks">
    <a class="qcard" href="<?= base_url('admin/dashboard') ?>"><div class="fnum">01</div><h3>Dashboard</h3><p>Revenue, visit trends, and plan breakdowns at a glance.</p></a>
    <a class="qcard" href="<?= base_url('admin/postings') ?>"><div class="fnum">02</div><h3>Postings</h3><p>Post announcements, run challenges, and moderate member shoutouts.</p></a>
    <a class="qcard" href="<?= base_url('admin/members') ?>"><div class="fnum">03</div><h3>Manage Members</h3><p>Add members, edit details, and manage active status.</p></a>
    <a class="qcard" href="<?= base_url('admin/membership-history') ?>"><div class="fnum">04</div><h3>Membership History</h3><p>Every signup, renewal, plan switch, and cancellation.</p></a>
    <a class="qcard" href="<?= base_url('admin/attendance-history') ?>"><div class="fnum">05</div><h3>Attendance History</h3><p>Daily check-in logs across the whole floor.</p></a>
  </div>
</main>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>
</body>
</html>