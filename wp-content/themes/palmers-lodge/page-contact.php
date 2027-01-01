<?php
if (!defined('ABSPATH')) {
    exit;
}
get_header();
?>
<?php pl_page_hero('', 'say', 'hello', 'Questions, bookings or lost property. We reply within one working day.', 'pl-page-hero--mint'); ?>
<main class="pl-main">
    <div class="pl-wrap pl-contact">
        <form class="pl-contact__form" action="#" method="post">
            <h2>send us a message</h2>
            <label>Full name * <input type="text" name="name" required></label>
            <label>Email * <input type="email" name="email" required></label>
            <label>Phone <input type="tel" name="phone"><span>Optional</span></label>
            <label>Enquiry type *
                <select name="enquiry" required>
                    <option value="">Choose…</option>
                    <option>Booking</option>
                    <option>Groups</option>
                    <option>Lost property</option>
                    <option>Other</option>
                </select>
            </label>
            <div class="pl-contact__dates">
                <label>Arrival (optional) <input type="date" name="arrival"></label>
                <label>Departure (optional) <input type="date" name="departure"></label>
            </div>
            <label>Message <textarea name="message" maxlength="1000" placeholder="How can we help?"></textarea></label>
            <p class="pl-contact__count">0/1000</p>
            <label class="pl-contact__agree"><input type="checkbox" required> I agree to Palmers Lodge storing my details to reply. See our privacy policy.</label>
            <button class="pl-book" type="submit">Send message</button>
        </form>
        <aside class="pl-contact__aside">
            <div class="pl-contact__card">
                <h2>reception is open <em>24/7</em></h2>
                <p>Arriving late or need help now? Call us any time.</p>
                <a class="pl-text-link" href="tel:+442074830000"><?php echo esc_html(pl_phone()); ?></a>
            </div>
            <div class="pl-contact__card">
                <h2>contact details</h2>
                <p>40 College Crescent<br>Swiss Cottage, London NW3 5LB<br><?php echo esc_html(pl_email()); ?><br><?php echo esc_html(pl_phone()); ?></p>
            </div>
            <img class="pl-contact__map" src="<?php echo esc_url(pl_figma('0e39e81bc960f122.png')); ?>" alt="Map of Palmers Lodge">
        </aside>
    </div>
</main>
<?php
get_footer();
