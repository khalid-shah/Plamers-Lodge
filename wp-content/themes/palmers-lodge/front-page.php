<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$events = get_posts([
    'post_type' => 'pl_event',
    'posts_per_page' => 4,
    'meta_key' => '_pl_event_start',
    'orderby' => 'meta_value',
    'order' => 'ASC',
]);
$featured_event = $events[0] ?? null;
$list_events = array_slice($events, 1);

$rooms = [
    [
        'kicker' => 'Doubles & twins',
        'title' => 'private rooms',
        'sleeps' => 'Sleeps 1 to 3',
        'copy' => 'Doubles and twins, some with ensuite.',
        'price' => '£48',
        'image' => 'home-room-private.jpg',
    ],
    [
        'kicker' => '4 to 6 beds',
        'title' => 'small dorms',
        'sleeps' => 'Sleeps 4 to 6',
        'copy' => 'Curtained bunks in cosy rooms.',
        'price' => '£22',
        'image' => 'home-room-small.jpg',
    ],
    [
        'kicker' => '10 to 24 beds',
        'title' => 'large dorms',
        'sleeps' => 'Sleeps 10 to 24',
        'copy' => 'Our best-value beds, under the beams.',
        'price' => '£18',
        'image' => 'home-room-large.jpg',
    ],
    [
        'kicker' => 'Women only',
        'title' => 'female dorms',
        'sleeps' => 'Sleeps 6 to 12',
        'copy' => 'Four women-only rooms, two ensuite.',
        'price' => '£20',
        'image' => 'home-room-female.jpg',
    ],
];

$amenities = [
    ['safe + secure', '24hr CCTV and keycard access.', 'shield'],
    ['free wifi', 'Fast and free, in every room.', 'wifi'],
    ['bar + breakfast', 'Breakfast every morning, bar till late.', 'cup'],
    ['award winning', 'Rated 8.6 on Hostelworld.', 'award'],
    ['open 24 hours', 'Reception never closes. No curfew.', 'clock'],
    ['huge range of facilities', 'Lounge, conservatory, beauty stations.', 'spark'],
];

$deals = [
    ['-15%', 'stay 3, save 15', 'Book three nights or more direct and save.', 'Direct bookings only. Not valid with other offers.', 'home-deal-stay.jpg'],
    ['-20%', 'midweek saver', 'Sunday to Thursday nights for less.', 'Sun–Thu arrivals. Subject to availability.', 'home-deal-midweek.jpg'],
    ['10% off', 'groups of 10+', 'School trips, teams and birthdays.', 'Min. 10 guests. Group terms apply.', 'home-deal-groups.jpg'],
];

$places = [
    ['camden', 'About 10 min by bus', 'home-explore-camden.jpg'],
    ['abbey road', 'About 15 min walk', 'home-explore-abbey.jpg'],
    ['regent\'s park', 'About 20 min walk', 'home-explore-regents.jpg'],
    ['primrose hill', 'About 15 min walk', 'home-explore-primrose.jpg'],
];

$faqs = [
    ['what time is check-in?', 'From 2pm. Check-out is by 10am.'],
    ['is breakfast included?', 'Yes. Breakfast is included every morning.'],
    ['can I arrive late?', 'Reception is open 24 hours, so late arrivals are fine.'],
    ['is it cheaper to book direct?', 'Direct bookings get the best rate, and selected offers are direct only.'],
    ['is there parking?', 'On-site spaces for £10 a day. Limited, so ask before you arrive.'],
];

$posts = [
    ['the area', 'a local\'s guide to swiss cottage', 'Markets, parks and cheap eats within walking distance.', '12 Oct 2026 · 5 min', 'home-blog-area.jpg'],
    ['the building', 'inside our victorian mansion', 'Oak panelling, chandeliers and a suit of armour on the landing.', '3 Oct 2026 · 6 min', 'home-blog-building.jpg'],
    ['what\'s on', 'open mic is back', 'Every Tuesday in the bar. Here is how to sign up.', '28 Sep 2026 · 2 min', 'home-blog-openmic.jpg'],
];
?>
<section class="pl-home-hero">
    <div class="pl-wrap pl-home-hero__copy">
        <h1>your home<br>in <em>london</em></h1>
        <p>An award-winning boutique hostel in a Victorian mansion in Swiss Cottage.</p>
        <span class="pl-home-hero__price"><small>from</small><strong>£18</strong><small>a night</small></span>
    </div>
</section>

