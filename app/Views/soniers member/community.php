<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Community — Sonier's Fitness Gym</title>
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
      <a href="<?= base_url('community') ?>" class="active">Community</a>
      <a href="<?= base_url('profile') ?>">Profile</a>
      <a href="<?= base_url('attendance-history') ?>">Attendance</a>
      <a href="<?= base_url('/') ?>" class="nav-btn">Log Out</a>
    </div>
  </div>
</nav>

<div class="wrap">
  <div class="sec-head">
    <div class="eyebrow">The floor talks back</div>
    <h1>Community</h1>
    <p>Shoutouts, monthly challenges, and what's happening around Sonier's this week.</p>
  </div>

  <div class="challenge">
    <div class="plate-mini"><span>31</span></div>
    <div class="challenge-info">
      <h3>July Challenge — Most Visits Wins</h3>
      <p>Log the most visits this month and get your next month free. Standings update daily at the front desk board.</p>
      <div class="challenge-meta">Ends July 31 · 12 members joined</div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Share something</div>
    <div class="compose">
      <textarea placeholder="Share a PR, a tip, or how your session went…"></textarea>
      <button class="btn" onclick="alert('This is a prototype — posting isn\'t connected yet.')">Post</button>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Recent shoutouts</div>
    <div class="board">
      <div class="post">
        <div class="post-head"><div class="post-avatar">MR</div><div><div class="post-name">Mika R.</div><div class="post-time">Today · 11:40 AM</div></div></div>
        <div class="post-tag">PR</div>
        <p>Finally hit a bodyweight squat for 10 reps. The 10AM crowd cheered me on, love this gym.</p>
      </div>
      <div class="post">
        <div class="post-head"><div class="post-avatar">JD</div><div><div class="post-name">Juan D.</div><div class="post-time">Yesterday · 6:15 PM</div></div></div>
        <div class="post-tag">Tip</div>
        <p>Reminder: after 4PM gets packed. Come earlier if you want the squat rack free.</p>
      </div>
      <div class="post">
        <div class="post-head"><div class="post-avatar">AL</div><div><div class="post-name">Anna L.</div><div class="post-time">2 days ago</div></div></div>
        <div class="post-tag">Shoutout</div>
        <p>Coach helped me fix my deadlift form today — huge difference. Appreciate the patience!</p>
      </div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">July leaderboard</div>
    <div class="leaderboard">
      <div class="lb-row"><div class="lb-rank">1</div><div class="lb-name">Anna L.</div><div class="lb-visits">22 visits</div></div>
      <div class="lb-row"><div class="lb-rank">2</div><div class="lb-name">Mika R.</div><div class="lb-visits">19 visits</div></div>
      <div class="lb-row"><div class="lb-rank">3</div><div class="lb-name">Juan D. (you)</div><div class="lb-visits">12 visits</div></div>
      <div class="lb-row"><div class="lb-rank">4</div><div class="lb-name">Ramon T.</div><div class="lb-visits">10 visits</div></div>
    </div>
  </div>

  <div class="section">
    <div class="eyebrow">Upcoming</div>
    <div class="events">
      <div class="event"><div class="event-date">JUL 20 · SAT</div><h3>Free Form-Check Saturday</h3><p>Coach reviews lifting form for anyone who drops by, no sign-up needed.</p></div>
      <div class="event"><div class="event-date">JUL 26 · FRI</div><h3>Monthly Weigh-In</h3><p>Optional weigh-in and progress photos for members tracking body composition.</p></div>
      <div class="event"><div class="event-date">AUG 1 · SAT</div><h3>New Challenge Kickoff</h3><p>August's community challenge gets announced on the board and here.</p></div>
    </div>
  </div>
</div>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>
</body>
</html>
