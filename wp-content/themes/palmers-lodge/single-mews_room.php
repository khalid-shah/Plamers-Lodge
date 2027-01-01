<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
the_post();
$id = get_the_ID();
$kicker = (string) get_post_meta($id, '_pl_room_kicker', true);
$sleeps = (string) get_post_meta($id, '_pl_room_sleeps', true);
$price = (string) get_post_meta($id, '_pl_room_price', true);
$unit = (string) get_post_meta($id, '_pl_room_unit', true);
$badge = (string) get_post_meta($id, '_pl_room_badge', true);
$filter = (string) get_post_meta($id, '_pl_room_filter', true);
$is_dorm = $filter !== 'private';
$gallery = $is_dorm
    ? ['04ecd43a9e3076db.png', 'd968c7b95719553d.png', 'd72bc33c78f43747.png', '36f604bbd629db6c.png', 'e703b9283c5254fd.png']
    : ['c1dd48c4b4f7c9d6.png', 'ca122a7f869692cc.png'];
$main = pl_room_image_url($id);
$amenities = $is_dorm
    ? ['Privacy curtain', 'Lockers', 'Bedside plugs', 'Shared bathroom', 'Free WiFi', 'Linen included', 'Breakfast']
    : ['Ensuite', 'Reading light', 'Free WiFi', 'Linen included', 'Breakfast'];
$related = get_posts([
    'post_type' => 'mews_room',
    'posts_per_page' => 3,
    'post__not_in' => [$id],
    'meta_key' => '_mews_ordering',
    'orderby' => 'meta_value_num',
    'order' => 'ASC',
    'meta_query' => [
        [
            'key' => '_pl_figma_room',
            'value' => '1',
        ],
        [
            'key' => '_pl_room_filter',
            'value' => $filter !== '' ? $filter : 'private',
        ],
    ],
]);
?>
<main class="pl-room-detail">
    <div class="pl-wrap">
        <a class="pl-back pl-back--dark" href="<?php echo esc_url(get_post_type_archive_link('mews_room')); ?>">← All rooms</a>
        <div class="pl-room-gallery">
            <img class="pl-room-gallery__main" src="<?php echo esc_url($main); ?>" alt="">
            <img src="<?php echo esc_url(pl_figma($gallery[1] ?? $gallery[0])); ?>" alt="">
            <span class="pl-photos-btn"><?php echo esc_html((string) count($gallery)); ?> photos</span>
        </div>
        <div class="pl-room-body">
            <div>
                <?php if ($kicker) : ?><p class="pl-kicker"><?php echo esc_html($kicker); ?></p><?php endif; ?>
                <h1><?php the_title(); ?></h1>
                <p class="pl-meta">
                    <?php if ($sleeps) : ?><span>Sleeps <?php echo esc_html($sleeps); ?></span><?php endif; ?>
                    <?php if ($badge) : ?><span class="pl-room-flag pl-room-flag--inline"><?php echo esc_html($badge); ?></span><?php endif; ?>
                </p>
                <p><?php echo esc_html(get_the_excerpt() ?: wp_strip_all_tags(get_the_content())); ?></p>
                <h2>in the room</h2>
                <ul class="pl-amenity-pills">
                    <?php foreach ($amenities as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
                </ul>
            </div>
            <aside class="pl-book-panel">
                <p class="pl-book-panel__from">from</p>
                <p class="pl-book-panel__price"><?php echo esc_html($price); ?></p>
                <p><?php echo esc_html($is_dorm ? 'per bed / night' : 'per room / night'); ?></p>
                <p class="pl-kicker"><?php echo esc_html(strtoupper(get_the_title())); ?></p>
                <form class="pl-book-panel__form" action="<?php echo esc_url(home_url('/contact/')); ?>" method="get">
                    <label>Check-in <input type="date" name="checkin"></label>
                    <label>Check-out <input type="date" name="checkout"></label>
                    <label><?php echo $is_dorm ? 'Beds' : 'Guests'; ?> <input type="number" min="1" value="1" name="guests"></label>
                    <button class="pl-book" type="submit">Book Now</button>
                </form>
                <p class="pl-book-panel__note">BEST RATE GUARANTEED</p>
            </aside>
        </div>
    </div>
    <section class="pl-wrap pl-related">
        <h2>you might <em>also like</em></h2>
        <div class="pl-room-grid">
            <?php foreach ($related as $room) { pl_render_room_card($room); } ?>
        </div>
    </section>
</main>
<?php
get_footer();
