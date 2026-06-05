<?php
defined('ABSPATH') || exit;

get_header();
?>

<main class="woo-main">

<?php woocommerce_breadcrumb(); ?>

<header class="shop-header">
    <h1><?php woocommerce_page_title(); ?></h1>
</header>

<?php woocommerce_content(); ?>

</main>

<?php get_footer(); ?>