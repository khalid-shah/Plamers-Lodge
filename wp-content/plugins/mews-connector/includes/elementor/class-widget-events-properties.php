<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Widget_Events_Properties extends \Elementor\Widget_Base
{
    public function get_name(): string
    {
        return 'pl_events_properties';
    }

    public function get_title(): string
    {
        return 'Events + properties';
    }

    public function get_icon(): string
    {
        return 'eicon-posts-ticker';
    }

    public function get_categories(): array
    {
        return ['palmers-lodge'];
    }

    protected function render(): void
    {
        $events = get_posts([
            'post_type' => 'pl_event',
            'posts_per_page' => 6,
            'meta_key' => '_pl_event_start',
            'orderby' => 'meta_value',
            'order' => 'ASC',
        ]);
        $rooms = get_posts([
            'post_type' => 'mews_room',
            'posts_per_page' => 4,
        ]);

        echo '<section class="pl-split">';
        echo '<div><h2>what\'s <em>on</em></h2><div class="pl-event-grid">';
        foreach ($events as $event) {
            if (function_exists('pl_render_event_card')) {
                pl_render_event_card($event);
            }
        }
        echo '</div></div>';
        echo '<div><h2>rooms with <em>character</em></h2><div class="pl-room-grid">';
        foreach ($rooms as $room) {
            if (function_exists('pl_render_room_card')) {
                pl_render_room_card($room);
            }
        }
        echo '</div></div></section>';
    }
}
