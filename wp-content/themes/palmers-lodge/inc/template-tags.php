<?php

if (!defined('ABSPATH')) {
    exit;
}

function pl_asset(string $file): string
{
    return PL_THEME_URI . '/assets/images/' . ltrim($file, '/');
}

function pl_event_image_url(int $post_id): string
{
    $thumb = get_the_post_thumbnail_url($post_id, 'large');
    if ($thumb) {
        return $thumb;
    }
    $fallback = (string) get_post_meta($post_id, '_pl_event_image', true);
    if ($fallback !== '') {
        if (str_contains($fallback, '/')) {
            return pl_asset($fallback);
        }
        if (str_ends_with($fallback, '.png') || str_ends_with($fallback, '.jpg')) {
            $figma = PL_THEME_DIR . '/assets/images/figma/' . $fallback;
            if (is_readable($figma)) {
                return pl_figma($fallback);
            }
        }
        return pl_asset($fallback);
    }
    return pl_figma('94f028c38f64d776.png');
}

function pl_room_image_url(int $post_id): string
{
    $thumb = get_the_post_thumbnail_url($post_id, 'large');
    if ($thumb) {
        return $thumb;
    }
    $fallback = (string) get_post_meta($post_id, '_pl_room_image', true);
    if ($fallback !== '') {
        $figma = PL_THEME_DIR . '/assets/images/figma/' . $fallback;
        if (is_readable($figma)) {
            return pl_figma($fallback);
        }
        return pl_asset($fallback);
    }
    return pl_figma('c6464e3e441df592.png');
}

function pl_event_display_meta(int $post_id): array
{
    $meta = function_exists('pl_event_meta') ? pl_event_meta($post_id) : [];
    $weekday = (string) get_post_meta($post_id, '_pl_event_label_weekday', true);
    $day = (string) get_post_meta($post_id, '_pl_event_label_day', true);
    $month = (string) get_post_meta($post_id, '_pl_event_label_month', true);
    $time = (string) get_post_meta($post_id, '_pl_event_label_time', true);
    if ($weekday !== '') {
        $meta['weekday'] = $weekday;
    }
    if ($day !== '') {
        $meta['day'] = $day;
    }
    if ($month !== '') {
        $meta['month'] = $month;
    }
    if ($time !== '') {
        $meta['time'] = $time;
    }
    return $meta;
}

function pl_render_event_card(WP_Post $event, bool $featured = false): void
{
    $meta = pl_event_display_meta($event->ID);
    $terms = get_the_terms($event->ID, 'pl_event_category');
    $label = ($terms && !is_wp_error($terms)) ? $terms[0]->name : 'Events';
    $classes = $featured ? 'pl-event-card is-featured' : 'pl-event-card';
    ?>
    <article class="<?php echo esc_attr($classes); ?>">
        <a class="pl-event-card__media" href="<?php echo esc_url(get_permalink($event)); ?>">
            <img src="<?php echo esc_url(pl_event_image_url($event->ID)); ?>" alt="<?php echo esc_attr(get_the_title($event)); ?>">
            <?php if (!empty($meta['day'])) : ?>
                <span class="pl-date-badge">
                    <span><?php echo esc_html($meta['weekday']); ?></span>
                    <strong><?php echo esc_html($meta['day']); ?></strong>
                    <span><?php echo esc_html($meta['month']); ?></span>
                </span>
            <?php endif; ?>
        </a>
        <div class="pl-event-card__body">
            <p class="pl-kicker"><?php echo esc_html($label); ?></p>
            <h3><a href="<?php echo esc_url(get_permalink($event)); ?>"><?php echo esc_html(get_the_title($event)); ?></a></h3>
            <p class="pl-meta">
                <?php if (!empty($meta['time'])) : ?><span><?php echo esc_html($meta['time']); ?></span><?php endif; ?>
                <?php if (!empty($meta['venue'])) : ?><span><?php echo esc_html($meta['venue']); ?></span><?php endif; ?>
            </p>
            <p><?php echo esc_html(get_the_excerpt($event)); ?></p>
            <a class="pl-text-link" href="<?php echo esc_url(get_permalink($event)); ?>">event details →</a>
        </div>
    </article>
    <?php
}

