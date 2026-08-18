<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard — Sonier's Fitness Gym Admin</title>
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
    <a href="<?= base_url('admin') ?>">Home</a>
    <a href="<?= base_url('admin/dashboard') ?>" class="active">Dashboard</a>
    <a href="<?= base_url('admin/postings') ?>">Postings</a>
    <a href="<?= base_url('admin/members') ?>">Manage Members</a>
    <a href="<?= base_url('admin/membership-history') ?>">Membership History</a>
    <a href="<?= base_url('admin/attendance-history') ?>">Attendance History</a>
    <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
  </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Gym performance</div>
    <h1>Dashboard</h1>
    <p>Revenue, visit trends, and membership breakdowns — updated as of today, 10:40 AM.</p>
  </div>

  <div class="kpi-grid">
    <div class="kpi"><div class="lbl">Active Members</div><div class="num">86</div><div class="delta up">▲ 4 this month</div></div>
    <div class="kpi"><div class="lbl">Monthly-Plan Members</div><div class="num">61</div><div class="delta up">▲ 71% of total</div></div>
    <div class="kpi"><div class="lbl">Visits Today</div><div class="num">31</div><div class="delta up">▲ vs 24 avg</div></div>
    <div class="kpi"><div class="lbl">Revenue This Month</div><div class="num">₱24.6k</div><div class="delta up">▲ 9% vs June</div></div>
    <div class="kpi"><div class="lbl">Renewing This Week</div><div class="num">7</div><div class="delta">On track</div></div>
    <div class="kpi"><div class="lbl">Lapsed Last 30d</div><div class="num">5</div><div class="delta down">▼ Follow up needed</div></div>
  </div>

  <div class="section">
    <div class="eyebrow">Today's floor traffic</div>
    <div class="split">
      <div class="box">
        <h3>Visits by hour</h3>
        <div class="sub">Same crowd pattern used on the member-facing site</div>
        <div class="crowd-bars">
          <div class="cbar" style="height:30%"></div><div class="cbar" style="height:25%"></div><div class="cbar low" style="height:18%"></div><div class="cbar low" style="height:15%"></div><div class="cbar low" style="height:16%"></div><div class="cbar low" style="height:20%"></div><div class="cbar" style="height:38%"></div><div class="cbar" style="height:55%"></div><div class="cbar peak" style="height:92%"></div><div class="cbar peak" style="height:100%"></div><div class="cbar peak" style="height:88%"></div><div class="cbar" style="height:60%"></div>
        </div>
        <div class="crowd-labels"><span>8A</span><span>9A</span><span>10A</span><span>11A</span><span>12P</span><span>1P</span><span>2P</span><span>3P</span><span>4P</span><span>5P</span><span>6P</span><span>7P</span></div>
      </div>
      <div class="box">
        <h3>Plan breakdown</h3>
        <div class="sub">86 active members total</div>
        <div class="plan-split">
          <div class="plan-bar-row">
            <div class="plan-bar-label"><span>Monthly Unlimited</span><span>86 members</span></div>
            <div class="plan-bar-track"><div class="plan-bar-fill" style="width:100%"></div></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Recent activity</div>
    <div class="activity-list">
      <div class="activity-row"><div class="act-icon">IN</div><div class="act-text"><b>Mika R.</b> renewed her Monthly Unlimited plan.</div><div class="act-time">Today · 9:12 AM</div></div>
      <div class="activity-row"><div class="act-icon">IN</div><div class="act-text"><b>Paolo G.</b> signed up for Monthly Unlimited.</div><div class="act-time">Today · 8:40 AM</div></div>
      <div class="activity-row"><div class="act-icon out">OUT</div><div class="act-text"><b>Ramon T.</b>'s Monthly plan lapsed — no renewal yet.</div><div class="act-time">Yesterday · 11:59 PM</div></div>
      <div class="activity-row"><div class="act-icon">IN</div><div class="act-text"><b>Anna L.</b> renewed her Monthly Unlimited plan.</div><div class="act-time">Yesterday · 4:20 PM</div></div>
      <div class="activity-row"><div class="act-icon out">OUT</div><div class="act-text"><b>Kim S.</b> cancelled her membership, effective end of cycle.</div><div class="act-time">2 days ago</div></div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Expiring soon</div>
    <div class="expiring">
      <div class="exp-row"><div class="exp-name">Anna L. — Monthly Unlimited</div><div class="exp-date">Expires Jul 28</div></div>
      <div class="exp-row"><div class="exp-name">Ramon T. — Monthly Unlimited</div><div class="exp-date">Expired Jul 26</div></div>
      <div class="exp-row"><div class="exp-name">Kim S. — Monthly Unlimited</div><div class="exp-date">Expires Jul 29</div></div>
      <div class="exp-row"><div class="exp-name">Juan D. — Monthly Unlimited</div><div class="exp-date">Renews Aug 14</div></div>
    </div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>
</body>
</html>