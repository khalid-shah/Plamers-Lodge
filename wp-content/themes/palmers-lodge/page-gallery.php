<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$items = pl_gallery_catalog();
?>
<?php pl_page_hero('', 'take a', 'look around'); ?>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-filters" role="tablist" aria-label="Gallery filters">
            <button class="pl-filter is-active" type="button" data-filter="all">All</button>
            <button class="pl-filter" type="button" data-filter="building">The building</button>
            <button class="pl-filter" type="button" data-filter="rooms">Rooms</button>
            <button class="pl-filter" type="button" data-filter="bar">Bar &amp; events</button>
        </div>
        <div class="pl-masonry">
            <?php foreach ($items as $item) : ?>
                <figure class="pl-masonry__item<?php echo $item[3] !== '' ? ' is-' . esc_attr($item[3]) : ''; ?>" data-filter="<?php echo esc_attr($item[1]); ?>">
                    <img src="<?php echo esc_url(pl_figma($item[2])); ?>" alt="<?php echo esc_attr($item[0]); ?>">
                    <figcaption><?php echo esc_html($item[0]); ?></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php
get_footer();
