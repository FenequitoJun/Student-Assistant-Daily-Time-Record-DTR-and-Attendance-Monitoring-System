<?php
declare(strict_types=1);
require_once __DIR__ . '/includes/bootstrap.php';
$base = APP_BASE_URL;
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b1730">
  <meta name="description" content="Student Assistant Daily Time Record and Attendance Monitoring System for easier attendance, timekeeping, schedules, and working-hour management.">
  <title>Student Assistant DTR &amp; Attendance Monitoring System</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e($base) ?>/assets/css/landing.css">
</head>
<body class="landing-page">
  <div class="landing-noise" aria-hidden="true"></div>
  <header class="landing-header">
    <a class="landing-brand" href="<?= e($base) ?>/" aria-label="Student Assistant DTR home">
      <span class="brand-mark" aria-hidden="true"><span></span><span></span><span></span></span>
      <span class="brand-copy"><strong>STUDENT ASSISTANT</strong><small>DTR &amp; ATTENDANCE SYSTEM</small></span>
    </a>
    <nav class="landing-nav" aria-label="Main navigation">
      <a href="#features">Features</a>
      <a href="#how-it-works">How it works</a>
    </nav>
    <div class="landing-nav-actions">
      <a class="nav-admin" href="<?= e($base) ?>/admin/login.php">Administrator</a>
      <a class="nav-student" href="<?= e($base) ?>/login.php">Student Login <span aria-hidden="true">↗</span></a>
    </div>
    <button class="mobile-menu-toggle" type="button" aria-label="Open navigation" aria-expanded="false">☰</button>
  </header>

  <main>
    <section class="hero-section" aria-labelledby="hero-title">
      <div class="hero-grid" aria-hidden="true"></div>
      <div class="hero-copy reveal">
        <div class="eyebrow"><span class="eyebrow-dot"></span> WESTERN INSTITUTE OF TECHNOLOGY</div>
        <h1 id="hero-title">Every hour<br> <span>counts.</span></h1>
        <p class="hero-description">A simpler way to manage student assistant attendance, daily time records, schedules, and working hours — all in one place.</p>
        <div class="hero-actions">
          <a class="primary-cta" href="<?= e($base) ?>/login.php">Student Login <span aria-hidden="true">→</span></a>
          <a class="secondary-cta" href="<?= e($base) ?>/admin/login.php">Administrator Login</a>
        </div>
        <div class="hero-footnote"><span class="secure-icon" aria-hidden="true">⌑</span> Secure attendance recording with workplace verification</div>
      </div>
      <div class="hero-visual reveal" aria-label="Abstract animated three-dimensional blue glass rings and particles">
        <div class="visual-aura"></div>
        <div class="visual-orbit orbit-one"></div>
        <div class="visual-orbit orbit-two"></div>
        <div class="visual-fallback" aria-hidden="true"><div class="fallback-core"></div><div class="fallback-ring ring-a"></div><div class="fallback-ring ring-b"></div><div class="fallback-ring ring-c"></div></div>
        <div id="landing-3d" class="landing-3d" aria-hidden="true"></div>
        <div class="floating-chip chip-top"><span class="chip-icon">◷</span><span><small>TIME RECORD</small><strong>Accurate &amp; organized</strong></span></div>
        <div class="floating-chip chip-bottom"><span class="chip-pulse"></span><span><small>ATTENDANCE</small><strong>Verified at the venue</strong></span></div>
        <div class="visual-caption">SMARTER TIMEKEEPING <span>·</span> CLEARER RECORDS</div>
      </div>
      <a class="scroll-cue" href="#features"><span></span> SCROLL TO EXPLORE</a>
    </section>

    <section class="intro-strip reveal" aria-label="System overview">
      <p>DESIGNED TO MAKE DAILY OPERATIONS SIMPLER</p>
      <div class="intro-points"><span><i>✦</i> Clear attendance records</span><span><i>✦</i> Reliable timekeeping</span><span><i>✦</i> Easier administration</span></div>
    </section>

    <section class="features-section section-shell" id="features">
      <div class="section-heading reveal"><span class="section-kicker">ONE CONNECTED SYSTEM</span><h2>Everything you need.<br><span>Nothing you don't.</span></h2><p>Tools for student assistants and administrators, designed around the daily work that matters.</p></div>
      <div class="feature-grid">
        <article class="feature-card reveal"><div class="feature-icon icon-attendance">◷</div><h3>Attendance Monitoring</h3><p>Keep track of Present, Late, Absent, and Incomplete attendance records.</p><span class="feature-index">01 / ATTENDANCE</span></article>
        <article class="feature-card reveal"><div class="feature-icon icon-time">◴</div><h3>Daily Time Records</h3><p>Record time-in and time-out, review worked hours, and monitor overtime.</p><span class="feature-index">02 / TIMEKEEPING</span></article>
        <article class="feature-card reveal"><div class="feature-icon icon-schedule">▦</div><h3>Schedule Management</h3><p>Organize student assistant schedules and see upcoming workdays.</p><span class="feature-index">03 / SCHEDULING</span></article>
        <article class="feature-card reveal"><div class="feature-icon icon-reports">▤</div><h3>Reports &amp; Summaries</h3><p>Review attendance reports and working-hour summaries when needed.</p><span class="feature-index">04 / REPORTING</span></article>
      </div>
    </section>

    <section class="workflow-section" id="how-it-works">
      <div class="workflow-inner section-shell">
        <div class="section-heading reveal"><span class="section-kicker">A SIMPLE DAILY FLOW</span><h2>From check-in<br>to <span>clear records.</span></h2><p>One straightforward process helps everyone stay on the same page.</p></div>
        <div class="workflow-steps">
          <article class="workflow-step reveal"><span class="step-number">01</span><div><h3>Access your account</h3><p>Students sign in to their approved account. Administrators use their separate secure login.</p></div></article>
          <article class="workflow-step reveal"><span class="step-number">02</span><div><h3>Record attendance</h3><p>Student assistants clock in and out using the workplace GPS and QR verification process.</p></div></article>
          <article class="workflow-step reveal"><span class="step-number">03</span><div><h3>Review your records</h3><p>Check attendance history and working-hour totals. Administrators can manage schedules and reports.</p></div></article>
        </div>
      </div>
    </section>

    <section class="closing-section reveal">
      <div class="closing-glow" aria-hidden="true"></div>
      <span class="section-kicker">READY WHEN YOU ARE</span>
      <h2>Make every work hour<br><span>count.</span></h2>
      <p>Choose your account type to continue to the system.</p>
      <div class="hero-actions closing-actions"><a class="primary-cta" href="<?= e($base) ?>/login.php">Student Login <span aria-hidden="true">→</span></a><a class="secondary-cta" href="<?= e($base) ?>/admin/login.php">Administrator Login</a></div>
    </section>
  </main>

  <footer class="landing-footer"><a class="footer-brand" href="<?= e($base) ?>/">STUDENT ASSISTANT DTR</a><span>Western Institute of Technology</span><span>Daily Time Record &amp; Attendance Monitoring System</span></footer>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/three.js/0.160.0/three.min.js" defer></script>
  <script src="<?= e($base) ?>/assets/js/landing-3d.js" defer></script>
  <script src="<?= e($base) ?>/assets/js/landing.js" defer></script>
</body>
</html>
