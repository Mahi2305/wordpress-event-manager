<?php
/**
 * Plugin Name: Event Manager
 * Description: A custom WordPress plugin to manage events and user registrations.
 * Version: 1.0
 * Author: Mahi Tyagi
 */

if ( ! defined( 'ABSPATH' ) ) exit;

// Load Includes
require_once plugin_dir_path(__FILE__) . 'includes/class-event-cpt.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-event-db.php';
require_once plugin_dir_path(__FILE__) . 'includes/class-event-shortcodes.php';

// Register Activation Hook (create DB table)
register_activation_hook(__FILE__, ['Event_DB', 'create_table']);
