<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Manage Members — Sonier's Fitness Gym Admin</title>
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
    <a href="<?= base_url('admin/members') ?>" class="active">Manage Members</a>
    <a href="<?= base_url('admin/membership-history') ?>">Membership History</a>
    <a href="<?= base_url('admin/attendance-history') ?>">Attendance History</a>
    <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
  </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">86 active members</div>
    <h1>Manage Members</h1>
    <p>Search, filter, and manage every member on the roster — add new sign-ups, edit details, or deactivate accounts.</p>
  </div>

  <!-- FRONT DESK CHECK-IN -->
  <div class="section">
    <div style="margin-bottom:16px;">
      <h2 style="font-family:'Oswald',sans-serif;font-size:1.1rem;color:var(--chalk);text-transform:uppercase;letter-spacing:0.02em;">Front Desk Check-In</h2>
      <p style="font-family:'JetBrains Mono',monospace;font-size:0.7rem;color:var(--concrete-mid);margin-top:6px;">Log a monthly member or a one-time walk-in session.</p>
    </div>
    <div style="background:var(--concrete-dark);border:1px solid var(--line);padding:24px 28px;">
      <div style="display:flex;align-items:center;gap:10px;margin-bottom:16px;">
        <button class="btn" id="modeMember" onclick="setCheckinMode('member')">Monthly Member</button>
        <button class="btn btn-outline" id="modeWalkin" onclick="setCheckinMode('walkin')">Walk-In Session</button>
      </div>

      <div id="member-mode">
        <div style="display:flex;align-items:center;gap:14px;">
          <label style="font-family:'JetBrains Mono',monospace;font-size:0.62rem;letter-spacing:0.08em;text-transform:uppercase;color:var(--concrete-mid);white-space:nowrap;">Search Member by Name or ID</label>
          <div style="flex:1;position:relative;">
            <input type="text" id="checkin-search" placeholder="e.g. Juan Dela Cruz or SFG-00142"
              style="width:100%;background:rgba(238,231,215,0.04);border:1px solid var(--line);color:var(--chalk);font-family:'Work Sans',sans-serif;font-size:0.9rem;padding:11px 14px;outline:none;"
              oninput="showSuggestions()" autocomplete="off">
            <div id="suggestions" style="display:none;position:absolute;top:100%;left:0;right:0;background:#1e1c18;border:1px solid var(--line);border-top:none;z-index:50;max-height:200px;overflow-y:auto;"></div>
          </div>
          <button class="btn" onclick="searchCheckin()">Search</button>
        </div>
        <div id="checkin-result" style="margin-top:16px;"></div>
      </div>

      <div id="walkin-mode" style="display:none;">
        <div style="display:flex;align-items:center;gap:14px;flex-wrap:wrap;">
          <div class="field" style="flex:1;min-width:200px;margin-bottom:0;">
            <label>Guest / Walk-In Name</label>
            <input type="text" id="walkin-name" placeholder="e.g. Walk-in guest" style="width:100%;background:rgba(238,231,215,0.04);border:1px solid var(--line);color:var(--chalk);font-family:'Work Sans',sans-serif;font-size:0.9rem;padding:11px 14px;outline:none;">
          </div>
          <button class="btn" onclick="checkInWalkin()" style="align-self:flex-end;">Log Walk-In</button>
        </div>
        <div id="walkin-result" style="margin-top:16px;"></div>
      </div>
    </div>
  </div>

  <!-- MEMBER ROSTER -->
  <div class="section">

  <div class="toolbar">
    <div class="search-filters">
      <div class="search-box"><input type="text" id="memberSearch" placeholder="Search by name or member ID…" oninput="filterMembers()"></div>
      <select class="filter-select" id="planFilter" onchange="filterMembers()">
        <option value="">All Plans</option>
        <option value="Monthly">Monthly Unlimited</option>
      </select>
      <select class="filter-select" id="statusFilter" onchange="filterMembers()">
        <option value="">All Status</option>
        <option value="Active">Active</option>
        <option value="Expiring">Expiring</option>
        <option value="Inactive">Inactive</option>
      </select>
    </div>
    <button class="btn" onclick="document.getElementById('addPanel').classList.toggle('show')">+ Add Member</button>
  </div>

  <div class="add-panel" id="addPanel">
    <div class="row3">
      <div class="field"><label>Full Name</label><input type="text" id="admin-add-name" placeholder="e.g. Maria Santos"></div>
      <div class="field"><label>Mobile Number</label><input type="tel" id="admin-add-mobile" placeholder="+63 9XX XXX XXXX"></div>
      <div class="field"><label>Email</label><input type="email" id="admin-add-email" placeholder="name@email.com"></div>
    </div>
    <div class="row3">
      <div class="field"><label>Plan</label><select id="admin-add-plan"><option>Monthly Unlimited</option></select></div>
      <div class="field"><label>Start Date</label><input type="text" id="admin-add-startdate" placeholder="e.g. Jul 27, 2026"></div>
      <div class="field"><label>Emergency Contact</label><input type="text" id="admin-add-emergency" placeholder="Name — mobile number"></div>
    </div>
    <div id="admin-add-msg" style="display:none;font-family:'JetBrains Mono',monospace;font-size:0.72rem;margin-bottom:10px;"></div>
    <div class="form-actions">
      <button class="btn" onclick="sfgAdminAddMember()">Add Member</button>
      <button class="btn btn-outline" onclick="document.getElementById('addPanel').classList.remove('show');document.getElementById('admin-add-msg').style.display='none';">Cancel</button>
    </div>
  </div>

  <div class="data-table-wrap">
    <table class="data" id="memberTable">
      <thead>
        <tr><th>Member ID</th><th>Name</th><th>Plan</th><th>Status</th><th>Renews / Expired</th><th>Actions</th></tr>
      </thead>
      <tbody>
        <tr><td>SFG-00142</td><td>Juan Dela Cruz</td><td>Monthly Unlimited</td><td><span class="status-dot active">Active</span></td><td>Aug 14, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00098</td><td>Anna Lopez</td><td>Monthly Unlimited</td><td><span class="status-dot expiring">Expiring</span></td><td>Jul 28, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00103</td><td>Mika Reyes</td><td>Monthly Unlimited</td><td><span class="status-dot active">Active</span></td><td>Aug 3, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00071</td><td>Ramon Torres</td><td>Monthly Unlimited</td><td><span class="status-dot inactive">Inactive</span></td><td>Expired Jul 26, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn">Reactivate</button></div></td></tr>
        <tr><td>SFG-00156</td><td>Kim Santos</td><td>Monthly Unlimited</td><td><span class="status-dot expiring">Expiring</span></td><td>Jul 29, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00189</td><td>Paolo Garcia</td><td>Monthly Unlimited</td><td><span class="status-dot active">Active</span></td><td>Aug 5, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00061</td><td>Kevin Uy</td><td>Monthly Unlimited</td><td><span class="status-dot active">Active</span></td><td>Aug 1, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
        <tr><td>SFG-00204</td><td>Bea Villanueva</td><td>Monthly Unlimited</td><td><span class="status-dot active">Active</span></td><td>Aug 9, 2026</td><td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td></tr>
      </tbody>
    </table>
  </div>
  <div class="table-foot"><span>Showing 8 of 86 members</span><span>Prototype data — connect to database for live records</span></div>
  </div><!-- end member roster section -->
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>

