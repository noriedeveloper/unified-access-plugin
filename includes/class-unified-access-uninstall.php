<?php

/**
 * Fired during plugin uninstallation
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 */

/**
 * Fired during plugin uninstallation.
 *
 * This class defines all code necessary to run during the plugin's uninstallation.
 *
 * @since      1.0.0
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 * @author     Unified Web Design <support@unifiedwebdesign.com>
 */
class Unified_Access_uninstall {

	/**
	 * Short Description. (use period)
	 *
	 * Long Description.
	 *
	 * @since    1.0.0
	 */
	public static function uninstall() {
		global $wpdb;
		delete_option('unified_access_version');
		delete_option('utk_unified_access_button_label');
		delete_option('utk_unified_access_desc_label');
		delete_option('utk_unified_access_cookie_duration');		
		$wpdb->query( "DELETE FROM $wpdb->options WHERE option_name LIKE '%unified_access_password_%' OR '%utk_unified_access_%'" );		
	}

}
