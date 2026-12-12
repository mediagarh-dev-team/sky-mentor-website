<?php
require __DIR__ . '/config.php';
security_headers();
boot_session();

// already signed in
if (!empty($_SESSION['sma_admin'])) {
    header('Location: index.php');
    exit;
}

$error = '';

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
    // Throttle: 5 failures locks the form for 5 minutes.
    $tries = (int)($_SESSION['login_tries'] ?? 0);
    $until = (int)($_SESSION['lock_until'] ?? 0);

    if ($until > time()) {
        $error = 'Too many attempts. Try again in ' . ceil(($until - time()) / 60) . ' minute(s).';
    } elseif (!csrf_check($_POST['csrf'] ?? '')) {
        $error = 'Session expired. Please try again.';
    } else {
        $u = trim((string)($_POST['username'] ?? ''));
        $p = (string)($_POST['password'] ?? '');

        // hash_equals guards against timing attacks
        $okUser = hash_equals(ADMIN_USER, $u);
        $okPass = hash_equals(ADMIN_PASSWORD, $p);

        if ($okUser && $okPass) {
            session_regenerate_id(true);          // prevent session fixation
            $_SESSION['sma_admin']   = true;
            $_SESSION['login_tries'] = 0;
            unset($_SESSION['lock_until']);
            header('Location: index.php');
            exit;
        }

        $tries++;
        $_SESSION['login_tries'] = $tries;
        if ($tries >= 5) {
            $_SESSION['lock_until']  = time() + 300;
            $_SESSION['login_tries'] = 0;
        }
        $error = 'Incorrect username or password.';
    }
}

$usingDefaultPassword = using_default_password();
$token = csrf_token();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sign in | Sky Mentors Admin</title>
<link rel="icon" href="../Images/Sky-Mentors-Academy-Logo.png">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --navy:#0B2545;--navy-2:#123A63;--paper:#F5F8FB;
    --line:#DCE6EF;--line-strong:#C3D3E1;
    --fg:#0B2545;--fg-2:#4A6480;--fg-3:#66809A;
    --amber:#E08A00;--danger:#C0392B;
    --ease:cubic-bezier(.16,1,.3,1);
  }
  *,*::before,*::after{box-sizing:border-box}
  body{
    margin:0;min-height:100dvh;display:grid;place-items:center;padding:20px;
    background:linear-gradient(160deg,var(--navy-2),var(--navy));
    font-family:'Outfit',system-ui,sans-serif;color:var(--fg);
  }
  .card{
    width:100%;max-width:400px;background:#fff;border-radius:16px;padding:2.2rem;
    box-shadow:0 40px 90px -30px rgba(3,12,26,.6);
  }
  .brand{display:flex;justify-content:center;margin-bottom:1.6rem}
  .brand img{height:52px;width:auto}
  h1{font-size:1.35rem;font-weight:700;margin:0 0 .35rem;letter-spacing:-.02em;text-align:center}
  .sub{font-size:.9rem;color:var(--fg-3);text-align:center;margin:0 0 1.6rem}
  label{display:block;font-size:.8rem;font-weight:600;margin-bottom:.4rem}
  input{
    width:100%;padding:.8rem .95rem;border-radius:10px;font:inherit;
    border:1px solid var(--line-strong);background:var(--paper);color:var(--fg);
    transition:border-color .2s,box-shadow .2s,background .2s;
  }
  input:focus{outline:none;border-color:var(--amber);background:#fff;box-shadow:0 0 0 3px rgba(224,138,0,.16)}
  .field{margin-bottom:1rem}
  button{
    width:100%;padding:.9rem;border:0;border-radius:999px;cursor:pointer;
    background:var(--amber);color:#fff;font:inherit;font-weight:600;font-size:1rem;
    transition:background .2s,transform .15s var(--ease);
  }
  button:hover{background:#C97C00}
  button:active{transform:translateY(1px)}
  .alert{
    padding:.75rem .9rem;border-radius:10px;font-size:.87rem;margin-bottom:1.1rem;
    background:#FDF2F1;border:1px solid #F0C8C3;color:var(--danger);
  }
  .warn{
    padding:.75rem .9rem;border-radius:10px;font-size:.82rem;margin-bottom:1.1rem;
    background:#FFF8E8;border:1px solid #F0DCB0;color:#8A5A00;
  }
</style>
</head>
<body>
  <form class="card" method="post" autocomplete="off">
    <div class="brand"><img src="../Images/Sky-Mentors-Academy-Logo.png" alt="Sky Mentors Academy"></div>
    <h1>Admin sign in</h1>
    <p class="sub">Enquiries from the landing page</p>

    <?php if ($error !== ''): ?>
      <div class="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <?php if ($usingDefaultPassword): ?>
      <div class="warn">
        The default password is still active. Change
        <strong>ADMIN_PASSWORD</strong> in <strong>config.php</strong> before going live.
      </div>
    <?php endif; ?>

    <input type="hidden" name="csrf" value="<?= e($token) ?>">

    <div class="field">
      <label for="u">Username</label>
      <input id="u" name="username" type="text" required autofocus>
    </div>
    <div class="field">
      <label for="p">Password</label>
      <input id="p" name="password" type="password" required>
    </div>
    <button type="submit">Sign in</button>
  </form>
</body>
</html>
