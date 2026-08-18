<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Home — Sonier's Fitness Gym</title>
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
    <div class="links" id="nav-links">
      <a href="<?= base_url('homepage') ?>" class="active">Home</a>
      <a href="<?= base_url('membership-plans') ?>">Membership Plans</a>
      <a href="<?= base_url('community') ?>">Community</a>
      <a href="<?= base_url('profile') ?>">Profile</a>
      <a href="<?= base_url('attendance-history') ?>">Attendance</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<main class="wrap">

  <div id="view-active">
    <div class="greet">
      <div class="eyebrow">Welcome back</div>
      <h1 id="active-greeting">Hey, Member.</h1>
      <p>Here's where your membership stands and what's new on the floor this month.</p>
    </div>

    <div style="margin-top:28px;display:flex;align-items:center;gap:14px;">
      <button id="btn-att-toggle" style="font-family:'JetBrains Mono',monospace;font-size:0.72rem;letter-spacing:0.08em;text-transform:uppercase;padding:11px 22px;background:none;border:1px solid var(--plate-yellow);color:var(--plate-yellow);cursor:pointer;">My Attendance History</button>
    </div>

    <div id="att-panel" style="display:none;margin-top:16px;border:1px solid var(--line);">
      <div style="padding:18px 24px;border-bottom:1px solid var(--line);">
        <h3 style="font-size:1rem;color:var(--chalk);">My Check-In History</h3>
      </div>
      <table style="width:100%;border-collapse:collapse;">
        <thead>
          <tr>
            <th style="font-family:'JetBrains Mono',monospace;font-size:0.62rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--concrete-mid);padding:12px 24px;text-align:left;border-bottom:1px solid var(--line);background:#1a1814;">#</th>
            <th style="font-family:'JetBrains Mono',monospace;font-size:0.62rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--concrete-mid);padding:12px 24px;text-align:left;border-bottom:1px solid var(--line);background:#1a1814;">Date</th>
            <th style="font-family:'JetBrains Mono',monospace;font-size:0.62rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--concrete-mid);padding:12px 24px;text-align:left;border-bottom:1px solid var(--line);background:#1a1814;">Time</th>
            <th style="font-family:'JetBrains Mono',monospace;font-size:0.62rem;letter-spacing:0.1em;text-transform:uppercase;color:var(--concrete-mid);padding:12px 24px;text-align:left;border-bottom:1px solid var(--line);background:#1a1814;">Plan</th>
          </tr>
        </thead>
        <tbody id="att-tbody"></tbody>
      </table>
    </div>

    <div class="grid" style="margin-top:28px;">
      <div class="status-card">
        <div class="status-plate"><div class="p1" id="sc-plan-price">500</div><div class="p2" id="sc-plan-label">MONTHLY</div></div>
        <div class="status-info">
          <h3>Membership Active</h3>
          <div class="meta" id="sc-meta">PLAN · MONTHLY UNLIMITED<br>MEMBER ID · SFG-XXXXX</div>
          <span class="badge">● Active</span>
        </div>
      </div>
      <div class="stats">
        <div class="stat"><div class="num" id="sc-visits">0</div><div class="lbl">Visits this month</div></div>
        <div class="stat"><div class="num">4.7</div><div class="lbl">Gym rating</div></div>
        <div class="stat"><div class="num">10–2</div><div class="lbl">Best hours today</div></div>
        <div class="stat"><div class="num">₱500</div><div class="lbl">Monthly rate</div></div>
      </div>
    </div>

    <div class="announce">
      <div class="announce-head"><div class="eyebrow">Gym announcements</div></div>
      <div class="announce-list">
        <div class="announce-item">
          <div class="announce-tag">Promo</div>
          <h4>July sign-up promo still running</h4>
          <p>Ask the coach at the front desk — monthly plans are discounted for a limited time.</p>
        </div>
        <div class="announce-item">
          <div class="announce-tag">Notice</div>
          <h4>Peak hours after 4PM</h4>
          <p>The floor gets tight in the late afternoon. Come in between 10AM–2PM for more space.</p>
        </div>
        <div class="announce-item">
          <div class="announce-tag">Facility</div>
          <h4>Women's area restroom maintenance</h4>
          <p>Minor fixture repairs this week. Coaches on hand to help if you need anything.</p>
        </div>
      </div>
    </div>

    <div class="quicklinks">
      <a class="qcard" href="<?= base_url('membership-plans') ?>"><div class="fnum">01</div><h3>Membership Plans</h3><p>Check rates, switch plans, or update your billing details.</p></a>
      <a class="qcard" href="<?= base_url('community') ?>"><div class="fnum">02</div><h3>Community</h3><p>Shoutouts, challenges, and what's happening on the floor.</p></a>
      <a class="qcard" href="<?= base_url('profile') ?>"><div class="fnum">03</div><h3>My Profile</h3><p>Update your contact details and see your membership info.</p></a>
      <a class="qcard" href="<?= base_url('attendance-history') ?>"><div class="fnum">04</div><h3>Attendance History</h3><p>See your past check-ins and visit streaks.</p></a>
    </div>
  </div>

