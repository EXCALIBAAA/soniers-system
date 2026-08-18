<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Membership History — Sonier's Fitness Gym Admin</title>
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
    <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
    <a href="<?= base_url('admin/postings') ?>">Postings</a>
    <a href="<?= base_url('admin/members') ?>">Manage Members</a>
    <a href="<?= base_url('admin/membership-history') ?>" class="active">Membership History</a>
    <a href="<?= base_url('admin/attendance-history') ?>">Attendance History</a>
    <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
  </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Billing &amp; plan log</div>
    <h1>Membership History</h1>
    <p>Every sign-up, renewal, plan switch, and cancellation across all members — a full paper trail for billing questions.</p>
  </div>

  <div class="kpi-grid">
    <div class="kpi"><div class="lbl">Transactions This Month</div><div class="num">58</div></div>
    <div class="kpi"><div class="lbl">New Sign-Ups</div><div class="num">4</div></div>
    <div class="kpi"><div class="lbl">Renewals</div><div class="num">47</div></div>
    <div class="kpi"><div class="lbl">Cancellations</div><div class="num">3</div></div>
  </div>

  <div class="toolbar">
    <div class="search-filters">
      <div class="search-box"><input type="text" id="histSearch" placeholder="Search by member name or ID…" oninput="filterHistory()"></div>
      <select class="filter-select" id="actionFilter" onchange="filterHistory()">
        <option value="">All Actions</option>
        <option value="Sign-Up">Sign-Up</option>
        <option value="Renewal">Renewal</option>
        <option value="Plan Switch">Plan Switch</option>
        <option value="Cancellation">Cancellation</option>
      </select>
      <input class="filter-date" type="text" id="dateFilter" placeholder="Filter by month e.g. JUL 2026" oninput="filterHistory()">
    </div>
  </div>

  <div class="data-table-wrap">
    <table class="data" id="historyTable">
      <thead>
        <tr><th>Date</th><th>Member</th><th>Action</th><th>Plan</th><th>Amount</th><th>Payment</th></tr>
      </thead>
      <tbody>
        <tr><td>Jul 27, 2026</td><td>Mika Reyes (SFG-00103)</td><td><span class="action-tag renew">Renewal</span></td><td>Monthly Unlimited</td><td>₱500</td><td>GCash</td></tr>
        <tr><td>Jul 27, 2026</td><td>Paolo Garcia (SFG-00189)</td><td><span class="action-tag new">Sign-Up</span></td><td>Monthly Unlimited</td><td>₱500</td><td>Cash</td></tr>
        <tr><td>Jul 26, 2026</td><td>Anna Lopez (SFG-00098)</td><td><span class="action-tag renew">Renewal</span></td><td>Monthly Unlimited</td><td>₱500</td><td>GCash</td></tr>
        <tr><td>Jul 26, 2026</td><td>Ramon Torres (SFG-00071)</td><td><span class="action-tag cancel">Cancellation</span></td><td>Monthly Unlimited</td><td>—</td><td>—</td></tr>
        <tr><td>Jul 25, 2026</td><td>Kim Santos (SFG-00156)</td><td><span class="action-tag cancel">Cancellation</span></td><td>Monthly Unlimited</td><td>—</td><td>—</td></tr>
        <tr><td>Jul 24, 2026</td><td>Bea Villanueva (SFG-00204)</td><td><span class="action-tag renew">Renewal</span></td><td>Monthly Unlimited</td><td>₱500</td><td>Cash</td></tr>
        <tr><td>Jul 22, 2026</td><td>Kevin Uy (SFG-00061)</td><td><span class="action-tag new">Sign-Up</span></td><td>Monthly Unlimited</td><td>₱500</td><td>Cash</td></tr>
        <tr><td>Jul 14, 2026</td><td>Juan Dela Cruz (SFG-00142)</td><td><span class="action-tag renew">Renewal</span></td><td>Monthly Unlimited</td><td>₱500</td><td>GCash</td></tr>
      </tbody>
    </table>
  </div>
  <div class="table-foot"><span>Showing 8 of 58 transactions this month</span><span>Prototype data — connect to database for live records</span></div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>

<script>
  function filterHistory(){
    const q = document.getElementById('histSearch').value.toLowerCase();
    const action = document.getElementById('actionFilter').value;
    const dateQ = document.getElementById('dateFilter').value.toLowerCase();
    document.querySelectorAll('#historyTable tbody tr').forEach(function(row){
      const member = row.children[1].textContent.toLowerCase();
      const rowAction = row.children[2].textContent.trim();
      const rowDate = row.children[0].textContent.toLowerCase();
      const matchesQ = !q || member.includes(q);
      const matchesAction = !action || rowAction === action;
      const matchesDate = !dateQ || rowDate.includes(dateQ);
      row.style.display = (matchesQ && matchesAction && matchesDate) ? '' : 'none';
    });
  }
</script>
</body>
</html>