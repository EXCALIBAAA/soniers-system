<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance History — Sonier's Fitness Gym</title>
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
      <a href="<?= base_url('profile') ?>">Profile</a>
      <a href="<?= base_url('attendance-history') ?>" class="active">Attendance</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Your check-ins</div>
    <h1>Attendance History</h1>
    <p>Every visit since you joined — plus how this month and your streaks are shaping up.</p>
  </div>

  <div class="stats">
    <div class="stat"><div class="num accent">12</div><div class="lbl">Visits this month</div></div>
    <div class="stat"><div class="num">63</div><div class="lbl">Total visits (2026)</div></div>
    <div class="stat"><div class="num">5</div><div class="lbl">Current streak (days)</div></div>
    <div class="stat"><div class="num">9</div><div class="lbl">Longest streak</div></div>
  </div>

  <div class="section">
    <div class="eyebrow">Visits — last 6 months</div>
    <div class="chart-box">
      <div class="visit-bars">
        <div class="vbar" style="height:40%"><span class="count">8</span></div>
        <div class="vbar" style="height:55%"><span class="count">11</span></div>
        <div class="vbar hi" style="height:75%"><span class="count">15</span></div>
        <div class="vbar" style="height:60%"><span class="count">12</span></div>
        <div class="vbar hi" style="height:90%"><span class="count">18</span></div>
        <div class="vbar hi" style="height:80%"><span class="count">12</span></div>
      </div>
      <div class="visit-labels"><span>FEB</span><span>MAR</span><span>APR</span><span>MAY</span><span>JUN</span><span>JUL</span></div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Visit log</div>
    <div class="filter-row">
      <button class="filter-chip active" data-range="all" onclick="filterLog(this)">All Time</button>
      <button class="filter-chip" data-range="month" onclick="filterLog(this)">This Month</button>
      <button class="filter-chip" data-range="week" onclick="filterLog(this)">This Week</button>
    </div>

    <div class="log" id="logList">
      <div class="log-row head">
        <div>Date</div><div>Day</div><div class="col-duration">Duration</div><div>Status</div>
      </div>
      <div class="log-row" data-range="week month all"><div class="log-date">JUL 22</div><div class="log-day">Wednesday<span class="sub">Checked in 6:42 AM</span></div><div class="log-duration">1h 15m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="week month all"><div class="log-date">JUL 21</div><div class="log-day">Tuesday<span class="sub">Checked in 5:58 PM</span></div><div class="log-duration">58m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="week month all"><div class="log-date">JUL 20</div><div class="log-day">Monday<span class="sub">Checked in 6:30 AM</span></div><div class="log-duration">1h 05m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="week month all"><div class="log-date">JUL 19</div><div class="log-day">Sunday<span class="sub">Checked in 10:12 AM</span></div><div class="log-duration">1h 30m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="week month all"><div class="log-date">JUL 18</div><div class="log-day">Saturday<span class="sub">Checked in 9:47 AM</span></div><div class="log-duration">1h 02m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 15</div><div class="log-day">Wednesday<span class="sub">Checked in 6:20 AM</span></div><div class="log-duration">50m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 13</div><div class="log-day">Monday<span class="sub">Checked in 5:40 PM</span></div><div class="log-duration">1h 10m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 11</div><div class="log-day">Saturday<span class="sub">Checked in 10:05 AM</span></div><div class="log-duration">1h 20m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 09</div><div class="log-day">Thursday<span class="sub">Checked in 6:15 AM</span></div><div class="log-duration">55m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 07</div><div class="log-day">Tuesday<span class="sub">Checked in 6:00 PM</span></div><div class="log-duration">1h 00m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 04</div><div class="log-day">Saturday<span class="sub">Checked in 9:30 AM</span></div><div class="log-duration">1h 12m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="month all"><div class="log-date">JUL 02</div><div class="log-day">Thursday<span class="sub">Checked in 6:10 AM</span></div><div class="log-duration">48m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="all"><div class="log-date">JUN 29</div><div class="log-day">Monday<span class="sub">Checked in 6:05 AM</span></div><div class="log-duration">1h 05m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="all"><div class="log-date">JUN 27</div><div class="log-day">Saturday<span class="sub">Checked in 9:50 AM</span></div><div class="log-duration">1h 20m</div><div class="log-status">Completed</div></div>
      <div class="log-row" data-range="all"><div class="log-date">JUN 24</div><div class="log-day">Wednesday<span class="sub">Checked in 5:45 PM</span></div><div class="log-duration">1h 00m</div><div class="log-status">Completed</div></div>
    </div>
    <button class="load-more" onclick="alert('This is a prototype — older records aren\'t connected yet.')">Load older visits</button>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>

<script>
  function filterLog(btn){
    document.querySelectorAll('.filter-chip').forEach(function(c){ c.classList.remove('active'); });
    btn.classList.add('active');
    const range = btn.dataset.range;
    document.querySelectorAll('.log-row:not(.head)').forEach(function(row){
      const ranges = row.dataset.range.split(' ');
      row.style.display = ranges.includes(range) ? 'grid' : 'none';
    });
  }
</script>
</body>
</html>
