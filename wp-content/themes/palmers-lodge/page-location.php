<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$nearby = [
    ['primrose hill', 'City views'],
    ['camden market', 'Food, vintage, live music'],
    ['abbey road crossing', 'The famous photo op'],
    ['regent\'s park', 'Gardens and the zoo'],
    ['hampstead', 'Village cafés and the Heath'],
];
?>
<section class="pl-photo-hero" style="background-image:url('<?php echo esc_url(pl_figma('84799a725f466795.png')); ?>')">
    <div class="pl-wrap">
        <p class="pl-page-hero__kicker">LOCATION</p>
        <h1>find us in <em>swiss cottage</em></h1>
        <p>A quiet, leafy crescent in North London, two minutes from the Jubilee line.</p>
    </div>
</section>
<main class="pl-main">
    <div class="pl-wrap">
        <div class="pl-info-grid">
            <article>
                <h2>address</h2>
                <p>40 College Crescent<br>Swiss Cottage, London NW3 5LB</p>
                <a class="pl-text-link" href="https://maps.google.com/?q=40+College+Crescent+London+NW3+5LB">get directions →</a>
            </article>
            <article>
                <h2>reception</h2>
                <p>Open 24 hours, every day. Check-in from 2pm, check-out by 10am.</p>
            </article>
            <article>
                <h2>parking</h2>
                <p>On-site spaces for £10 a day. Limited, so ask before you arrive.</p>
            </article>
        </div>
        <figure class="pl-map-card">
            <img src="<?php echo esc_url(pl_figma('0e39e81bc960f122.png')); ?>" alt="Map of Palmers Lodge in Swiss Cottage">
            <figcaption>Palmers Lodge · 1 Hampstead · 2 Abbey Road · 3 Primrose Hill · 4 Camden · 5 palmers lodge</figcaption>
        </figure>
        <h2 class="pl-section-title">getting <em>here</em></h2>
        <div class="pl-travel-grid">
            <article>
                <h3>by tube</h3>
                <p>Swiss Cottage (Jubilee) · about 3 min walk</p>
                <p>Finchley Road (Jubilee, Metropolitan) · about 6 min</p>
                <p>Bond Street in about 10 minutes on the Jubilee line</p>
            </article>
            <article>
                <h3>by bus</h3>
                <p>Routes stopping at Swiss Cottage include 13, 31, 46, 113, 187, 268 and C11</p>
                <p>Night buses N113 and N28 (check TfL)</p>
            </article>
            <article>
                <h3>by train</h3>
                <p>South Hampstead (Overground) · about 6 min</p>
                <p>Euston and King's Cross · about 20 min</p>
                <p>West Hampstead Thameslink · about 15 min by bus</p>
            </article>
            <article>
                <h3>from the airport</h3>
                <p>Heathrow · about 60 min by tube</p>
                <p>Gatwick · about 75 min via Thameslink</p>
                <p>Stansted / Luton · about 70 min</p>
                <p>Times approximate: verify before launch</p>
            </article>
        </div>
        <h2 class="pl-section-title">on your <em>doorstep</em></h2>
        <div class="pl-nearby-grid">
            <?php foreach ($nearby as $place) : ?>
                <article>
                    <h3><?php echo esc_html($place[0]); ?></h3>
                    <p><?php echo esc_html($place[1]); ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</main>
<?php
get_footer();
