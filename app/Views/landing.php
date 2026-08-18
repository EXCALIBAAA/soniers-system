<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sonier's Fitness Gym — Cagayan de Oro</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Oswald:wght@400;500;600;700&family=Work+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= base_url('css/shared.css') ?>">
<link rel="stylesheet" href="<?= base_url('css/landing.css') ?>">
</head>
<body>
<div class="texture"></div>
<nav>
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="links">
      <a href="#facilities">Facilities</a>
      <a href="#pricing-sec">Pricing</a>
      <a href="#reviews">Reviews</a>
      <a href="#location">Location</a>
      <a class="nav-login" href="<?= base_url('login') ?>">Log In</a>
    </div>
    <a class="nav-login-mobile" href="<?= base_url('login') ?>">Log In</a>
  </div>
</nav>

<section class="hero">
  <div class="hero-inner">
    <div class="eyebrow">Cagayan de Oro · Hayes St</div>
    <h1>TRAIN HARD.<br> OR <span>GO HOME.</span></h1>
    <p class="sub">Sonier's Fitness Gym is a budget, no-nonsense strength gym built for people starting out — and for the ones chasing a career in fitness. <b>Real equipment. Real coaching. Real prices.</b></p>
    <div class="hero-cta">
      <a class="btn btn-solid" href="#pricing-sec">See Pricing</a>
      <a class="btn btn-ghost" href="<?= base_url('login') ?>">Member Log In</a>
    </div>
    <div class="rating-row">
      <div class="plate-badge">
        <div class="num">4.7</div>
        <div class="lbl">19 REVIEWS</div>
      </div>
      <div class="txt">Rated by lifters who've actually trained here — <b>well-maintained, coached, and CCTV-monitored.</b></div>
    </div>
  </div>
  <div class="hero-visual">
    <img src="<?= base_url('images/powerlifter.jpg') ?>" alt="Powerlifter lifting weights">
  </div>
</section>

<section id="facilities" class="wrap">
  <div class="sec-head">
    <div class="eyebrow">What's on the floor</div>
    <h2>Built for training,<br>not for show.</h2>
    <p>Small space, no wasted square footage. Everything here earns its spot on the floor.</p>
  </div>
  <div class="features">
    <div class="feature"><div class="fnum">01 / SPACE</div><h3>Male &amp; Female Areas</h3><p>Separate training sections for men and women — the women's area is compact but fully equipped.</p></div>
    <div class="feature"><div class="fnum">02 / SAFETY</div><h3>CCTV Monitored</h3><p>The whole floor is under camera coverage, with a first-aid kit on hand at all times.</p></div>
    <div class="feature"><div class="fnum">03 / EQUIPMENT</div><h3>Standards-Grade Machines</h3><p>Equipment that passes gym standards — quality machines despite the budget price tag.</p></div>
    <div class="feature"><div class="fnum">04 / COACHING</div><h3>Friendly, Hands-On Coach</h3><p>An accommodating coach and a proactive owner who actively builds camaraderie on the floor.</p></div>
  </div>
</section>

<section id="pricing-sec" class="wrap">
  <div class="sec-head">
    <div class="eyebrow">Load it up</div>
    <h2>WE OFFER.</h2>
    <p>Join as a Monthly member and get unlimited access. <a href="prices.html" style="color:var(--plate-yellow);text-decoration:underline;">See full pricing details →</a></p>
  </div>
  <div class="pricing-grid">
    <div class="plate p-monthly"><div class="ring"></div><div class="tag">Monthly</div><div class="price">₱500</div><div class="unit">unlimited visits</div></div>
    <div class="plate p-walkin"><div class="ring"></div><div class="tag">Walk In Session</div><div class="price">₱30</div><div class="unit"></div></div>
    <div class="pricing-note">Promos run most months — <b>ask the staff at the door or check our facebook page for a promo announcement</b> before you commit to a plan.</div>
  </div>
</section>

<section class="wrap crowd">
  <div class="sec-head"><div class="eyebrow">Timing your session</div><h2>When to show up.</h2><p>The floor is small, so timing matters more than it would at a bigger gym.</p></div>
  <div class="crowd-bars">
    <div class="cbar" style="height:30%"></div><div class="cbar" style="height:25%"></div><div class="cbar low" style="height:18%"></div><div class="cbar low" style="height:15%"></div><div class="cbar low" style="height:16%"></div><div class="cbar low" style="height:20%"></div><div class="cbar" style="height:38%"></div><div class="cbar" style="height:55%"></div><div class="cbar peak" style="height:92%"></div><div class="cbar peak" style="height:100%"></div><div class="cbar peak" style="height:88%"></div><div class="cbar" style="height:60%"></div>
  </div>
  <div class="crowd-labels"><span>8A</span><span>9A</span><span>10A</span><span>11A</span><span>12P</span><span>1P</span><span>2P</span><span>3P</span><span>4P</span><span>5P</span><span>6P</span><span>7P</span></div>
  <div class="crowd-legend">
    <div><span class="swatch" style="background:var(--plate-yellow)"></span>Quietest — 10AM–2PM</div>
    <div><span class="swatch" style="background:var(--concrete-mid)"></span>Moderate</div>
    <div><span class="swatch" style="background:var(--rust)"></span>Peak — after 4PM</div>
  </div>
</section>

<section id="reviews" class="wrap reviews">
  <div class="sec-head"><div class="eyebrow">From the floor</div><h2>What members say.</h2></div>
  <div class="review-track">
    <div class="review"><div class="stars">★★★★★</div><p>Great for beginners or anyone building a career in fitness. Well-kept space, supportive owner, and a coach who actually pays attention.</p><div class="who">Google Review</div></div>
    <div class="review"><div class="stars">★★★★★</div><p>Budget-friendly with genuinely solid machines. The space is tight, so weekday afternoons after 4PM get crowded fast.</p><div class="who">Google Review</div></div>
    <div class="review"><div class="stars">★★★★★</div><p>Equipment is in good shape for the price you pay — hard to beat the value on this side of the city.</p><div class="who">Google Review</div></div>
    <div class="review"><div class="stars">★★★★★</div><p>Great budget gym with a lot of equipment packed into the space.</p><div class="who">Google Review</div></div>
  </div>
</section>

<section id="location" class="wrap location">
  <div class="sec-head"><div class="eyebrow">Find the floor</div><h2>Hayes St, Cagayan de Oro</h2></div>
  <div class="loc-box">
    <div class="loc-info">
      <div class="addr">FMG3+6XV, Hayes St,<br>Cagayan de Oro City,<br>9000 Misamis Oriental</div>
      <div class="meta">BEST HOURS · 10AM – 2PM<br>MONTHLY · ₱500 / MONTH</div>
      <a class="btn btn-solid" style="align-self:flex-start" href="https://www.google.com/maps/place/Sonier's+Fitness+Gym/@8.4824997,124.6576762,17z/data=!3m1!4b1!4m6!3m5!1s0x32fff33632daa129:0x4ba559f28d716f65!8m2!3d8.4824944!4d124.6602511!16s%2Fg%2F11k57yv9g3" target="_blank" rel="noopener">Open in Google Maps</a>
    </div>
    <div class="loc-map"><div class="pin"></div></div>
  </div>
</section>

<footer style="padding:18px 28px;border-top:1px solid var(--line);background:var(--concrete-dark);">
  <div class="nav-inner">
    <div class="brand"><span class="dot"></span>SONIER'S</div>
    <div class="fine">CAGAYAN DE ORO — © 2026 SONIER'S</div>
  </div>
</footer>
</body>
</html>