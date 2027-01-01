<?php

if (!defined('ABSPATH')) {
    exit;
}

function pl_upsert_page(string $slug, string $title): int
{
    $page = get_page_by_path($slug);
    if ($page) {
        return (int) $page->ID;
    }
    return (int) wp_insert_post([
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_name' => $slug,
        'post_content' => '',
    ]);
}

function pl_seed_demo_events(): void
{
    $pages = [
        'rooms' => 'Rooms',
        'location' => 'Location',
        'offers' => 'Offers',
        'groups' => 'Groups',
        'blog' => 'Blog',
        'faqs' => 'FAQs',
        'contact' => 'Contact',
        'gallery' => 'Gallery',
        'about' => 'The building',
    ];
    foreach ($pages as $slug => $title) {
        pl_upsert_page($slug, $title);
    }

    $property_id = 0;
    $properties = get_posts(['post_type' => 'mews_property', 'posts_per_page' => 1]);
    if ($properties) {
        $property_id = (int) $properties[0]->ID;
    } else {
        $property_id = wp_insert_post([
            'post_type' => 'mews_property',
            'post_status' => 'publish',
            'post_title' => 'Palmers Lodge Swiss Cottage',
            'post_content' => '40 College Crescent, Swiss Cottage, London NW3 5LB',
        ]);
        update_post_meta($property_id, '_mews_address', '40 College Crescent, Swiss Cottage, London NW3 5LB');
        update_post_meta($property_id, '_mews_phone', '+44 (0)20 7483 0000');
        update_post_meta($property_id, '_mews_email', 'hello@palmerslodge.com');
    }

    foreach (pl_rooms_catalog() as $index => $room) {
        $existing = get_page_by_path($room[0], OBJECT, 'mews_room');
        $id = $existing ? (int) $existing->ID : 0;
        $payload = [
            'post_type' => 'mews_room',
            'post_status' => 'publish',
            'post_title' => $room[1],
            'post_name' => $room[0],
            'post_excerpt' => $room[7],
            'post_content' => $room[7],
        ];
        if ($id) {
            $payload['ID'] = $id;
            wp_update_post($payload);
        } else {
            $id = (int) wp_insert_post($payload);
        }
        update_post_meta($id, '_pl_room_image', $room[8]);
        update_post_meta($id, '_pl_room_price', $room[5]);
        update_post_meta($id, '_pl_room_unit', $room[6]);
        update_post_meta($id, '_pl_room_kicker', $room[2]);
        update_post_meta($id, '_pl_room_filter', $room[3]);
        update_post_meta($id, '_pl_room_sleeps', $room[4]);
        update_post_meta($id, '_pl_room_badge', $room[9]);
        update_post_meta($id, '_mews_capacity', (int) preg_replace('/\D+/', '', substr($room[4], strrpos($room[4], ' ') ?: 0)));
        update_post_meta($id, '_mews_property_id', $property_id);
        update_post_meta($id, '_mews_ordering', $index);
        update_post_meta($id, '_pl_seed_room', 1);
        update_post_meta($id, '_pl_figma_room', 1);
    }

    $legacy = get_posts([
        'post_type' => 'mews_room',
        'posts_per_page' => 50,
        'meta_query' => [
            [
                'key' => '_pl_figma_room',
                'compare' => 'NOT EXISTS',
            ],
        ],
    ]);
    foreach ($legacy as $room) {
        wp_update_post(['ID' => $room->ID, 'post_status' => 'draft']);
    }

    $events = [
        ['Pub quiz', 'weekly', '2026-11-10 20:00:00', '2026-11-10 22:00:00', 'the bar', 'Teams of up to six. Winners drink free.', '94f028c38f64d776.png', true, 'Teams of up to six. Winners drink free.', 'MON', '10', 'NOV', '8pm – 10pm'],
        ['Live acoustic', 'music', '2026-11-12 21:00:00', '2026-11-12 22:00:00', 'the bar', 'Local acts, no cover charge.', 'cdf191c25b9d3491.png', false, '', 'WED', '12', 'NOV', '9pm'],
        ['Camden pub crawl', 'nights-out', '2026-11-13 19:00:00', '2026-11-13 21:30:00', 'meet at reception', 'We walk to Camden together and hit four bars.', 'd8f8d2fb1043467f.png', false, '', 'THU', '13', 'NOV', '7pm'],
        ['Karaoke night', 'nights-out', '2026-11-14 21:00:00', '2026-11-14 23:59:00', 'the bar', 'Grab the mic. Prizes for the bravest.', 'a0df02cd8d2c9bf5.png', false, 'Grab the mic. Prizes for the bravest. Free entry for guests; locals welcome.', 'FRI', '14', 'NOV', '9pm – late'],
        ['Saturday sessions', 'music', '2026-11-15 20:00:00', '2026-11-15 23:00:00', 'the bar', 'Two-piece covers band, requests welcome.', 'eba3b6b473ace5c4.png', false, '', 'SAT', '15', 'NOV', '8pm'],
        ['Sunday social', 'food', '2026-11-16 14:00:00', '2026-11-16 18:00:00', 'the lounge', 'Board games, a roast and a slow afternoon.', '33c3edb62ff164bb.png', false, '', 'SUN', '16', 'NOV', '2pm – 6pm'],
        ['Open mic', 'music', '2026-11-18 18:00:00', '2026-11-18 21:00:00', 'the bar', 'Sign up at the bar. Five minutes each.', '3909c0eb676c6971.png', false, '', 'TUE', '18', 'NOV', '8pm'],
    ];

    foreach ($events as $event) {
        $existing = get_page_by_title($event[0], OBJECT, 'pl_event');
        $id = $existing ? (int) $existing->ID : 0;
        $payload = [
            'post_type' => 'pl_event',
            'post_status' => 'publish',
            'post_title' => $event[0],
            'post_excerpt' => $event[5],
            'post_content' => $event[8] !== '' ? $event[8] : $event[5],
        ];
        if ($id) {
            $payload['ID'] = $id;
            wp_update_post($payload);
        } else {
            $id = (int) wp_insert_post($payload);
        }
        if (taxonomy_exists('pl_event_category')) {
            wp_set_object_terms($id, $event[1], 'pl_event_category');
        }
        update_post_meta($id, '_pl_event_start', $event[2]);
        update_post_meta($id, '_pl_event_end', $event[3]);
        update_post_meta($id, '_pl_event_venue', $event[4]);
        update_post_meta($id, '_pl_event_property_id', $property_id);
        update_post_meta($id, '_pl_event_featured', $event[7] ? 1 : 0);
        update_post_meta($id, '_pl_event_image', $event[6]);
        update_post_meta($id, '_pl_event_url', home_url('/contact/'));
        update_post_meta($id, '_pl_event_label_weekday', $event[9]);
        update_post_meta($id, '_pl_event_label_day', $event[10]);
        update_post_meta($id, '_pl_event_label_month', $event[11]);
        update_post_meta($id, '_pl_event_label_time', $event[12]);
        if ($event[0] === 'Karaoke night') {
            update_post_meta($id, '_pl_event_featured_detail', 1);
        }
    }

    $encore = get_page_by_title('Monday quiz encore', OBJECT, 'pl_event');
    if ($encore) {
        wp_update_post(['ID' => $encore->ID, 'post_status' => 'draft']);
    }

    foreach (pl_blog_catalog() as $post) {
        $existing = get_page_by_path($post[0], OBJECT, 'post');
        $content = $post[0] === 'inside-our-victorian-mansion'
            ? "<p>Oak panelling, chandeliers and a suit of armour on the landing. Here is our pick, from the people who work here.</p><p>Placeholder body copy. This block is CMS rich text: paragraphs, headings, lists, quotes and images, edited by the Palmers Lodge team.</p><h2>start on the doorstep</h2><p>College Crescent is a quiet, leafy street two minutes from Swiss Cottage station. Turn left for the market and cafés on Finchley Road; turn right for Primrose Hill.</p><blockquote><p>Ask anyone on reception. We all have a favourite walk.</p><cite>the reception team</cite></blockquote><p>More placeholder copy to show line length and rhythm in a long-form post.</p>"
            : '<p>' . esc_html($post[4]) . '</p><p>Placeholder body copy. This block is CMS rich text: paragraphs, headings, lists, quotes and images, edited by the Palmers Lodge team.</p>';
        $payload = [
            'post_type' => 'post',
            'post_status' => 'publish',
            'post_title' => $post[3],
            'post_name' => $post[0],
            'post_excerpt' => $post[4],
            'post_content' => $content,
            'post_date' => date('Y-m-d H:i:s', strtotime(preg_replace('/\s*·.*$/', '', $post[5]))),
        ];
        if ($existing) {
            $payload['ID'] = (int) $existing->ID;
            wp_update_post($payload);
            $id = (int) $existing->ID;
        } else {
            $id = (int) wp_insert_post($payload);
        }
        update_post_meta($id, '_pl_blog_image', $post[6]);
        update_post_meta($id, '_pl_blog_kicker', $post[1]);
    }

    update_option('pl_demo_seeded', 1, false);
    update_option('pl_figma_seeded', 1, false);
}
