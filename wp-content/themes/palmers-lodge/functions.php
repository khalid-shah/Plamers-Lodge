<?php

if (!defined('ABSPATH')) {
    exit;
}

define('PL_THEME_VERSION', '1.2.6');
define('PL_THEME_DIR', get_template_directory());
define('PL_THEME_URI', get_template_directory_uri());

require_once PL_THEME_DIR . '/inc/template-tags.php';
require_once PL_THEME_DIR . '/inc/content.php';
require_once PL_THEME_DIR . '/inc/seed.php';

add_action('after_setup_theme', static function (): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('elementor');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script']);
    register_nav_menus([
        'primary' => 'Primary',
        'footer' => 'Footer',
    ]);
});

add_action('wp_enqueue_scripts', static function (): void {
    wp_enqueue_style(
        'palmers-lodge-fonts',
        'https://fonts.googleapis.com/css2?family=Archivo:wght@700;800&family=Caveat:wght@600;700&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&display=swap',
        [],
        null
    );
    wp_enqueue_style('palmers-lodge', PL_THEME_URI . '/assets/css/theme.css', ['palmers-lodge-fonts'], PL_THEME_VERSION);
    wp_enqueue_script('palmers-lodge', PL_THEME_URI . '/assets/js/theme.js', [], PL_THEME_VERSION, true);
});

add_action('elementor/theme/register_locations', static function ($manager): void {
    if (method_exists($manager, 'register_all_core_location')) {
        $manager->register_all_core_location();
    }
});

add_action('init', static function (): void {
    add_rewrite_rule('^offers/([^/]+)/?$', 'index.php?pagename=offers&pl_offer=$matches[1]', 'top');
    add_rewrite_rule('^blog/([^/]+)/?$', 'index.php?name=$matches[1]', 'top');
    add_rewrite_rule('^the-building/?$', 'index.php?pagename=about', 'top');
});

add_filter('query_vars', static function (array $vars): array {
    $vars[] = 'pl_offer';
    return $vars;
});

add_action('after_switch_theme', static function (): void {
    if (function_exists('pl_seed_demo_events')) {
        pl_seed_demo_events();
    }
    flush_rewrite_rules();
});

add_action('init', static function (): void {
    if (function_exists('pl_seed_demo_events')) {
        pl_seed_demo_events();
    }
}, 20);