<section class="pl-bookbar-wrap">
    <form class="pl-wrap pl-bookbar" action="<?php echo esc_url(home_url('/rooms/')); ?>" method="get">
        <label>
            <span>Check-in</span>
            <input type="date" name="checkin" aria-label="Check-in">
        </label>
        <label>
            <span>Check-out</span>
            <input type="date" name="checkout" aria-label="Check-out">
        </label>
        <label>
            <span>Guests</span>
            <select name="guests" aria-label="Guests">
                <option>1 guest</option>
                <option selected>2 guests</option>
                <option>3 guests</option>
                <option>4 guests</option>
                <option>5+ guests</option>
            </select>
        </label>
        <label>
            <span>Room type</span>
            <select name="room_type" aria-label="Room type">
                <option>Any room</option>
                <option>Private rooms</option>
                <option>Small dorms</option>
                <option>Large dorms</option>
                <option>Female dorms</option>
            </select>
        </label>
        <button class="pl-book" type="submit">Book Now</button>
        <p class="pl-bookbar__note">Best rate guaranteed</p>
    </form>
</section>

<section class="pl-legendary">
    <div class="pl-wrap pl-legendary__grid">
        <div>
            <p class="pl-kicker pl-kicker--plain">Swiss Cottage · NW3</p>
            <h2>a legendary<br>building,<br><em>a boutique hostel</em></h2>
            <p>Red brick outside, oak panelling and a red-carpet staircase inside. Ten dorms, five private rooms, a bar downstairs and Camden ten minutes away.</p>
            <a class="pl-text-link" href="<?php echo esc_url(home_url('/location/')); ?>">the building’s story →</a>
        </div>
        <div class="pl-scores">
            <div class="pl-score pl-score--teal"><strong>8.4</strong><span>guest score</span><small>Booking.com</small></div>
            <div class="pl-score pl-score--light"><strong>4.2</strong><span>guest rating</span><small>Google</small></div>
            <div class="pl-score pl-score--teal"><strong>8.1</strong><span>guest rating</span><small>Hostelworld</small></div>
            <div class="pl-score pl-score--price"><small>from</small><strong>£18</strong><small>a night</small></div>
        </div>
    </div>
</section>

