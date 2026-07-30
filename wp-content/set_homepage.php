<?php
require_once('wp-load.php');
$page = get_page_by_title('Home');
if ($page) {
    // Publish page if not published
    if ($page->post_status !== 'publish') {
        $page->post_status = 'publish';
        wp_update_post($page);
    }
    // Set as static homepage
    update_option('show_on_front', 'page');
    update_option('page_on_front', $page->ID);
    echo "Home page set as static front page.\n";
} else {
    echo "Home page not found.\n";
}
?>
