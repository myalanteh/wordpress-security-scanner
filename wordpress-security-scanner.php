<?php
/**
 * Plugin Name: WordPress Security Scanner
 * Description: Basic WordPress security scanner starter plugin.
 * Version: 1.0.0
 * Author: Alan Teh
 */
if (!defined('ABSPATH')) exit;

add_action('admin_menu', function () {
    add_management_page('Security Scanner', 'Security Scanner', 'manage_options', 'security-scanner', 'wpss_page');
});

function wpss_status($label, $ok, $good, $bad) {
    $color = $ok ? 'green' : 'red';
    $text = $ok ? $good : $bad;
    echo '<tr><td><strong>' . esc_html($label) . '</strong></td><td style="color:' . esc_attr($color) . '">' . esc_html($text) . '</td></tr>';
}

function wpss_page() {
    if (!current_user_can('manage_options')) return;
    echo '<div class="wrap"><h1>WordPress Security Scanner</h1><table class="widefat striped"><tbody>';
    wpss_status('SSL Enabled', is_ssl(), 'SSL is active', 'SSL is not active');
    wpss_status('Debug Mode', !defined('WP_DEBUG') || WP_DEBUG === false, 'Debug is disabled', 'Debug is enabled');
    wpss_status('File Editor', defined('DISALLOW_FILE_EDIT') && DISALLOW_FILE_EDIT, 'File editor disabled', 'File editor may be enabled');
    wpss_status('WP Version', get_bloginfo('version') !== '', 'WordPress version detected', 'Unable to detect version');
    echo '</tbody></table></div>';
}
