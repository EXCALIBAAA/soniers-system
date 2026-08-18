<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Attendance History — Sonier's Fitness Gym Admin</title>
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
    <a href="<?= base_url('admin/membership-history') ?>">Membership History</a>
    <a href="<?= base_url('admin/attendance-history') ?>" class="active">Attendance History</a>
    <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
  </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow" id="total-count">Loading attendance data...</div>
    <h1>Attendance History</h1>
    <p>Complete log of member check-ins and walk-in sessions, tracked from the front desk.</p>
  </div>

  <!-- STATS GRID -->
  <div class="kpi-grid" style="grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));">
    <div class="kpi">
      <div class="lbl">Today</div>
      <div class="num" id="stat-today">0</div>
    </div>
    <div class="kpi">
      <div class="lbl">This Week</div>
      <div class="num" id="stat-week">0</div>
    </div>
    <div class="kpi">
      <div class="lbl">Members</div>
      <div class="num" id="stat-members">0</div>
    </div>
    <div class="kpi">
      <div class="lbl">Walk-Ins</div>
      <div class="num" id="stat-walkins">0</div>
    </div>
  </div>

  <!-- ATTENDANCE TABLE -->
  <div class="section">
    <div class="toolbar">
      <div class="search-filters">
        <div class="search-box"><input type="text" id="attendanceSearch" placeholder="Search by name or member ID…" oninput="filterAttendance()"></div>
        <select class="filter-select" id="typeFilter" onchange="filterAttendance()">
          <option value="">All Types</option>
          <option value="member">Members</option>
          <option value="walkin">Walk-Ins</option>
        </select>
      </div>
      <div style="display:flex;gap:10px;">
        <button class="btn btn-outline" id="filterAll" onclick="setDateFilter('all')">All</button>
        <button class="btn btn-outline" id="filterToday" onclick="setDateFilter('today')">Today</button>
        <button class="btn btn-outline" id="filterWeek" onclick="setDateFilter('week')">This Week</button>
      </div>
    </div>

    <div class="data-table-wrap" style="margin-top:20px;">
      <table class="data">
        <thead>
          <tr><th>#</th><th>Name</th><th>Type</th><th>Member ID</th><th>Plan</th><th>Date</th><th>Time</th></tr>
        </thead>
        <tbody id="attendance-tbody">
          <tr><td colspan="7" style="text-align:center;color:var(--concrete-mid);padding:40px;">Loading attendance records...</td></tr>
        </tbody>
      </table>
    </div>
    <div class="table-foot" id="table-footer">
      <span id="showing-count">—</span>
      <span>Prototype data — all records from localStorage</span>
    </div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>

<script>
  var allAttendance = [];
  var filteredAttendance = [];
  var currentDateFilter = 'all';

  function loadAttendance() {
    return JSON.parse(localStorage.getItem('sfg_attendance') || '[]');
  }

  function computeStats(data) {
    var today = new Date().toISOString().split('T')[0];
    var weekAgo = new Date();
    weekAgo.setDate(weekAgo.getDate() - 7);
    var weekAgoStr = weekAgo.toISOString().split('T')[0];

    var todayCount = data.filter(function(a) { return a.date === today; }).length;
    var weekCount  = data.filter(function(a) { return a.date >= weekAgoStr; }).length;
    var memberCount = data.filter(function(a) { return a.type === 'member'; }).length;
    var walkinCount = data.filter(function(a) { return a.type === 'walkin'; }).length;

    document.getElementById('stat-today').textContent = todayCount;
    document.getElementById('stat-week').textContent  = weekCount;
    document.getElementById('stat-members').textContent = memberCount;
    document.getElementById('stat-walkins').textContent = walkinCount;
    document.getElementById('total-count').textContent = data.length + ' total check-ins';
  }

  function setDateFilter(filter) {
    currentDateFilter = filter;
    ['filterAll','filterToday','filterWeek'].forEach(function(id) {
      document.getElementById(id).className = 'btn btn-outline';
    });
    if (filter === 'all') document.getElementById('filterAll').className = 'btn';
    else if (filter === 'today') document.getElementById('filterToday').className = 'btn';
    else if (filter === 'week') document.getElementById('filterWeek').className = 'btn';
    filterAttendance();
  }

  function filterAttendance() {
    var q = document.getElementById('attendanceSearch').value.toLowerCase().trim();
    var typeFilter = document.getElementById('typeFilter').value;

    var today = new Date().toISOString().split('T')[0];
    var weekAgo = new Date();
    weekAgo.setDate(weekAgo.getDate() - 7);
    var weekAgoStr = weekAgo.toISOString().split('T')[0];

    filteredAttendance = allAttendance.filter(function(a) {
      var matchesSearch = !q || a.name.toLowerCase().includes(q) || (a.memberId && a.memberId.toLowerCase().includes(q));
      var matchesType = !typeFilter || a.type === typeFilter;
      var matchesDate = true;
      if (currentDateFilter === 'today') matchesDate = a.date === today;
      else if (currentDateFilter === 'week') matchesDate = a.date >= weekAgoStr;
      return matchesSearch && matchesType && matchesDate;
    });

    renderTable();
  }

  function renderTable() {
    var tbody = document.getElementById('attendance-tbody');
    if (filteredAttendance.length === 0) {
      tbody.innerHTML = '<tr><td colspan="7" style="text-align:center;color:var(--concrete-mid);padding:40px;font-style:italic;">No records match the current filters.</td></tr>';
      document.getElementById('showing-count').textContent = 'No records';
      return;
    }

    // newest first
    var sorted = filteredAttendance.slice().reverse();
    tbody.innerHTML = sorted.map(function(a, idx) {
      var typeClass = a.type === 'member' ? 'active' : 'expiring';
      var typeLabel = a.type === 'member' ? 'Member' : 'Walk-In';
      var idDisplay = a.memberId ? a.memberId : '—';
      return '<tr>' +
        '<td>' + (allAttendance.length - allAttendance.indexOf(a)) + '</td>' +
        '<td>' + a.name + '</td>' +
        '<td><span class="status-dot ' + typeClass + '">' + typeLabel + '</span></td>' +
        '<td>' + idDisplay + '</td>' +
        '<td>' + a.plan + '</td>' +
        '<td>' + formatDate(a.date) + '</td>' +
        '<td>' + a.time + '</td>' +
      '</tr>';
    }).join('');

    document.getElementById('showing-count').textContent = 'Showing ' + filteredAttendance.length + ' of ' + allAttendance.length + ' records';
  }

  function formatDate(isoDate) {
    var d = new Date(isoDate + 'T00:00:00');
    var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
    return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
  }

  function init() {
    allAttendance = loadAttendance();
    filteredAttendance = allAttendance.slice();
    computeStats(allAttendance);
    setDateFilter('all');
  }

  init();
</script>
</body>
</html>
