<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$filter = isset($_GET['blog_cat']) ? sanitize_title(wp_unslash($_GET['blog_cat'])) : 'all';
$filters = ['all' => 'All', 'area' => 'The area', 'building' => 'The building', 'whats-on' => 'What\'s on', 'travel' => 'Travel tips'];
$posts = pl_blog_catalog();
$visible = array_values(array_filter($posts, static fn($post) => $filter === 'all' || $post[2] === $filter));
$featured = null;
$grid = [];
foreach ($visible as $post) {
    if ($featured === null && !empty($post[7])) {
        $featured = $post;
        continue;
    }
    $grid[] = $post;
}
if ($featured === null && $visible) {
    $featured = array_shift($visible);
    $grid = $visible;
}
?>
<section class="pl-page-hero pl-page-hero--mint">
    <div class="pl-wrap">
        <h1>stories &amp; <em>local tips</em></h1>
        <p>Neighbourhood guides, news from the house and how to do London on a budget.</p>
    </div>
</section>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-filters">
            <?php foreach ($filters as $key => $label) : ?>
                <?php $url = $key === 'all' ? home_url('/blog/') : add_query_arg('blog_cat', $key, home_url('/blog/')); ?>
                <a class="pl-filter<?php echo $filter === $key ? ' is-active' : ''; ?>" href="<?php echo esc_url($url); ?>"><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </div>
        <?php if ($featured) : ?>
            <article class="pl-blog-featured">
                <a href="<?php echo esc_url(home_url('/blog/' . $featured[0] . '/')); ?>">
                    <img src="<?php echo esc_url(pl_figma($featured[6])); ?>" alt="">
                </a>
                <div>
                    <p class="pl-kicker"><?php echo esc_html($featured[1]); ?></p>
                    <h2><a href="<?php echo esc_url(home_url('/blog/' . $featured[0] . '/')); ?>"><?php echo esc_html($featured[3]); ?></a></h2>
                    <p><?php echo esc_html($featured[4]); ?></p>
                    <p class="pl-meta"><?php echo esc_html($featured[5]); ?></p>
                    <a class="pl-text-link" href="<?php echo esc_url(home_url('/blog/' . $featured[0] . '/')); ?>">read the story →</a>
                </div>
            </article>
        <?php endif; ?>
        <div class="pl-blog-grid">
            <?php foreach ($grid as $post) : ?>
                <article class="pl-blog-card">
                    <a href="<?php echo esc_url(home_url('/blog/' . $post[0] . '/')); ?>">
                        <img src="<?php echo esc_url(pl_figma($post[6])); ?>" alt="">
                    </a>
                    <div>
                        <p class="pl-kicker"><?php echo esc_html($post[1]); ?></p>
                        <h3><a href="<?php echo esc_url(home_url('/blog/' . $post[0] . '/')); ?>"><?php echo esc_html($post[3]); ?></a></h3>
                        <p><?php echo esc_html($post[4]); ?></p>
                        <p class="pl-blog-card__meta"><span><?php echo esc_html($post[5]); ?></span> <a class="pl-text-link" href="<?php echo esc_url(home_url('/blog/' . $post[0] . '/')); ?>">read →</a></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <nav class="pl-pagination" aria-label="Blog pagination"><ul><li><span class="current">1</span></li><li><a href="#">2</a></li><li><span>…</span></li><li><a href="#">4</a></li></ul></nav>
    </div>
</main>
<?php
get_footer();
