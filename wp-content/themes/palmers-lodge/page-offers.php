<?php
if (!defined('ABSPATH')) {
    exit;
}

$slug = (string) get_query_var('pl_offer');
$offers = pl_offers_catalog();
$current = null;
foreach ($offers as $offer) {
    if ($offer['slug'] === $slug) {
        $current = $offer;
        break;
    }
}

get_header();

if ($current) :
    $related = array_values(array_filter($offers, static fn($offer) => $offer['slug'] !== $current['slug']));
    $related = array_slice($related, 0, 3);
    ?>
    <section class="pl-detail-hero" style="background-image:url('<?php echo esc_url(pl_figma($current['image'])); ?>')">
        <div class="pl-wrap">
            <a class="pl-back" href="<?php echo esc_url(home_url('/offers/')); ?>">← All offers</a>
            <p class="pl-kicker"><?php echo esc_html($current['badge']); ?></p>
            <h1><?php echo esc_html($current['title']); ?></h1>
            <p class="pl-meta pl-meta--light"><span><?php echo esc_html(strtolower($current['kicker'])); ?></span><?php if (!empty($current['valid'])) : ?><span><?php echo esc_html($current['valid']); ?></span><?php endif; ?></p>
        </div>
    </section>
    <main class="pl-main">
        <article class="pl-wrap pl-detail">
            <p><?php echo esc_html($current['copy']); ?> Book direct on this website to get it.</p>
            <p>Placeholder offer copy from the CMS: what is included, who it is for, how to claim.</p>
            <ul>
                <li>Applies automatically at checkout</li>
                <li>All room types unless stated</li>
                <li>Breakfast and linen included as usual</li>
            </ul>
            <blockquote class="pl-quote">
                <p>Our best rate is always on our own website.</p>
                <cite>Best Rate Guarantee</cite>
            </blockquote>
            <h2>terms</h2>
            <p><?php echo esc_html($current['note']); ?> Full terms placeholder.</p>
        </article>
        <section class="pl-ready">
            <div class="pl-wrap pl-save__inner">
                <div>
                    <h2>ready to <em>book?</em></h2>
                    <p>Beds from £18. Best Rate Guaranteed when you book direct.</p>
                </div>
                <a class="pl-book" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book Now</a>
            </div>
        </section>
        <section class="pl-wrap pl-related">
            <h2>more like <em>this</em></h2>
            <div class="pl-offer-grid">
                <?php foreach ($related as $offer) : ?>
                    <article class="pl-offer-card">
                        <a href="<?php echo esc_url(home_url('/offers/' . $offer['slug'] . '/')); ?>">
                            <img src="<?php echo esc_url(pl_figma($offer['image'])); ?>" alt="">
                            <span class="pl-offer-badge"><?php echo esc_html($offer['badge']); ?></span>
                        </a>
                        <div>
                            <h3><a href="<?php echo esc_url(home_url('/offers/' . $offer['slug'] . '/')); ?>"><?php echo esc_html($offer['title']); ?></a></h3>
                            <p><?php echo esc_html($offer['copy']); ?></p>
                            <small><?php echo esc_html($offer['note']); ?></small>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </section>
    </main>
    <?php
    get_footer();
    return;
endif;

$filter = isset($_GET['offer_cat']) ? sanitize_title(wp_unslash($_GET['offer_cat'])) : 'all';
$filters = ['all' => 'All', 'longer' => 'Longer stays', 'flexible' => 'Flexible', 'groups' => 'Groups', 'students' => 'Students'];
$visible = array_values(array_filter($offers, static fn($offer) => $filter === 'all' || $offer['filter'] === $filter));
$featured = null;
$grid = [];
foreach ($visible as $offer) {
    if ($featured === null && !empty($offer['featured'])) {
        $featured = $offer;
        continue;
    }
    $grid[] = $offer;
}
if ($featured === null && $visible) {
    $featured = array_shift($visible);
    $grid = $visible;
}
?>
<section class="pl-page-hero pl-page-hero--orange">
    <div class="pl-wrap">
        <h1>deals &amp; <em>offers</em></h1>
        <p>Book direct for our best rates, plus these.</p>
    </div>
</section>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-filters">
            <?php foreach ($filters as $key => $label) : ?>
                <?php $url = $key === 'all' ? home_url('/offers/') : add_query_arg('offer_cat', $key, home_url('/offers/')); ?>
                <a class="pl-filter<?php echo $filter === $key ? ' is-active' : ''; ?>" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($featured) : ?>
            <article class="pl-offer-featured">
                <img src="<?php echo esc_url(pl_figma($featured['image'])); ?>" alt="">
                <div>
                    <p class="pl-kicker"><?php echo esc_html($featured['kicker']); ?></p>
                    <h2><?php echo esc_html($featured['title']); ?></h2>
                    <p><?php echo esc_html($featured['copy']); ?></p>
                    <small><?php echo esc_html($featured['note']); ?></small>
                    <a class="pl-book" href="<?php echo esc_url(home_url('/offers/' . $featured['slug'] . '/')); ?>">Book this offer</a>
                </div>
                <span class="pl-offer-badge pl-offer-badge--lg"><?php echo esc_html($featured['badge']); ?></span>
            </article>
        <?php endif; ?>
        <div class="pl-offer-grid">
            <?php foreach ($grid as $offer) : ?>
                <article class="pl-offer-card">
                    <a href="<?php echo esc_url(home_url('/offers/' . $offer['slug'] . '/')); ?>">
                        <img src="<?php echo esc_url(pl_figma($offer['image'])); ?>" alt="">
                        <span class="pl-offer-badge"><?php echo esc_html($offer['badge']); ?></span>
                    </a>
                    <div>
                        <h3><a href="<?php echo esc_url(home_url('/offers/' . $offer['slug'] . '/')); ?>"><?php echo esc_html($offer['title']); ?></a></h3>
                        <p><?php echo esc_html($offer['copy']); ?></p>
                        <small><?php echo esc_html($offer['note']); ?></small>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <nav class="pl-pagination" aria-label="Offers pagination"><ul><li><span class="current">1</span></li><li><a href="#">2</a></li><li><span>…</span></li><li><a href="#">4</a></li></ul></nav>
    </div>
</main>
<?php
get_footer();
