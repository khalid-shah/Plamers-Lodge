<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$chapters = [
    ['01', 'the staircase', 'Carved oak, red carpet, three storeys. It is the first thing most guests photograph.', 'about-stair.jpg', false],
    ['02', 'the ceilings', 'Look up in reception: the coffered wooden ceiling is original to the house.', 'about-ceilings.jpg', true],
    ['03', 'the fireplaces', 'Marble and tiled fireplaces survive in the lounge and several rooms.', 'about-fireplaces.jpg', false],
    ['04', 'the knight', 'A full suit of armour stands guard on the landing.', 'about-knight.jpg', true],
];
?>
<section class="pl-photo-hero" style="background-image:url('<?php echo esc_url(pl_figma('about-hero.png')); ?>')">
    <div class="pl-wrap">
        <p class="pl-page-hero__kicker">THE BUILDING</p>
        <h1>a house with <em>history</em></h1>
        <p>A red-brick Victorian mansion on College Crescent, now a boutique hostel.</p>
    </div>
</section>
<main class="pl-about">
    <section class="pl-wrap pl-about__story">
        <p>Placeholder: the story of the house. When it was built, who lived here, and how it became Palmers Lodge.</p>
        <p>Placeholder body copy about the building, the neighbourhood and the details guests notice first.</p>
    </section>
    <img class="pl-about__house" src="<?php echo esc_url(pl_figma('about-house.jpg')); ?>" alt="The house from College Crescent">
    <section class="pl-wrap pl-about__chapters">
        <?php foreach ($chapters as $chapter) : ?>
            <article class="pl-chapter<?php echo $chapter[4] ? ' is-flip' : ''; ?>">
                <img src="<?php echo esc_url(pl_figma($chapter[3])); ?>" alt="">
                <div>
                    <p class="pl-kicker"><?php echo esc_html($chapter[0]); ?></p>
                    <h2><?php echo esc_html($chapter[1]); ?></h2>
                    <p><?php echo esc_html($chapter[2]); ?></p>
                </div>
            </article>
        <?php endforeach; ?>
    </section>
    <section class="pl-about__cta">
        <div class="pl-wrap pl-save__inner">
            <h2>see it for <em>yourself</em></h2>
            <div class="pl-save__actions">
                <a class="pl-ghost pl-ghost--dark" href="<?php echo esc_url(home_url('/gallery/')); ?>">Gallery</a>
                <a class="pl-book" href="<?php echo esc_url(home_url('/rooms/')); ?>">Book Now</a>
            </div>
        </div>
    </section>
</main>
<?php
get_footer();
