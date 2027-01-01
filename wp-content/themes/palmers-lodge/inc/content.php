<?php

if (!defined('ABSPATH')) {
    exit;
}

function pl_figma(string $file): string
{
    return PL_THEME_URI . '/assets/images/figma/' . ltrim($file, '/');
}

function pl_icon(string $file): string
{
    $path = PL_THEME_DIR . '/assets/icons/' . ltrim($file, '/');
    if (is_readable($path)) {
        return PL_THEME_URI . '/assets/icons/' . ltrim($file, '/');
    }
    return '';
}

function pl_phone(): string
{
    return '+44 (0)20 7483 0000';
}

function pl_email(): string
{
    return 'hello@palmerslodge.com';
}

function pl_address_lines(): array
{
    return ['40 College Crescent', 'Swiss Cottage, London NW3 5LB'];
}

function pl_rooms_catalog(): array
{
    return [
        ['twin-room', 'twin room', 'PRIVATE ROOM', 'private', '1 to 2', '£48', 'PER ROOM', 'Two beds, a window over the crescent and a shared bathroom down the hall.', 'c6464e3e441df592.png', ''],
        ['double-room', 'double room', 'PRIVATE ROOM', 'private', '1 to 2', '£52', 'PER ROOM', 'A double bed under the original roof beams, with exposed brick.', '14c7d417eaaff7fc.png', ''],
        ['twin-ensuite', 'twin ensuite', 'PRIVATE · ENSUITE', 'private', '1 to 2', '£58', 'PER ROOM', 'Bunk-style twin with a desk, kettle and your own bathroom.', '409bbf249399f06e.png', ''],
        ['double-ensuite', 'double ensuite', 'PRIVATE · ENSUITE', 'private', '1 to 2', '£62', 'PER ROOM', 'Exposed brick, a porthole window and your own bathroom.', 'ef2adc2998cdd68e.png', 'GUEST FAVOURITE'],
        ['twin-or-double-ensuite', 'twin or double ensuite', 'PRIVATE · ENSUITE', 'private', '1 to 3', '£64', 'PER ROOM', 'A double below, a single above, and a yellow sofa to sink into.', 'a4424a64f3dc0070.png', ''],
        ['4-bed-mixed-dorm', '4-bed mixed dorm', 'MIXED DORM · SMALL', 'dorms', '1 to 4', '£24', 'A NIGHT', 'Wooden pod bunks, reading lights and an armchair by the window.', '814f3808ebbd6f41.png', ''],
        ['6-bed-mixed-dorm', '6-bed mixed dorm', 'MIXED DORM · SMALL', 'dorms', '1 to 6', '£22', 'A NIGHT', 'Curtained bunks on the red carpet and a locker for every bed.', '7e34b014d829a8fa.png', 'MOST BOOKED'],
        ['10-bed-mixed-dorm', '10-bed mixed dorm', 'MIXED DORM · LARGE', 'dorms', '1 to 10', '£19', 'A NIGHT', 'High ceilings, big sash windows and wooden pod bunks.', '0f553e1331d3ba04.png', ''],
        ['12-bed-mixed-dorm', '12-bed mixed dorm', 'MIXED DORM · LARGE', 'dorms', '1 to 12', '£18', 'A NIGHT', 'A bright corner room with curtained bunks and lockers.', '1a1b1afbf33b961d.png', ''],
        ['14-bed-attic-dorm', '14-bed attic dorm', 'MIXED DORM · LARGE', 'dorms', '1 to 14', '£18', 'A NIGHT', 'Up in the eaves under the original timber beams.', '3e35179b5a39447c.png', ''],
        ['24-bed-dorm', '24-bed dorm', 'MIXED DORM · LARGE', 'dorms', '1 to 24', '£18', 'A NIGHT', 'Our biggest room, with a marble fireplace and a mezzanine.', 'c4b224f457f38c68.png', 'BEST VALUE'],
        ['4-bed-female-ensuite', '4-bed female ensuite', 'FEMALE ONLY · ENSUITE', 'female', '1 to 4', '£26', 'A NIGHT', 'Women-only, with its own bathroom and wooden pod bunks.', 'c713d1e2ad582273.png', ''],
        ['8-bed-female-dorm', '8-bed female dorm', 'FEMALE ONLY', 'female', '1 to 8', '£21', 'A NIGHT', 'Curtained bunks, a vanity mirror and lockers for everyone.', 'b11114b9f495562f.png', ''],
        ['12-bed-female-dorm', '12-bed female dorm', 'FEMALE ONLY', 'female', '1 to 12', '£20', 'A NIGHT', 'Bright and spacious, with a beauty station and lockers.', '86f2987a12f7b22a.png', ''],
        ['12-bed-female-ensuite', '12-bed female ensuite', 'FEMALE ONLY · ENSUITE', 'female', '1 to 12', '£21', 'A NIGHT', 'Women-only with an ensuite and wooden pod bunks.', 'ffb8c943cfc11694.png', ''],
    ];
}

