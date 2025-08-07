<?php

/**
 * Fired during plugin activation
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 */

/**
 * Fired during plugin activation.
 *
 * This class defines all code necessary to run during the plugin's activation.
 *
 * @since      1.0.0
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 * @author     Unified Web Design, LLC <support@unifiedwebdesign.com>
 */
class Unified_Access_Activator {
    /**
     * Plugin activation hook.
     *
     * @since    1.0.0
     */
    public static function activate() {
        if (empty(get_option('unified_access_version'))) {
            update_option('unified_access_version', '1.0.3');
            update_option('utk_unified_access_cookie_duration', '1-d');
            update_option('utk_unified_access_protect_type', 'post');
            self::create_my_account_area_page();
        }
    }

    /**
     * Create My Account area pages.
     *
     * @since    1.0.0
     */
    public static function create_my_account_area_page() {
        // Check if the parent page already exists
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
    }
}