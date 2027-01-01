<?php

if (!defined('ABSPATH')) {
    exit;
}

function mews_connector_register_cpts(): void
{
    register_post_type('mews_property', [
        'labels' => [
            'name' => 'Properties',
            'singular_name' => 'Property',
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-building',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'properties'],
    ]);

    register_post_type('mews_service', [
        'labels' => [
            'name' => 'Mews Services',
            'singular_name' => 'Mews Service',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-clipboard',
        'supports' => ['title', 'editor', 'custom-fields'],
    ]);

    register_post_type('mews_room', [
        'labels' => [
            'name' => 'Rooms',
            'singular_name' => 'Room',
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-admin-home',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'rooms'],
    ]);

    register_post_type('mews_product', [
        'labels' => [
            'name' => 'Mews Products',
            'singular_name' => 'Mews Product',
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'supports' => ['title', 'editor', 'custom-fields'],
    ]);
}

add_action('init', 'mews_connector_register_cpts');
