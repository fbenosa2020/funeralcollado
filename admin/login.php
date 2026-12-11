<?php
require_once __DIR__ . '/../includes/bootstrap.php';
if (isAdmin()) redirect('/admin/index.php');
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $email = trim(isset($_POST['email']) ? $_POST['email'] : '');
    $password = isset($_POST['password']) ? (string) $_POST['password'] : '';
    if (isset($_SESSION['login_attempts']) && $_SESSION['login_attempts'] >= 8) {
        $error = 'Too many attempts. Please wait before trying again.';
    } else {
        $statement = db()->prepare('SELECT id, email, password_hash FROM admins WHERE email = :email LIMIT 1');
        $statement->execute(array(':email' => $email));
        $admin = $statement->fetch();
        if ($admin && password_verify($password, $admin['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['admin_id'] = (int) $admin['id'];
            $_SESSION['admin_email'] = $admin['email'];
            unset($_SESSION['login_attempts']);
            redirect('/admin/index.php');
        }
        $_SESSION['login_attempts'] = isset($_SESSION['login_attempts']) ? $_SESSION['login_attempts'] + 1 : 1;
        $error = 'The email or password was not recognized.';
    }
}
?>
<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Staff sign in | Aprik Collado</title><link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600&display=swap" rel="stylesheet"><link rel="stylesheet" href="<?= e(appUrl('/assets/css/site.css')) ?>"></head><body>
<main class="admin-login"><a class="brand" href="<?= e(appUrl('/index.php')) ?>"><span class="brand-mark">A<span>+</span>C</span><span class="brand-copy"><strong>Aprik Collado</strong><small>STAFF PORTAL</small></span></a><h1 style="margin-top:30px">Welcome back</h1><p class="muted">Sign in to manage memorials and messages.</p><?php if ($error): ?><div class="form-error" role="alert"><?= e($error) ?></div><?php endif; ?><form class="form-grid" method="post" action="<?= e(appUrl('/admin/login.php')) ?>"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><label for="email">Email address<input class="field" id="email" name="email" type="email" required autocomplete="username"></label><label for="password">Password<input class="field" id="password" name="password" type="password" required autocomplete="current-password"></label><button class="button" type="submit">Sign in</button></form></main></body></html>
