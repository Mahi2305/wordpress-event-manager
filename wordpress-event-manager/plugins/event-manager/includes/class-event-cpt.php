<?php
class Event_CPT {
    public function __construct() {
        add_action('init', [$this, 'register_event_cpt']);
    }

    public function register_event_cpt() {
        register_post_type('event', [
            'labels' => [
                'name' => 'Events',
                'singular_name' => 'Event'
            ],
            'public' => true,
            'has_archive' => true,
            'supports' => ['title', 'editor', 'thumbnail'],
            'menu_icon' => 'dashicons-calendar'
        ]);
    }
}
new Event_CPT();