function pl_offers_catalog(): array
{
    return [
        [
            'slug' => 'stay-3-save-15',
            'kicker' => 'LONGER STAYS',
            'filter' => 'longer',
            'title' => 'stay 3, save 15',
            'copy' => 'Book three nights or more direct and save.',
            'note' => 'Direct bookings only. Not valid with other offers.',
            'badge' => '−15%',
            'badge_sub' => 'save',
            'image' => 'ccd9c22cb019dfe3.png',
            'featured' => true,
            'valid' => 'Valid until 31 Mar 2027',
        ],
        [
            'slug' => 'midweek-saver',
            'kicker' => 'FLEXIBLE',
            'filter' => 'flexible',
            'title' => 'midweek saver',
            'copy' => 'Sunday to Thursday nights for less.',
            'note' => 'Sun–Thu arrivals. Subject to availability.',
            'badge' => '−20%',
            'badge_sub' => 'save',
            'image' => 'ac9678aeb38e6188.png',
            'featured' => false,
        ],
        [
            'slug' => 'groups-of-10',
            'kicker' => 'GROUPS',
            'filter' => 'groups',
            'title' => 'groups of 10+',
            'copy' => 'School trips, teams and birthdays.',
            'note' => 'Min. 10 guests. Group terms apply.',
            'badge' => '10% off',
            'badge_sub' => '',
            'image' => '96364b5c251e5475.png',
            'featured' => false,
        ],
        [
            'slug' => 'book-early',
            'kicker' => 'FLEXIBLE',
            'filter' => 'flexible',
            'title' => 'book early',
            'copy' => 'Lock in 30+ days ahead.',
            'note' => 'Non-refundable. Direct bookings only.',
            'badge' => '−10%',
            'badge_sub' => 'save',
            'image' => 'cc5b5d92bfe13642.png',
            'featured' => false,
        ],
        [
            'slug' => 'week-long-stay',
            'kicker' => 'LONGER STAYS',
            'filter' => 'longer',
            'title' => 'week-long stay',
            'copy' => 'Seven nights or more in any dorm.',
            'note' => 'Dorm beds only. Min. 7 consecutive nights.',
            'badge' => '−25%',
            'badge_sub' => 'save',
            'image' => '4d7e908e46bee029.png',
            'featured' => false,
        ],
        [
            'slug' => 'student-rate',
            'kicker' => 'STUDENTS',
            'filter' => 'students',
            'title' => 'student rate',
            'copy' => 'Show a valid student card at check-in.',
            'note' => 'Valid ID required. One per booking.',
            'badge' => 'BOOK DIRECT',
            'badge_sub' => '',
            'image' => '14eb049d1d501d3f.png',
            'featured' => false,
        ],
    ];
}

function pl_blog_catalog(): array
{
    return [
        ['a-locals-guide-to-swiss-cottage', 'THE AREA', 'area', 'a local\'s guide to swiss cottage', 'Markets, parks and cheap eats within walking distance.', '12 Oct 2026 · 5 min', '196a268330462158.png', true],
        ['inside-our-victorian-mansion', 'THE BUILDING', 'building', 'inside our victorian mansion', 'Oak panelling, chandeliers and a suit of armour on the landing.', '3 Oct 2026 · 6 min', '257aa4dbb5ba4e07.png', false],
        ['open-mic-is-back', 'WHAT\'S ON', 'whats-on', 'open mic is back', 'Every Tuesday in the bar. Here is how to sign up.', '28 Sep 2026 · 2 min', '3909c0eb676c6971.png', false],
        ['10-free-things-to-do-in-north-london', 'TRAVEL TIPS', 'travel', '10 free things to do in north london', 'Primrose Hill, Hampstead Heath and more, all for £0.', '20 Sep 2026 · 7 min', '1af59f1e68fcbbdd.png', false],
        ['camden-in-a-day', 'THE AREA', 'area', 'camden in a day', 'Market, canal and live music, ten minutes from the door.', '9 Sep 2026 · 4 min', '53b5444931ef6a3e.png', false],
        ['what-to-pack-for-a-hostel-stay', 'TRAVEL TIPS', 'travel', 'what to pack for a hostel stay', 'Padlock, flip-flops and an eye mask. Here is the rest.', '1 Sep 2026 · 3 min', 'f789dbc5a1de3eee.png', false],
    ];
}

