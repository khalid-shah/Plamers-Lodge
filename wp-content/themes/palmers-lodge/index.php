<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="pl-main pl-wrap">
    <?php if (have_posts()) : ?>
        <?php while (have_posts()) : the_post(); ?>
            <article <?php post_class('pl-plain'); ?>>
                <h1><?php the_title(); ?></h1>
                <div><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    <?php else : ?>
        <p>Nothing here yet.</p>
    <?php endif; ?>
</main>
<?php
get_footer();
