<footer class="site-footer">
  <div class="site-footer__inner">
    <div>
      <a href="<?php echo home_url('/'); ?>" class="site-footer__logo">
        <?php bloginfo('name'); ?>
      </a>
      <p class="site-footer__tagline">Built for the mountain. Designed for performance.</p>
    </div>
    <div>
      <h4 class="site-footer__col-title">Shop</h4>
      <ul class="site-footer__links">
        <li><a href="<?php echo get_permalink(wc_get_page_id('shop')); ?>">All Boards</a></li>
        <li><a href="#">New Arrivals</a></li>
        <li><a href="#">Sale</a></li>
      </ul>
    </div>
    <div>
      <h4 class="site-footer__col-title">Support</h4>
      <ul class="site-footer__links">
        <li><a href="#">FAQ</a></li>
        <li><a href="#">Shipping & Returns</a></li>
        <li><a href="#">Contact Us</a></li>
      </ul>
    </div>
  </div>
  <div class="site-footer__bottom">
    <p>© <?php echo date('Y'); ?> <?php bloginfo('name'); ?>. All rights reserved.</p>
    <p>Built with WordPress & WooCommerce</p>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>