<section class="pl-home-events">
    <div class="pl-wrap">
        <div class="pl-section-head pl-section-head--light">
            <h2>events at <em>palmer’s</em></h2>
            <a class="pl-text-link" href="<?php echo esc_url(get_post_type_archive_link('pl_event')); ?>">all events →</a>
        </div>
        <div class="pl-home-events__grid">
            <a class="pl-home-events__photo" href="<?php echo esc_url($featured_event ? get_permalink($featured_event) : get_post_type_archive_link('pl_event')); ?>">
                <img src="<?php echo esc_url(pl_asset('home-event.jpg')); ?>" alt="Karaoke night at Palmers Lodge">
            </a>
            <div class="pl-home-events__list">
                <?php if ($featured_event) : ?>
                    <?php
                    $rows = array_merge([$featured_event], $list_events);
                    foreach ($rows as $event) :
                        $meta = function_exists('pl_event_display_meta') ? pl_event_display_meta($event->ID) : (function_exists('pl_event_meta') ? pl_event_meta($event->ID) : []);
                        ?>
                        <a class="pl-home-event" href="<?php echo esc_url(get_permalink($event)); ?>">
                            <span class="pl-home-event__date">
                                <span><?php echo esc_html($meta['weekday'] ?? ''); ?></span>
                                <strong><?php echo esc_html($meta['day'] ?? ''); ?></strong>
                                <span><?php echo esc_html($meta['month'] ?? ''); ?></span>
                            </span>
                            <span class="pl-home-event__body">
                                <strong><?php echo esc_html(get_the_title($event)); ?></strong>
                                <span class="pl-meta">
                                    <?php if (!empty($meta['time'])) : ?><span><?php echo esc_html($meta['time']); ?><?php echo (empty(get_post_meta($event->ID, '_pl_event_label_time', true)) && !empty($meta['end'])) ? ' – ' . esc_html(date_i18n('g:ia', strtotime($meta['end']))) : ''; ?></span><?php endif; ?>
                                    <?php if (!empty($meta['venue'])) : ?><span><?php echo esc_html($meta['venue']); ?></span><?php endif; ?>
                                </span>
                                <span><?php echo esc_html(get_the_excerpt($event)); ?></span>
                            </span>
                            <span class="pl-home-event__go" aria-hidden="true">→</span>
                        </a>
                    <?php endforeach; ?>
                <?php else : ?>
                    <p class="pl-empty">Events will appear here soon.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<section class="pl-home-rooms">
    <div class="pl-wrap">
        <div class="pl-section-head">
            <div>
                <h2>find your <em>bed</em></h2>
                <p>Doubles, twins and dorms from 4 to 24 beds. Breakfast and linen included.</p>
            </div>
            <a class="pl-text-link" href="<?php echo esc_url(home_url('/rooms/')); ?>">all rooms →</a>
        </div>
        <div class="pl-home-room-grid">
            <?php foreach ($rooms as $room) : ?>
                <article class="pl-home-room">
                    <a class="pl-home-room__media" href="<?php echo esc_url(home_url('/rooms/')); ?>">
                        <img src="<?php echo esc_url(pl_asset($room['image'])); ?>" alt="<?php echo esc_attr($room['title']); ?>">
                        <span class="pl-price-badge"><small>from</small><strong><?php echo esc_html($room['price']); ?></strong><small>a night</small></span>
                    </a>
                    <div class="pl-home-room__body">
                        <p class="pl-kicker pl-kicker--plain"><?php echo esc_html($room['kicker']); ?></p>
                        <h3><?php echo esc_html($room['title']); ?></h3>
                        <p class="pl-meta"><?php echo esc_html($room['sleeps']); ?></p>
                        <p><?php echo esc_html($room['copy']); ?></p>
                        <div class="pl-home-room__actions">
                            <a class="pl-text-link" href="<?php echo esc_url(home_url('/rooms/')); ?>">details →</a>
                            <a class="pl-book" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book</a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="pl-amenities">
            <p class="pl-kicker pl-kicker--plain">Why stay with us</p>
            <div class="pl-amenities__grid">
                <?php foreach ($amenities as $item) : ?>
                    <div class="pl-amenity">
                        <span class="pl-amenity__icon" aria-hidden="true"><?php echo esc_html(strtoupper(substr($item[0], 0, 1))); ?></span>
                        <div>
                            <strong><?php echo esc_html($item[0]); ?></strong>
                            <p><?php echo esc_html($item[1]); ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="pl-history">
    <div class="pl-wrap pl-history__grid">
        <div class="pl-history__photos">
            <img class="pl-history__tall" src="<?php echo esc_url(pl_asset('home-history-stair.jpg')); ?>" alt="Oak staircase">
            <img src="<?php echo esc_url(pl_asset('home-history-lounge.jpg')); ?>" alt="Lounge">
            <img src="<?php echo esc_url(pl_asset('home-history-landing.jpg')); ?>" alt="Landing">
        </div>
        <div>
            <p class="pl-kicker pl-kicker--plain">The building</p>
            <h2>sleep in a<br>piece of <em>history</em></h2>
            <p>A Victorian mansion with the original oak staircase, carved ceilings, chandeliers and a suit of armour on the landing. The lounge has bay windows and a fireplace; the bar opens onto a conservatory.</p>
            <div class="pl-history__actions">
                <a class="pl-ghost" href="<?php echo esc_url(home_url('/location/')); ?>">about the building</a>
                <a class="pl-text-link" href="<?php echo esc_url(home_url('/location/')); ?>">gallery →</a>
            </div>
        </div>
    </div>
</section>

<section class="pl-deals">
    <div class="pl-wrap">
        <div class="pl-section-head">
            <h2>deals &amp; <em>offers</em></h2>
            <a class="pl-ghost pl-ghost--dark" href="<?php echo esc_url(home_url('/offers/')); ?>">all offers</a>
        </div>
        <div class="pl-deal-grid">
            <?php foreach ($deals as $deal) : ?>
                <article class="pl-deal">
                    <div class="pl-deal__media">
                        <img src="<?php echo esc_url(pl_asset($deal[4])); ?>" alt="">
                        <span class="pl-deal__tag"><?php echo esc_html($deal[0]); ?></span>
                    </div>
                    <div class="pl-deal__body">
                        <h3><?php echo esc_html($deal[1]); ?></h3>
                        <p><?php echo esc_html($deal[2]); ?></p>
                        <a class="pl-book pl-book--block" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book this offer</a>
                        <small><?php echo esc_html($deal[3]); ?></small>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pl-groups">
    <div class="pl-wrap pl-groups__grid">
        <div>
            <p class="pl-kicker pl-kicker--plain">Groups</p>
            <h2>bring the <em>whole crew</em></h2>
            <p>School trips, sports teams, stag and hen weekends, birthdays. We have rooms for 10 to 24 and can give you a whole floor.</p>
            <a class="pl-book" href="<?php echo esc_url(home_url('/groups/')); ?>">Group Enquiries</a>
        </div>
        <img src="<?php echo esc_url(pl_asset('home-groups.jpg')); ?>" alt="A group of guests at Palmers Lodge">
    </div>
