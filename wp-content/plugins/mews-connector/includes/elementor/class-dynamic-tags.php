<?php

if (!defined('ABSPATH')) {
    exit;
}

abstract class Mews_Connector_Tag_Base extends \Elementor\Core\DynamicTags\Tag
{
    public function get_group(): string
    {
        return 'palmers-lodge';
    }

    public function get_categories(): array
    {
        return [\Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY];
    }
}

class Mews_Connector_Tag_Property_Phone extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-property-phone'; }
    public function get_title(): string { return 'Property phone'; }
    public function render(): void { echo esc_html((string) get_post_meta(get_the_ID(), '_mews_phone', true)); }
}

class Mews_Connector_Tag_Property_Email extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-property-email'; }
    public function get_title(): string { return 'Property email'; }
    public function render(): void { echo esc_html((string) get_post_meta(get_the_ID(), '_mews_email', true)); }
}

class Mews_Connector_Tag_Property_Address extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-property-address'; }
    public function get_title(): string { return 'Property address'; }
    public function render(): void { echo esc_html((string) get_post_meta(get_the_ID(), '_mews_address', true)); }
}

class Mews_Connector_Tag_Event_Venue extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-event-venue'; }
    public function get_title(): string { return 'Event venue'; }
    public function render(): void { echo esc_html((string) get_post_meta(get_the_ID(), '_pl_event_venue', true)); }
}

class Mews_Connector_Tag_Event_Time extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-event-time'; }
    public function get_title(): string { return 'Event time'; }
    public function render(): void
    {
        $meta = function_exists('pl_event_meta') ? pl_event_meta(get_the_ID()) : [];
        echo esc_html($meta['time'] ?? '');
    }
}

class Mews_Connector_Tag_Room_Capacity extends Mews_Connector_Tag_Base
{
    public function get_name(): string { return 'pl-room-capacity'; }
    public function get_title(): string { return 'Room capacity'; }
    public function render(): void { echo esc_html((string) get_post_meta(get_the_ID(), '_mews_capacity', true)); }
}

add_action('elementor/dynamic_tags/register', static function ($dynamic_tags): void {
    if (method_exists($dynamic_tags, 'register_group')) {
        $dynamic_tags->register_group('palmers-lodge', ['title' => 'Palmers Lodge']);
    }
});
