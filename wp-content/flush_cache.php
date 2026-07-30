<?php
require_once('wp-load.php');

// Flush Elementor CSS cache
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
    echo "Elementor CSS cache cleared.\n";
} else {
    echo "Elementor not loaded, trying manual cache clear.\n";
    // Manual: delete Elementor CSS files
    $upload_dir = wp_upload_dir();
    $elementor_css_dir = $upload_dir['basedir'] . '/elementor/css/';
    if (is_dir($elementor_css_dir)) {
        $files = glob($elementor_css_dir . '*');
        foreach ($files as $file) {
            if (is_file($file)) unlink($file);
        }
        echo "Manually cleared Elementor CSS files.\n";
    }
}

// Also flush WordPress object cache
wp_cache_flush();
echo "WordPress cache flushed.\n";

// Verify page settings
$page = get_page_by_title('Home');
if ($page) {
    echo "Home page ID: " . $page->ID . "\n";
    echo "Status: " . $page->post_status . "\n";
    echo "Front page setting: " . get_option('page_on_front') . "\n";
    echo "Show on front: " . get_option('show_on_front') . "\n";
    
    // Ensure hide_title is set
    $page_settings = get_post_meta($page->ID, '_elementor_page_settings', true);
    if (is_string($page_settings)) {
        $page_settings = json_decode($page_settings, true);
    }
    if (!is_array($page_settings)) {
        $page_settings = [];
    }
    $page_settings['hide_title'] = 'yes';
    update_post_meta($page->ID, '_elementor_page_settings', $page_settings);
    echo "Page title hidden via Elementor settings.\n";
}

echo "\nDone! Page should be ready.\n";
