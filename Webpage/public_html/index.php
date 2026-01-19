<?php require_once 'includes/content.php'; $site = getSite(); $page = getPage('home'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($site['name']) ?> - <?= e($site['tagline']) ?></title>
  <meta name="description" content="<?= e($page['hero']['text']) ?>" />
  <meta property="og:title" content="<?= e($site['name']) ?>" />
  <meta property="og:description" content="<?= e($page['hero']['text']) ?>" />
  <link rel="shortcut icon" href="public/untitled design(3)(1).png" type="icon/png" sizes="32x32" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="main.css" />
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
  <section class="hero">
    <?php if (!empty($page['hero']['image'])): ?>
    <div class="hero-bg" style="background-image: url('<?= img($page['hero']['image']) ?>');"></div>
    <?php else: ?>
    <div class="hero-bg" style="background-image: url('public/christina-deravedisian-7hsno61nwy0-unsplash-1500w.jpg');"></div>
    <?php endif; ?>
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <div class="hero-logo">
        <img src="https://i.ibb.co/SmtMr8t/fotor-2023-3-26-19-44-22.png" alt="<?= e($site['name']) ?>" />
      </div>
      <span class="hero-label"><?= e($page['hero']['label']) ?></span>
      <h1><?= e($page['hero']['title']) ?></h1>
      <p class="hero-text"><?= e($page['hero']['text']) ?></p>
      <div class="btn-group" style="justify-content: center;">
        <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-primary">Get Started</a>
        <a href="about.php" class="btn btn-secondary">Learn More</a>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section class="section bg-white">
    <div class="container">
      <div class="split-section">
        <div class="split-image">
          <?php if (!empty($page['features']['image'])): ?>
          <img src="<?= img($page['features']['image']) ?>" alt="<?= e($page['features']['title']) ?>" />
          <?php else: ?>
          <img src="public/leo-manjarrez--vygi0cvz_c-unsplash-1500w.jpg" alt="<?= e($page['features']['title']) ?>" />
          <?php endif; ?>
        </div>
        <div class="split-content">
          <h2><?= e($page['features']['title']) ?></h2>
          <p><?= e($page['features']['text']) ?></p>
          <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-primary">Start Your Journey</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Banner -->
  <section class="banner banner-dark">
    <div class="banner-content">
      <span class="banner-label"><?= e($page['banner']['label']) ?></span>
      <h2><?= e($page['banner']['title']) ?></h2>
      <p><?= e($page['banner']['text']) ?></p>
      <a href="https://holisticperformance.nu/get-started.php" target="_blank" class="btn btn-white">Get Started</a>
    </div>
  </section>

  <!-- Testimonials -->
  <?php if (!empty($page['testimonials'])): ?>
  <section class="testimonials-section">
    <div class="container">
      <div class="testimonials-header">
        <h2>What Our Clients Say</h2>
      </div>
      <div class="testimonials-grid">
        <?php foreach ($page['testimonials'] as $testimonial): ?>
        <div class="testimonial-card">
          <div class="testimonial-quote">"</div>
          <p><?= e($testimonial['quote']) ?></p>
          <div class="testimonial-author">
            <?php if (!empty($testimonial['image'])): ?>
            <img src="<?= img($testimonial['image']) ?>" alt="<?= e($testimonial['author']) ?>" />
            <?php else: ?>
            <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop" alt="<?= e($testimonial['author']) ?>" />
            <?php endif; ?>
            <span><?= e($testimonial['author']) ?></span>
          </div>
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
      const header = document.getElementById('header');
      header.classList.toggle('scrolled', window.scrollY > 50);
    });
  </script>
  <script type="text/javascript" src="https://www.googletagmanager.com/gtag/js?id=G-YJEKXDQEFM" async></script>
  <script type="text/javascript">
    window.dataLayer = window.dataLayer || [];
    function gtag(){dataLayer.push(arguments);}
    gtag('js', new Date());
    gtag('config', 'G-YJEKXDQEFM');
  </script>
</body>
</html>