function pl_render_room_card(WP_Post $room): void
{
    $capacity = (string) get_post_meta($room->ID, '_pl_room_sleeps', true);
    if ($capacity === '') {
        $n = (int) get_post_meta($room->ID, '_mews_capacity', true);
        $capacity = $n ? '1 to ' . $n : '';
    }
    $price = (string) get_post_meta($room->ID, '_pl_room_price', true);
    $kicker = (string) get_post_meta($room->ID, '_pl_room_kicker', true);
    $unit = (string) get_post_meta($room->ID, '_pl_room_unit', true);
    $badge = (string) get_post_meta($room->ID, '_pl_room_badge', true);
    $filter = (string) get_post_meta($room->ID, '_pl_room_filter', true);
    ?>
    <article class="pl-room-card" data-filter="<?php echo esc_attr($filter); ?>">
        <a class="pl-room-card__media" href="<?php echo esc_url(get_permalink($room)); ?>">
            <img src="<?php echo esc_url(pl_room_image_url($room->ID)); ?>" alt="<?php echo esc_attr(get_the_title($room)); ?>">
            <?php if ($badge !== '') : ?><span class="pl-room-flag"><?php echo esc_html($badge); ?></span><?php endif; ?>
            <?php if ($price !== '') : ?>
                <span class="pl-price-badge"><small>from</small><strong><?php echo esc_html($price); ?></strong><small><?php echo esc_html($unit !== '' ? $unit : '/ night'); ?></small></span>
            <?php endif; ?>
        </a>
        <div class="pl-room-card__body">
            <?php if ($kicker !== '') : ?><p class="pl-kicker"><?php echo esc_html($kicker); ?></p><?php endif; ?>
            <h3><a href="<?php echo esc_url(get_permalink($room)); ?>"><?php echo esc_html(get_the_title($room)); ?></a></h3>
            <?php if ($capacity !== '') : ?><p class="pl-meta"><span>Sleeps <?php echo esc_html($capacity); ?></span></p><?php endif; ?>
            <p><?php echo esc_html(get_the_excerpt($room)); ?></p>
            <div class="pl-room-card__actions">
                <a class="pl-text-link" href="<?php echo esc_url(get_permalink($room)); ?>">details →</a>
                <a class="pl-book" href="<?php echo esc_url(get_permalink($room)); ?>">Book</a>
            </div>
        </div>
    </article>
    <?php
}

function pl_nav_fallback(): void
{
    $items = [
        'Rooms' => home_url('/rooms/'),
        'Location' => home_url('/location/'),
        'Events' => home_url('/events/'),
        'Offers' => home_url('/offers/'),
        'Groups' => home_url('/groups/'),
        'Blog' => home_url('/blog/'),
        'FAQs' => home_url('/faqs/'),
        'Contact' => home_url('/contact/'),
    ];
    echo '<ul class="pl-nav">';
    foreach ($items as $label => $url) {
        echo '<li><a href="' . esc_url($url) . '">' . esc_html($label) . '</a></li>';
    }
    echo '</ul>';
}

function pl_page_hero(string $kicker, string $title, string $script, string $copy = '', string $mod = ''): void
{
    ?>
    <section class="pl-page-hero<?php echo $mod !== '' ? ' ' . esc_attr($mod) : ''; ?>">
        <div class="pl-wrap">
            <?php if ($kicker !== '') : ?><p class="pl-page-hero__kicker"><?php echo esc_html($kicker); ?></p><?php endif; ?>
            <h1><?php echo esc_html($title); ?> <em><?php echo esc_html($script); ?></em></h1>
            <?php if ($copy !== '') : ?><p><?php echo esc_html($copy); ?></p><?php endif; ?>
        </div>
    </section>
    <?php
}
