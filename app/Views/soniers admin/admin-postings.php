<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Postings — Sonier's Fitness Gym Admin</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/admin.css') ?>">`
</head>
<body>
<nav class="appnav">
  <div class="nav-inner">
  <div class="brand"><span class="dot"></span>SONIER'S<span class="admin-tag">ADMIN</span></div>
  <div class="links">
    <a href="<?= base_url('admin') ?>">Home</a>
    <a href="<?= base_url('admin/dashboard') ?>">Dashboard</a>
    <a href="<?= base_url('admin/postings') ?>" class="active">Postings</a>
    <a href="<?= base_url('admin/members') ?>">Manage Members</a>
    <a href="<?= base_url('admin/membership-history') ?>">Membership History</a>
    <a href="<?= base_url('admin/attendance-history') ?>">Attendance History</a>
    <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
  </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Community &amp; announcements</div>
    <h1>Postings</h1>
    <p>Manage what members see on the Homepage and Community pages — announcements, the monthly challenge, events, and shoutouts.</p>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Gym announcements</div>
      <button class="btn" onclick="document.getElementById('announceForm').classList.toggle('show')">+ New Announcement</button>
    </div>

    <div class="compose-panel" id="announceForm">
      <div class="row2">
        <div class="field"><label>Tag</label><select><option>Promo</option><option>Notice</option><option>Facility</option></select></div>
        <div class="field"><label>Title</label><input type="text" placeholder="e.g. August sign-up promo"></div>
      </div>
      <div class="field"><label>Details</label><textarea placeholder="What should members know?"></textarea></div>
      <div class="form-actions">
        <button class="btn" onclick="alert('Prototype only — this would publish the announcement to the member Homepage.'); document.getElementById('announceForm').classList.remove('show')">Publish</button>
        <button class="btn btn-outline" onclick="document.getElementById('announceForm').classList.remove('show')">Cancel</button>
      </div>
    </div>

    <div class="announce">
      <div class="announce-item">
        <div><div class="announce-tag">Promo</div><h4>July sign-up promo still running</h4><p>Ask the coach at the front desk — monthly plans are discounted for a limited time.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div><div class="announce-tag">Notice</div><h4>Peak hours after 4PM</h4><p>The floor gets tight in the late afternoon. Come in between 10AM–2PM for more space.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div><div class="announce-tag">Facility</div><h4>Women's area restroom maintenance</h4><p>Minor fixture repairs this week. Coaches on hand to help if you need anything.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Monthly challenge</div>
      <button class="btn btn-outline" onclick="alert('Prototype only — this would let you edit or start a new monthly challenge.')">Edit Challenge</button>
    </div>
    <div class="challenge">
      <div class="plate-mini"><span>31</span></div>
      <div class="challenge-info">
        <h3>July Challenge — Most Visits Wins</h3>
        <p>Log the most visits this month and get your next month free. 12 members joined · ends July 31.</p>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Upcoming events</div>
      <button class="btn btn-outline" onclick="document.getElementById('eventForm').classList.toggle('show')">+ New Event</button>
    </div>
    <div class="compose-panel" id="eventForm">
      <div class="row2">
        <div class="field"><label>Date</label><input type="text" placeholder="e.g. AUG 1 · SAT"></div>
        <div class="field"><label>Title</label><input type="text" placeholder="e.g. New Challenge Kickoff"></div>
      </div>
      <div class="field"><label>Details</label><textarea placeholder="What's happening?"></textarea></div>
      <div class="form-actions">
        <button class="btn" onclick="alert('Prototype only — this would add the event to the Community page.'); document.getElementById('eventForm').classList.remove('show')">Add Event</button>
        <button class="btn btn-outline" onclick="document.getElementById('eventForm').classList.remove('show')">Cancel</button>
      </div>
    </div>
    <div class="announce">
      <div class="announce-item">
        <div><div class="announce-tag">Jul 20 · Sat</div><h4>Free Form-Check Saturday</h4><p>Coach reviews lifting form for anyone who drops by, no sign-up needed.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div><div class="announce-tag">Jul 26 · Fri</div><h4>Monthly Weigh-In</h4><p>Optional weigh-in and progress photos for members tracking body composition.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
      <div class="announce-item">
        <div><div class="announce-tag">Aug 1 · Sat</div><h4>New Challenge Kickoff</h4><p>August's community challenge gets announced on the board.</p></div>
        <div class="row-actions"><button class="mini-btn">Edit</button><button class="mini-btn danger">Remove</button></div>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="section-head-row">
      <div class="eyebrow">Member shoutouts — moderation</div>
    </div>
    <div class="board">
      <div class="post pending">
        <div class="post-head"><div class="post-avatar">PG</div><div><div class="post-name">Paolo G.</div><div class="post-time">Today · 8:52 AM</div></div></div>
        <div class="post-tag wait">Pending review</div>
        <p>Anyone free to spot bench press around 5PM today? First time going heavy.</p>
        <div class="post-actions"><button class="mini-btn approve">Approve</button><button class="mini-btn danger">Reject</button></div>
      </div>
      <div class="post pending">
        <div class="post-head"><div class="post-avatar">KS</div><div><div class="post-name">Kim S.</div><div class="post-time">Today · 7:30 AM</div></div></div>
        <div class="post-tag wait">Pending review</div>
        <p>Loved the new playlist this week, way better energy for morning sessions!</p>
        <div class="post-actions"><button class="mini-btn approve">Approve</button><button class="mini-btn danger">Reject</button></div>
      </div>
      <div class="post">
        <div class="post-head"><div class="post-avatar">MR</div><div><div class="post-name">Mika R.</div><div class="post-time">Yesterday · 11:40 AM</div></div></div>
        <div class="post-tag">Published</div>
        <p>Finally hit a bodyweight squat for 10 reps. The 10AM crowd cheered me on, love this gym.</p>
        <div class="post-actions"><button class="mini-btn danger">Take down</button></div>
      </div>
      <div class="post">
        <div class="post-head"><div class="post-avatar">JD</div><div><div class="post-name">Juan D.</div><div class="post-time">2 days ago</div></div></div>
        <div class="post-tag">Published</div>
        <p>Reminder: after 4PM gets packed. Come earlier if you want the squat rack free.</p>
        <div class="post-actions"><button class="mini-btn danger">Take down</button></div>
      </div>
    </div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">CAGAYAN DE ORO, PHILIPPINES — BUDGET GYM, NO GIMMICKS — STAFF PORTAL</footer>
</body>
</html>