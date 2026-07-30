<?php
/**
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.6.1 for parent theme madison for publication on ThemeForest
 * @license    http://opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       https://github.com/TGMPA/TGM-Plugin-Activation
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}
add_action( 'tgmpa_register', 'welding_for_elementor_register_required_plugins' );

function welding_for_elementor_register_required_plugins() {
    /*
     * Array of plugin arrays. Required keys are name and slug.
     * If the source is NOT from the .org repo, then source is also required.
     */

    $plugins = [

        [
            'name'     =>  esc_html__('Kirki Customizer Framework','welding-for-elementor'),
            'slug'     => 'kirki',
            'required' => false,
        ],

    ];
    $config = [
        'id'           => 'welding-for-elementor', // Unique ID for hashing notices for multiple instances of TGMPA.
        'default_path' => '', // Default absolute path to bundled plugins.
        'menu'         => 'tgmpa-install-plugins', // Menu slug.
        'has_notices'  => true, // Show admin notices or not.
        'dismissable'  => true, // If false, a user cannot dismiss the nag message.
        'dismiss_msg'  => '', // If 'dismissable' is false, this message will be output at top of nag.
        'is_automatic' => false, // Automatically activate plugins after installation or not.
        'message'      => '', // Message to output right before the plugins table.

        'strings'      => [
            'page_title'                      => esc_html__( 'Install Required Plugins', 'welding-for-elementor' ),
            'menu_title'                      => esc_html__( 'Install Plugins', 'welding-for-elementor' ),
            'installing'                      => esc_html__( 'Installing Plugin: %s', 'welding-for-elementor' ),
            'updating'                        => esc_html__( 'Updating Plugin: %s', 'welding-for-elementor' ),
            'oops'                            => esc_html__( 'Something went wrong with the plugin API.', 'welding-for-elementor' ),
            'notice_can_install_required'     => _n_noop(
                'This theme requires the following plugin: %1$s.',
                'This theme requires the following plugins: %1$s.',
                'welding-for-elementor'
            ),
            'notice_can_install_recommended'  => _n_noop(
                'This theme recommends the following plugin: %1$s.',
                'This theme recommends the following plugins: %1$s.',
                'welding-for-elementor'
            ),
            'notice_ask_to_update'            => _n_noop(
                'The following plugin needs to be updated to its latest version to ensure maximum compatibility with this theme: %1$s.',
                'The following plugins need to be updated to their latest version to ensure maximum compatibility with this theme: %1$s.',
                'welding-for-elementor'
            ),
            'notice_ask_to_update_maybe'      => _n_noop(
                'There is an update available for: %1$s.',
                'There are updates available for the following plugins: %1$s.',
                'welding-for-elementor'
            ),
            'notice_can_activate_required'    => _n_noop(
                'The following required plugin is currently inactive: %1$s.',
                'The following required plugins are currently inactive: %1$s.',
                'welding-for-elementor'
            ),
            'notice_can_activate_recommended' => _n_noop(
                'The following recommended plugin is currently inactive: %1$s.',
                'The following recommended plugins are currently inactive: %1$s.',
                'welding-for-elementor'
            ),
            'install_link'                    => _n_noop(
                'Begin installing plugin',
                'Begin installing plugins',
                'welding-for-elementor'
            ),
            'update_link'                     => _n_noop(
                'Begin updating plugin',
                'Begin updating plugins',
                'welding-for-elementor'
            ),
            'activate_link'                   => _n_noop(
                'Begin activating plugin',
                'Begin activating plugins',
                'welding-for-elementor'
            ),
            'return'                          => esc_html__( 'Return to Required Plugins Installer', 'welding-for-elementor' ),
            'plugin_activated'                => esc_html__( 'Plugin activated successfully.', 'welding-for-elementor' ),
            'activated_successfully'          => esc_html__( 'The following plugin was activated successfully:', 'welding-for-elementor' ),
            'plugin_already_active'           => esc_html__( 'No action taken. Plugin %1$s was already active.', 'welding-for-elementor' ),
            'plugin_needs_higher_version'     => esc_html__( 'Plugin not activated. A higher version of %s is needed for this theme. Please update the plugin.', 'welding-for-elementor' ),
            'complete'                        => esc_html__( 'All plugins installed and activated successfully. %1$s', 'welding-for-elementor' ),
            'dismiss'                         => esc_html__( 'Dismiss this notice', 'welding-for-elementor' ),
            'notice_cannot_install_activate'  => esc_html__( 'There are one or more required or recommended plugins to install, update or activate.', 'welding-for-elementor' ),
            'contact_admin'                   => esc_html__( 'Please contact the administrator of this site for help.', 'welding-for-elementor' ),
            'nag_type'                        => '',
        ],
    ];
    tgmpa( $plugins, $config );
}
