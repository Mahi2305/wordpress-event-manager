<?php
class Event_Shortcodes {
    public function __construct() {
        add_shortcode('event_list', [$this, 'render_event_list']);
        add_shortcode('event_register', [$this, 'render_registration_form']);
    }

    public function render_event_list() {
        $events = get_posts(['post_type' => 'event', 'numberposts' => 10]);
        $output = '<div class="event-list">';
        foreach ($events as $event) {
            $output .= '<div class="event-item">';
            $output .= '<h3>' . esc_html($event->post_title) . '</h3>';
            $output .= '<p>' . esc_html(wp_trim_words($event->post_content, 20)) . '</p>';
            $output .= '<a href="' . get_permalink($event->ID) . '">View Event</a>';
            $output .= '</div>';
        }
        $output .= '</div>';
        return $output;
    }

    public function render_registration_form($atts) {
        ob_start(); ?>
        <form method="post">
            <input type="text" name="user_name" placeholder="Your Name" required>
            <input type="email" name="user_email" placeholder="Your Email" required>
            <input type="hidden" name="event_id" value="<?php echo esc_attr($atts['id']); ?>">
            <button type="submit" name="event_register">Register</button>
        </form>
        <?php
        if (isset($_POST['event_register'])) {
            global $wpdb;
            $wpdb->insert(
                $wpdb->prefix . 'event_registrations',
                [
                    'event_id' => intval($_POST['event_id']),
                    'user_name' => sanitize_text_field($_POST['user_name']),
                    'user_email' => sanitize_email($_POST['user_email'])
                ]
            );
            echo "<p>Registration successful!</p>";
        }
        return ob_get_clean();
    }
}
new Event_Shortcodes();
