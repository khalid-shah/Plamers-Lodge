<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
$why = [
    'CONVENIENT LOCATION',
    'WIDE RANGE OF DORMS IN VARIOUS SIZES',
    'ENSUITE LEADER ROOMS',
    'BUS/COACH PARKING',
    'HIGH LEVELS OF SECURITY',
];
$under = [
    ['WELL TRAINED STAFF', 'Who can intelligently allocate rooms to groups to ensure their comfort and security'],
    ['PRIVATE GROUP ROOMS', 'A policy that groups are allocated private rooms with suitably positioned Leader rooms'],
    ['A SECURITY CARD SYSTEM', 'Controlling access to rooms and areas of the hostel'],
    ['24 HR STAFF COVER', 'With security staff on duty throughout the night'],
    ['COMPREHENSIVE CCTV COVERAGE', 'Cameras across the house, day and night'],
    ['FULL RISK ANALYSIS', 'Available on request'],
];
?>
<main class="pl-groups-page">
    <section class="pl-wrap pl-groups-intro">
        <div>
            <h1>groups in <em>london</em></h1>
            <img src="<?php echo esc_url(pl_figma('582637e9f112ddd7.png')); ?>" alt="A large group of guests posing together">
            <p>With central location, great transportation options and wide range of dorms and private rooms, we are ideally suited for groups seeking quality, budget accommodation in London.</p>
            <a class="pl-book" href="<?php echo esc_url(home_url('/contact/')); ?>">Enquire Now</a>
        </div>
        <div class="pl-groups-intro__photo">
            <img src="<?php echo esc_url(pl_figma('6511065feb0d2f8c.png')); ?>" alt="View over London">
            <div class="pl-rating-badge">
                <strong>8.6</strong>
                <em>guest rating</em>
                <small>HOSTELWORLD</small>
            </div>
        </div>
    </section>
    <section class="pl-groups-why">
        <div class="pl-wrap pl-groups-why__grid">
            <div>
                <h2>groups choose <em>palmers</em></h2>
                <p>Swiss Cottage is great for schools, colleges, universities or youth clubs.</p>
            </div>
            <ul>
                <?php foreach ($why as $item) : ?><li><?php echo esc_html($item); ?></li><?php endforeach; ?>
            </ul>
        </div>
    </section>
    <section class="pl-wrap pl-groups-prices">
        <h2>group hostel <em>prices</em></h2>
        <div class="pl-groups-prices__grid">
            <article>
                <img src="<?php echo esc_url(pl_figma('798461956ad9dabf.png')); ?>" alt="">
                <h3>dorm room</h3>
                <p>Shared dormitories accommodate between 4 to 18 people. All beds come with lockers and privacy curtains.</p>
                <p class="pl-price-line">from <strong>£18</strong> A NIGHT</p>
            </article>
            <article>
                <img src="<?php echo esc_url(pl_figma('46e4724ef925fa02.png')); ?>" alt="">
                <h3>private room</h3>
                <p>Our private rooms include doubles and twins with bunk beds. Only you have access to these rooms.</p>
                <p class="pl-price-line">from <strong>£48</strong> A NIGHT</p>
            </article>
        </div>
        <p class="pl-note">Rates quoted are subject to change and valid during the winter season, prices may change depending on the season and for public holidays.</p>
    </section>
    <section class="pl-under18">
        <div class="pl-wrap">
            <h2>under <em>18</em></h2>
            <p>At Palmers Lodge we understand the concerns of group leaders in charge of U18s and we have kept these in mind when developing our product and policies.</p>
            <div class="pl-under18__grid">
                <?php foreach ($under as $item) : ?>
                    <article>
                        <h3><?php echo esc_html($item[0]); ?></h3>
                        <p><?php echo esc_html($item[1]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <section class="pl-review">
        <div class="pl-wrap">
            <p class="pl-review__mark" aria-hidden="true">”</p>
            <blockquote>Amazing hostel! Stayed one night for a concert in London. The building is gorgeous. Lounge is full of sofas and chairs, very comfy. No check in until 14:00 but we were able to wait in the lounge. The room was nice, beds were comfy</blockquote>
            <p>Nia Robinson, Local Guide · 26 reviews · 19 photos</p>
            <p class="pl-review__src">VIA GOOGLE · 3 MONTHS AGO</p>
        </div>
    </section>
</main>
<?php
get_footer();