<script>
  // ── Static member data — mirrors the roster table exactly
  var staticMembers = [
    { id: 'SFG-00142', name: 'Juan Dela Cruz',  plan: 'Monthly', status: 'active' },
    { id: 'SFG-00098', name: 'Anna Lopez',       plan: 'Monthly', status: 'expiring' },
    { id: 'SFG-00103', name: 'Mika Reyes',       plan: 'Monthly', status: 'active' },
    { id: 'SFG-00071', name: 'Ramon Torres',     plan: 'Monthly', status: 'inactive' },
    { id: 'SFG-00156', name: 'Kim Santos',       plan: 'Monthly', status: 'expiring' },
    { id: 'SFG-00189', name: 'Paolo Garcia',     plan: 'Monthly', status: 'active' },
    { id: 'SFG-00061', name: 'Kevin Uy',         plan: 'Monthly', status: 'active' },
    { id: 'SFG-00204', name: 'Bea Villanueva',   plan: 'Monthly', status: 'active' }
  ];

  // merge with any members added via localStorage (signup / admin add)
  function getAllMembers() {
    var ls = JSON.parse(localStorage.getItem('sfg_members') || '[]');
    var merged = staticMembers.slice();
    ls.forEach(function(m) {
      if (!merged.find(function(x) { return x.id === m.id; })) merged.push(m);
    });
    return merged;
  }

  function loadAttendance() {
    return JSON.parse(localStorage.getItem('sfg_attendance') || '[]');
  }
  function saveAttendance(att) {
    localStorage.setItem('sfg_attendance', JSON.stringify(att));
  }

  // ── Mode toggle
  function setCheckinMode(mode) {
    document.getElementById('modeMember').className = mode === 'member' ? 'btn' : 'btn btn-outline';
    document.getElementById('modeWalkin').className  = mode === 'walkin'  ? 'btn' : 'btn btn-outline';
    document.getElementById('member-mode').style.display = mode === 'member' ? '' : 'none';
    document.getElementById('walkin-mode').style.display  = mode === 'walkin'  ? '' : 'none';
    document.getElementById('checkin-result').innerHTML = '';
    document.getElementById('walkin-result').innerHTML  = '';
    document.getElementById('checkin-search').value = '';
    document.getElementById('walkin-name').value    = '';
  }

  // ── Monthly member search
  function searchCheckin() {
    var q      = document.getElementById('checkin-search').value.trim().toLowerCase();
    var result = document.getElementById('checkin-result');
    if (!q) {
      result.innerHTML = '<p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--concrete-mid);">Enter a name or member ID to search.</p>';
      return;
    }
    var all   = getAllMembers();
    var found = all.find(function(m) {
      return (m.status === 'active' || m.status === 'expiring') &&
        (m.id.toLowerCase() === q || m.name.toLowerCase().includes(q));
    });
    if (found) {
      result.innerHTML =
        '<div style="background:rgba(240,180,41,0.06);border:1px solid rgba(240,180,41,0.25);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">' +
          '<div>' +
            '<div style="font-size:0.95rem;color:var(--chalk);font-weight:600;">' + found.name + '</div>' +
            '<div style="font-family:\'JetBrains Mono\',monospace;font-size:0.68rem;color:var(--concrete-mid);margin-top:4px;">ID · ' + found.id + ' &nbsp;·&nbsp; Plan · Monthly Unlimited</div>' +
          '</div>' +
          '<button class="btn" onclick="checkInMember(\'' + found.id + '\',\'' + found.name.replace(/'/g,"\\'" ) + '\')">Check In</button>' +
        '</div>';
    } else {
      result.innerHTML = '<div style="background:rgba(182,64,46,0.06);border:1px solid rgba(182,64,46,0.25);padding:16px 24px;"><p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--rust);">No active member found with that name or ID.</p></div>';
    }
  }

  function checkInMember(id, name) {
    var now = new Date();
    var att = loadAttendance();
    att.push({ memberId: id, name: name, plan: 'Monthly', date: now.toISOString().split('T')[0], time: now.toTimeString().slice(0,5), type: 'member' });
    saveAttendance(att);
    document.getElementById('checkin-result').innerHTML =
      '<p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--plate-yellow);">✅ ' + name + ' checked in at ' + now.toLocaleTimeString() + '.</p>';
    document.getElementById('checkin-search').value = '';
  }

  // ── Walk-in session
  function checkInWalkin() {
    var name   = document.getElementById('walkin-name').value.trim();
    var result = document.getElementById('walkin-result');
    if (!name) {
      result.innerHTML = '<p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--rust);">Enter a name for the walk-in guest.</p>';
      return;
    }
    var now = new Date();
    var att = loadAttendance();
    att.push({ memberId: null, name: name, plan: 'Walk-In', date: now.toISOString().split('T')[0], time: now.toTimeString().slice(0,5), type: 'walkin' });
    saveAttendance(att);
    result.innerHTML = '<p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--plate-yellow);">✅ ' + name + ' logged as Walk-In at ' + now.toLocaleTimeString() + '.</p>';
    document.getElementById('walkin-name').value = '';
  }

  // ── Autosuggest for check-in search
  function showSuggestions() {
    var q = document.getElementById('checkin-search').value.trim().toLowerCase();
    var dropdown = document.getElementById('suggestions');
    
    if (!q) {
      dropdown.style.display = 'none';
      return;
    }

    var all = getAllMembers();
    var matches = all.filter(function(m) {
      return (m.status === 'active' || m.status === 'expiring') &&
        (m.id.toLowerCase().includes(q) || m.name.toLowerCase().includes(q));
    }).slice(0, 5); // top 5 matches

    if (matches.length === 0) {
      dropdown.style.display = 'none';
      return;
    }

    dropdown.innerHTML = matches.map(function(m) {
      return '<div class="suggest-item" onclick="selectSuggestion(\'' + m.id + '\',\'' + m.name.replace(/'/g,"\\'") + '\')" style="padding:12px 14px;cursor:pointer;border-bottom:1px solid var(--line);font-size:0.85rem;color:var(--chalk);">' +
        '<div style="font-weight:600;">' + m.name + '</div>' +
        '<div style="font-family:\'JetBrains Mono\',monospace;font-size:0.65rem;color:var(--concrete-mid);margin-top:3px;">' + m.id + ' · Monthly Unlimited</div>' +
      '</div>';
    }).join('');
    dropdown.style.display = 'block';
  }

  function selectSuggestion(id, name) {
    document.getElementById('checkin-search').value = name;
    document.getElementById('suggestions').style.display = 'none';
    // Auto-show check-in button
    var result = document.getElementById('checkin-result');
    var found = getAllMembers().find(function(m) { return m.id === id; });
    if (found) {
      result.innerHTML =
        '<div style="background:rgba(240,180,41,0.06);border:1px solid rgba(240,180,41,0.25);padding:20px 24px;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:14px;">' +
          '<div>' +
            '<div style="font-size:0.95rem;color:var(--chalk);font-weight:600;">' + found.name + '</div>' +
            '<div style="font-family:\'JetBrains Mono\',monospace;font-size:0.68rem;color:var(--concrete-mid);margin-top:4px;">ID · ' + found.id + ' &nbsp;·&nbsp; Plan · Monthly Unlimited</div>' +
          '</div>' +
          '<button class="btn" onclick="checkInMember(\'' + found.id + '\',\'' + found.name.replace(/'/g,"\\'") + '\')">Check In</button>' +
        '</div>';
    }
  }

  // Close dropdown on outside click or Escape
  document.addEventListener('click', function(e) {
    var searchBox = document.getElementById('checkin-search');
    var dropdown = document.getElementById('suggestions');
    if (e.target !== searchBox && !dropdown.contains(e.target)) {
      dropdown.style.display = 'none';
    }
  });

  document.getElementById('checkin-search').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') {
      document.getElementById('suggestions').style.display = 'none';
      searchCheckin();
    }
    if (e.key === 'Escape') {
      document.getElementById('suggestions').style.display = 'none';
    }
  });
  
  document.getElementById('walkin-name').addEventListener('keydown', function(e) {
    if (e.key === 'Enter') checkInWalkin();
  });

  // ── Member roster filter
  function filterMembers() {
    var q      = document.getElementById('memberSearch').value.toLowerCase();
    var plan   = document.getElementById('planFilter').value;
    var status = document.getElementById('statusFilter').value;
    document.querySelectorAll('#memberTable tbody tr').forEach(function(row) {
      var name      = row.children[1].textContent.toLowerCase();
      var id        = row.children[0].textContent.toLowerCase();
      var rowPlan   = row.children[2].textContent;
      var rowStatus = row.children[3].textContent.trim();
      var matchesQ      = !q      || name.includes(q) || id.includes(q);
      var matchesPlan   = !plan   || rowPlan.indexOf(plan) !== -1;
      var matchesStatus = !status || rowStatus === status;
      row.style.display = (matchesQ && matchesPlan && matchesStatus) ? '' : 'none';
    });
  }

  // ── Append any localStorage-added members to the roster table
  function renderMemberTable() {
    var tbody      = document.querySelector('#memberTable tbody');
    var existingIds = Array.from(tbody.querySelectorAll('td:first-child')).map(function(td) { return td.textContent; });
    var lsMembers  = JSON.parse(localStorage.getItem('sfg_members') || '[]');
    lsMembers.filter(function(m) { return m.status === 'active'; }).forEach(function(m) {
      if (existingIds.includes(m.id)) return;
      var tr = document.createElement('tr');
      tr.innerHTML =
        '<td>' + m.id + '</td><td>' + m.name + '</td><td>Monthly Unlimited</td>' +
        '<td><span class="status-dot active">Active</span></td><td>Monthly</td>' +
        '<td><div class="row-actions"><button class="mini-btn">View</button><button class="mini-btn">Edit</button><button class="mini-btn danger">Deactivate</button></div></td>';
      tbody.prepend(tr);
    });
  }

  // init
  setCheckinMode('member');
  renderMemberTable();
  document.getElementById('checkin-result').innerHTML = '<p style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--concrete-mid);">Enter a name or member ID to search.</p>';
</script>
<script src="<?= base_url('js/signup-modal.js') ?>"></script>
</body>
</html>
