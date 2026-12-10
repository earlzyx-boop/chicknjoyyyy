<?php
require __DIR__ . '/includes/bootstrap.php';

$old    = ['name' => '', 'email' => '', 'address' => '', 'message' => ''];
$errors = [];
if (is_post() && csrf_ok()) {
    foreach ($old as $k => $_) {
        $old[$k] = trim((string) ($_POST[$k] ?? ''));
    }
    if ($old['name'] === '')                                { $errors['name'] = 'Please fill in your name, a valid email and your address.'; }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL))  { $errors['email'] = 'Please fill in your name, a valid email and your address.'; }
    if ($old['address'] === '')                             { $errors['address'] = 'Please fill in your name, a valid email and your address.'; }
    if (mb_strlen($old['name']) > 100 || mb_strlen($old['email']) > 120 || mb_strlen($old['address']) > 255 || mb_strlen($old['message']) > 2000) {
        $errors['long'] = 'One of your answers is too long.';
    }
    if (!$errors) {
        db()->prepare('INSERT INTO messages (name, email, address, message) VALUES (?, ?, ?, ?)')
            ->execute([$old['name'], $old['email'], $old['address'], $old['message']]);
        flash('success', 'Thank you! We got your message and will get back to you soon.');
        redirect('contact.php#contact-us');
    }
}
$page = ['title' => 'Chick n\' Joy | Contact Us', 'desc' => 'Contact Chick n\' Joy.', 'css' => ['info.css', 'animations.css'], 'body_class' => '', 'nav' => 'contact', 'js' => ['nav.js', 'reviews.js', 'motion.js', 'rewards-coin.js', 'popup.js', 'spin.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>

    <section class="contact" id="contact-us">
      <div class="contact__info">
        <h1 class="contact__title">Contact Us</h1>
        <p class="contact__text">We are committed to processing the information in order to contact you and talk about your store.</p>

        <ul class="contact__list">
          <li class="contact__row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2.5" y="4.5" width="19" height="15" rx="2"/><path d="m3 6 9 7 9-7"/></svg>
            <a href="mailto:ChickNJoy@gmail.com">ChickNJoy@gmail.com</a>
          </li>
          <li class="contact__row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11 12 3l9 8"/><path d="M5 9.5V20h5"/><path d="M19 9.5V12"/><path d="M17 21s4-3.2 4-6.2a4 4 0 0 0-8 0c0 3 4 6.2 4 6.2z"/><circle cx="17" cy="14.8" r="1.2"/></svg>
            <span>123 San Bartolome<br>Novaliches, Qc</span>
          </li>
          <li class="contact__row">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 3h9a1 1 0 0 1 1 1v12"/><rect x="4" y="7" width="12" height="14" rx="1.5"/></svg>
            <span><a href="tel:+63977908980">097790-89808</a><br><a href="tel:089080890">089080890</a></span>
          </li>
        </ul>
      </div>

      <form class="contact__form" id="contact-form" method="post" action="contact.php#contact-us" novalidate>
        <?= csrf_field() ?>
        <label class="field<?= isset($errors['name']) ? ' is-error' : '' ?>"><input type="text" id="cf-name" name="name" value="<?= e($old['name']) ?>" placeholder=" " autocomplete="name" required><span>Name<b>*</b></span></label>
        <label class="field<?= isset($errors['email']) ? ' is-error' : '' ?>"><input type="email" id="cf-email" name="email" value="<?= e($old['email']) ?>" placeholder=" " autocomplete="email" required><span>Email<b>*</b></span></label>
        <label class="field<?= isset($errors['address']) ? ' is-error' : '' ?>"><input type="text" id="cf-address" name="address" value="<?= e($old['address']) ?>" placeholder=" " autocomplete="street-address" required><span>Address<b>*</b></span></label>
        <label class="field"><textarea id="cf-message" name="message" placeholder=" "><?= e($old['message']) ?></textarea><span>Message</span></label>
        <button type="submit" class="contact__submit">Submit</button>
        <?php if ($errors): ?>
        <p class="contact__status is-error" role="status" aria-live="polite"><?= e(reset($errors)) ?></p>
        <?php endif; ?>
      </form>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
