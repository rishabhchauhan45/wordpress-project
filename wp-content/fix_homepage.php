<?php
require_once('wp-load.php');

// Find the Home page
$page = get_page_by_title('Home');
if (!$page) {
    // Try by ID 16
    $page = get_post(16);
}

if ($page) {
    // Publish the page
    wp_update_post([
        'ID' => $page->ID,
        'post_status' => 'publish'
    ]);
    echo "Page ID {$page->ID} published.\n";
    
    // Set as static front page
    update_option('show_on_front', 'page');
    update_option('page_on_front', $page->ID);
    echo "Set page {$page->ID} as static front page.\n";
    
    // Verify
    echo "Verify - show_on_front: " . get_option('show_on_front') . "\n";
    echo "Verify - page_on_front: " . get_option('page_on_front') . "\n";
    
    $updated = get_post($page->ID);
    echo "Verify - post_status: " . $updated->post_status . "\n";
} else {
    echo "ERROR: Could not find Home page.\n";
    
    // List all pages
    $pages = get_pages();
    foreach ($pages as $p) {
        echo "  Page ID={$p->ID} title='{$p->post_title}' status={$p->post_status}\n";
    }
}
