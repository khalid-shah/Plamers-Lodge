<?php
if (!defined('ABSPATH')) {
    exit;
}
$pl_home_footer = is_front_page();
$ig = function_exists('pl_icon') ? pl_icon('instagram.svg') : '';
$fb = function_exists('pl_icon') ? pl_icon('facebook.svg') : '';
$yt = function_exists('pl_icon') ? pl_icon('youtube.svg') : '';
$tt = function_exists('pl_icon') ? pl_icon('tiktok.svg') : '';
?>
<?php if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) : ?>
<?php if ($pl_home_footer) : ?>
<section class="pl-news">
    <div class="pl-wrap pl-news__inner">
        <div>
            <h2>get the <em>good stuff</em></h2>
            <p>Events, offers and London tips. One email a month, no spam.</p>
        </div>
        <form class="pl-newsletter" action="#" method="post">
            <label class="screen-reader-text" for="pl-email">Your email</label>
            <input id="pl-email" type="email" name="email" placeholder="your@email.com">
            <button type="submit">Sign up</button>
        </form>
    </div>
</section>
<?php endif; ?>
<footer class="pl-footer">
    <div class="pl-wrap pl-footer__grid">
        <nav class="pl-footer__nav" aria-label="Footer">
            <a href="<?php echo esc_url(home_url('/rooms/')); ?>">rooms</a>
            <a href="<?php echo esc_url(home_url('/location/')); ?>">location</a>
            <a href="<?php echo esc_url(home_url('/events/')); ?>">events</a>
            <a href="<?php echo esc_url(home_url('/offers/')); ?>">offers</a>
            <a href="<?php echo esc_url(home_url('/groups/')); ?>">groups</a>
            <a href="<?php echo esc_url(home_url('/contact/')); ?>">contact</a>
        </nav>
        <div class="pl-footer__aside">
            <?php if (!$pl_home_footer) : ?>
                <div class="pl-footer__news">
                    <h2>get the <em>good stuff</em></h2>
                    <p>Events, offers and London tips. One email a month, no spam.</p>
                    <form class="pl-newsletter" action="#" method="post">
                        <label class="screen-reader-text" for="pl-email-footer">Your email</label>
                        <input id="pl-email-footer" type="email" name="email" placeholder="your@email.com">
                        <button type="submit">Sign up</button>
                    </form>
                </div>
            <?php endif; ?>
            <div class="pl-footer__contact">
                <img src="<?php echo esc_url(pl_asset('logo-white-clear.png')); ?>" alt="">
                <p>40 College Crescent<br>Swiss Cottage, London NW3 5LB<br><?php echo esc_html(pl_phone()); ?><br><?php echo esc_html(pl_email()); ?></p>
            </div>
            <div class="pl-social" aria-label="Social">
                <a href="#" aria-label="Instagram"><?php echo $ig ? '<img src="' . esc_url($ig) . '" alt="">' : 'IG'; ?></a>
                <a href="#" aria-label="Facebook"><?php echo $fb ? '<img src="' . esc_url($fb) . '" alt="">' : 'FB'; ?></a>
                <a href="#" aria-label="YouTube"><?php echo $yt ? '<img src="' . esc_url($yt) . '" alt="">' : 'YT'; ?></a>
                <a href="#" aria-label="TikTok"><?php echo $tt ? '<img src="' . esc_url($tt) . '" alt="">' : 'TT'; ?></a>
            </div>
        </div>
    </div>
    <div class="pl-wrap pl-footer__base">
        <p>© <?php echo esc_html(gmdate('Y')); ?> Palmers Lodge Swiss Cottage</p>
        <p><a href="#">Privacy</a> <a href="#">Cookies</a> <a href="#">Terms</a> <a href="#">Group Terms</a></p>
    </div>
</footer>
<?php endif; ?>
<?php wp_footer(); ?>
</body>
</html>
