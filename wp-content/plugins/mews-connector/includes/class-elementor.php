<?php

if (!defined('ABSPATH')) {
    exit;
}

class Mews_Connector_Elementor
{
    public static function init(): void
    {
        add_action('elementor/widgets/register', [self::class, 'register_widgets']);
        add_action('elementor/dynamic_tags/register', [self::class, 'register_tags']);
        add_action('elementor/elements/categories_registered', [self::class, 'register_category']);
    }

    public static function register_category($elements_manager): void
    {
        $elements_manager->add_category('palmers-lodge', [
            'title' => 'Palmers Lodge',
            'icon' => 'fa fa-plug',
        ]);
    }

    public static function register_widgets($widgets_manager): void
    {
        require_once MEWS_CONNECTOR_DIR . 'includes/elementor/class-widget-events.php';
        require_once MEWS_CONNECTOR_DIR . 'includes/elementor/class-widget-properties.php';
        require_once MEWS_CONNECTOR_DIR . 'includes/elementor/class-widget-events-properties.php';
        $widgets_manager->register(new Mews_Connector_Widget_Events());
        $widgets_manager->register(new Mews_Connector_Widget_Properties());
        $widgets_manager->register(new Mews_Connector_Widget_Events_Properties());
    }

    public static function register_tags($dynamic_tags): void
    {
        require_once MEWS_CONNECTOR_DIR . 'includes/elementor/class-dynamic-tags.php';
        $dynamic_tags->register(new Mews_Connector_Tag_Property_Phone());
        $dynamic_tags->register(new Mews_Connector_Tag_Property_Email());
        $dynamic_tags->register(new Mews_Connector_Tag_Property_Address());
        $dynamic_tags->register(new Mews_Connector_Tag_Event_Venue());
        $dynamic_tags->register(new Mews_Connector_Tag_Event_Time());
        $dynamic_tags->register(new Mews_Connector_Tag_Room_Capacity());
    }
}
