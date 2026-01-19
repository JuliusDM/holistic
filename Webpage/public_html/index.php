<?php require_once 'includes/content.php'; $site = getSite(); $page = getPage('home'); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title><?= e($site['name']) ?> - <?= e($site['tagline']) ?></title>
  <?php
    $heroText = $site['tagline'];
    if (!empty($page['sections'])) {
        foreach ($page['sections'] as $s) {
            if ($s['type'] === 'hero' && !empty($s['text'])) {
                $heroText = $s['text'];
                break;
            }
        }
    }
  ?>
  <meta name="description" content="<?= e($heroText) ?>" />
  <meta property="og:title" content="<?= e($site['name']) ?>" />
  <meta property="og:description" content="<?= e($heroText) ?>" />
  <link rel="shortcut icon" href="public/untitled design(3)(1).png" type="icon/png" sizes="32x32" />
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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

  <!-- Dynamic Sections -->
  <?php if (!empty($page['sections'])): ?>
    <?php foreach ($page['sections'] as $i => $section): ?>
      <?php if (empty($section['type'])) continue; ?>
      
      <?php if ($section['type'] === 'hero'): ?>
      <!-- Hero Section -->
      <section class="hero" data-section-index="<?= $i ?>" <?= !empty($section['bg_color']) ? 'style="background-color: '.e($section['bg_color']).'"' : '' ?>>
        <?php if (!empty($section['image'])): ?>
        <div class="hero-bg" style="background-image: url('<?= img($section['image']) ?>');">
          <?php if(is_admin()): ?>
          <img src="<?= img($section['image']) ?>" <?= cms_edit("pages.home.sections.$i.image",'image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
          <?php endif; ?>
        </div>
        <?php else: ?>
        <div class="hero-bg" style="background-image: url('public/christina-deravedisian-7hsno61nwy0-unsplash-1500w.jpg');">
           <?php if(is_admin()): ?>
          <img src="public/christina-deravedisian-7hsno61nwy0-unsplash-1500w.jpg" <?= cms_edit("pages.home.sections.$i.image",'image') ?> style="opacity:0; position:absolute; inset:0; width:100%; height:100%; object-fit:cover;">
          <?php endif; ?>
        </div>
        <?php endif; ?>
        <div class="hero-overlay"></div>
        <div class="hero-content">
          <div class="hero-logo">
            <img src="https://i.ibb.co/SmtMr8t/fotor-2023-3-26-19-44-22.png" alt="<?= e($site['name']) ?>" />
          </div>
          <span class="hero-label" <?= cms_edit("pages.home.sections.$i.label") ?>><?= e($section['label']) ?></span>
          <h1 <?= cms_edit("pages.home.sections.$i.title") ?>><?= e($section['title']) ?></h1>
          <p class="hero-text" <?= cms_edit("pages.home.sections.$i.text") ?>><?= e($section['text']) ?></p>
          <div class="btn-group" style="justify-content: center;">
            <a href="<?= e($section['link_url'] ?? '#') ?>" target="_blank" class="btn btn-primary" <?= is_admin() ? 'data-cms-key="pages.home.sections.'.$i.'.link_url" data-cms-type="link"' : '' ?>><?= e($section['link_text'] ?? 'Get Started') ?></a>
            <a href="about.php" class="btn btn-secondary">Learn More</a>
          </div>
        </div>
      </section>

      <?php elseif ($section['type'] === 'split'): ?>
      <!-- Split Section -->
      <section class="section bg-white" data-section-index="<?= $i ?>" <?= !empty($section['bg_color']) ? 'style="background-color: '.e($section['bg_color']).'"' : '' ?>>
        <div class="container">
          <div class="split-section">
            <div class="split-image">
              <?php if (!empty($section['image'])): ?>
              <img src="<?= img($section['image']) ?>" alt="<?= e($section['title']) ?>" <?= cms_edit("pages.home.sections.$i.image",'image') ?> />
              <?php else: ?>
              <img src="public/leo-manjarrez--vygi0cvz_c-unsplash-1500w.jpg" alt="<?= e($section['title']) ?>" <?= cms_edit("pages.home.sections.$i.image",'image') ?> />
              <?php endif; ?>
            </div>
            <div class="split-content">
              <span class="section-label" <?= cms_edit("pages.home.sections.$i.label") ?>><?= e($section['label'] ?? '') ?></span>
              <h2 <?= cms_edit("pages.home.sections.$i.title") ?>><?= e($section['title']) ?></h2>
              <p <?= cms_edit("pages.home.sections.$i.text") ?>><?= e($section['text']) ?></p>
              <a href="<?= e($section['link_url'] ?? '#') ?>" target="_blank" class="btn btn-primary" <?= is_admin() ? 'data-cms-key="pages.home.sections.'.$i.'.link_url" data-cms-type="link"' : '' ?>><?= e($section['link_text'] ?? 'Learn More') ?></a>
            </div>
          </div>
        </div>
      </section>

      <?php elseif ($section['type'] === 'banner'): ?>
      <!-- Banner Section -->
      <section class="banner banner-dark" data-section-index="<?= $i ?>" <?= !empty($section['bg_color']) ? 'style="background-color: '.e($section['bg_color']).'"' : '' ?>>
        <div class="banner-content">
          <span class="banner-label" <?= cms_edit("pages.home.sections.$i.label") ?>><?= e($section['label']) ?></span>
          <h2 <?= cms_edit("pages.home.sections.$i.title") ?>><?= e($section['title']) ?></h2>
          <p <?= cms_edit("pages.home.sections.$i.text") ?>><?= e($section['text']) ?></p>
          <a href="<?= e($section['link_url'] ?? '#') ?>" target="_blank" class="btn btn-white" <?= is_admin() ? 'data-cms-key="pages.home.sections.'.$i.'.link_url" data-cms-type="link"' : '' ?>><?= e($section['link_text'] ?? 'Get Started') ?></a>
        </div>
      </section>

      <?php elseif ($section['type'] === 'grid'): ?>
      <!-- Grid/Features Section -->
      <section class="features-section" data-section-index="<?= $i ?>" <?= !empty($section['bg_color']) ? 'style="background-color: '.e($section['bg_color']).'"' : '' ?>>
        <div class="container">
          <div class="section-header text-center">
            <h2 <?= cms_edit("pages.home.sections.$i.title") ?>><?= e($section['title']) ?></h2>
          </div>
          <div class="features-grid">
            <?php foreach ($section['items'] as $j => $item): ?>
            <div class="feature-card">
              <h3 <?= cms_edit("pages.home.sections.$i.items.$j.title") ?>><?= e($item['title']) ?></h3>
              <p <?= cms_edit("pages.home.sections.$i.items.$j.text") ?>><?= e($item['text']) ?></p>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>

      <?php elseif ($section['type'] === 'testimonials'): ?>
      <!-- Testimonials Section -->
      <section class="testimonials-section" data-section-index="<?= $i ?>" <?= !empty($section['bg_color']) ? 'style="background-color: '.e($section['bg_color']).'"' : '' ?>>
        <div class="container">
          <div class="testimonials-header">
            <h2 <?= cms_edit("pages.home.sections.$i.title") ?>><?= e($section['title']) ?></h2>
          </div>
          <div class="testimonials-grid">
            <?php foreach ($section['items'] as $j => $item): ?>
            <div class="testimonial-card">
              <div class="testimonial-quote">"</div>
              <p <?= cms_edit("pages.home.sections.$i.items.$j.quote") ?>><?= e($item['quote']) ?></p>
              <div class="testimonial-author">
                <?php if (!empty($item['image'])): ?>
                <img src="<?= img($item['image']) ?>" alt="<?= e($item['author']) ?>" <?= cms_edit("pages.home.sections.$i.items.$j.image",'image') ?> />
                <?php else: ?>
                <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop" alt="<?= e($item['author']) ?>" <?= cms_edit("pages.home.sections.$i.items.$j.image",'image') ?> />
                <?php endif; ?>
                <span <?= cms_edit("pages.home.sections.$i.items.$j.author") ?>><?= e($item['author']) ?></span>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </section>
      <?php endif; ?>

    <?php endforeach; ?>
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
  <?php if(is_admin()): ?><script src="js/editor.js"></script><?php endif; ?>
</body>
</html>
