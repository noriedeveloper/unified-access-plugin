<?php
/**
 * @wordpress-plugin
 * Plugin Name:       Unified Access
 * Plugin URI:        
 * Description:       Whether it's members-only content or sensitive information, Unified Access puts you in the driver's seat, giving you the power to decide who sees what on your site. Keep your exclusive content exclusive and your private posts private.
 * Version:           1.1.5
 * Update URI:        https://api.freemius.com
 * Author:            Unified Web Design, LLC
 * Author URI:        
 * License:           GPL-2.0+
 * License URI:       http://www.gnu.org/licenses/gpl-2.0.txt
 * Text Domain:       utk-unified-access
 * Domain Path:       /languages
 */

// If this file is called directly, abort.
if ( ! defined( 'WPINC' ) ) {
	die;
}

if ( ! function_exists( 'ua_fs' ) ) {
    // Create a helper function for easy SDK access.
    function ua_fs() {
        global $ua_fs;

        if ( ! isset( $ua_fs ) ) {
            // Include Freemius SDK.
            require_once dirname(__FILE__) . '/freemius/start.php';

            $ua_fs = fs_dynamic_init( array(
                'id'                  => '4279',
                'slug'                => 'unified-access',
                'premium_slug'        => 'unified-access-pro',
                'type'                => 'plugin',
                'public_key'          => 'pk_5418c6c2a9ca5444e0aa48fbfe267',
                'is_premium'          => true,
                'is_premium_only'     => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                'is_org_compliant'    => false,
                'trial'               => array(
                    'days'               => 3,
                    'is_require_payment' => true,
                ),
                'has_affiliation'     => 'selected',
                'menu'                => array(
                    'slug'           => 'unified-access',
                    'first-path'     => 'admin.php?page=unified-access',
                    'support'        => true,
                    'parent'         => array(
                        'slug' => 'unified-plugins',
                    ),
                ),
            ) );
        }

        return $ua_fs;
    }

    // Init Freemius.
    ua_fs();
    // Signal that SDK was initiated.
    do_action( 'ua_fs_loaded' );
}

/**
 * Currently plugin version.
 * Start at version 1.0.0 and use SemVer - https://semver.org
 * Rename this for your plugin and update it as you release new versions.
 */
if (!defined('UTK_UNIFIED_ACCESS_VERSION')) {
    $plugin_data = get_file_data(__FILE__, array('Version' => 'Version'));
    define('UTK_UNIFIED_ACCESS_VERSION', $plugin_data['Version']);
}
define( 'UTK_ACCESS_VERSION', '1.0.3' );
define( 'UTK_ACCESS_DASHBOARD_SLUG', 'unified-plugins' );
define( 'UTK_UNIFIED_ACCESS_URL', plugin_dir_url( __FILE__ ) );

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-unified-access-activator.php
 */
function activate_unified_access() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-unified-access-activator.php';
	Unified_Access_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 * This action is documented in includes/class-unified-access-deactivator.php
 */
function deactivate_unified_access() {
	require_once plugin_dir_path( __FILE__ ) . 'includes/class-unified-access-deactivator.php';
	Unified_Access_Deactivator::deactivate();
}

function uninstall_utk_access() {   
    global $wpdb;
    delete_option('unified_access_version');
    delete_option('utk_unified_access_button_label');
    delete_option('utk_unified_access_desc_label');
    delete_option('utk_unified_access_cookie_duration');		
    $wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '%unified_access_password_%' OR '%utk_unified_access_%'" );		
}

register_activation_hook( __FILE__, 'activate_unified_access' );
register_deactivation_hook( __FILE__, 'deactivate_unified_access' );
ua_fs()->add_action('after_uninstall', 'uninstall_utk_access');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path( __FILE__ ) . 'includes/class-unified-access.php';
add_action('plugins_loaded', 'unified_access_init_plugin');

/**
 * The code that runs during plugin activation.
 * This action is documented in includes/class-unified-access-init.php
 */
function unified_access_init_plugin() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-unified-access-init.php';
    $init = new Unified_Access_Init();
    $init->init();
}

/**
 * The core plugin class that is used to create a Payment Processing Class for handling PayPal payments.
 */
require_once plugin_dir_path(__FILE__) . 'vendor/autoload.php';
require plugin_dir_path(__FILE__) . 'includes/class-paypal-payment.php';
require_once plugin_dir_path(__FILE__) . 'includes/paypal-integration.php';

/**
 * Begins execution of the plugin.
 *
 * Since everything within the plugin is registered via hooks,
 * then kicking off the plugin from this point in the file does
 * not affect the page life cycle.
 *
 * @since    1.0.0
 */
function run_unified_access() {
	$plugin = new Unified_Access();
	$plugin->run();
}
run_unified_access();

add_action('init', 'check_plugin_version');
function check_plugin_version() {
    $previous_version = get_option('unified_access_version');
    if ($previous_version < UTK_ACCESS_VERSION) {
        $parent_page = get_page_by_path('my-account-area'); // Updated slug
        if ($parent_page == null) {
            // Create the parent page
            $parent_page_data = array(
                'post_title'    => 'My Account',
                'post_name'     => 'my-account-area', // Updated slug
                'post_content'  => '[my_account_area]',
                'post_status'   => 'publish',
                'post_author'   => 1,
                'post_type'     => 'page',
            );
            $parent_page_id = wp_insert_post(array_map('sanitize_text_field', $parent_page_data));

            // Add metadata to the parent page
            if ($parent_page_id && !is_wp_error($parent_page_id)) {
                update_post_meta($parent_page_id, '_unified_access_label', 'unified_page');
            }

            // Subpages data
            $sub_pages = array(
                array(
                    'post_title'    => 'Dashboard',
                    'post_name'     => 'dashboard-area', // Updated slug
                    'post_content'  => 'Welcome to the my account area page.',
                ),
                array(
                    'post_title'    => 'Member Access',
                    'post_name'     => 'member-access', // Updated slug
                    'post_content'  => '',
                ),
            );

            // Create subpages and add metadata
            foreach ($sub_pages as $sub_page_data) {
                $sub_page_data['post_status'] = 'publish';
                $sub_page_data['post_author'] = 1;
                $sub_page_data['post_type'] = 'page';
                $sub_page_data['post_parent'] = $parent_page_id;

                $sub_page_id = wp_insert_post(array_map('sanitize_text_field', $sub_page_data));

                // Add metadata to subpages
                if ($sub_page_id && !is_wp_error($sub_page_id)) {
                    update_post_meta($sub_page_id, '_unified_access_label', 'unified_page');
                }
            }
        }

        // Update the stored version to the new version
        update_option('unified_access_version', UTK_ACCESS_VERSION);
    }
}
