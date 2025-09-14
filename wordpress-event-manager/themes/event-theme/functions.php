<?php
function event_theme_enqueue() {
    wp_enqueue_style('event-style', get_template_directory_uri() . '/style.css');
}
add_action('wp_enqueue_scripts', 'event_theme_enqueue');
