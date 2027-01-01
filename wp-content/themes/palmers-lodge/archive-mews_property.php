<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="pl-main pl-wrap">
    <h1>Properties</h1>
    <?php while (have_posts()) : the_post(); ?>
        <article class="pl-plain">
            <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
            <p><?php echo esc_html((string) get_post_meta(get_the_ID(), '_mews_address', true)); ?></p>
        </article>
    <?php endwhile; ?>
</main>
<?php
get_footer();
