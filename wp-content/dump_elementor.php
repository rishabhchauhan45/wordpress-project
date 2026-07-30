<?php
require_once('wp-load.php');
$page = get_page_by_title('Home');
if ($page) {
    $data = get_post_meta($page->ID, '_elementor_data', true);
    if ($data) {
        // Format JSON nicely
        if (is_string($data)) {
            $decoded = json_decode($data);
            if ($decoded) {
                echo json_encode($decoded, JSON_PRETTY_PRINT);
                exit;
            }
        }
        echo $data;
    } else {
        echo "No Elementor data found for Home page.";
    }
} else {
    echo "Home page not found.";
}
