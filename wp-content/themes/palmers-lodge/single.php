<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
the_post();
$slug = get_post_field('post_name', get_the_ID());
$catalog = null;
foreach (pl_blog_catalog() as $item) {
    if ($item[0] === $slug) {
        $catalog = $item;
        break;
    }
}
$related = array_values(array_filter(pl_blog_catalog(), static fn($item) => $item[0] !== $slug));
$related = array_slice($related, 0, 3);
$hero = get_the_post_thumbnail_url(get_the_ID(), 'large') ?: pl_figma($catalog[6] ?? 'c14e6fe37fa9b7e8.png');
$date_bits = $catalog ? preg_split('/\s*·\s*/', $catalog[5]) : [];
$date_label = $date_bits[0] ?? get_the_date('j M Y');
$read_label = isset($date_bits[1]) ? $date_bits[1] . ' read' : '6 min read';
$kicker = $catalog ? strtolower($catalog[1]) : 'the building';
?>
<section class="pl-detail-hero" style="background-image:url('<?php echo esc_url($hero); ?>')">
    <div class="pl-wrap">
        <a class="pl-back" href="<?php echo esc_url(home_url('/blog/')); ?>">← All posts</a>
        <h1><?php the_title(); ?></h1>
        <p class="pl-meta pl-meta--light">
            <span><?php echo esc_html($date_label); ?></span>
            <span><?php echo esc_html($kicker); ?></span>
            <span><?php echo esc_html($read_label); ?></span>
        </p>
    </div>
</section>
<main class="pl-main">
    <article class="pl-wrap pl-detail">
        <div class="pl-detail__copy"><?php the_content(); ?></div>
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
        <div class="pl-blog-grid">
            <?php foreach ($related as $post) : ?>
                <article class="pl-blog-card">
                    <a href="<?php echo esc_url(home_url('/blog/' . $post[0] . '/')); ?>"><img src="<?php echo esc_url(pl_figma($post[6])); ?>" alt=""></a>
                    <div>
                        <p class="pl-kicker"><?php echo esc_html($post[1]); ?></p>
                        <h3><a href="<?php echo esc_url(home_url('/blog/' . $post[0] . '/')); ?>"><?php echo esc_html($post[3]); ?></a></h3>
                        <p><?php echo esc_html($post[4]); ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<?php
get_footer();
