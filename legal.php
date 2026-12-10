<?php
require __DIR__ . '/includes/bootstrap.php';

$docs = [
    'terms' => [
        'title' => 'Terms of Use',
        'body'  => [
            'By creating an account you agree to use Chick n’ Joy for placing orders and earning rewards.',
            'Reward points have no cash value and may be changed or removed if an order is cancelled.',
            'Replace this sample with your approved terms before launch.',
        ],
    ],
    'privacy' => [
        'title' => 'Privacy Policy',
        'body'  => [
            'We store your email, a hashed password, your orders and your reward points.',
            'We use your delivery details only to deliver your order.',
            'Replace this sample with your approved privacy policy before launch.',
        ],
    ],
];
$key = (string) ($_GET['doc'] ?? 'terms');
$doc = $docs[$key] ?? $docs['terms'];

$page = ['title' => "Chick n' Joy | " . $doc['title'], 'desc' => $doc['title'], 'css' => ['auth.css', 'animations.css'], 'js' => ['nav.js', 'motion.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>
    <section class="auth">
      <div class="auth__box">
        <a href="signup.php" class="auth__close" aria-label="Close">✕</a>
        <h1 class="auth__title"><?= e($doc['title']) ?></h1>
        <?php foreach ($doc['body'] as $para): ?>
        <p class="auth__info"><?= e($para) ?></p>
        <?php endforeach; ?>
        <p class="auth__sub"><a href="<?= $key === 'terms' ? 'legal.php?doc=privacy' : 'legal.php?doc=terms' ?>"><?= $key === 'terms' ? 'Privacy Policy' : 'Terms of Use' ?></a></p>
      </div>
    </section>
  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
