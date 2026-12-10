<?php
require __DIR__ . '/includes/bootstrap.php';
$page = ['title' => 'Chick n\' Joy | A little Chick n\' Joy in every bite', 'desc' => 'Chick n\' Joy – spread your wings, find your joy.', 'css' => ['animations.css'], 'body_class' => '', 'nav' => 'home', 'js' => ['nav.js', 'reviews.js', 'motion.js', 'rewards-coin.js', 'popup.js', 'spin.js']];
require __DIR__ . '/includes/header.php';
?>

  <main>

    <section class="hero" id="home">
      <div class="hero__art" aria-hidden="true">
        <img class="hero__wings" src="assets/images/hero-wings.png" alt="">
        <img class="leaf leaf--tl" src="assets/images/leaf-3.png" alt="" aria-hidden="true">
        <img class="leaf leaf--tr" src="assets/images/leaf-2.png" alt="" aria-hidden="true">
        <img class="leaf leaf--bl" src="assets/images/leaf-1.png" alt="" aria-hidden="true">
        <img class="leaf leaf--br" src="assets/images/leaf-4.png" alt="" aria-hidden="true">
        <img class="leaf leaf--bowl" src="assets/images/leaf-5.png" alt="" aria-hidden="true">
      </div>

      <div class="hero__content">
        <h1 class="hero__title">
          <span class="c-yellow">A little</span>
          <span class="c-red">Chick n’ Joy</span>
          <span class="c-yellow">in every bite</span>
        </h1>
        <p class="hero__tagline">Spread your wings,<br>find your joy.</p>
        <div class="hero__actions">
          <a class="btn btn--red btn--hero" href="#best-sellers">Order Now</a>
          <a class="btn btn--red btn--hero" href="menu.php">View Menu</a>
        </div>
      </div>

      <div class="ribbon" aria-hidden="true">
        <p class="ribbon__text">HOT · JOYFUL · FRESH · JUICY · CRISPY · SPICY · HOT · JOYFUL · FRESH · JUICY · CRISPY · SPICY · HOT · JOYFUL · FRESH · JUICY · CRISPY · SPICY · HOT · JOYFUL · FRESH · JUICY · CRISPY · SPICY · </p>
      </div>
    </section>

    <section class="best" id="best-sellers">
      <h2 class="best__title">Our Best Sellers</h2>

      <div class="best__grid">
        <article class="product">
          <img class="product__img" src="assets/images/chicken-plate.png" alt="Snow Cheese chicken wings">
          <h3 class="product__name">Snow Cheese</h3>
          <p class="product__desc">A sweet and savory cheddar coating with a rich and cheesy flavor.</p>
          <p class="product__price">₱ 299</p>
        </article>

        <article class="product">
          <img class="product__img" src="assets/images/chicken-plate.png" alt="Buffalo chicken wings">
          <h3 class="product__name">Buffalo</h3>
          <p class="product__desc">A tangy and spicy buffalo glaze with a bold and flavorful kick.</p>
          <p class="product__price">₱ 250</p>
        </article>

        <article class="product">
          <img class="product__img" src="assets/images/chicken-plate.png" alt="Salted Egg chicken wings">
          <h3 class="product__name">Salted Egg</h3>
          <p class="product__desc">A rich and creamy salted egg coating with a smooth and buttery taste.</p>
          <p class="product__price">₱ 200</p>
        </article>
      </div>

      <a class="btn btn--yellow best__cta" href="menu.php">See Menu</a>
    </section>

    <section class="promos" id="about">
      <article class="promo promo--history">
        <img class="promo__box" src="assets/images/wings-box.png" alt="Box of crispy chicken wings">
        <h2 class="promo__title">Flavor that makes history!</h2>
        <p class="promo__text">Every bite is bold, saucy, and unforgettable. Pick your flavor, add your dips, and dig in.</p>
        <a class="btn btn--maroon promo__btn" href="menu.php">Explore the Menu</a>
      </article>

      <article class="promo promo--wings">
        <h2 class="promo__title">More wings<br>more joy.</h2>
        <p class="promo__text">Bring the crew: a big wing meal with four dipping sauces at a special price.</p>
        <img class="promo__plate" src="assets/images/chicken-plate.png" alt="Bowl of crispy chicken wings">
      </article>

      <article class="promo promo--points">
        <img class="promo__star" src="assets/images/star.png" alt="" aria-hidden="true">
        <h2 class="promo__title">Earn points.<br>Get rewards.</h2>
        <p class="promo__text">Earn 1 loyalty point for every ₱10 spent on eligible purchases.</p>
        <a class="btn btn--yellow promo__btn" href="#rewards">See More</a>
      </article>
    </section>

    <section class="campaign" id="rewards">
      <div class="campaign__banner">
        <h2 class="campaign__title">Earn points<br>for free!</h2>
        <p class="campaign__text">Customers will earn 1 point for every ₱10 spent on eligible purchases, with points credited only after an order is marked as Completed.</p>
        <a class="btn btn--red campaign__btn" href="signup.php">Learn More</a>
        <span class="campaign__shadow" aria-hidden="true"></span>
        <img class="campaign__phone" src="assets/images/phone.png" alt="Chick Rewards loyalty card on a phone">
      </div>
    </section>

    <section class="reviews" id="reviews">
      <h2 class="reviews__title">What people say about us!</h2>
      <p class="reviews__sub">Don’t just take our word for it, hear it from our customers.</p>

      <div class="reviews__rail">
        <div class="reviews__track" id="reviews-track">
          <blockquote class="review">
            <span class="review__mark" aria-hidden="true">“</span>
            <p>Grabe yung Snow Cheese, hindi tinipid sa powder! Super crispy pa rin kahit delivered na. Definitely my new go-to comfort food after class!</p>
            <cite class="review__author">— Alden Recharge</cite>
          </blockquote>
          <blockquote class="review">
            <span class="review__mark" aria-hidden="true">“</span>
            <p>Sulit na sulit sa presyo! Ang lalaki ng cuts tapos boneless pa kaya diretso kain na. Babalik-balikan namin ng tropa yung Buffalo flavor.</p>
            <cite class="review__author">— Analyn Muko</cite>
          </blockquote>
          <blockquote class="review">
            <span class="review__mark" aria-hidden="true">“</span>
            <p>Hands down the best salted egg chicken I’ve tried in a while. The glaze is rich and creamy without being overwhelming, and the chicken stays juicy inside.</p>
            <cite class="review__author">— Kinna Rath</cite>
          </blockquote>
          <blockquote class="review">
            <span class="review__mark" aria-hidden="true">“</span>
            <p>Nag-order kami for movie night and ubos agad in 10 minutes! Ang sarap i-mix and match ng flavors, plus ang bilis pa ng delivery.</p>
            <cite class="review__author">— Pining Garcia</cite>
          </blockquote>
          <blockquote class="review">
            <span class="review__mark" aria-hidden="true">“</span>
            <p>Legit yung anghang ng Buffalo! Mapapa-extra rice ka talaga sa sarap. 10/10 sa packaging at sa lasa!</p>
            <cite class="review__author">— Kier Garcia</cite>
          </blockquote>
        </div>
      </div>

      <div class="dots" aria-label="Reviews pagination">
        <button class="dot is-active" type="button" aria-label="Page 1" aria-current="true"></button>
        <button class="dot" type="button" aria-label="Page 2"></button>
        <button class="dot" type="button" aria-label="Page 3"></button>
        <button class="dot" type="button" aria-label="Page 4"></button>
        <button class="dot" type="button" aria-label="Page 5"></button>
      </div>
    </section>

  </main>

<?php require __DIR__ . '/includes/footer.php'; ?>