</main>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>

<script>
function loadMembers() {
  const raw = localStorage.getItem('sfg_members');
  if (raw) return JSON.parse(raw);
  const seed = [
    { id: 'SFG-00142', name: 'Juan Dela Cruz', email: 'juan@email.com', mobile: '09171234567', plan: 'Monthly', status: 'active', joinDate: '2026-01-10' },
    { id: 'SFG-00103', name: 'Mika Reyes', email: 'mika@email.com', mobile: '09281234567', plan: 'Monthly', status: 'active', joinDate: '2026-02-05' }
  ];
  localStorage.setItem('sfg_members', JSON.stringify(seed));
  return seed;
}

function loadAttendance() {
  const raw = localStorage.getItem('sfg_attendance');
  if (raw) return JSON.parse(raw);
  const yesterday = new Date();
  yesterday.setDate(yesterday.getDate() - 1);
  const d = yesterday.toISOString().split('T')[0];
  const seed = [
    { memberId: 'SFG-00142', name: 'Juan Dela Cruz', plan: 'Monthly', date: d, time: '09:14', type: 'member' },
    { memberId: 'SFG-00103', name: 'Mika Reyes', plan: 'Monthly', date: d, time: '10:02', type: 'member' }
  ];
  localStorage.setItem('sfg_attendance', JSON.stringify(seed));
  return seed;
}

let members = loadMembers();
let attendance = loadAttendance();

function getSession() {
  const raw = localStorage.getItem('sfg_member_session');
  return raw ? JSON.parse(raw) : null;
}
function clearSession() {
  localStorage.removeItem('sfg_member_session');
}

function renderActive(member) {
  document.getElementById('active-greeting').textContent = 'Hey, ' + member.name.split(' ')[0] + '.';
  document.getElementById('sc-plan-price').textContent = '500';
  document.getElementById('sc-plan-label').textContent = 'MONTHLY';
  document.getElementById('sc-meta').innerHTML = 'PLAN · ' + member.plan.toUpperCase() + '<br>MEMBER ID · ' + member.id;
  const now = new Date();
  const ym = now.getFullYear() + '-' + String(now.getMonth() + 1).padStart(2, '0');
  const visits = attendance.filter(a => a.memberId === member.id && a.date.startsWith(ym)).length;
  document.getElementById('sc-visits').textContent = visits;
}

function renderAttendance(member) {
  const tbody = document.getElementById('att-tbody');
  const rows = attendance.filter(a => a.memberId === member.id);
  if (rows.length === 0) {
    tbody.innerHTML = '<tr><td colspan="4" style="color:var(--concrete-mid);font-family:\'JetBrains Mono\',monospace;font-size:0.7rem;text-align:center;padding:24px;">No check-ins recorded yet.</td></tr>';
    return;
  }
  tbody.innerHTML = rows.slice().reverse().map((r, i) =>
    '<tr>' +
    '<td style="font-family:\'JetBrains Mono\',monospace;font-size:0.72rem;color:var(--concrete-mid);padding:14px 24px;border-bottom:1px solid var(--line);">' + (rows.length - i) + '</td>' +
    '<td style="padding:14px 24px;font-size:0.88rem;border-bottom:1px solid var(--line);color:var(--chalk);">' + r.date + '</td>' +
    '<td style="font-family:\'JetBrains Mono\',monospace;font-size:0.78rem;padding:14px 24px;border-bottom:1px solid var(--line);color:var(--chalk);">' + r.time + '</td>' +
    '<td style="padding:14px 24px;border-bottom:1px solid var(--line);"><span style="font-family:\'JetBrains Mono\',monospace;font-size:0.68rem;background:rgba(240,180,41,0.1);color:var(--plate-yellow);padding:3px 8px;border:1px solid rgba(240,180,41,0.25)">' + r.plan + '</span></td>' +
    '</tr>'
  ).join('');
}

document.getElementById('btn-att-toggle').addEventListener('click', function() {
  const panel = document.getElementById('att-panel');
  const open = panel.style.display === 'block';
  panel.style.display = open ? 'none' : 'block';
  this.textContent = open ? 'My Attendance History' : 'Hide Attendance History';
  if (!open) {
    const session = getSession();
    const member = members.find(m => m.email === session.email);
    renderAttendance(member);
  }
});

document.querySelector('#nav-links a.nav-btn').addEventListener('click', function(e) {
  e.preventDefault();
  clearSession();
  window.location.href = '<?= base_url('/') ?>';
});

// Init — render with current session
const session = getSession();
if (session) {
  const member = members.find(m => m.email === session.email);
  if (member && member.status === 'active') {
    renderActive(member);
  }
}
</script>
</body>
</html>
