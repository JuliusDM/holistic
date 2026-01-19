<?php
session_start();

$ADMIN_USER = 'admin';
$ADMIN_PASS = 'holistic2024';

if (isset($_POST['login'])) {
    if ($_POST['username'] === $ADMIN_USER && $_POST['password'] === $ADMIN_PASS) {
        $_SESSION['logged_in'] = true;
    } else {
        $login_error = 'Invalid credentials';
    }
}

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: admin.php');
    exit;
}

$is_logged_in = isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
$content_file = __DIR__ . '/content/content.json';
$content = json_decode(file_get_contents($content_file), true);
$mode = $_GET['mode'] ?? 'dashboard';
$page = $_GET['page'] ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CMS - Holistic Performance</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --background: #ffffff;
      --foreground: #0a0a0a;
      --card: #ffffff;
      --card-foreground: #0a0a0a;
      --popover: #ffffff;
      --popover-foreground: #0a0a0a;
      --primary: #171717;
      --primary-foreground: #fafafa;
      --secondary: #f5f5f5;
      --secondary-foreground: #171717;
      --muted: #f5f5f5;
      --muted-foreground: #737373;
      --accent: #f5f5f5;
      --accent-foreground: #171717;
      --destructive: #ef4444;
      --destructive-foreground: #fafafa;
      --border: #e5e5e5;
      --input: #e5e5e5;
      --ring: #0a0a0a;
      --radius: 0.5rem;
    }
    
    * { box-sizing: border-box; margin: 0; padding: 0; }
    
    body {
      font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
      background: var(--background);
      color: var(--foreground);
      line-height: 1.5;
      font-size: 14px;
      -webkit-font-smoothing: antialiased;
    }
    
    /* Login */
    .login-container {
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      background: var(--muted);
    }
    .login-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 32px;
      width: 100%;
      max-width: 380px;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1);
    }
    .login-card h1 { font-size: 24px; font-weight: 600; margin-bottom: 4px; }
    .login-card .subtitle { color: var(--muted-foreground); margin-bottom: 24px; }
    .form-group { margin-bottom: 16px; }
    .form-group label { display: block; font-size: 14px; font-weight: 500; margin-bottom: 6px; }
    .form-input {
      width: 100%;
      height: 40px;
      padding: 0 12px;
      border: 1px solid var(--input);
      border-radius: calc(var(--radius) - 2px);
      font-size: 14px;
      transition: border-color 0.15s, box-shadow 0.15s;
    }
    .form-input:focus {
      outline: none;
      border-color: var(--ring);
      box-shadow: 0 0 0 2px rgba(0,0,0,0.05);
    }
    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      height: 40px;
      padding: 0 16px;
      font-size: 14px;
      font-weight: 500;
      border-radius: calc(var(--radius) - 2px);
      cursor: pointer;
      transition: all 0.15s;
      border: none;
    }
    .btn-primary {
      background: var(--primary);
      color: var(--primary-foreground);
    }
    .btn-primary:hover { opacity: 0.9; }
    .btn-secondary {
      background: var(--secondary);
      color: var(--secondary-foreground);
      border: 1px solid var(--border);
    }
    .btn-secondary:hover { background: var(--accent); }
    .btn-ghost {
      background: transparent;
      color: var(--foreground);
    }
    .btn-ghost:hover { background: var(--accent); }
    .btn-save {
      background: var(--primary);
      color: var(--primary-foreground);
      border: 1px solid var(--border);
      box-shadow: var(--shadow-md, 0 4px 12px rgba(0,0,0,0.15));
    }
    .btn-save:hover { background: var(--primary); opacity: 0.9; }
    
    /* Floating Save Button */
    .floating-save {
      position: fixed;
      top: 72px;
      right: 16px;
      z-index: 9999;
      display: flex;
      align-items: center;
      gap: 12px;
      background: var(--card);
      padding: 8px 8px 8px 16px;
      border-radius: var(--radius);
      border: 1px solid var(--border);
      box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }
    .floating-save .save-status {
      font-size: 13px;
    }
    .btn-full { width: 100%; }
    .error-msg {
      background: #fef2f2;
      border: 1px solid #fecaca;
      color: #dc2626;
      padding: 12px;
      border-radius: calc(var(--radius) - 2px);
      font-size: 13px;
      margin-bottom: 16px;
    }
    
    /* Layout */
    .app-layout {
      display: flex;
      min-height: 100vh;
    }
    
    /* Sidebar */
    .sidebar {
      width: 240px;
      background: var(--card);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      position: fixed;
      top: 0;
      left: 0;
      bottom: 0;
      z-index: 50;
    }
    .sidebar-header {
      padding: 16px;
      border-bottom: 1px solid var(--border);
    }
    .sidebar-logo {
      font-size: 14px;
      font-weight: 600;
      color: var(--foreground);
    }
    .sidebar-nav {
      flex: 1;
      padding: 12px;
      overflow-y: auto;
    }
    .nav-section {
      margin-bottom: 16px;
    }
    .nav-section-title {
      font-size: 11px;
      font-weight: 500;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      color: var(--muted-foreground);
      padding: 8px 12px 4px;
    }
    .nav-item {
      display: flex;
      align-items: center;
      gap: 10px;
      padding: 8px 12px;
      border-radius: calc(var(--radius) - 2px);
      color: var(--foreground);
      text-decoration: none;
      font-size: 14px;
      transition: background 0.15s;
    }
    .nav-item:hover { background: var(--accent); }
    .nav-item.active { background: var(--accent); font-weight: 500; }
    .nav-item svg { width: 16px; height: 16px; opacity: 0.7; }
    .sidebar-footer {
      padding: 12px;
      border-top: 1px solid var(--border);
    }
    
    /* Main content */
    .main-content {
      flex: 1;
      margin-left: 240px;
    }
    
    /* Top bar */
    .topbar {
      height: 52px;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 24px;
      background: var(--card);
      position: sticky;
      top: 0;
      z-index: 40;
    }
    .topbar-title { font-size: 14px; font-weight: 500; }
    .topbar-actions { display: flex; align-items: center; gap: 8px; }
    
    /* Dashboard */
    .dashboard {
      padding: 24px;
      max-width: 1200px;
    }
    .dashboard-header { margin-bottom: 24px; }
    .dashboard-header h1 { font-size: 24px; font-weight: 600; margin-bottom: 4px; }
    .dashboard-header p { color: var(--muted-foreground); }
    .stats-grid {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 24px;
    }
    .stat-card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
      padding: 20px;
    }
    .stat-card h3 { font-size: 13px; color: var(--muted-foreground); font-weight: 500; margin-bottom: 8px; }
    .stat-card .value { font-size: 28px; font-weight: 600; }
    .cards-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 16px;
    }
    .card {
      background: var(--card);
      border: 1px solid var(--border);
      border-radius: var(--radius);
    }
    .card-header {
      padding: 16px 20px;
      border-bottom: 1px solid var(--border);
    }
    .card-header h3 { font-size: 14px; font-weight: 600; }
    .card-content { padding: 20px; }
    .quick-action {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 12px;
      border-radius: calc(var(--radius) - 2px);
      text-decoration: none;
      color: var(--foreground);
      transition: background 0.15s;
      margin-bottom: 4px;
    }
    .quick-action:hover { background: var(--accent); }
    .quick-action-icon {
      width: 36px;
      height: 36px;
      background: var(--muted);
      border-radius: calc(var(--radius) - 2px);
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .quick-action-icon svg { width: 18px; height: 18px; }
    .quick-action span { font-size: 14px; font-weight: 500; }
    
    /* Editor Layout */
    .editor-layout {
      display: grid;
      grid-template-columns: 400px 1fr;
      height: calc(100vh - 52px);
    }
    
    /* Editor Panel */
    .editor-panel {
      background: var(--card);
      border-right: 1px solid var(--border);
      display: flex;
      flex-direction: column;
      overflow: hidden;
    }
    .editor-header {
      padding: 16px;
      border-bottom: 1px solid var(--border);
    }
    .page-select {
      width: 100%;
      height: 36px;
      padding: 0 12px;
      border: 1px solid var(--input);
      border-radius: calc(var(--radius) - 2px);
      font-size: 14px;
      background: var(--background);
      cursor: pointer;
    }
    .page-select:focus { outline: none; border-color: var(--ring); }
    
    .editor-body {
      flex: 1;
      overflow-y: auto;
      padding: 16px;
    }
    
    /* Section styling - CLEAR HIERARCHY */
    .section {
      margin-bottom: 20px;
    }
    .section-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 12px 0;
      border-bottom: 1px solid var(--border);
      margin-bottom: 16px;
      cursor: pointer;
    }
    .section-title {
      font-size: 13px;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.03em;
      color: var(--foreground);
    }
    .section-toggle {
      width: 20px;
      height: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--muted-foreground);
      transition: transform 0.2s;
    }
    .section.collapsed .section-toggle { transform: rotate(-90deg); }
    .section.collapsed .section-content { display: none; }
    
    /* Form fields */
    .field {
      margin-bottom: 16px;
    }
    .field:last-child { margin-bottom: 0; }
    .field-label {
      display: block;
      font-size: 13px;
      font-weight: 500;
      color: var(--foreground);
      margin-bottom: 6px;
    }
    .field-input {
      width: 100%;
      height: 36px;
      padding: 0 12px;
      border: 1px solid var(--input);
      border-radius: calc(var(--radius) - 2px);
      font-size: 14px;
      font-family: inherit;
      transition: border-color 0.15s;
    }
    .field-input:focus {
      outline: none;
      border-color: var(--ring);
    }
    .field-textarea {
      width: 100%;
      min-height: 80px;
      padding: 10px 12px;
      border: 1px solid var(--input);
      border-radius: calc(var(--radius) - 2px);
      font-size: 14px;
      font-family: inherit;
      resize: vertical;
    }
    .field-textarea:focus {
      outline: none;
      border-color: var(--ring);
    }
    
    /* Image field */
    .image-field {
      border: 1px dashed var(--border);
      border-radius: calc(var(--radius) - 2px);
      padding: 16px;
      text-align: center;
      cursor: pointer;
      transition: border-color 0.15s, background 0.15s;
    }
    .image-field:hover { border-color: var(--ring); background: var(--muted); }
    .image-field img { max-width: 100%; max-height: 100px; margin: 0 auto 8px; border-radius: 4px; }
    .image-field p { font-size: 13px; color: var(--muted-foreground); }
    .image-field input { display: none; }
    
    /* Array items */
    .array-item {
      background: var(--muted);
      border: 1px solid var(--border);
      border-radius: calc(var(--radius) - 2px);
      padding: 16px;
      margin-bottom: 12px;
    }
    .array-item-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 12px;
    }
    .array-item-title {
      font-size: 13px;
      font-weight: 600;
      color: var(--foreground);
    }
    .btn-remove {
      height: 28px;
      padding: 0 10px;
      font-size: 12px;
      background: #fef2f2;
      color: #dc2626;
      border: 1px solid #fecaca;
      border-radius: calc(var(--radius) - 2px);
      cursor: pointer;
    }
    .btn-remove:hover { background: #fee2e2; }
    .btn-add {
      width: 100%;
      height: 40px;
      border: 1px dashed var(--border);
      background: transparent;
      border-radius: calc(var(--radius) - 2px);
      color: var(--muted-foreground);
      font-size: 13px;
      cursor: pointer;
      transition: all 0.15s;
    }
    .btn-add:hover { border-color: var(--ring); color: var(--foreground); background: var(--muted); }
    
    /* Editor footer */
    .editor-footer {
      padding: 12px 16px;
      border-top: 1px solid var(--border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: var(--muted);
    }
    .save-status { font-size: 13px; color: var(--muted-foreground); }
    .save-status.unsaved { color: #f59e0b; }
    .save-status.saved { color: #22c55e; }
    
    /* Preview panel */
    .preview-panel {
      background: #f5f5f5;
      display: flex;
      flex-direction: column;
    }
    .preview-toolbar {
      height: 48px;
      background: var(--card);
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: center;
      padding: 0 16px;
      gap: 12px;
    }
    .preview-url {
      flex: 1;
      height: 32px;
      padding: 0 12px;
      background: var(--muted);
      border-radius: calc(var(--radius) - 2px);
      font-size: 13px;
      color: var(--muted-foreground);
      display: flex;
      align-items: center;
    }
    .preview-container {
      flex: 1;
      padding: 16px;
      display: flex;
      justify-content: center;
    }
    .preview-frame {
      width: 100%;
      height: 100%;
      border: none;
      border-radius: var(--radius);
      background: white;
      box-shadow: 0 1px 3px rgba(0,0,0,0.1), 0 4px 12px rgba(0,0,0,0.05);
    }
    
    /* Toast */
    .toast {
      position: fixed;
      bottom: 20px;
      right: 20px;
      background: var(--primary);
      color: var(--primary-foreground);
      padding: 12px 20px;
      border-radius: var(--radius);
      font-size: 14px;
      opacity: 0;
      transform: translateY(10px);
      transition: all 0.2s;
      z-index: 100;
    }
    .toast.show { opacity: 1; transform: translateY(0); }
    .toast.success { background: #22c55e; }
    .toast.error { background: #ef4444; }
    
    @media (max-width: 1200px) {
      .stats-grid { grid-template-columns: repeat(2, 1fr); }
      .cards-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
<?php if (!$is_logged_in): ?>
  <div class="login-container">
    <div class="login-card">
      <h1>Welcome back</h1>
      <p class="subtitle">Sign in to manage your website</p>
      <?php if (isset($login_error)): ?>
        <div class="error-msg"><?= htmlspecialchars($login_error) ?></div>
      <?php endif; ?>
      <form method="POST">
        <div class="form-group">
          <label>Username</label>
          <input type="text" name="username" class="form-input" required>
        </div>
        <div class="form-group">
          <label>Password</label>
          <input type="password" name="password" class="form-input" required>
        </div>
        <button type="submit" name="login" class="btn btn-primary btn-full">Sign in</button>
      </form>
    </div>
  </div>

<?php else: ?>
  <div class="app-layout">
    <!-- Sidebar -->
    <aside class="sidebar">
      <div class="sidebar-header">
        <div class="sidebar-logo">Holistic Performance</div>
      </div>
      <nav class="sidebar-nav">
        <div class="nav-section">
          <div class="nav-section-title">Overview</div>
          <a href="?mode=dashboard" class="nav-item <?= $mode === 'dashboard' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
            Dashboard
          </a>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">Content</div>
          <a href="?mode=edit&page=home" class="nav-item <?= ($mode === 'edit' && in_array($page, ['home','coaching','leadership','online','holistic','about','site'])) ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
            Website Editor
          </a>
          <a href="?mode=blog" class="nav-item <?= $mode === 'blog' ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/></svg>
            Blog
          </a>
        </div>
        <div class="nav-section">
          <div class="nav-section-title">Settings</div>
          <a href="?mode=edit&page=site" class="nav-item <?= ($mode === 'edit' && $page === 'site') ? 'active' : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
            Site Settings
          </a>
        </div>
      </nav>
      <div class="sidebar-footer">
        <a href="index.php" target="_blank" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          View Site
        </a>
        <a href="?logout" class="nav-item">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
          Log out
        </a>
      </div>
    </aside>
    
    <main class="main-content">
      <?php if ($mode === 'dashboard'): ?>
      <!-- Dashboard -->
      <div class="topbar">
        <span class="topbar-title">Dashboard</span>
        <div class="topbar-actions">
          <a href="?mode=edit&page=home" class="btn btn-primary">Edit Website</a>
        </div>
      </div>
      <div class="dashboard">
        <div class="dashboard-header">
          <h1>Welcome back</h1>
          <p>Manage your website content and settings</p>
        </div>
        <div class="stats-grid">
          <div class="stat-card">
            <h3>Pages</h3>
            <div class="value">6</div>
          </div>
          <div class="stat-card">
            <h3>Sections</h3>
            <div class="value" id="sectionCount">-</div>
          </div>
          <div class="stat-card">
            <h3>Images</h3>
            <div class="value" id="imageCount">-</div>
          </div>
          <div class="stat-card">
            <h3>Status</h3>
            <div class="value" style="color: #22c55e;">Live</div>
          </div>
        </div>
        <div class="cards-grid">
          <div class="card">
            <div class="card-header">
              <h3>Quick Actions</h3>
            </div>
            <div class="card-content">
              <a href="?mode=edit&page=home" class="quick-action">
                <div class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg></div>
                <span>Edit Home Page</span>
              </a>
              <a href="?mode=edit&page=about" class="quick-action">
                <div class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></div>
                <span>Edit About Page</span>
              </a>
              <a href="?mode=edit&page=site" class="quick-action">
                <div class="quick-action-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg></div>
                <span>Site Settings</span>
              </a>
            </div>
          </div>
          <div class="card">
            <div class="card-header">
              <h3>Recent Updates</h3>
            </div>
            <div class="card-content">
              <p style="color: var(--muted-foreground); font-size: 13px;">Last modified: <?= date('M j, Y g:i A', filemtime($content_file)) ?></p>
            </div>
          </div>
        </div>
      </div>
      <script>
        // Count sections
        const content = <?= json_encode($content) ?>;
        let sections = 0;
        Object.values(content.pages).forEach(p => {
          if (p.sections) sections += p.sections.length;
          if (p.features && Array.isArray(p.features)) sections += p.features.length;
        });
        document.getElementById('sectionCount').textContent = sections;
        fetch('api.php?action=images').then(r=>r.json()).then(d=>{
          document.getElementById('imageCount').textContent = d.images ? d.images.length : 0;
        }).catch(()=>{document.getElementById('imageCount').textContent='0';});
      </script>

      <?php elseif ($mode === 'edit'): ?>
      <!-- Editor -->
      <div class="editor-layout" style="height: 100vh;">
        <div class="editor-panel">
          <div class="editor-header">
            <select class="page-select" id="pageSelect" onchange="changePage(this.value)">
              <option value="home" <?= $page === 'home' ? 'selected' : '' ?>>Home Page</option>
              <option value="coaching" <?= $page === 'coaching' ? 'selected' : '' ?>>Coaching</option>
              <option value="leadership" <?= $page === 'leadership' ? 'selected' : '' ?>>Leadership Development</option>
              <option value="online" <?= $page === 'online' ? 'selected' : '' ?>>Online Development</option>
              <option value="holistic" <?= $page === 'holistic' ? 'selected' : '' ?>>Holistic Living</option>
              <option value="about" <?= $page === 'about' ? 'selected' : '' ?>>About Us</option>
              <option value="site" <?= $page === 'site' ? 'selected' : '' ?>>Site Settings</option>
            </select>
          </div>
          <div class="editor-body" id="editorBody"></div>
        </div>
        <div class="preview-panel">
          <div class="preview-container" style="padding: 0;">
            <iframe class="preview-frame" id="previewFrame" src="index.php"></iframe>
          </div>
        </div>
      </div>
      
      <!-- Floating Save Button -->
      <div class="floating-save">
        <span class="save-status" id="saveStatus">All changes saved</span>
        <button class="btn btn-save" onclick="saveContent()" style="height: 36px; padding: 0 16px; font-size: 13px;">Save Changes</button>
      </div>
      
      <div class="toast" id="toast"></div>
      
      <script>
        const content = <?= json_encode($content) ?>;
        let currentPage = '<?= $page ?>';
        let hasChanges = false;
        
        const pageFiles = {
          home: 'index.php', coaching: 'coaching.php', leadership: 'leadership-development.php',
          online: 'online-development.php', holistic: 'holistic-living.php', about: 'about.php', site: 'index.php'
        };
        
        const pageLabels = {
          home: 'Home Page', coaching: 'Coaching', leadership: 'Leadership Development',
          online: 'Online Development', holistic: 'Holistic Living', about: 'About Us', site: 'Site Settings'
        };
        
        function changePage(p) {
          currentPage = p;
          window.history.pushState({}, '', `?mode=edit&page=${p}`);
          renderEditor();
          updatePreview();
        }
        
        function updatePreview() {
          document.getElementById('previewUrl').textContent = pageFiles[currentPage];
          document.getElementById('previewFrame').src = pageFiles[currentPage] + '?t=' + Date.now();
        }
        
        function refreshPreview() {
          const f = document.getElementById('previewFrame');
          f.src = f.src.split('?')[0] + '?t=' + Date.now();
        }
        
        // Sync iframe navigation
        document.getElementById('previewFrame').addEventListener('load', () => {
          try {
            const url = document.getElementById('previewFrame').contentWindow.location.pathname;
            const file = url.split('/').pop().split('?')[0];
            const map = {'index.php':'home','coaching.php':'coaching','leadership-development.php':'leadership','online-development.php':'online','holistic-living.php':'holistic','about.php':'about'};
            if (map[file] && map[file] !== currentPage) {
              currentPage = map[file];
              document.getElementById('pageSelect').value = currentPage;
              document.getElementById('previewUrl').textContent = file;
              window.history.replaceState({}, '', `?mode=edit&page=${currentPage}`);
              renderEditor();
            }
          } catch(e) {}
        });
        
        function renderEditor() {
          const container = document.getElementById('editorBody');
          container.innerHTML = currentPage === 'site' ? renderSite() : renderPage();
          attachListeners();
        }
        
        function renderSite() {
          const s = content.site;
          return `
            <div class="section">
              <div class="section-header" onclick="toggleSection(this.parentElement)">
                <span class="section-title">Site Information</span>
                <span class="section-toggle">▼</span>
              </div>
              <div class="section-content">
                ${field('site.name', 'Site Name', s.name)}
                ${field('site.tagline', 'Tagline', s.tagline)}
              </div>
            </div>
            <div class="section">
              <div class="section-header" onclick="toggleSection(this.parentElement)">
                <span class="section-title">Contact Information</span>
                <span class="section-toggle">▼</span>
              </div>
              <div class="section-content">
                ${field('site.phone', 'Phone Number', s.phone)}
                ${field('site.email', 'Email Address', s.email)}
              </div>
            </div>
          `;
        }
        
        function renderPage() {
          const p = content.pages[currentPage];
          if (!p) return '<p>Page not found</p>';
          let html = '';
          
          // Hero
          if (p.hero) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Hero Section</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${field(`pages.${currentPage}.hero.label`, 'Label', p.hero.label)}
                  ${field(`pages.${currentPage}.hero.title`, 'Title', p.hero.title)}
                  ${textarea(`pages.${currentPage}.hero.text`, 'Description', p.hero.text)}
                  ${imageField(`pages.${currentPage}.hero.image`, 'Background Image', p.hero.image)}
                </div>
              </div>
            `;
          }
          
          // Features (object)
          if (p.features && !Array.isArray(p.features)) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Features Section</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${field(`pages.${currentPage}.features.title`, 'Title', p.features.title)}
                  ${textarea(`pages.${currentPage}.features.text`, 'Description', p.features.text)}
                  ${imageField(`pages.${currentPage}.features.image`, 'Image', p.features.image)}
                </div>
              </div>
            `;
          }
          
          // Banner
          if (p.banner) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Banner Section</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${field(`pages.${currentPage}.banner.label`, 'Label', p.banner.label)}
                  ${field(`pages.${currentPage}.banner.title`, 'Title', p.banner.title)}
                  ${textarea(`pages.${currentPage}.banner.text`, 'Description', p.banner.text)}
                </div>
              </div>
            `;
          }
          
          // Sections array
          if (p.sections && Array.isArray(p.sections)) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Content Sections (${p.sections.length})</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${p.sections.map((s, i) => `
                    <div class="array-item">
                      <div class="array-item-header">
                        <span class="array-item-title">Section ${i + 1}: ${s.label || 'Untitled'}</span>
                        <button class="btn-remove" onclick="removeItem('pages.${currentPage}.sections', ${i})">Remove</button>
                      </div>
                      ${field(`pages.${currentPage}.sections.${i}.label`, 'Label', s.label)}
                      ${field(`pages.${currentPage}.sections.${i}.title`, 'Title', s.title)}
                      ${textarea(`pages.${currentPage}.sections.${i}.text`, 'Description', s.text)}
                      ${imageField(`pages.${currentPage}.sections.${i}.image`, 'Image', s.image)}
                    </div>
                  `).join('')}
                  <button class="btn-add" onclick="addSection()">+ Add Section</button>
                </div>
              </div>
            `;
          }
          
          // Features array
          if (p.features && Array.isArray(p.features)) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Feature Cards (${p.features.length})</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${p.features.map((f, i) => `
                    <div class="array-item">
                      <div class="array-item-header">
                        <span class="array-item-title">Feature ${i + 1}</span>
                        <button class="btn-remove" onclick="removeItem('pages.${currentPage}.features', ${i})">Remove</button>
                      </div>
                      ${field(`pages.${currentPage}.features.${i}.title`, 'Title', f.title)}
                      ${textarea(`pages.${currentPage}.features.${i}.text`, 'Description', f.text)}
                    </div>
                  `).join('')}
                  <button class="btn-add" onclick="addFeature()">+ Add Feature</button>
                </div>
              </div>
            `;
          }
          
          // Testimonials
          if (p.testimonials) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Testimonials (${p.testimonials.length})</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${p.testimonials.map((t, i) => `
                    <div class="array-item">
                      <div class="array-item-header">
                        <span class="array-item-title">${t.author || 'Testimonial ' + (i+1)}</span>
                        <button class="btn-remove" onclick="removeItem('pages.${currentPage}.testimonials', ${i})">Remove</button>
                      </div>
                      ${textarea(`pages.${currentPage}.testimonials.${i}.quote`, 'Quote', t.quote)}
                      ${field(`pages.${currentPage}.testimonials.${i}.author`, 'Author Name', t.author)}
                      ${imageField(`pages.${currentPage}.testimonials.${i}.image`, 'Photo', t.image)}
                    </div>
                  `).join('')}
                  <button class="btn-add" onclick="addTestimonial()">+ Add Testimonial</button>
                </div>
              </div>
            `;
          }
          
          // Team
          if (p.team) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Team Member</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${field(`pages.${currentPage}.team.name`, 'Name', p.team.name)}
                  ${field(`pages.${currentPage}.team.title`, 'Title', p.team.title)}
                  ${textarea(`pages.${currentPage}.team.bio`, 'Bio', p.team.bio)}
                  ${imageField(`pages.${currentPage}.team.image`, 'Photo', p.team.image)}
                  ${field(`pages.${currentPage}.team.linkedin`, 'LinkedIn URL', p.team.linkedin)}
                </div>
              </div>
            `;
          }
          
          // Process
          if (p.process) {
            html += `
              <div class="section">
                <div class="section-header" onclick="toggleSection(this.parentElement)">
                  <span class="section-title">Process Steps (${p.process.length})</span>
                  <span class="section-toggle">▼</span>
                </div>
                <div class="section-content">
                  ${p.process.map((s, i) => `
                    <div class="array-item">
                      <div class="array-item-header">
                        <span class="array-item-title">Step ${i + 1}</span>
                      </div>
                      ${field(`pages.${currentPage}.process.${i}.step`, 'Step Name', s.step)}
                      ${field(`pages.${currentPage}.process.${i}.text`, 'Description', s.text)}
                    </div>
                  `).join('')}
                </div>
              </div>
            `;
          }
          
          return html;
        }
        
        function field(path, label, value) {
          return `<div class="field"><label class="field-label">${label}</label><input type="text" class="field-input" data-path="${path}" value="${esc(value||'')}"></div>`;
        }
        
        function textarea(path, label, value) {
          return `<div class="field"><label class="field-label">${label}</label><textarea class="field-textarea" data-path="${path}">${esc(value||'')}</textarea></div>`;
        }
        
        function imageField(path, label, value) {
          const src = value ? (value.startsWith('http') ? value : (value.startsWith('public/') ? value : 'content/' + value)) : '';
          return `
            <div class="field">
              <label class="field-label">${label}</label>
              <div class="image-field" onclick="this.querySelector('input[type=file]').click()">
                ${src ? `<img src="${src}" alt="">` : ''}
                <p>${value || 'Click to upload image'}</p>
                <input type="file" accept="image/*" onchange="uploadImage(this, '${path}')">
              </div>
              <input type="text" class="field-input" data-path="${path}" value="${esc(value||'')}" placeholder="Or enter image URL" style="margin-top: 8px;">
            </div>
          `;
        }
        
        function esc(s) { return s ? s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;') : ''; }
        
        function getVal(o, p) { return p.split('.').reduce((a,k) => a && a[k], o); }
        function setVal(o, p, v) { const k = p.split('.'); const l = k.pop(); k.reduce((a,x) => a[x] = a[x] || {}, o)[l] = v; }
        
        function toggleSection(el) { el.classList.toggle('collapsed'); }
        
        function attachListeners() {
          document.querySelectorAll('[data-path]').forEach(el => {
            el.addEventListener('input', e => { setVal(content, e.target.dataset.path, e.target.value); markUnsaved(); });
          });
        }
        
        function markUnsaved() {
          hasChanges = true;
          document.getElementById('saveStatus').textContent = 'Unsaved changes';
          document.getElementById('saveStatus').className = 'save-status unsaved';
        }
        
        function markSaved() {
          hasChanges = false;
          document.getElementById('saveStatus').textContent = 'All changes saved';
          document.getElementById('saveStatus').className = 'save-status saved';
        }
        
        function showToast(msg, type = 'success') {
          const t = document.getElementById('toast');
          t.textContent = msg;
          t.className = 'toast show ' + type;
          setTimeout(() => t.classList.remove('show'), 3000);
        }
        
        function addSection() {
          content.pages[currentPage].sections.push({label:'New Section',title:'Section Title',text:'Description...',image:''});
          markUnsaved(); renderEditor();
        }
        function addFeature() {
          content.pages[currentPage].features.push({title:'New Feature',text:'Description...'});
          markUnsaved(); renderEditor();
        }
        function addTestimonial() {
          content.pages[currentPage].testimonials.push({quote:'Quote...',author:'Name',image:''});
          markUnsaved(); renderEditor();
        }
        function removeItem(path, i) {
          if (!confirm('Remove this item?')) return;
          getVal(content, path).splice(i, 1);
          markUnsaved(); renderEditor();
        }
        
        function uploadImage(input, path) {
          const file = input.files[0];
          if (!file) return;
          const fd = new FormData();
          fd.append('image', file);
          fetch('api.php?action=upload', {method:'POST',body:fd})
            .then(r => r.ok ? r.json() : Promise.reject('Upload failed'))
            .then(d => { if(d.success){setVal(content,path,d.path);markUnsaved();renderEditor();showToast('Image uploaded');}else{showToast(d.error||'Failed','error');} })
            .catch(e => showToast('Upload failed','error'));
        }
        
        function saveContent() {
          fetch('api.php?action=save', {method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify(content)})
            .then(r => r.ok ? r.json() : Promise.reject('Save failed'))
            .then(d => { if(d.success){markSaved();showToast('Saved');refreshPreview();}else{showToast(d.error||'Failed','error');} })
            .catch(e => showToast('Save failed','error'));
        }
        
        document.addEventListener('keydown', e => { if ((e.ctrlKey||e.metaKey) && e.key === 's') { e.preventDefault(); saveContent(); } });
        window.addEventListener('beforeunload', e => { if(hasChanges){e.preventDefault();e.returnValue='';} });
        
        renderEditor();
        updatePreview();
      </script>

      <?php else: ?>
      <!-- Blog Manager -->
      <div class="editor-layout" style="height: 100vh;">
        <div class="editor-panel">
          <!-- List View -->
          <div id="blogListView">
            <div class="editor-header" style="display: flex; justify-content: space-between; align-items: center;">
              <h3 style="font-size: 16px; font-weight: 600; margin: 0;">Blog Posts</h3>
              <button class="btn btn-primary" onclick="addPost()" style="height: 32px; padding: 0 12px; font-size: 12px;">+ New Post</button>
            </div>
            <div class="editor-body" id="blogList"></div>
          </div>
          <!-- Edit View -->
          <div id="blogEditView" style="display: none; height: 100%; flex-direction: column;">
            <div class="editor-header" style="display: flex; justify-content: space-between; align-items: center;">
              <button class="btn btn-ghost" onclick="closeBlogEditor()" style="height: 32px; padding: 0 12px; font-size: 12px;">← Back to Posts</button>
              <h3 style="font-size: 14px; font-weight: 600; margin: 0;" id="editPostTitle">Edit Post</h3>
            </div>
            <div class="editor-body" id="blogEditor"></div>
          </div>
        </div>
        <div class="preview-panel">
          <div class="preview-container" style="padding: 0;">
            <iframe class="preview-frame" id="blogPreviewFrame" src="blog.php"></iframe>
          </div>
        </div>
      </div>
      
      <!-- Floating Save Button -->
      <div class="floating-save">
        <span class="save-status" id="blogSaveStatus">All changes saved</span>
        <button class="btn btn-save" onclick="saveBlog()" style="height: 36px; padding: 0 16px; font-size: 13px;">Save Changes</button>
      </div>
      
      <div class="toast" id="blogToast"></div>
      
      <script>
        let blogPosts = <?= json_encode($content['blog'] ?? []) ?>;
        let currentPostIndex = null;
        let blogHasChanges = false;
        
        function renderBlogList() {
          const container = document.getElementById('blogList');
          if (!blogPosts || blogPosts.length === 0) {
            container.innerHTML = '<div style="padding: 40px; text-align: center; color: var(--muted-foreground);">No blog posts yet. Click "+ New Post" to create one.</div>';
            return;
          }
          container.innerHTML = blogPosts.map((post, i) => `
            <div class="array-item" style="cursor: pointer; ${currentPostIndex === i ? 'border-color: var(--primary); background: var(--accent);' : ''}" onclick="editPost(${i})">
              <div class="array-item-header">
                <span class="array-item-title">${esc(post.title || 'Untitled Post')}</span>
                <button class="btn-remove" onclick="event.stopPropagation(); removePost(${i})">Delete</button>
              </div>
              <p style="font-size: 13px; color: var(--muted-foreground); margin: 0;">${esc(post.date || 'No date')} ${post.published ? '• Published' : '• Draft'}</p>
            </div>
          `).join('');
        }
        
        function editPost(index) {
          currentPostIndex = index;
          const post = blogPosts[index];
          document.getElementById('blogListView').style.display = 'none';
          document.getElementById('blogEditView').style.display = 'flex';
          document.getElementById('editPostTitle').textContent = post.title || 'Edit Post';
          document.getElementById('blogEditor').innerHTML = `
            <div class="section">
              <div class="section-header" onclick="toggleSection(this.parentElement)">
                <span class="section-title">Post Details</span>
                <span class="section-toggle">▼</span>
              </div>
              <div class="section-content">
                <div class="field">
                  <label class="field-label">Title</label>
                  <input type="text" class="field-input" id="postTitle" value="${esc(post.title || '')}" oninput="updatePostField('title', this.value)">
                </div>
                <div class="field">
                  <label class="field-label">Date</label>
                  <input type="date" class="field-input" id="postDate" value="${post.date || ''}" oninput="updatePostField('date', this.value)">
                </div>
                <div class="field">
                  <label class="field-label">Excerpt (shown in list)</label>
                  <textarea class="field-textarea" id="postExcerpt" rows="2" oninput="updatePostField('excerpt', this.value)">${esc(post.excerpt || '')}</textarea>
                </div>
                <div class="field">
                  <label class="field-label">
                    <input type="checkbox" id="postPublished" ${post.published ? 'checked' : ''} onchange="updatePostField('published', this.checked)" style="margin-right: 8px;">
                    Published
                  </label>
                </div>
              </div>
            </div>
            <div class="section">
              <div class="section-header" onclick="toggleSection(this.parentElement)">
                <span class="section-title">Featured Image</span>
                <span class="section-toggle">▼</span>
              </div>
              <div class="section-content">
                <div class="field">
                  <div class="image-field" onclick="this.querySelector('input[type=file]').click()">
                    ${post.image ? '<img src="' + (post.image.startsWith('http') ? post.image : (post.image.startsWith('public/') ? post.image : 'content/' + post.image)) + '" alt="">' : ''}
                    <p>${post.image || 'Click to upload image'}</p>
                    <input type="file" accept="image/*" onchange="uploadBlogImage(this)">
                  </div>
                  <input type="text" class="field-input" id="postImage" value="${esc(post.image || '')}" placeholder="Or enter image URL" style="margin-top: 8px;" oninput="updatePostField('image', this.value)">
                </div>
              </div>
            </div>
            <div class="section">
              <div class="section-header" onclick="toggleSection(this.parentElement)">
                <span class="section-title">Content</span>
                <span class="section-toggle">▼</span>
              </div>
              <div class="section-content">
                <div class="field">
                  <label class="field-label">Full Post Content</label>
                  <textarea class="field-textarea" id="postContent" rows="15" style="min-height: 300px; font-family: inherit;" oninput="updatePostField('content', this.value)">${esc(post.content || '')}</textarea>
                  <p style="font-size: 11px; color: var(--muted-foreground); margin-top: 4px;">Tip: Use blank lines for paragraphs</p>
                </div>
              </div>
            </div>
          `;
        }
        
        function closeBlogEditor() {
          currentPostIndex = null;
          document.getElementById('blogEditView').style.display = 'none';
          document.getElementById('blogListView').style.display = 'block';
          renderBlogList();
        }
        
        function updatePostField(field, value) {
          if (currentPostIndex !== null) {
            blogPosts[currentPostIndex][field] = value;
            markBlogUnsaved();
            if (field === 'title') {
              document.getElementById('editPostTitle').textContent = value || 'Edit Post';
            }
          }
        }
        
        function addPost() {
          const today = new Date().toISOString().split('T')[0];
          blogPosts.unshift({
            title: 'New Post',
            date: today,
            excerpt: '',
            content: '',
            image: '',
            published: false
          });
          markBlogUnsaved();
          editPost(0);
        }
        
        function removePost(index) {
          if (!confirm('Delete this post?')) return;
          blogPosts.splice(index, 1);
          if (currentPostIndex === index) {
            closeBlogEditor();
          } else if (currentPostIndex > index) {
            currentPostIndex--;
          }
          markBlogUnsaved();
          renderBlogList();
        }
        
        function uploadBlogImage(input) {
          const file = input.files[0];
          if (!file || currentPostIndex === null) return;
          const fd = new FormData();
          fd.append('image', file);
          fetch('api.php?action=upload', {method:'POST',body:fd})
            .then(r => r.ok ? r.json() : Promise.reject('Upload failed'))
            .then(d => {
              if(d.success) {
                blogPosts[currentPostIndex].image = d.path;
                markBlogUnsaved();
                editPost(currentPostIndex);
                showBlogToast('Image uploaded');
              } else {
                showBlogToast(d.error||'Failed','error');
              }
            })
            .catch(e => showBlogToast('Upload failed','error'));
        }
        
        function markBlogUnsaved() {
          blogHasChanges = true;
          document.getElementById('blogSaveStatus').textContent = 'Unsaved changes';
          document.getElementById('blogSaveStatus').className = 'save-status unsaved';
        }
        
        function markBlogSaved() {
          blogHasChanges = false;
          document.getElementById('blogSaveStatus').textContent = 'All changes saved';
          document.getElementById('blogSaveStatus').className = 'save-status saved';
        }
        
        function saveBlog() {
          fetch('api.php?action=save_blog', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify(blogPosts)
          })
            .then(r => r.ok ? r.json() : Promise.reject('Save failed'))
            .then(d => {
              if(d.success) {
                markBlogSaved();
                showBlogToast('Blog saved');
                document.getElementById('blogPreviewFrame').src = 'blog.php?t=' + Date.now();
              } else {
                showBlogToast(d.error||'Failed','error');
              }
            })
            .catch(e => showBlogToast('Save failed','error'));
        }
        
        function showBlogToast(msg, type = 'success') {
          const t = document.getElementById('blogToast');
          t.textContent = msg;
          t.className = 'toast show ' + type;
          setTimeout(() => t.classList.remove('show'), 3000);
        }
        
        function esc(s) { return s ? s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;') : ''; }
        function toggleSection(el) { el.classList.toggle('collapsed'); }
        
        document.addEventListener('keydown', e => { if ((e.ctrlKey||e.metaKey) && e.key === 's') { e.preventDefault(); saveBlog(); } });
        window.addEventListener('beforeunload', e => { if(blogHasChanges){e.preventDefault();e.returnValue='';} });
        
        renderBlogList();
      </script>
      <?php endif; ?>
    </main>
  </div>
<?php endif; ?>
</body>
</html>
