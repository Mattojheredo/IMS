<?php
// index.php is the sign-in page. Every other page sends you here until you sign in.
require_once __DIR__ . '/includes/auth.php';

if (!LOGIN_REQUIRED || is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$config = auth_config();
$next   = safe_next($_GET['next'] ?? $_POST['next'] ?? '');
$error  = '';
$pageCss   = ['CSS/intro.css'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$config) {
        $error = 'No password is set yet. In the terminal, run: php make-password.php';
    } elseif (!csrf_ok($_POST['csrf'] ?? null)) {
        $error = 'This page expired. Please try again.';
    } elseif (($wait = throttle_wait()) > 0) {
        $error = 'Too many attempts. Try again in ' . ceil($wait / 60) . ' minute(s).';
    } else {
        $userOk = hash_equals($config['username'], trim($_POST['username'] ?? ''));
        $passOk = password_verify((string)($_POST['password'] ?? ''), $config['password_hash']);

        if ($userOk && $passOk) {
            session_regenerate_id(true);
            $_SESSION['user'] = $config['username'];
            $_SESSION['last'] = time();
            throttle_clear();
            header('Location: ' . ($next ?: 'dashboard.php'));
            exit;
        }
        throttle_fail();
        usleep(400000);
        $error = 'Incorrect username or password.';
    }
} elseif (!$config) {
    $error = 'No password is set yet. In the terminal, run: php make-password.php';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex, nofollow">
  <title>Sign in | Inventory Management System</title>


  <style>
    :root{--bg:#F4F5F7;--surface:#fff;--line:#E3E6EB;--text:#1F2933;--muted:#6B7280;--accent:#2F7D5B;--accent-hover:#256A4C;--accent-soft:#E6F2EC;--danger:#C0392B;--danger-soft:#FDECEA}
    *{box-sizing:border-box;margin:0;padding:0}
    body{min-height:100vh;display:grid;place-items:center;padding:24px;background:var(--bg);color:var(--text);font-family:"Inter","Segoe UI",system-ui,sans-serif}
    .wrap{width:100%;max-width:390px}
    .card{padding:34px 30px;background:var(--surface);border:1px solid var(--line);border-radius:14px;box-shadow:0 10px 30px rgba(16,24,40,.08);animation:rise .5s cubic-bezier(.2,.7,.2,1) both}
    @keyframes rise{from{opacity:0;transform:translateY(16px)}to{opacity:1;transform:none}}
    .mark{display:grid;place-items:center;width:44px;height:44px;margin-bottom:18px;border-radius:10px;background:var(--accent);color:#fff;font-size:13px;font-weight:700;letter-spacing:.04em}
    h1{font-size:22px;font-weight:600}
    .sub{margin:4px 0 22px;color:var(--muted);font-size:14px}
    label{display:block;margin-bottom:14px;color:var(--muted);font-size:13px;font-weight:500}
    input[type=text],input[type=password]{display:block;width:100%;margin-top:6px;padding:11px 12px;border:1px solid var(--line);border-radius:8px;background:var(--surface);color:var(--text);font:inherit;font-size:15px}
    input:focus{outline:none;border-color:var(--accent);box-shadow:0 0 0 3px var(--accent-soft)}
    .show{display:flex;align-items:center;gap:8px;margin:-4px 0 18px;font-size:13px;cursor:pointer}
    button{width:100%;padding:12px;border:0;border-radius:8px;background:var(--accent);color:#fff;font:inherit;font-weight:500;cursor:pointer;transition:background .15s}
    button:hover{background:var(--accent-hover)}
    .error{margin-bottom:16px;padding:10px 12px;border-left:4px solid var(--danger);border-radius:8px;background:var(--danger-soft);color:#7A271A;font-size:14px}
    .foot{margin-top:18px;text-align:center;color:var(--muted);font-size:12px;line-height:1.6}
    @media (prefers-reduced-motion:reduce){.card{animation:none}}
  </style>
</head>
<body>
  <div class="wrap">
    <form class="card" method="post" autocomplete="on">
      <h1>Sign in</h1>
      <p class="sub">Inventory Management System</p>

      <?php if ($error): ?>
        <div class="error" role="alert"><?= htmlspecialchars($error) ?></div>
      <?php endif; ?>

      <input type="hidden" name="csrf" value="<?= htmlspecialchars(csrf_token()) ?>">
      <input type="hidden" name="next" value="<?= htmlspecialchars($next) ?>">

      <label>Username
        <input type="text" name="username" autocomplete="username" required autofocus>
      </label>
      <label>Password
        <input type="password" name="password" id="pw" autocomplete="current-password" required>
      </label>
      <label class="show"><input type="checkbox" onchange="document.getElementById('pw').type = this.checked ? 'text' : 'password'"> Show password</label>

      <button type="submit">Sign in</button>
    </form>
    <p class="foot">Private system &middot; Personal Inventory<br>Group 4 &middot; BAIT-1A &middot; WS101-1A Capstone Project</p>
  </div>
</body>
</html>