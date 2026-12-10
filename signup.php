<?php
require __DIR__ . '/includes/bootstrap.php';

if (current_user()) {
    redirect('index.php');
}

$error = '';
$email = '';

if (is_post()) {
    if (!csrf_ok()) {
        redirect('signup.php');
    }
    $social = (string) ($_POST['social'] ?? '');
    $email  = strtolower(trim((string) ($_POST['email'] ?? '')));
    $pass   = (string) ($_POST['password'] ?? '');

    if ($social !== '') {
        $error = (in_array($social, ['Facebook', 'Google'], true) ? $social : 'That') . ' login is not available yet. Please use your email.';
    } elseif ($email === '' || $pass === '') {
        $error = 'Please type your email and a password.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 120) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($pass) < 6) {
        $error = 'Your password must have at least 6 characters.';
    } elseif (strlen($pass) > 200) {
        $error = 'Your password is too long.';
    } elseif (empty($_POST['terms'])) {
        $error = 'Please accept the Terms of Use and Privacy Policy.';
    } else {
        $pdo  = db();
        $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'This email already has an account. Please log in.';
        } else {
            try {
                $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)')
                    ->execute([$email, password_hash($pass, PASSWORD_DEFAULT)]);
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int) $pdo->lastInsertId();
                flash('success', 'You’re all set! Every ₱' . PESOS_PER_POINT . ' you spend earns you 1 reward point.');
                redirect('index.php');
            } catch (PDOException $ex) {
                if ($ex->getCode() !== '23000') {   // 23000 = duplicate email (two sign-ups at once)
                    throw $ex;
                }
                $error = 'This email already has an account. Please log in.';
            }
        }
    }
}

$page = [
    'title' => "Chick n' Joy | Sign Up",
    'desc'  => "Create a Chick n' Joy account to order wings and earn rewards.",
    'css'   => ['auth.css', 'animations.css'],
    'js'    => ['nav.js', 'motion.js', 'rewards-coin.js'],
];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="auth">
      <div class="auth__box">

        <a href="index.php" class="auth__close" aria-label="Close">✕</a>

        <h1 class="auth__title">Create an account</h1>
        <p class="auth__sub">Already have an account? <a href="login.php">Log in</a></p>

        <form id="signup-form" method="post" action="signup.php" novalidate>
          <?= csrf_field() ?>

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

          <p class="auth__info">Enter your email address and a password to create an account.</p>

          <label class="auth__label" for="email">Your email</label>
          <input class="auth__input" id="email" name="email" type="email" value="<?= e($email) ?>" autocomplete="email">

          <label class="auth__label" for="password">Password</label>
          <input class="auth__input" id="password" name="password" type="password" autocomplete="new-password">

          <label class="auth__terms" for="terms">
            <input class="auth__check" id="terms" name="terms" type="checkbox" value="1"<?= !empty($_POST['terms']) ? ' checked' : '' ?>>
            <span>By creating an account, I agree to the <a class="auth__link" href="legal.php?doc=terms" target="_blank" rel="noopener">Terms of Use</a> and <a class="auth__link" href="legal.php?doc=privacy" target="_blank" rel="noopener">Privacy Policy</a>.</span>
          </label>

          <p class="auth__message<?= $error !== '' ? ' is-error' : '' ?>" id="form-message" role="alert"><?= e($error) ?></p>

          <button type="submit" class="auth__submit">Create an account</button>
        </form>

      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
