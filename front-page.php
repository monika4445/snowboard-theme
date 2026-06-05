<?php
get_header();
?>

<section class="hero" style="background-image: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero.png');">
    <div class="hero__content">
        <h1 class="hero__title">
            Premium Snowboards
        </h1>

        <p class="hero__subtitle">
            Built for riders. Designed for performance.
        </p>

        <a
            href="<?php echo get_permalink(wc_get_page_id('shop')); ?>"
            class="hero__btn"
        >
            Shop Collection
        </a>
    </div>
</section>

<section class="featured-products woo-main">

    <h2>Featured Snowboards</h2>

    <?php
    echo do_shortcode(
        '[products limit="3" columns="3"]'
    );
    ?>

</section>

<?php
get_footer();