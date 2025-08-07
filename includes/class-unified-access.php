<?php

/**
 * The file that defines the core plugin class
 *
 * A class definition that includes attributes and functions used across both the
 * public-facing side of the site and the admin area.
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 */

/**
 * The core plugin class.
 *
 * This is used to define internationalization, admin-specific hooks, and
 * public-facing site hooks.
 *
 * Also maintains the unique identifier of this plugin as well as the current
 * version of the plugin.
 *
 * @since      1.0.0
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 * @author     Unified Web Design, LLC <support@unifiedwebdesign.com>
 */
class Unified_Access {

	/**
	 * The loader that's responsible for maintaining and registering all hooks that power
	 * the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      Unified_Access_Loader    $loader    Maintains and registers all hooks for the plugin.
	 */
	protected $loader;

	/**
	 * The unique identifier of this plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $plugin_name    The string used to uniquely identify this plugin.
	 */
	protected $plugin_name;

	/**
	 * The current version of the plugin.
	 *
	 * @since    1.0.0
	 * @access   protected
	 * @var      string    $version    The current version of the plugin.
	 */
	protected $version;

	/**
	 * Define the core functionality of the plugin.
	 *
	 * Set the plugin name and the plugin version that can be used throughout the plugin.
	 * Load the dependencies, define the locale, and set the hooks for the admin area and
	 * the public-facing side of the site.
	 *
	 * @since    1.0.0
	 */
	public function __construct() {
		if ( defined( 'UTK_ACCESS_VERSION' ) ) {
			$this->version = UTK_ACCESS_VERSION;
		} else {
			$this->version = '1.0.0';
		}
		$this->plugin_name = 'unified-access';

		$this->load_dependencies();
		$this->set_locale();
		$this->define_admin_hooks();
		$this->define_public_hooks();

	}

	/**
	 * Load the required dependencies for this plugin.
	 *
	 * Include the following files that make up the plugin:
	 *
	 * - Unified_Access_Loader. Orchestrates the hooks of the plugin.
	 * - Unified_Access_i18n. Defines internationalization functionality.
	 * - Unified_Access_Admin. Defines all hooks for the admin area.
	 * - Unified_Access_Public. Defines all hooks for the public side of the site.
	 *
	 * Create an instance of the loader which will be used to register the hooks
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function load_dependencies() {

		/**
		 * The class responsible for orchestrating the actions and filters of the
		 * core plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-unified-access-loader.php';

		/**
		 * The class responsible for defining internationalization functionality
		 * of the plugin.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'includes/class-unified-access-i18n.php';

		/**
		 * The class responsible for defining all actions that occur in the admin area.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'admin/class-unified-access-admin.php';

		/**
		 * The class responsible for defining all actions that occur in the public-facing
		 * side of the site.
		 */
		require_once plugin_dir_path( dirname( __FILE__ ) ) . 'public/class-unified-access-public.php';

		$this->loader = new Unified_Access_Loader();

	}

	/**
	 * Define the locale for this plugin for internationalization.
	 *
	 * Uses the Unified_Access_i18n class in order to set the domain and to register the hook
	 * with WordPress.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function set_locale() {

		$plugin_i18n = new Unified_Access_i18n();

		$this->loader->add_action( 'plugins_loaded', $plugin_i18n, 'load_plugin_textdomain' );

	}

	/**
	 * Register all of the hooks related to the admin area functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_admin_hooks() {

		$plugin_admin = new Unified_Access_Admin( $this->get_plugin_name(), $this->get_version() );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_styles' );
		$this->loader->add_action( 'admin_enqueue_scripts', $plugin_admin, 'enqueue_scripts' );
		$this->loader->add_action( 'admin_menu', $plugin_admin, 'add_admin_menu', 15 );
		$this->loader->add_action( 'init',$plugin_admin, 'save_unified_access_settings');
		$this->loader->add_filter( 'display_post_states',$plugin_admin,'unified_add_set_page_label', 999, 2 );
		$this->loader->add_action( 'wp_ajax_unified_access_generate_checkout_page', $plugin_admin, 'unified_access_generate_checkout_page');
		$this->loader->add_action( 'wp_ajax_utk_reset_email_settings', $plugin_admin, 'reset_email_settings');
		
	}

	/**
	 * Register all of the hooks related to the public-facing functionality
	 * of the plugin.
	 *
	 * @since    1.0.0
	 * @access   private
	 */
	private function define_public_hooks() {

		$plugin_public = new Unified_Access_Public( $this->get_plugin_name(), $this->get_version() );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_styles' );
		$this->loader->add_action( 'wp_enqueue_scripts', $plugin_public, 'enqueue_scripts' );
		$this->loader->add_filter( 'the_content', $plugin_public, 'custom_post_content_filter');
		$this->loader->add_action( 'wp_ajax_unified_access_check_post_password', $plugin_public, 'unified_access_check_post_password');
		$this->loader->add_action( 'wp_ajax_nopriv_unified_access_check_post_password', $plugin_public, 'unified_access_check_post_password');
		$this->loader->add_action( 'init', $plugin_public, 'utk_access_premium_content_endpoint' );
		$this->loader->add_filter( 'woocommerce_account_menu_items', $plugin_public, 'utk_access_premium_content_tab', 40 );
		$this->loader->add_filter( 'woocommerce_get_endpoint_url',  $plugin_public, 'utk_access_premium_content_url',10,4);

		$unified_access_wcs_data = get_option('unified_access_wcs_data');
		$unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_decode($unified_access_wcs_data,true) : array();				
		if(!empty($unified_access_wcs_data)) {
			foreach($unified_access_wcs_data as $key => $value) {
				$tab_title = !empty($value['tab_title']) ? $value['tab_title'] : '';
				$tab_content = !empty($value['tab_content']) ? $value['tab_content'] : '';
				$tab_title_slug = preg_replace('/[^A-Za-z0-9\-]/', '', $tab_title);				
				add_action( 'woocommerce_account_'.$tab_title_slug.'_endpoint',function() use ($tab_content) {
					echo wpautop(stripslashes($tab_content));
				});
			}			
		}
	}

	/**
	 * Run the loader to execute all of the hooks with WordPress.
	 *
	 * @since    1.0.0
	 */
	public function run() {
		$this->loader->run();
	}

	/**
	 * The name of the plugin used to uniquely identify it within the context of
	 * WordPress and to define internationalization functionality.
	 *
	 * @since     1.0.0
	 * @return    string    The name of the plugin.
	 */
	public function get_plugin_name() {
		return $this->plugin_name;
	}

	/**
	 * The reference to the class that orchestrates the hooks with the plugin.
	 *
	 * @since     1.0.0
	 * @return    Unified_Access_Loader    Orchestrates the hooks of the plugin.
	 */
	public function get_loader() {
		return $this->loader;
	}

	/**
	 * Retrieve the version number of the plugin.
	 *
	 * @since     1.0.0
	 * @return    string    The version number of the plugin.
	 */
	public function get_version() {
		return $this->version;
	}

}
