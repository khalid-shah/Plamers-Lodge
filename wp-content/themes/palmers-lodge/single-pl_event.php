<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
the_post();
$meta = pl_event_display_meta(get_the_ID());
$related = get_posts([
    'post_type' => 'pl_event',
    'posts_per_page' => 3,
    'post__not_in' => [get_the_ID()],
    'meta_key' => '_pl_event_start',
    'orderby' => 'meta_value',
    'order' => 'ASC',
]);
$hero = pl_event_image_url(get_the_ID());
if (get_post_meta(get_the_ID(), '_pl_event_featured_detail', true) || str_contains(strtolower(get_the_title()), 'karaoke')) {
    $hero = pl_figma('ac0945d890dbd36a.png');
}
$date_line = trim(($meta['weekday'] ?? '') . ' ' . ($meta['day'] ?? '') . ' ' . ($meta['month'] ?? ''));
?>
<section class="pl-detail-hero" style="background-image:url('<?php echo esc_url($hero); ?>')">
    <div class="pl-wrap">
        <a class="pl-back" href="<?php echo esc_url(get_post_type_archive_link('pl_event')); ?>">← All events</a>
        <h1><?php the_title(); ?></h1>
        <p class="pl-meta pl-meta--light">
            <?php if ($date_line !== '') : ?><span><?php echo esc_html($date_line); ?> 2026</span><?php endif; ?>
            <?php if (!empty($meta['time'])) : ?><span><?php echo esc_html($meta['time']); ?></span><?php endif; ?>
            <?php if (!empty($meta['venue'])) : ?><span><?php echo esc_html($meta['venue']); ?></span><?php endif; ?>
        </p>
    </div>
</section>
<main class="pl-main">
    <article class="pl-wrap pl-detail">
        <div class="pl-detail__copy">
            <?php the_content(); ?>
        </div>
        <blockquote class="pl-quote">
            <span class="pl-quote__mark">”</span>
            <p>The best night of the week. Every week.</p>
            <cite>the bar team</cite>
        </blockquote>
        <img class="pl-detail__image" src="<?php echo esc_url(pl_figma('1989ebc01f479f1c.png')); ?>" alt="">
        <p class="pl-caption">The bar, ten minutes before kick-off.</p>
        <section class="pl-good-to-know">
            <h2>good to know</h2>
            <ul>
                <li>Free for guests</li>
                <li>Bar open till late</li>
                <li>Meet at the bar 15 minutes before</li>
            </ul>
        </section>
    </article>
    <section class="pl-save">
        <div class="pl-wrap pl-save__inner">
            <div>
                <h2>save the <em>date</em></h2>
                <p><?php echo esc_html(trim($date_line . ' · ' . ($meta['time'] ?? '') . ' · ' . ($meta['venue'] ?? ''), ' ·')); ?></p>
            </div>
            <div class="pl-save__actions">
                <a class="pl-ghost" href="<?php echo esc_url($meta['url'] ?: home_url('/contact/')); ?>">Add to Calendar</a>
                <a class="pl-book" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book Now</a>
            </div>
        </div>
    </section>
    <section class="pl-wrap pl-related">
        <h2>more like <em>this</em></h2>
        <div class="pl-event-grid">
            <?php foreach ($related as $event) { pl_render_event_card($event); } ?>
        </div>
    </section>
</main>
<?php
get_footer();
