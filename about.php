<?php
require __DIR__ . '/includes/bootstrap.php';
$page = ['title' => 'Chick n\' Joy | About Us', 'desc' => 'About Chick n\' Joy – who we are and what we do.', 'css' => ['info.css', 'animations.css'], 'body_class' => '', 'nav' => 'about', 'js' => ['nav.js', 'reviews.js', 'motion.js', 'rewards-coin.js', 'popup.js', 'spin.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>

    <section class="about" id="about">
      <div class="about__hero">
        <div class="about__text">
          <h1 class="about__title">About Us</h1>
          <p class="about__intro">We are passionate about serving delicious, crispy, and freshly prepared fried chicken. Our goal is to bring happiness to every meal through great taste, quality, and excellent service.</p>
        </div>
        <div class="about__art">
          <img class="about__box" src="assets/images/about-box.png" alt="Chick n' Joy yellow box full of crispy fried chicken">
          <span class="about__smoke" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></span>
        </div>
      </div>

      <div class="about__grid">
        <article class="about__item">
          <span class="about__num" aria-hidden="true">1</span>
          <h2>Who We Are</h2>
          <p>We are a fried chicken business dedicated to serving delicious and freshly cooked chicken that everyone can enjoy.</p>
        </article>
        <article class="about__item">
          <span class="about__num" aria-hidden="true">2</span>
          <h2>What Do We Do</h2>
          <p>We serve crispy, flavorful, and affordable fried chicken made to satisfy your cravings.</p>
        </article>
        <article class="about__item">
          <span class="about__num" aria-hidden="true">3</span>
          <h2>How Do We Help</h2>
          <p>We make every meal enjoyable by providing tasty food, friendly service, and satisfying meals for our customers.</p>
        </article>
        <article class="about__item">
          <span class="about__num" aria-hidden="true">4</span>
          <h2>Create success story</h2>
          <p>We aim to create a memorable food experience by serving quality fried chicken that brings people together.</p>
        </article>
      </div>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
