<?php require_once 'includes/content.php'; $site = getSite(); $page = getPage('leadership'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Leadership Development - <?= e($site['name']) ?></title>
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
          <a href="leadership-development.php" class="nav-link active">Leadership</a>
          <a href="online-development.php" class="nav-link">Online Development</a>
          <a href="about.php" class="nav-link">About</a>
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
      <img src="<?= img($page['hero']['image']) ?>" <?= cms_edit('pages.leadership.hero.image','image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <?php endif; ?>
    </div>
    <?php else: ?>
    <div class="hero-bg" style="background-image: url('https://images.unsplash.com/photo-1515191107209-c28698631303?w=1500');">
      <?php if(is_admin()): ?>
      <img src="https://images.unsplash.com/photo-1515191107209-c28698631303?w=1500" <?= cms_edit('pages.leadership.hero.image','image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
      <?php endif; ?>
    </div>
    <?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="hero-label" <?= cms_edit('pages.leadership.hero.label') ?>><?= e($page['hero']['label']) ?></span>
      <h1 <?= cms_edit('pages.leadership.hero.title') ?>><?= e($page['hero']['title']) ?></h1>
      <p class="hero-text" <?= cms_edit('pages.leadership.hero.text') ?>><?= e($page['hero']['text']) ?></p>
      <div class="btn-group" style="justify-content: center;">
        <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-white">Get Started</a>
      </div>
    </div>
  </section>

  <!-- Content Sections -->
  <?php if (!empty($page['sections'])): ?>
    <?php foreach ($page['sections'] as $i => $section): ?>
  <section class="section <?= $i % 2 === 0 ? 'bg-white' : 'bg-cream' ?>">
    <div class="container">
      <div class="split-section <?= $i % 2 !== 0 ? 'reverse' : '' ?>">
        <div class="split-image">
          <?php if (!empty($section['image'])): ?>
          <img src="<?= img($section['image']) ?>" alt="<?= e($section['title']) ?>" <?= cms_edit("pages.leadership.sections.$i.image",'image') ?> />
          <?php else: ?>
          <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=800" alt="<?= e($section['title']) ?>" <?= cms_edit("pages.leadership.sections.$i.image",'image') ?> />
          <?php endif; ?>
        </div>
        <div class="split-content">
          <span class="section-label" <?= cms_edit("pages.leadership.sections.$i.label") ?>><?= e($section['label']) ?></span>
          <h2 <?= cms_edit("pages.leadership.sections.$i.title") ?>><?= e($section['title']) ?></h2>
          <p <?= cms_edit("pages.leadership.sections.$i.text") ?>><?= e($section['text']) ?></p>
          <div class="btn-group">
            <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-primary">Get Started</a>
            <a href="about.php" class="btn btn-secondary">Learn More</a>
          </div>
        </div>
      </div>
    </div>
  </section>
    <?php endforeach; ?>
  <?php endif; ?>

  <!-- Features Grid -->
  <?php if (!empty($page['features'])): ?>
  <section class="features-section">
    <div class="container">
      <div class="features-header">
        <h2>Development</h2>
      </div>
      <div class="features-grid">
        <?php foreach ($page['features'] as $i => $feature): ?>
        <div class="feature-card">
          <div class="feature-icon">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
            </svg>
          </div>
          <h3 <?= cms_edit("pages.leadership.features.$i.title") ?>><?= e($feature['title']) ?></h3>
          <p <?= cms_edit("pages.leadership.features.$i.text") ?>><?= e($feature['text']) ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <?php endif; ?>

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
