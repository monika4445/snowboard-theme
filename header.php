<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
  <div class="site-header__inner">
    <a href="<?php echo home_url('/'); ?>" class="site-header__logo">
      <?php bloginfo('name'); ?>
    </a>
    <nav class="site-header__nav">
        <?php wp_nav_menu(['theme_location' => 'primary']); ?>
    </nav>
    <button class="nav-toggle" aria-label="Toggle menu">
      <span></span><span></span><span></span>
    </button>
    <a href="<?php echo wc_get_cart_url(); ?>" class="site-header__cart">
      🛒
      <?php if (WC()->cart->get_cart_contents_count() > 0) : ?>
        <span class="cart-count"><?php echo WC()->cart->get_cart_contents_count(); ?></span>
      <?php endif; ?>
    </a>
  </div>
</header>