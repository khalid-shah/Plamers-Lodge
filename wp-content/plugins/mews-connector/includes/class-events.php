<?php

if (!defined('ABSPATH')) {
    exit;
}

function mews_connector_register_event_cpt(): void
{
    register_post_type('pl_event', [
        'labels' => [
            'name' => 'Events',
            'singular_name' => 'Event',
            'add_new_item' => 'Add event',
            'edit_item' => 'Edit event',
        ],
        'public' => true,
        'show_in_rest' => true,
        'menu_icon' => 'dashicons-calendar-alt',
        'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
        'has_archive' => true,
        'rewrite' => ['slug' => 'events', 'with_front' => false],
    ]);

    register_taxonomy('pl_event_category', 'pl_event', [
        'labels' => [
            'name' => 'Event categories',
            'singular_name' => 'Event category',
        ],
        'public' => true,
        'show_in_rest' => true,
        'hierarchical' => true,
        'rewrite' => ['slug' => 'event-category'],
    ]);
}

class Mews_Connector_Events
{
    public static function init(): void
    {
        add_action('init', 'mews_connector_register_event_cpt');
        add_action('init', [self::class, 'ensure_terms']);
        add_action('add_meta_boxes', [self::class, 'metaboxes']);
        add_action('save_post_pl_event', [self::class, 'save_meta']);
        add_action('pre_get_posts', [self::class, 'archive_query']);
    }

    public static function ensure_terms(): void
    {
        $terms = [
            'weekly' => 'Weekly',
            'music' => 'Music',
            'nights-out' => 'Nights out',
            'food' => 'Food',
        ];
        foreach ($terms as $slug => $name) {
            if (!term_exists($slug, 'pl_event_category')) {
                wp_insert_term($name, 'pl_event_category', ['slug' => $slug]);
            }
        }
    }

    public static function metaboxes(): void
    {
        add_meta_box('pl_event_details', 'Event details', [self::class, 'render_metabox'], 'pl_event', 'normal', 'high');
    }

    public static function render_metabox(WP_Post $post): void
    {
        wp_nonce_field('pl_event_meta', 'pl_event_meta_nonce');
        $start = (string) get_post_meta($post->ID, '_pl_event_start', true);
        $end = (string) get_post_meta($post->ID, '_pl_event_end', true);
        $venue = (string) get_post_meta($post->ID, '_pl_event_venue', true);
        $url = (string) get_post_meta($post->ID, '_pl_event_url', true);
        $property_id = (int) get_post_meta($post->ID, '_pl_event_property_id', true);
        $service_id = (int) get_post_meta($post->ID, '_pl_event_service_id', true);
        $featured = (int) get_post_meta($post->ID, '_pl_event_featured', true);
        $properties = get_posts(['post_type' => 'mews_property', 'posts_per_page' => 100, 'orderby' => 'title', 'order' => 'ASC']);
        $services = get_posts(['post_type' => 'mews_service', 'posts_per_page' => 200, 'orderby' => 'title', 'order' => 'ASC']);
        ?>
        <p><label>Start<br><input type="datetime-local" name="pl_event_start" value="<?php echo esc_attr($start); ?>"></label></p>
        <p><label>End<br><input type="datetime-local" name="pl_event_end" value="<?php echo esc_attr($end); ?>"></label></p>
        <p><label>Venue<br><input class="widefat" type="text" name="pl_event_venue" value="<?php echo esc_attr($venue); ?>"></label></p>
        <p><label>Booking / info URL<br><input class="widefat" type="url" name="pl_event_url" value="<?php echo esc_attr($url); ?>"></label></p>
        <p><label>Property<br>
            <select name="pl_event_property_id">
                <option value="0">None</option>
                <?php foreach ($properties as $property) : ?>
                    <option value="<?php echo (int) $property->ID; ?>" <?php selected($property_id, $property->ID); ?>><?php echo esc_html($property->post_title); ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <p><label>Optional Mews service<br>
            <select name="pl_event_service_id">
                <option value="0">None</option>
                <?php foreach ($services as $service) : ?>
                    <option value="<?php echo (int) $service->ID; ?>" <?php selected($service_id, $service->ID); ?>><?php echo esc_html($service->post_title); ?></option>
                <?php endforeach; ?>
            </select>
        </label></p>
        <p><label><input type="checkbox" name="pl_event_featured" value="1" <?php checked($featured, 1); ?>> Featured event</label></p>
        <p class="description">Public events are managed in WordPress. They are not created from Mews webhooks or availability blocks.</p>
        <?php
    }

    public static function save_meta(int $post_id): void
    {
        if (!isset($_POST['pl_event_meta_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['pl_event_meta_nonce'])), 'pl_event_meta')) {
            return;
        }
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return;
        }

        update_post_meta($post_id, '_pl_event_start', sanitize_text_field(wp_unslash($_POST['pl_event_start'] ?? '')));
        update_post_meta($post_id, '_pl_event_end', sanitize_text_field(wp_unslash($_POST['pl_event_end'] ?? '')));
        update_post_meta($post_id, '_pl_event_venue', sanitize_text_field(wp_unslash($_POST['pl_event_venue'] ?? '')));
        update_post_meta($post_id, '_pl_event_url', esc_url_raw(wp_unslash($_POST['pl_event_url'] ?? '')));
        update_post_meta($post_id, '_pl_event_property_id', (int) ($_POST['pl_event_property_id'] ?? 0));
        update_post_meta($post_id, '_pl_event_service_id', (int) ($_POST['pl_event_service_id'] ?? 0));
        update_post_meta($post_id, '_pl_event_featured', empty($_POST['pl_event_featured']) ? 0 : 1);
    }

    public static function archive_query(WP_Query $query): void
    {
        if (is_admin() || !$query->is_main_query() || !$query->is_post_type_archive('pl_event')) {
            return;
        }

        $query->set('posts_per_page', 7);
        $query->set('meta_key', '_pl_event_start');
        $query->set('orderby', 'meta_value');
        $query->set('order', 'ASC');

        $category = isset($_GET['event_cat']) ? sanitize_title(wp_unslash($_GET['event_cat'])) : '';
        if ($category && $category !== 'all') {
            $query->set('tax_query', [
                [
                    'taxonomy' => 'pl_event_category',
                    'field' => 'slug',
                    'terms' => $category,
                ],
            ]);
        }
    }
}

function pl_event_meta(int $post_id): array
{
    $start = (string) get_post_meta($post_id, '_pl_event_start', true);
    $timestamp = $start ? strtotime($start) : false;
    return [
        'start' => $start,
        'end' => (string) get_post_meta($post_id, '_pl_event_end', true),
        'venue' => (string) get_post_meta($post_id, '_pl_event_venue', true),
        'url' => (string) get_post_meta($post_id, '_pl_event_url', true),
        'property_id' => (int) get_post_meta($post_id, '_pl_event_property_id', true),
        'service_id' => (int) get_post_meta($post_id, '_pl_event_service_id', true),
        'featured' => (int) get_post_meta($post_id, '_pl_event_featured', true),
        'day' => $timestamp ? date_i18n('d', $timestamp) : '',
        'month' => $timestamp ? strtoupper(date_i18n('M', $timestamp)) : '',
        'weekday' => $timestamp ? strtoupper(date_i18n('D', $timestamp)) : '',
        'time' => $timestamp ? date_i18n('g:ia', $timestamp) : '',
    ];
}
