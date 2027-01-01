<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();

$current_cat = isset($_GET['event_cat']) ? sanitize_title(wp_unslash($_GET['event_cat'])) : 'all';
$filters = [
    'all' => 'All',
    'weekly' => 'Weekly',
    'music' => 'Music',
    'nights-out' => 'Nights out',
    'food' => 'Food',
];

$events = [];
if (have_posts()) {
    while (have_posts()) {
        the_post();
        $events[] = get_post();
    }
}

$featured = null;
$grid = [];
foreach ($events as $index => $event) {
    $is_featured = (int) get_post_meta($event->ID, '_pl_event_featured', true) === 1;
    if ($featured === null && ($is_featured || $index === 0) && (int) get_query_var('paged') < 2) {
        $featured = $event;
        continue;
    }
    $grid[] = $event;
}
?>
<?php pl_page_hero('', 'what’s', 'on', 'Something happening in the bar most nights. Guests and locals welcome.'); ?>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-filters" role="tablist" aria-label="Event filters">
            <?php foreach ($filters as $slug => $label) : ?>
                <?php $url = $slug === 'all' ? get_post_type_archive_link('pl_event') : add_query_arg('event_cat', $slug, get_post_type_archive_link('pl_event')); ?>
                <a class="pl-filter<?php echo $current_cat === $slug ? ' is-active' : ''; ?>" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($featured) : ?>
            <?php pl_render_event_card($featured, true); ?>
        <?php endif; ?>
        <?php if ($grid) : ?>
            <div class="pl-event-grid">
                <?php foreach ($grid as $event) { pl_render_event_card($event); } ?>
            </div>
        <?php elseif (!$featured) : ?>
            <p class="pl-empty">No events in this category yet. Check back soon.</p>
        <?php endif; ?>
        <nav class="pl-pagination" aria-label="Events pagination">
            <?php echo paginate_links(['prev_text' => '←', 'next_text' => '→', 'type' => 'list']); ?>
        </nav>
    </div>
</main>
<?php
get_footer();
