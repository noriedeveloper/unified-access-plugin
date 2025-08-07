<?php

/**
 * The admin-specific functionality of the plugin.
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/admin
 */

/**
 * The admin-specific functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the admin-specific stylesheet and JavaScript.
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/admin
 * @author     Unified Web Design, LLC <support@unifiedwebdesign.com>
 */
class Unified_Access_Admin {

	/**
	 * The ID of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $plugin_name    The ID of this plugin.
	 */
	private $plugin_name;

	/**
	 * The version of this plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 * @var      string    $version    The current version of this plugin.
	 */
	private $version;

	/**
	 * Initialize the class and set its properties.
	 *
	 * @since    1.0.0
	 * @param      string    $plugin_name       The name of this plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_styles() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Unified_Access_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Unified_Access_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */

		 wp_enqueue_style(
			'utk-access-admin-styles',
			UTK_UNIFIED_ACCESS_URL . 'admin/css/admin-styles.css',
			array(),
			UTK_UNIFIED_ACCESS_VERSION
		);

	}

	/**
	 * Register the JavaScript for the admin area.
	 *
	 * @since    1.0.0
	 */
	public function enqueue_scripts() {

		/**
		 * This function is provided for demonstration purposes only.
		 *
		 * An instance of this class should be passed to the run() function
		 * defined in Unified_Access_Loader as all of the hooks are defined
		 * in that particular class.
		 *
		 * The Unified_Access_Loader will then create the relationship
		 * between the defined hooks and the functions defined in this
		 * class.
		 */
		wp_enqueue_style( 'wp-color-picker' );

		wp_enqueue_script(
			'utk-access-admin-scripts',
			UTK_UNIFIED_ACCESS_URL . 'admin/js/admin.js',
			array('jquery', 'wp-color-picker'),
			UTK_UNIFIED_ACCESS_VERSION,
			true
		);

		wp_localize_script(
			'utk-access-admin-scripts',
			'unified_access_vars',
			array(
				'ajax_url' => admin_url('admin-ajax.php'),
				'nonce' => wp_create_nonce('unified-access-nonce'),
				'confirm_reset' => __('Are you sure you want to reset email settings to defaults?', 'utk-unified-access'),
				'reset_success' => __('Email settings have been reset to defaults.', 'utk-unified-access'),
				'reset_error' => __('Failed to reset email settings.', 'utk-unified-access')
			)
		);

		wp_localize_script(
			'utk-access-admin-scripts', // Match the handle used in wp_enqueue_script
			'unified_access_generate_checkout', // The JS object name
			array(
				'ajax_url' => admin_url('admin-ajax.php'), // WordPress AJAX URL
				'nonce'    => wp_create_nonce('unified-access-nonce') // Security nonce
			)
		);

	}

	/**
	 * Add admin menu for our plugin.
	 *
	 * @since    1.0.0
	 */
	public function add_admin_menu()
	{
		global $GLOBALS;
		
		if (empty($GLOBALS['admin_page_hooks'][UTK_ACCESS_DASHBOARD_SLUG])) {
			add_menu_page(
				__('Unified Plugins', 'utk-unified-access'),
				__('Unified Plugins', 'utk-unified-access'),
				'null',
				UTK_ACCESS_DASHBOARD_SLUG,
				array( $this, 'admin_dashboard_page_display' ),
				'dashicons-layout',
				60
			);
		}
		add_submenu_page(
			UTK_ACCESS_DASHBOARD_SLUG,
			__( 'Unified Access', 'utk-unified-access' ),
			__( 'Unified Access', 'utk-unified-access' ),
			'manage_options',
			'unified-access',
			array( $this, 'admin_unified_access_page_display' )
		);
	}

	/**
	 * Admin page display
	 */
	public function admin_unified_access_page_display(){
		include 'partials/unified-access-admin-display.php';
	}

	/**
	 * Handle resetting email settings to defaults
	 */
	public function reset_email_settings() {
		check_ajax_referer('utk_reset_email_settings', 'utk_reset_email_nonce');

		if (!current_user_can('manage_options')) {
			wp_send_json_error('Unauthorized');
			return;
		}

		$default_settings = array(
			'subject' => __('Your Access Details', 'utk-unified-access'),
			'header' => __('Your Purchase is Complete!', 'utk-unified-access'),
			'body' => __("Hello [name],\n\nThank you for your purchase! Your account has been created successfully.", 'utk-unified-access'),
			'footer' => __('If you have any questions, please contact support.', 'utk-unified-access')
		);

		update_option('utk_email_subject', $default_settings['subject']);
		update_option('utk_email_header', $default_settings['header']);
		update_option('utk_email_body', $default_settings['body']);
		update_option('utk_email_footer', $default_settings['footer']);

		wp_send_json_success($default_settings);
	}

	public function save_unified_access_settings() {

		if (isset($_POST['utk_access_save_btn']) && $_POST['utk_access_save_btn'] == 'Save Changes') {
			if (isset($_POST['unified_access_nonce']) && wp_verify_nonce($_POST['unified_access_nonce'], 'unified_access_nonce')) {

				$post_type_arr = !empty($_POST['protected_post_type']) ? $_POST['protected_post_type'] : array();
				$password_arr = !empty($_POST['protected_post_password']) ? $_POST['protected_post_password'] : array();
				$user_role_arr = !empty($_POST['utk_access_protected_user_role']) ? $_POST['utk_access_protected_user_role'] : array();
				$amount_arr = !empty($_POST['protected_post_amount']) ? $_POST['protected_post_amount'] : array();
				$product_arr = !empty($_POST['protected_post_product']) ? $_POST['protected_post_product'] : array();
				$payment_gatway_arr = !empty($_POST['protected_post_paypal']) ? $_POST['protected_post_paypal'] : array();

				$utk_unified_access_activate_paypal = isset($_POST['utk_unified_access_paypal_active']) ? 1 : 0;
           		$utk_unified_access_payment_mode = isset($_POST['utk_unified_access_payment_mode']) ? sanitize_text_field($_POST['utk_unified_access_payment_mode']) : '';


	            $utk_unified_access_sandbox_client_id = isset($_POST['utk_unified_access_sandbox_client_id']) ? sanitize_text_field($_POST['utk_unified_access_sandbox_client_id']) : '';
	            $utk_unified_access_sandbox_secret_key = isset($_POST['utk_unified_access_sandbox_secret_key']) ? sanitize_text_field($_POST['utk_unified_access_sandbox_secret_key']) : '';
	            $utk_unified_access_live_client_id = isset($_POST['utk_unified_access_live_client_id']) ? sanitize_text_field($_POST['utk_unified_access_live_client_id']) : '';
    	        $utk_unified_access_live_secret_key = isset($_POST['utk_unified_access_live_secret_key']) ? sanitize_text_field($_POST['utk_unified_access_live_secret_key']) : '';
				$taxonomy_type_arr = !empty($_POST['protected_taxonomy']) ? $_POST['protected_taxonomy'] : array();
				$taxonomy_password_arr = !empty($_POST['protected_taxonomy_password']) ? $_POST['protected_taxonomy_password'] : array();
				$taxonomy_user_role_arr = !empty($_POST['utk_access_protected_taxonomy_user_role']) ? $_POST['utk_access_protected_taxonomy_user_role'] : array();
				$utk_access_protected_wcs_tab_title_arr = !empty($_POST['utk_access_protected_wcs_tab_title']) ? $_POST['utk_access_protected_wcs_tab_title'] : array();
				$utk_access_protected_wcs_tab_content_arr = !empty($_POST['utk_access_protected_wcs_tab_content']) ? $_POST['utk_access_protected_wcs_tab_content'] : array();
				$unified_access_wc_user_role_dropdpwn_arr = !empty($_POST['utk_access_protected_wcs_role']) ? $_POST['utk_access_protected_wcs_role'] : array();				
				$utk_access_protected_wcs_custom_page = !empty($_POST['utk_access_protected_wcs_custom_page']) ? $_POST['utk_access_protected_wcs_custom_page'] : array();
				$utk_access_protected_wcs_custom_link = !empty($_POST['utk_access_protected_wcs_custom_link']) ? $_POST['utk_access_protected_wcs_custom_link'] : array();

				$utk_unified_protect_type = !empty($_POST['utk_unified_protect_type']) ? $_POST['utk_unified_protect_type'] : 'post';
				$utk_unified_desc_label = !empty($_POST['utk_unified_desc_label']) ? sanitize_text_field($_POST['utk_unified_desc_label']) : '';
				$utk_unified_button_label = !empty($_POST['utk_unified_button_label']) ? sanitize_text_field($_POST['utk_unified_button_label']) : '';
				$utk_unified_popup_cookie_duration = !empty($_POST['utk_unified_popup_cookie_duration']) ? sanitize_text_field($_POST['utk_unified_popup_cookie_duration']) : '';
				$popup_background = !empty($_POST['popup_background']) ? sanitize_text_field($_POST['popup_background']) : '';
				$popup_opacity_background = !empty($_POST['popup_opacity_background']) ? sanitize_text_field($_POST['popup_opacity_background']) : '';
				$popup_inner_background = !empty($_POST['popup_inner_background']) ? sanitize_text_field($_POST['popup_inner_background']) : '';
				$popup_text_color = !empty($_POST['popup_text_color']) ? sanitize_text_field($_POST['popup_text_color']) : '';
				$popup_btn_bg_color = !empty($_POST['popup_btn_bg_color']) ? sanitize_text_field($_POST['popup_btn_bg_color']) : '';
				$popup_btn_text_color = !empty($_POST['popup_btn_text_color']) ? sanitize_text_field($_POST['popup_btn_text_color']) : '';

				$utk_unified_access_warning_msg = !empty($_POST['utk_unified_access_warning_msg']) ? sanitize_text_field($_POST['utk_unified_access_warning_msg']) : '';
				$utk_unified_access_warning_button_link = !empty($_POST['utk_unified_access_warning_button_link']) ? sanitize_text_field($_POST['utk_unified_access_warning_button_link']) : '';
				$utk_unified_access_warning_button_text = !empty($_POST['utk_unified_access_warning_button_text']) ? sanitize_text_field($_POST['utk_unified_access_warning_button_text']) : '';

				// Add email customization settings
				$email_subject = isset($_POST['utk_email_subject']) ? sanitize_text_field($_POST['utk_email_subject']) : '';
				$email_header = isset($_POST['utk_email_header']) ? sanitize_text_field($_POST['utk_email_header']) : '';
				$email_body = isset($_POST['utk_email_body']) ? sanitize_textarea_field($_POST['utk_email_body']) : '';
				$email_footer = isset($_POST['utk_email_footer']) ? sanitize_text_field($_POST['utk_email_footer']) : '';

				update_option('utk_email_subject', $email_subject);
				update_option('utk_email_header', $email_header);
				update_option('utk_email_body', $email_body);
				update_option('utk_email_footer', $email_footer);

				update_option('utk_unified_access_button_label',$utk_unified_button_label);
				update_option('utk_unified_access_desc_label',$utk_unified_desc_label);
				update_option('utk_unified_access_cookie_duration',$utk_unified_popup_cookie_duration);
				update_option('utk_unified_access_popup_background',$popup_background);
				update_option('utk_unified_access_popup_background_opacity',$popup_opacity_background);
				update_option('utk_unified_access_popup_inner_background',$popup_inner_background);
				update_option('utk_unified_access_popup_text_color',$popup_text_color);
				update_option('utk_unified_access_popup_btn_bg_color',$popup_btn_bg_color);
				update_option('utk_unified_access_popup_btn_text_color',$popup_btn_text_color);
				update_option('utk_unified_access_protect_type',$utk_unified_protect_type);
				update_option('utk_unified_access_warning_msg',$utk_unified_access_warning_msg);
				update_option('utk_unified_access_warning_button_link',$utk_unified_access_warning_button_link);
				update_option('utk_unified_access_warning_button_text',$utk_unified_access_warning_button_text);
				update_option('utk_unified_access_paypal_active', $utk_unified_access_activate_paypal);
           		update_option('utk_unified_access_payment_mode', $utk_unified_access_payment_mode);
           		update_option('utk_unified_access_sandbox_client_id', $utk_unified_access_sandbox_client_id);
           		update_option('utk_unified_access_sandbox_secret_key', $utk_unified_access_sandbox_secret_key);
           		update_option('utk_unified_access_live_client_id', $utk_unified_access_live_client_id);
           		update_option('utk_unified_access_live_secret_key', $utk_unified_access_live_secret_key);
				
				foreach($post_type_arr as $key => $value) {
					
					$password = !empty( $password_arr[$key]) ? $password_arr[$key] : '';
					$user_role = !empty( $user_role_arr[$key]) ? $user_role_arr[$key] : '';
					$amount = !empty( $amount_arr[$key]) ? $amount_arr[$key] : '';
					$product = !empty( $product_arr[$key]) ? $product_arr[$key] : '';
					$payment_gatway = !empty( $payment_gatway_arr[$key]) ? $payment_gatway_arr[$key] : '';
					update_option("unified_access_password_$value", $password);
					update_option("unified_access_user_role_$value", $user_role);
					update_option("unified_access_amount_$value", $amount);
					update_option("unified_access_product_$value", $product);
					update_option("unified_access_paypal_$value", $payment_gatway);
				}
				$taxonomy_data = array();
				foreach($taxonomy_type_arr as $key => $value) {
					if(!empty($value)) {
						$password = !empty( $taxonomy_password_arr[$key]) ? $taxonomy_password_arr[$key] : '';
						$user_role = !empty( $taxonomy_user_role_arr[$key]) ? $taxonomy_user_role_arr[$key] : '';
						$taxonomy_data[] = array(
							'name' => $value,
							'password' => $password,
							'role' => $user_role,
						);
					}
				}				
				$taxonomy_data = !empty($taxonomy_data) ? json_encode($taxonomy_data) : '';
				update_option("unified_access_taxonomy_data",$taxonomy_data);
				$unified_access_wcs_data = array();
				foreach($unified_access_wc_user_role_dropdpwn_arr as $key => $value) {
					if(!empty($value)) {

						$tab_title = !empty( $utk_access_protected_wcs_tab_title_arr[$key]) ? $utk_access_protected_wcs_tab_title_arr[$key] : '';
						$tab_content = !empty( $utk_access_protected_wcs_tab_content_arr[$key]) ? $utk_access_protected_wcs_tab_content_arr[$key] : '';
						$tab_custom_link = !empty( $utk_access_protected_wcs_custom_link[$key]) ? $utk_access_protected_wcs_custom_link[$key] : '';
						$tab_custom_page = !empty( $utk_access_protected_wcs_custom_page[$key]) ? $utk_access_protected_wcs_custom_page[$key] : '';						
						$unified_access_wcs_data[] = array(
							'tab_title' => $tab_title,
							'tab_content' => $tab_content,
							'role' => $value,
							'custom_link' => $tab_custom_link,
							'custom_page' => $tab_custom_page,
						);
					}
				}
				
				$unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_encode($unified_access_wcs_data) : '';
				update_option("unified_access_wcs_data",$unified_access_wcs_data);
				$admin_page_url = admin_url( 'admin.php?page=unified-access&success=true' );
				wp_safe_redirect( $admin_page_url );
				exit();	
			}
		}
	}

	public function unified_add_set_page_label($states, $post = null) {
		if (!isset($post->ID)) {
			return $states;
		}
	
		// Check for the unified page label via metadata
		$unified_label = get_post_meta($post->ID, '_unified_access_label', true);
		if ($unified_label === 'unified_page') {
			$states[] = '<span class="unified-set-page-label">Unified Page</span>';
		}
	
		// Check for the unified access protected label via metadata
		$protected_label = get_post_meta($post->ID, '_unified_access_protected', true);
		if ($protected_label === 'protected') {
			$states[] = '<span class="unified-set-page-label-protected">Protected</span>';
		}
	
		return $states;
	}

	public function unified_access_generate_checkout_page() {
		
		$capabilities = array(
			'read'                   => true,
			'edit_posts'             => false,
			'delete_posts'           => false,
			'publish_posts'          => false,
			'upload_files'           => false,
		);
		$role_exists = get_role('unified_customer');
		$role_message = '';
		if (!$role_exists) {
			add_role('unified_customer', 'Unified Customer', $capabilities);
			$role_message = 'Unified Customer role created successfully.';
		} else {
			$role_message = 'Unified Customer role already exists.';
		}
		$page = get_page_by_path('unified-checkout');
		$checkout_page_message = '';
		$checkout_page_link = '';
		if ($page == null) {
			if (use_block_editor_for_post_type('page')) {
				// Directly use Gutenberg block syntax
				$page_content = '<!-- wp:shortcode -->[unified_checkout]<!-- /wp:shortcode -->';
			} else {
				$page_content = '[unified_checkout]';
			}
			
			$page_data = array(
				'post_title'    => 'Unified Checkout',
				'post_name'     => 'unified-checkout',
				'post_content'  => $page_content, // Properly formatted block content
				'post_status'   => 'publish',
				'post_author'   => get_current_user_id(),
				'post_type'     => 'page',
			);
			
			// Insert the post
			$generate_checkout_page = wp_insert_post($page_data);

			// Check for errors and update metadata
			if ($generate_checkout_page && !is_wp_error($generate_checkout_page)) {
				$checkout_page_message = 'Checkout page generated successfully.';
				$checkout_page_link = get_permalink($generate_checkout_page);

				// Add label metadata for the page
				update_post_meta($generate_checkout_page, '_unified_access_label', 'unified_page');
			} else {
				$checkout_page_message = 'Failed to generate checkout page.';

				// Log the error if available
				if (is_wp_error($generate_checkout_page)) {
					error_log('Page generation error: ' . $generate_checkout_page->get_error_message());
				}
			}			
		} else {
			$checkout_page_message = 'Checkout page already exists.';
			// Add label metadata if the page already exists
			update_post_meta($page->ID, '_unified_access_label', 'unified_page');
		}
		$response = array(
			'role_variant' => !$role_exists ? 'success' : 'info',
			'role_msg' => $role_message,
			'page_variant' => !$page ? 'success' : 'info',
			'checkout_page_message' => $checkout_page_message,
			'checkout_page_link' => $checkout_page_link
		);
		wp_send_json($response);
	}
	
}
