<?php
// index.php – Login page
require_once __DIR__ . '/includes/auth.php';

// Already logged in → redirect
if (!empty($_SESSION['user_id'])) {
    redirect('/' . currentRole() . '/dashboard.php');
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = attemptLogin(trim($_POST['username'] ?? ''), $_POST['password'] ?? '');
    if ($result['success']) {
        redirect('/' . currentRole() . '/dashboard.php');
    }
    $error = $result['message'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AcadIQ – Sign In</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/assets/css/main.css">
<style>
  .demo-box{background:var(--surface2);border-radius:var(--radius-sm);padding:14px 16px;margin-top:20px;font-size:.82rem;line-height:1.8}
  .demo-box strong{color:var(--text)}
  .demo-row{display:flex;gap:16px;flex-wrap:wrap}
  .demo-cred{background:var(--surface3);border-radius:6px;padding:6px 10px}
</style>
</head>
<body>
<div id="login-page">
  <div class="login-card">
    <div class="login-logo">
      <div class="login-logo-icon">🎓</div>
      <div class="login-logo-text">Acad<span style="color:var(--accent)">IQ</span></div>
    </div>
    <h2 style="font-size:1.4rem;margin-bottom:6px">Welcome back</h2>
    <p style="color:var(--text2);font-size:.9rem;margin-bottom:26px">Sign in to your academic dashboard</p>

    <?php if ($error): ?>
      <div class="alert alert-error"><?= clean($error) ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
      <div class="alert alert-error">Access denied. You don't have permission for that page.</div>
    <?php endif; ?>

    <form method="POST">
      <input type="hidden" name="csrf_token" value="<?= csrfToken() ?>">
      <div class="form-group">
        <label class="field-label">Username</label>
        <input class="input-field" type="text" name="username"
               value="<?= clean($_POST['username'] ?? '') ?>"
               placeholder="Enter your username" required autofocus>
      </div>
      <div class="form-group">
        <label class="field-label">Password</label>
        <input class="input-field" type="password" name="password" placeholder="Enter your password" required>
      </div>
      <button type="submit" class="btn btn-primary" style="width:100%;padding:13px;font-size:1rem">
        Sign In →
      </button>
    </form>

    <div class="demo-box">
      <div style="color:var(--text2);margin-bottom:10px">🔑 <strong>Demo Accounts</strong></div>
      <div class="demo-row">
        <div class="demo-cred">🛡 <strong>admin</strong> / <code>admin123</code></div>
        <div class="demo-cred">📘 <strong>pierre</strong> / <code>teacher123</code></div>
        <div class="demo-cred">🧑‍🎓 <strong>jb</strong> / <code>student123</code></div>
      </div>
      <div style="margin-top:10px;font-size:.78rem;color:var(--text3)">Other teachers: alice, david &nbsp;|&nbsp; Other students: amina, eric, grace</div>
      <div style="margin-top:8px;padding:8px 10px;background:rgba(245,166,35,.1);border-radius:6px;font-size:.78rem;color:var(--amber)">
        ⚠ First time? Visit <a href="/setup.php" style="color:var(--amber);font-weight:700">/setup.php</a> once to activate credentials.
      </div>
    </div>
  </div>
</div>
</body>
</html>