function pl_gallery_catalog(): array
{
    return [
        ['The main staircase', 'building', 'fb6df81aec325621.png', 'tall'],
        ['The bar', 'bar', '2cbb6257154d54d1.png', 'wide'],
        ['14-bed attic dorm', 'rooms', '9c2d6f92741f8d1e.png', 'wide'],
        ['Reception ceiling', 'building', 'a859277673d6c414.png', 'tall'],
        ['Karaoke night', 'bar', '8d387bff4f42d947.png', ''],
        ['The fireplace', 'building', 'dcbfc08209fd320b.png', ''],
        ['Double ensuite', 'rooms', 'cbc8b0d6146dd5de.png', 'tall'],
        ['From College Crescent', 'building', 'd35f3992a22dda3e.png', 'wide'],
        ['Our resident knight', 'building', '11cbec335288457c.png', 'tall'],
        ['The lounge', 'building', '4db2f2e191270fc6.png', ''],
        ['6-bed mixed dorm', 'rooms', '7601eb820dec0076.png', ''],
        ['Christmas party', 'bar', 'b3151b9be881e43c.png', 'wide'],
        ['Looking down the stairwell', 'building', '520b8647b4f04358.png', 'tall'],
        ['Landing chandelier', 'building', '86b639bca5516d86.png', ''],
        ['Behind the bar', 'bar', '791a6272f1919c03.png', ''],
        ['Twin or double ensuite', 'rooms', '434c7844997cbfeb.png', 'wide'],
    ];
}

function pl_faq_catalog(): array
{
    return [
        'booking' => [
            ['is it cheaper to book direct?', 'Yes. Our Best Rate Guarantee means the lowest price is always on this website when you book direct.'],
            ['can i cancel my booking?', 'Flexible rates can be cancelled before arrival. Some offers are non-refundable, and the rate is shown before you pay.'],
            ['do i pay now or on arrival?', 'You can pay when you book, or settle the balance at reception. Direct bookings keep the Best Rate Guarantee.'],
        ],
        'check-in' => [
            ['what time is check-in?', 'Check-in is from 2pm and check-out is by 10am. Reception is open 24 hours, every day.'],
            ['can i arrive late?', 'Yes. Reception never closes, so late arrivals are fine. Call us if you need help finding the door.'],
            ['is breakfast included?', 'Yes. Continental breakfast is included every morning with every stay.'],
        ],
        'facilities' => [
            ['is there parking?', 'On-site spaces are £10 a day. They are limited, so ask before you arrive.'],
            ['is there wifi?', 'Yes. Free WiFi is included in every room and in the common areas.'],
            ['are there lockers?', 'Yes. Every bed has a locker. Bring a padlock or buy one at reception.'],
        ],
        'groups' => [
            ['do you take school groups?', 'Yes. Swiss Cottage works well for schools, colleges, universities and youth clubs. Enquire and we will plan rooms around leaders.'],
            ['can under 18s stay?', 'Yes, with group leaders. We allocate private group rooms, keep 24hr staff cover and use a security card system.'],
        ],
        'policies' => [
            ['is there a curfew?', 'No. There is no curfew, and reception is open 24 hours.'],
            ['are towels and linen included?', 'Yes. Linen is included with every stay.'],
        ],
    ];
}

function pl_is_overlay_header(): bool
{
    return is_front_page()
        || is_post_type_archive('mews_room')
        || is_singular('pl_event')
        || is_page(['location', 'about', 'the-building']);
}
