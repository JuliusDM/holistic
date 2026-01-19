<?php require_once 'includes/content.php'; $site = getSite(); $posts = getBlog(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Blog - <?= e($site['name']) ?></title>
  <meta name="description" content="Insights on leadership, personal development, and holistic living from <?= e($site['name']) ?>." />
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
          <a href="blog.php" class="nav-link active">Blog</a>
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

  <!-- Blog Hero -->
  <section class="hero-page">
    <div class="hero-overlay"></div>
    <div class="hero-content">
      <span class="hero-label">Insights & Articles</span>
      <h1>Blog</h1>
      <p class="hero-text">Insights on leadership, personal development, and living a balanced life.</p>
    </div>
  </section>

  <!-- Blog Posts -->
  <div class="blog-container">
    <?php if (empty($posts)): ?>
    <div class="blog-empty">
      <h2>No Posts Yet</h2>
      <p>Check back soon for new articles and insights.</p>
    </div>
    <?php else: ?>
      <?php foreach ($posts as $index => $post): ?>
      <article class="blog-post" id="post-<?= $index ?>">
        <div class="blog-post-header" onclick="togglePost(<?= $index ?>)">
          <div class="blog-post-info">
            <div class="blog-post-date"><?= date('F j, Y', strtotime($post['date'] ?? 'now')) ?></div>
            <h2 class="blog-post-title"><?= e($post['title']) ?></h2>
            <p class="blog-post-excerpt"><?= e($post['excerpt']) ?></p>
          </div>
          <div class="blog-post-toggle">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </div>
        </div>
        <?php if (!empty($post['image'])): ?>
        <img class="blog-post-image" src="<?= img($post['image']) ?>" alt="<?= e($post['title']) ?>">
        <?php endif; ?>
        <div class="blog-post-content">
          <div class="blog-post-content-inner">
            <?= nl2br(e($post['content'])) ?>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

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
    function togglePost(index) {
      const post = document.getElementById('post-' + index);
      const wasExpanded = post.classList.contains('expanded');
      
      // Close all posts
      document.querySelectorAll('.blog-post').forEach(p => p.classList.remove('expanded'));
      
      // Toggle the clicked post
      if (!wasExpanded) {
        post.classList.add('expanded');
        // Scroll to post with offset for header
        setTimeout(() => {
          const headerHeight = 80;
          const postTop = post.getBoundingClientRect().top + window.scrollY - headerHeight;
          window.scrollTo({ top: postTop, behavior: 'smooth' });
        }, 100);
      }
    }

    // Mobile menu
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
</body>
</html>
