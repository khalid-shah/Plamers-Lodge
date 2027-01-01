<?php
if (!defined('ABSPATH')) {
    exit;
}
$pl_overlay = function_exists('pl_is_overlay_header') ? pl_is_overlay_header() : is_front_page();
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('header')) : ?>
<header class="pl-header<?php echo $pl_overlay ? ' pl-header--home' : ''; ?>">
    <div class="pl-wrap pl-header__inner">
        <a class="pl-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <?php if ($pl_overlay) : ?>
                <img class="pl-logo__home" src="<?php echo esc_url(pl_asset('logo-white-clear.png')); ?>" alt="Palmers Lodge Swiss Cottage">
                <img class="pl-logo__stuck" src="<?php echo esc_url(pl_asset('logo-teal.png')); ?>" alt="">
            <?php else : ?>
                <img src="<?php echo esc_url(pl_asset('logo-teal.png')); ?>" alt="Palmers Lodge Swiss Cottage">
            <?php endif; ?>
        </a>
        <nav class="pl-header__nav" aria-label="Primary">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'pl-nav',
                'fallback_cb' => 'pl_nav_fallback',
            ]);
            ?>
        </nav>
        <a class="pl-book" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book Now</a>
        <button class="pl-menu-toggle" type="button" aria-expanded="false" aria-controls="pl-mobile-nav" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>
<?php endif; ?>
