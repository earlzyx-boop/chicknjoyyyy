<?php $user = $user ?? current_user(); ?>

  <footer class="footer" id="contact">
    <div class="footer__main">
      <div class="footer__inner">
        <div class="footer__brand">
          <p class="footer__logo"><span class="c-yellow">Chick</span> <span class="c-red">n’ Joy</span></p>
          <p class="footer__tagline">Spread your wings, find your joy...</p>

          <div class="footer__block footer__block--address">
            <h3>Address:</h3>
            <p>123 San Bartolome<br>Novaliches, Qc</p>
          </div>
          <div class="footer__block footer__block--contact">
            <h3>Contact Details:</h3>
            <p>097790-89808<br>089080890<br>ChickNJoy@gmail.com</p>
          </div>
        </div>

        <nav class="footer__col footer__col--explore" aria-label="Explore">
          <h3>Explore</h3>
          <ul>
            <li><a href="index.php">Home</a></li>
            <li><a href="menu.php">Menu</a></li>
            <li><a href="about.php">About</a></li>
          </ul>
        </nav>

        <nav class="footer__col footer__col--help" aria-label="Need help?">
          <h3>Need Help?</h3>
          <ul>
            <li><a href="contact.php">Contact</a></li>
            <?php if ($user): ?>
            <li><a href="rewards.php">My Rewards</a></li>
            <li><a href="orders.php">My Orders</a></li>
            <?php else: ?>
            <li><a href="login.php">Log In</a></li>
            <?php endif; ?>
          </ul>
          <a class="footer__mail" href="mailto:ChickNJoy@gmail.com">
            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/></svg>
            <span>ChickNJoy@gmail.com</span>
          </a>
        </nav>
      </div>
    </div>
    <p class="footer__bar">© 2026 Chick n’ Joy</p>
  </footer>

<?php foreach (($page['js'] ?? []) as $js): ?>
  <script src="js/<?= e($js) ?>"></script>
<?php endforeach; ?>
</body>
</html>
