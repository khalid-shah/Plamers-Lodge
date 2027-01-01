<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$faqs = pl_faq_catalog();
$labels = ['booking' => 'Booking', 'check-in' => 'Check-in', 'facilities' => 'Facilities', 'groups' => 'Groups', 'policies' => 'Policies'];
$first = true;
?>
<section class="pl-page-hero pl-page-hero--faq">
    <div class="pl-wrap">
        <h1>questions? <em>answered</em></h1>
        <p>Everything about booking, arriving and staying at Palmers Lodge.</p>
        <label class="pl-faq-search">
            <span class="screen-reader-text">Search FAQs</span>
            <?php if (pl_icon('search.svg')) : ?><img src="<?php echo esc_url(pl_icon('search.svg')); ?>" alt=""><?php endif; ?>
            <input id="pl-faq-search" type="search" placeholder="Try ‘parking’ or ‘check-in’">
        </label>
    </div>
</section>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-filters" role="tablist" aria-label="FAQ categories">
            <?php foreach ($labels as $key => $label) : ?>
                <button class="pl-filter<?php echo $key === 'booking' ? ' is-active' : ''; ?>" type="button" data-faq="<?php echo esc_attr($key); ?>"><?php echo esc_html($label); ?></button>
            <?php endforeach; ?>
        </div>
        <?php foreach ($faqs as $group => $items) : ?>
            <div class="pl-faq-panel<?php echo $group === 'booking' ? ' is-active' : ''; ?>" data-faq-panel="<?php echo esc_attr($group); ?>">
                <?php foreach ($items as $item) : ?>
                    <details class="pl-faq__item" <?php echo $first ? 'open' : ''; ?> data-faq-text="<?php echo esc_attr(strtolower($item[0] . ' ' . $item[1])); ?>">
                        <summary><?php echo esc_html($item[0]); ?></summary>
                        <p><?php echo esc_html($item[1]); ?></p>
                    </details>
                    <?php $first = false; ?>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        <div class="pl-faq-stuck">
            <p>Still stuck?</p>
            <a class="pl-book" href="<?php echo esc_url(home_url('/contact/')); ?>">Contact us</a>
        </div>
    </div>
</main>
<?php
get_footer();
