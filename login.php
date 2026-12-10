<?php
require __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$error = '';
$email = '';
$next  = safe_next($_GET['next'] ?? $_POST['next'] ?? '', '');

if (is_post()) {
    if (!csrf_ok()) {
        redirect('login.php');
    }
    $social = (string) ($_POST['social'] ?? '');
    $email  = strtolower(trim((string) ($_POST['email'] ?? '')));
    $pass   = (string) ($_POST['password'] ?? '');

    if ($social !== '') {
        $error = (in_array($social, ['Facebook', 'Google'], true) ? $social : 'That') . ' login is not available yet. Please use your email.';
    } elseif ($email === '' || $pass === '') {
        $error = 'Please type your email and password.';
    } else {
        $stmt = db()->prepare('SELECT id, password_hash, role FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $row = $stmt->fetch();
        if (!$row || !password_verify($pass, $row['password_hash'])) {
            $error = 'Wrong email or password. No account yet? Sign up first.';
        } else {
            session_regenerate_id(true);          // new session id after login (prevents session fixation)
            $_SESSION['user_id'] = (int) $row['id'];
            flash('success', 'Welcome back!');
            redirect($next !== '' ? $next : ($row['role'] === 'admin' ? 'admin/index.php' : 'index.php'));
        }
    }
}

$page = [
    'title' => "Chick n' Joy | Log In",
    'desc'  => "Log in to your Chick n' Joy account to order wings and earn rewards.",
    'css'   => ['auth.css', 'animations.css'],
    'js'    => ['nav.js', 'motion.js', 'rewards-coin.js'],
];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="auth">
      <div class="auth__box">

        <a href="index.php" class="auth__close" aria-label="Close">✕</a>

        <h1 class="auth__title">Welcome back</h1>
        <p class="auth__sub">New here? <a href="signup.php">Create an account</a></p>

        <form id="login-form" method="post" action="login.php" novalidate>
          <?= csrf_field() ?>
          <input type="hidden" name="next" value="<?= e($next) ?>">

          <button type="submit" name="social" value="Facebook" class="social social--first" formnovalidate>
            <img src="assets/menu/facebook-icon.png" alt="">
            <span>Continue with Facebook</span>
          </button>
          <button type="submit" name="social" value="Google" class="social" formnovalidate>
            <img src="assets/menu/google-icon.png" alt="">
            <span>Continue with Google</span>
          </button>

          <div class="auth__or">
            <span class="line"></span>
            <span>OR</span>
            <span class="line"></span>
          </div>

          <p class="auth__info">Enter your email and password to log in.</p>

          <label class="auth__label" for="email">Your email</label>
          <input class="auth__input" id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email">

          <label class="auth__label" for="password">Password</label>
          <input class="auth__input" id="password" name="password" type="password" autocomplete="current-password">

          <p class="auth__message<?= $error !== '' ? ' is-error' : '' ?>" id="form-message" role="alert"><?= e($error) ?></p>

          <button type="submit" class="auth__submit">Log in</button>
        </form>

      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
