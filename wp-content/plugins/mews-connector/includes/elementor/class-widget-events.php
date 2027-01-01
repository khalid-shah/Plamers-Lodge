<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Widget_Events extends \Elementor\Widget_Base
{
    public function get_name(): string
    {
        return 'pl_event_listings';
    }

    public function get_title(): string
    {
        return 'Event listings';
    }

    public function get_icon(): string
    {
        return 'eicon-calendar';
    }

    public function get_categories(): array
    {
        return ['palmers-lodge'];
    }

    protected function register_controls(): void
    {
        $this->start_controls_section('content', ['label' => 'Content']);
        $this->add_control('count', [
            'label' => 'Events',
            'type' => \Elementor\Controls_Manager::NUMBER,
            'default' => 6,
        ]);
        $this->end_controls_section();
    }

    protected function render(): void
    {
        $count = (int) ($this->get_settings_for_display('count') ?: 6);
        $events = get_posts([
            'post_type' => 'pl_event',
            'posts_per_page' => $count,
            'meta_key' => '_pl_event_start',
            'orderby' => 'meta_value',
            'order' => 'ASC',
        ]);
        echo '<div class="pl-event-grid">';
        foreach ($events as $event) {
            if (function_exists('pl_render_event_card')) {
                pl_render_event_card($event);
            }
        }
        echo '</div>';
    }
}
