<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$rooms = get_posts([
    'post_type' => 'mews_room',
    'posts_per_page' => 20,
    'meta_key' => '_mews_ordering',
    'orderby' => 'meta_value_num',
    'order' => 'ASC',
    'meta_query' => [
        [
            'key' => '_pl_figma_room',
            'value' => '1',
        ],
    ],
]);
if (!$rooms) {
    $rooms = get_posts(['post_type' => 'mews_room', 'posts_per_page' => 20, 'orderby' => 'title', 'order' => 'ASC']);
}

$included = [
    ['cctv.svg', '24hr CCTV'],
    ['key.svg', 'Keycard access'],
    ['moon.svg', 'No curfew'],
    ['bed.svg', 'Linen included'],
    ['wifi.svg', 'Free WiFi'],
    ['croissant.svg', 'Continental breakfast'],
    ['lock.svg', 'Lockers'],
    ['sparkles.svg', 'Beauty stations'],
    ['beer.svg', 'Bar'],
    ['parking.svg', 'Parking £10/day'],
];
$hang = [
    ['hang-lounge.png', 'the lounge', 'Bay windows, armchairs and a fireplace.'],
    ['hang-bar.png', 'bar + conservatory', 'Pints, quiz nights and live music.'],
    ['hang-reception.png', '24hr reception', 'Under the carved wooden ceiling.'],
    ['hang-facilities.png', 'facilities', 'Clean, bright bathrooms on every floor.'],
];
?>
<section class="pl-photo-hero" style="background-image:url('<?php echo esc_url(pl_figma('rooms-hero.png')); ?>')">
    <div class="pl-wrap">
        <p class="pl-page-hero__kicker">ACCOMMODATION</p>
        <h1>rooms with <em>character</em></h1>
        <p>Fifteen room types, from a 24-bed dorm under the beams to a double ensuite with exposed brick.</p>
    </div>
</section>
<main class="pl-main">
    <div class="pl-wrap">
        <p class="pl-lead">Every stay includes breakfast, linen, free WiFi and a locker. Dorm prices are per bed, per night; private rooms are per room.</p>
        <div class="pl-filters" role="tablist" aria-label="Room filters">
            <button class="pl-filter is-active" type="button" data-filter="all">All</button>
            <button class="pl-filter" type="button" data-filter="private">Private</button>
            <button class="pl-filter" type="button" data-filter="dorms">Dorms</button>
            <button class="pl-filter" type="button" data-filter="female">Female Only</button>
        </div>
        <div class="pl-room-grid pl-room-grid--figma">
            <?php if ($rooms) : ?>
                <?php foreach ($rooms as $room) { pl_render_room_card($room); } ?>
            <?php else : ?>
                <p class="pl-empty">Rooms will appear here after the next Mews sync.</p>
            <?php endif; ?>
        </div>
    </div>
    <section class="pl-included">
        <div class="pl-wrap">
            <h2>included with <em>every stay</em></h2>
            <div class="pl-included__grid">
                <?php foreach ($included as $item) : ?>
                    <div class="pl-included__item">
                        <?php if (pl_icon($item[0])) : ?><img src="<?php echo esc_url(pl_icon($item[0])); ?>" alt=""><?php endif; ?>
                        <span><?php echo esc_html($item[1]); ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="pl-hang">
        <div class="pl-wrap">
            <h2>room to <em>hang out</em></h2>
            <p>Most of the fun happens outside your room.</p>
            <div class="pl-hang__grid">
                <?php foreach ($hang as $card) : ?>
                    <a class="pl-hang__card" href="<?php echo esc_url(home_url('/gallery/')); ?>">
                        <img src="<?php echo esc_url(pl_figma($card[0])); ?>" alt="">
                        <span>
                            <strong><?php echo esc_html($card[1]); ?></strong>
                            <small><?php echo esc_html($card[2]); ?></small>
                        </span>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
