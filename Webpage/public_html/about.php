<?php require_once 'includes/content.php'; $site = getSite(); $page = getPage('about'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>About Us - <?= e($site['name']) ?></title>
  <meta name="description" content="<?= e($page['hero']['text']) ?>" />
  <link rel="shortcut icon" href="public/untitled design(3)(1).png" type="icon/png" sizes="32x32" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main.css" />
  <?php if(is_admin()): ?><link rel="stylesheet" href="css/editor.css" /><?php endif; ?>
</head>
<body>
  <!-- Header -->
  <header class="header" id="header">
    <div class="container">
      <div class="header-inner">
        <a href="index.php" class="logo"><?= e($site['name']) ?></a>
        <nav class="nav">
          <a href="coaching.php" class="nav-link">Coaching</a>
          <a href="leadership-development.php" class="nav-link">Leadership</a>
          <a href="online-development.php" class="nav-link">Online Development</a>
          <a href="about.php" class="nav-link active">About</a>
          <a href="holistic-living.php" class="nav-link">Holistic Living</a>
          <a href="blog.php" class="nav-link">Blog</a>
        </nav>
        <button class="mobile-toggle" id="mobileToggle" aria-label="Toggle menu">
          <span></span><span></span><span></span>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Menu -->
  <div class="mobile-menu" id="mobileMenu">
    <a href="coaching.php">Coaching</a>
    <a href="leadership-development.php">Leadership & Development</a>
    <a href="online-development.php">Online Development</a>
    <a href="about.php">About Us</a>
    <a href="holistic-living.php">Holistic Living</a>
    <a href="blog.php">Blog</a>
  </div>

  <!-- Hero Section -->
  <section class="hero-page">
    <?php if (!empty($page['hero']['image'])): ?>
    <div class="hero-bg" style="background-image: url('<?= img($page['hero']['image']) ?>');">
      <?php if(is_admin()): ?>
      <img src="<?= img($page['hero']['image']) ?>" <?= cms_edit('pages.about.hero.image','image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="hero-bg" style="background-image: url('public/elle-hughes-rbcvlhf-6ng-unsplash-500w.jpg');">
      <?php if(is_admin()): ?>
      <img src="public/elle-hughes-rbcvlhf-6ng-unsplash-500w.jpg" <?= cms_edit('pages.about.hero.image','image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="hero-label" <?= cms_edit('pages.about.hero.label') ?>><?= e($page['hero']['label']) ?></span>
      <h1 <?= cms_edit('pages.about.hero.title') ?>><?= e($page['hero']['title']) ?></h1>
      <p class="hero-text" <?= cms_edit('pages.about.hero.text') ?>><?= e($page['hero']['text']) ?></p>
    </div>
  </section>

  <!-- Features Section -->
  <?php if (!empty($page['features'])): ?>
  <section class="features-section">
    <div class="container">
      <div class="features-header">
        <h2>What Makes Us Different</h2>
      </div>
      <div class="features-grid">
        <?php foreach ($page['features'] as $i => $feature): ?>
        <div class="feature-card">
          <div class="feature-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <?php if ($i === 0): ?>
              <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
              <?php elseif ($i === 1): ?>
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
              <?php elseif ($i === 2): ?>
              <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
              <?php else: ?>
              <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
              <?php endif; ?>
            </svg>
          </div>
          <h3 <?= cms_edit("pages.about.features.$i.title") ?>><?= e($feature['title']) ?></h3>
          <p <?= cms_edit("pages.about.features.$i.text") ?>><?= e($feature['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Team Section -->
  <?php if (!empty($page['team'])): ?>
  <section class="section bg-white">
    <div class="container">
      <div class="split-section">
        <div class="split-image">
          <?php if (!empty($page['team']['image'])): ?>
          <img src="<?= img($page['team']['image']) ?>" alt="<?= e($page['team']['name']) ?>" />
          <?php else: ?>
          <img src="public/160225-borjesson-023-webb-696x465-1500w.jpg" alt="<?= e($page['team']['name']) ?>" />
          <?php endif; ?>
        </div>
        <div class="split-content">
          <span class="section-label">Meet Our Founder</span>
          <h2 <?= cms_edit('pages.about.team.name') ?>><?= e($page['team']['name']) ?></h2>
          <p <?= cms_edit('pages.about.team.bio') ?>><?= e($page['team']['bio']) ?></p>
          <?php if (!empty($page['team']['linkedin'])): ?>
          <a href="<?= e($page['team']['linkedin']) ?>" target="_blank" class="btn btn-primary">Connect on LinkedIn</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- Process Section -->
  <?php if (!empty($page['process'])): ?>
  <section class="process-section">
    <div class="container">
      <div class="process-header">
        <h2>Trust Our Process</h2>
      </div>
      <div class="process-steps">
        <?php foreach ($page['process'] as $i => $step): ?>
        <div class="process-step">
          <div class="process-number"><?= $i + 1 ?></div>
          <h4 <?= cms_edit("pages.about.process.$i.step") ?>><?= e($step['step']) ?></h4>
          <p <?= cms_edit("pages.about.process.$i.text") ?>><?= e($step['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- CTA Banner -->
  <section class="banner banner-dark">
    <div class="banner-content">
      <span class="banner-label">Ready to Start?</span>
      <h2>Begin Your Leadership Journey Today</h2>
      <p>Join hundreds of successful leaders who have transformed their careers and lives through our holistic approach.</p>
      <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-white">Get Started</a>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      <div class="footer-inner">
        <div class="footer-brand">
          <img src="https://i.ibb.co/SmtMr8t/fotor-2023-3-26-19-44-22.png" alt="<?= e($site['name']) ?>" />
          <p>Professional guidance for sustainable leadership and balanced growth.</p>
        </div>
        <div class="footer-links">
          <h4>Company</h4>
          <a href="about.php">About</a>
          <a href="blog.php">Blog</a>
          <a href="coaching.php">Coaching</a>
        </div>
        <div class="footer-links">
          <h4>Services</h4>
          <a href="leadership-development.php">Leadership</a>
          <a href="online-development.php">Online Development</a>
          <a href="holistic-living.php">Holistic Living</a>
        </div>
        <div class="footer-links">
          <h4>Contact</h4>
          <a href="tel:<?= e($site['phone']) ?>"><?= e($site['phone']) ?></a>
          <a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a>
        </div>
      </div>
      <div class="footer-bottom">
        <p>&copy; <?= date('Y') ?> <?= e($site['name']) ?>. All rights reserved.</p>
      </div>
    </div>
  </footer>

  <script>
    const mobileToggle = document.getElementById('mobileToggle');
    const mobileMenu = document.getElementById('mobileMenu');
    mobileToggle.addEventListener('click', () => {
      mobileToggle.classList.toggle('active');
      mobileMenu.classList.toggle('active');
    });
    mobileMenu.querySelectorAll('a').forEach(link => {
      link.addEventListener('click', () => {
        mobileToggle.classList.remove('active');
        mobileMenu.classList.remove('active');
      });
    });
    window.addEventListener('scroll', () => {
      document.getElementById('header').classList.toggle('scrolled', window.scrollY > 50);
    });
  </script>
  <script src="https://www.googletagmanager.com/gtag/js?id=G-YJEKXDQEFM" async></script>
  <script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());gtag('config','G-YJEKXDQEFM');</script>
  <?php if(is_admin()): ?><script src="js/editor.js"></script><?php endif; ?>
</body>
</html>
