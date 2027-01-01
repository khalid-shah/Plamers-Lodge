<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Widget_Properties extends \Elementor\Widget_Base
{
    public function get_name(): string
    {
        return 'pl_property_listings';
    }

    public function get_title(): string
    {
        return 'Property listings';
    }

    public function get_icon(): string
    {
        return 'eicon-gallery-grid';
    }

    public function get_categories(): array
    {
        return ['palmers-lodge'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section('content', ['label' => 'Content']);
        $this->add_control('count', [
            'label' => 'Rooms',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 4,
        ]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $count = (int) ($this->get_settings_for_display('count') ?: 4);
        $rooms = get_posts([
            'post_type' => 'mews_room',
            'posts_per_page' => $count,
            'orderby' => 'meta_value_num',
            'meta_key' => '_mews_ordering',
            'order' => 'ASC',
        ]);
        echo '<div class="pl-room-grid">';
        foreach ($rooms as $room) {
            if (function_exists('pl_render_room_card')) {
                pl_render_room_card($room);
            }
        }
        echo '</div>';
    }
}