</section>

<section class="pl-explore">
    <div class="pl-wrap">
        <h2>explore <em>london</em></h2>
        <p>North London on your doorstep, and Zone 1 under 15 minutes away on the Jubilee line.</p>
        <div class="pl-explore__track">
            <?php foreach ($places as $place) : ?>
                <a class="pl-place" href="<?php echo esc_url(home_url('/location/')); ?>">
                    <img src="<?php echo esc_url(pl_asset($place[2])); ?>" alt="<?php echo esc_attr($place[0]); ?>">
                    <span class="pl-place__meta"><?php echo esc_html($place[1]); ?></span>
                    <strong><?php echo esc_html($place[0]); ?></strong>
                    <span class="pl-place__go" aria-hidden="true">↗</span>
                </a>
            <?php endforeach; ?>
        </div>
        <img class="pl-explore__map" src="<?php echo esc_url(pl_asset('home-map.jpg')); ?>" alt="Map of Palmers Lodge in Swiss Cottage">
    </div>
</section>

<section class="pl-faq">
    <div class="pl-wrap pl-faq__grid">
        <div>
            <h2>good to <em>know</em></h2>
            <a class="pl-ghost pl-ghost--dark" href="<?php echo esc_url(home_url('/faqs/')); ?>">see all FAQs</a>
        </div>
        <div class="pl-faq__list">
            <?php foreach ($faqs as $index => $faq) : ?>
                <details class="pl-faq__item" <?php echo $index === 0 ? 'open' : ''; ?>>
                    <summary><?php echo esc_html($faq[0]); ?></summary>
                    <p><?php echo esc_html($faq[1]); ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pl-review">
    <div class="pl-wrap">
        <p class="pl-review__mark" aria-hidden="true">”</p>
        <blockquote>
            Amazing hostel! Stayed one night for a concert in London. The building is gorgeous. Lounge is full of sofas and chairs, very comfy. No check in until 14:00 but we were able to wait in the lounge. The room was nice, beds were comfy and felt private despite being a 10 bed dorm. Couldn’t ask for better. Definitely stay here if you’re in London
        </blockquote>
        <p class="pl-review__stars" aria-label="5 stars">★★★★★</p>
        <p>Nia Robinson, Local Guide · 26 reviews · 19 photos</p>
        <p class="pl-review__src">via Google · 3 months ago</p>
    </div>
</section>

<section class="pl-blog">
    <div class="pl-wrap">
        <div class="pl-section-head">
            <h2>latest from <em>the blog</em></h2>
            <a class="pl-text-link" href="<?php echo esc_url(home_url('/blog/')); ?>">all posts →</a>
        </div>
        <div class="pl-blog-grid">
            <?php foreach ($posts as $post) : ?>
                <article class="pl-blog-card">
                    <a href="<?php echo esc_url(home_url('/blog/')); ?>">
                        <img src="<?php echo esc_url(pl_asset($post[4])); ?>" alt="">
                    </a>
                    <div>
                        <p class="pl-kicker"><?php echo esc_html($post[0]); ?></p>
                        <h3><a href="<?php echo esc_url(home_url('/blog/')); ?>"><?php echo esc_html($post[1]); ?></a></h3>
                        <p><?php echo esc_html($post[2]); ?></p>
                        <p class="pl-blog-card__meta"><span><?php echo esc_html($post[3]); ?></span> <a class="pl-text-link" href="<?php echo esc_url(home_url('/blog/')); ?>">read →</a></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="pl-follow">
    <div class="pl-wrap">
        <div class="pl-section-head">
            <h2>follow the <em>fun</em></h2>
            <a class="pl-text-link" href="#">@palmerslodge</a>
        </div>
        <div class="pl-follow__grid">
            <?php for ($i = 1; $i <= 6; $i++) : ?>
                <img src="<?php echo esc_url(pl_asset('home-follow-' . $i . '.jpg')); ?>" alt="">
            <?php endfor; ?>
        </div>
    </div>
</section>
<?php
get_footer();
