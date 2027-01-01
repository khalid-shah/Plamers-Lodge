<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<main class="pl-main">
    <?php while (have_posts()) : the_post(); ?>
        <?php if (class_exists('\Elementor\Plugin') && \Elementor\Plugin::$instance->documents->get(get_the_ID())?->is_built_with_elementor()) : ?>
            <?php the_content(); ?>
        <?php else : ?>
            <div class="pl-wrap pl-plain">
                <h1><?php the_title(); ?></h1>
                <?php the_content(); ?>
            </div>
        <?php endif; ?>
    <?php endwhile; ?>
</main>
<?php
get_footer();
