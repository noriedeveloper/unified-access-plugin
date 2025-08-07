<?php

/**
 * The public-facing functionality of the plugin.
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/public
 */

/**
 * The public-facing functionality of the plugin.
 *
 * Defines the plugin name, version, and two examples hooks for how to
 * enqueue the public-facing stylesheet and JavaScript.
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/public
 * @author     Unified Web Design, LLC <support@unifiedwebdesign.com>
 */
class Unified_Access_Public {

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
	 * @param      string    $plugin_name       The name of the plugin.
	 * @param      string    $version    The version of this plugin.
	 */
	public function __construct( $plugin_name, $version ) {

		$this->plugin_name = $plugin_name;
		$this->version = $version;

	}

	/**
	 * Register the stylesheets for the public-facing side of the site.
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
			'utk-access-public-styles',
			UTK_UNIFIED_ACCESS_URL . 'public/css/public-styles.css',
			array(),
			UTK_UNIFIED_ACCESS_VERSION
		);


		$cusom_css = '';
		// Background color setting
		$utk_unified_access_popup_bg_color = get_option('utk_unified_access_popup_background');
		$utk_unified_access_popup_inner_bg_color = get_option('utk_unified_access_popup_inner_background');		
		$utk_unified_access_popup_bg_opacity = get_option('utk_unified_access_popup_background_opacity');

		$rgba = $this->hex2rgba($utk_unified_access_popup_bg_color, $utk_unified_access_popup_bg_opacity);
		if(!empty($utk_unified_access_popup_bg_color) && !empty($utk_unified_access_popup_bg_opacity)){
			$cusom_css .= '#unified-access-password-popup{background-color: '.$rgba.';}';
		}
		if(!empty($utk_unified_access_popup_bg_color)){
			$cusom_css .= '#unified-access-password-popup .unified-access-password-popup-content{
			background-color: '.$utk_unified_access_popup_inner_bg_color.';}';
		}
		wp_add_inline_style($this->plugin_name,$cusom_css);

	}

	/**
	 * Register the JavaScript for the public-facing side of the site.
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

		wp_enqueue_script(
			'utk-access-public-scripts',
			UTK_UNIFIED_ACCESS_URL . 'public/js/public.js',
			array('jquery'),
			UTK_UNIFIED_ACCESS_VERSION,
			true
		);

		wp_localize_script( $this->plugin_name, 'unified_access_vars', array(
			'ajax_url'       => admin_url( 'admin-ajax.php' ),				
		) );
		wp_enqueue_script( $this->plugin_name );
	}

	function custom_post_content_filter($content) {
		if(is_single()) {
			global $post;
			$post_id = get_the_ID();
			$post_type = get_post_type($post);

			$unified_access_password = get_option('unified_access_password_'.$post_type);
			$unified_access_user_role = get_option('unified_access_user_role_'.$post_type);			
			$utk_unified_protect_type = get_option('utk_unified_access_protect_type');
			$utk_unified_protect_type = !empty($utk_unified_protect_type) ? esc_html($utk_unified_protect_type) : 'post';

			$stored_taxonomy_cookie = array();
			$stored_hash = '';
			$post_ids_arr = array();

			$post_validation = 0;
			$taxonomy_validation = 0;
			$utk_unified_taxonomy_id = 0;

			$utk_unified_access_warning_msg = get_option('utk_unified_access_warning_msg');
			$utk_unified_access_warning_button_link = get_option('utk_unified_access_warning_button_link');
			$utk_unified_access_warning_button_text = get_option('utk_unified_access_warning_button_text');
			$utk_unified_access_warning_msg = !empty($utk_unified_access_warning_msg) ? esc_html($utk_unified_access_warning_msg) : 'Sorry, you do not have access to this content.';
			$utk_unified_access_warning_button_link = !empty($utk_unified_access_warning_button_link) ? $utk_unified_access_warning_button_link : home_url();
			$utk_unified_access_warning_button_text = !empty($utk_unified_access_warning_button_text) ? esc_html($utk_unified_access_warning_button_text) : 'Get Access Here';
			
			$unauthorize_contnet = '
			<style>
			.utk-access-restrict-content { text-align:center; display:block; width:100%; }			
			.utk-access-restrict-content .utk-access-rc {    font-size: 22px;}
			.utk-access-restrict-content .utk-get-access-btn { margin-top:20px; }
			.utk-access-restrict-content .utk-get-access-btn a{ padding:10px; text-decoration:none; background-color: green;color: #fff; }
			</style>
			<div class="utk-access-restrict-content">
				<div class="utk-access-rc hide-for-author">'.$utk_unified_access_warning_msg.'</div>
				<div class="utk-get-access-btn"><a href="'.$utk_unified_access_warning_button_link.'" target="_blank">'.$utk_unified_access_warning_button_text.'</a></div>
			</div>';

			
			if($utk_unified_protect_type == 'post') {
				$stored_hash = 	!empty($_COOKIE['unified-pt-'.$post_type]) ? $_COOKIE['unified-pt-'.$post_type] : '' ;
				if(!empty($unified_access_password)){				
					$post_validation = 1;
					if(!empty($stored_hash) && hash_equals($stored_hash,md5($unified_access_password)) ) {
						$post_validation = 0;
					}
				}
				
				if($unified_access_user_role != ''){
					if (!current_user_can($unified_access_user_role)) {
						if (!current_user_can('administrator')) {
							$content = $unauthorize_contnet;
						}						
					}
				}
				if($unified_access_user_role != ''){
					if (!current_user_can($unified_access_user_role)) {
						if (!current_user_can('administrator')) {
							add_filter('comments_open', '__return_false', 10, 2);
							add_filter('pings_open', '__return_false', 10, 2);						
							add_filter('comments_array', '__return_empty_array', 99999, 2);
							$content = $unauthorize_contnet;
						}
					}
    			}
				
			} else {

				$taxonomies=get_taxonomies('','names');
				$post_ids = wp_get_post_terms($post_id, $taxonomies,  array("fields" => "ids"));
				foreach($post_ids as $key => $value) {
					$post_ids_arr[] = $value;					
					$stored_taxonomy_cookie[$value] = 	!empty($_COOKIE['unified-ti-'.$value]) ? $_COOKIE['unified-ti-'.$value] : '' ;
				}					

				$unified_access_taxonomy_data = get_option('unified_access_taxonomy_data');				
				$unified_access_taxonomy_data = !empty($unified_access_taxonomy_data) ? json_decode($unified_access_taxonomy_data,true) : array();
				$taxonomy_data = array();				

				foreach($unified_access_taxonomy_data as $key => $value) {
					if(!empty($value['name'])) {
						$taxonomy_data[$value['name']] = array(
							'password' =>!empty($value['password']) ? $value['password'] : '',
							'role' => !empty($value['role']) ? $value['role'] : '',
						);
					}
				}

				if(!empty($this->unified_compare_taxonomy_array($post_ids_arr,$taxonomy_data))) {
					$taxonomy_validation = 1;
					$utk_unified_taxonomy_id = $this->unified_compare_taxonomy_array($post_ids_arr,$taxonomy_data);
					if(!empty($utk_unified_taxonomy_id) && !empty($stored_taxonomy_cookie[$utk_unified_taxonomy_id]) && hash_equals($stored_taxonomy_cookie[$utk_unified_taxonomy_id] ,md5($taxonomy_data[$utk_unified_taxonomy_id]['password']))) {
						$taxonomy_validation = 0;
					}
				}
							
				if(!empty($this->unified_compare_taxonomy_array_role($post_ids_arr,$taxonomy_data))) {
					$utk_unified_taxonomy_id = $this->unified_compare_taxonomy_array_role($post_ids_arr,$taxonomy_data);
					if(!empty($utk_unified_taxonomy_id) && !empty($taxonomy_data[$utk_unified_taxonomy_id]['role']) && !current_user_can($taxonomy_data[$utk_unified_taxonomy_id]['role'])) {
						if (!current_user_can('administrator')) {
							$content = $unauthorize_contnet;
						}
					}
				}

				if($unified_access_user_role != ''){
					if (!current_user_can($unified_access_user_role)) {
						if (!current_user_can('administrator')) {
							add_filter('comments_open', '__return_false', 10, 2);
							add_filter('pings_open', '__return_false', 10, 2);
							add_filter('comments_array', '__return_empty_array', 99999, 2);
							$content = $unauthorize_contnet;
						}
					}
    			}				
			}

			if(!empty($post_validation) || !empty($taxonomy_validation) ) {

					$utk_unified_access_button_label = get_option('utk_unified_access_button_label');
					$utk_unified_access_desc_label = get_option('utk_unified_access_desc_label');
					$utk_unified_access_popup_text_color = get_option('utk_unified_access_popup_text_color');
					$utk_unified_access_popup_btn_bg_color = get_option('utk_unified_access_popup_btn_bg_color');
					$utk_unified_access_popup_btn_text_color = get_option('utk_unified_access_popup_btn_text_color');
					$utk_unified_access_popup_button_bg_color = !empty($utk_unified_access_popup_btn_bg_color) ? esc_html($utk_unified_access_popup_btn_bg_color) : '#2e91ca';
					$utk_unified_access_popup_button_text_color = !empty($utk_unified_access_popup_btn_text_color) ? esc_html($utk_unified_access_popup_btn_text_color) : '#ffffff';
					$utk_unified_access_popup_text_color = !empty($utk_unified_access_popup_text_color) ? esc_html($utk_unified_access_popup_text_color) : '#000';
					
					$utk_unified_access_desc_label  = !empty($utk_unified_access_desc_label) ? esc_html(stripslashes($utk_unified_access_desc_label)) : "you'll need to login to see this content";
					$utk_unified_access_button_label  = !empty($utk_unified_access_button_label) ? esc_html(stripslashes($utk_unified_access_button_label)) : 'Submit';									

					// popup text color
					$popup_text_color = 'style="color:'.$utk_unified_access_popup_text_color.';"';
					$popup_btn_bg_text_color = 'style="background-color:'.$utk_unified_access_popup_button_bg_color.';color:'.$utk_unified_access_popup_button_text_color.';"';	

					$content ='
					<div id="unified-access-password-popup" class="unified-access-password-popup">
						<div class="unified-access-password-popup-content">
							<div class="unified-access-password-popup-heading">
								<p '.$popup_text_color.'>'.$utk_unified_access_desc_label.'</p>
							</div>
							<form action="" id="unified_access_sp_form" method="post">
								<div class="unified-access-popup-password-filed">
									<label for="unified-access-post-password" '.$popup_text_color.'>Password:</label>
									<input type="password" placeholder="Enter Password"  name="unified_access_post_password" id="unified-access-post-password" size="20" required/>
									<input type="hidden" name="action" value="unified_save_post_password" />
									<input type="hidden" name="post_id" id="unified-access-post-id"value="'.$post_id.'" />
									<input type="hidden" name="post_type" id="unified-access-post-type" value="'.$post_type.'" />
									<input type="hidden" name="protect_type" id="unified-access-protect-type" value="'.$utk_unified_protect_type.'" />
									<input type="hidden" name="taxonomy_id" id="unified-access-taxonomy-id" value="'.$utk_unified_taxonomy_id.'" />
								</div>
								<div class="unified-access-popup-submit">
									<input '.$popup_btn_bg_text_color.' type="button" id="unified-access-submit-password-form" name="Submit" value="'.$utk_unified_access_button_label.'" />
								</div>
							</form>
						</div>
					</div>';
			}			
		}
		return $content;	
	}
	function unified_compare_taxonomy_array($ids,$conditions) {		
		foreach($conditions as $key => $value){
			if(in_array($key,$ids)  && !empty( $value['password'])) {
				return $key;
			}
		}
		return 0;
	}

	function unified_compare_taxonomy_array_role($ids,$conditions) {		
		foreach($conditions as $key => $value){
			if(in_array($key,$ids)  && !empty( $value['role'])) {
				return $key;
			}
		}
		return 0;
	}
	function unified_compare_terms($ids,$conditions,$taxonomy_password_data) {
		foreach($conditions as $key => $value){
			if(in_array($value,$ids) && !empty($taxonomy_password_data[$key])) {
				return true;
			}
		}
		return false;

	}

	function hex2rgba($color, $opacity = false) {

		$default = 'rgb(0,0,0)';

		//Return default if no color provided
		if(empty($color)) 
          return $default; 

		//Sanitize $color if "#" is provided 
        if ($color[0] == '#' ) {
        	$color = substr( $color, 1 );
        }

        //Check if color has 6 or 3 characters and get values
        if (strlen($color) == 6) {
                $hex = array( $color[0] . $color[1], $color[2] . $color[3], $color[4] . $color[5] );
        } elseif ( strlen( $color ) == 3 ) {
                $hex = array( $color[0] . $color[0], $color[1] . $color[1], $color[2] . $color[2] );
        } else {
                return $default;
        }

        //Convert hexadec to rgb
        $rgb =  array_map('hexdec', $hex);

        //Check if opacity is set(rgba or rgb)
        if($opacity){
        	if(abs($opacity) > 1)
        		$opacity = 1.0;
        	$output = 'rgba('.implode(",",$rgb).','.$opacity.')';
        } else {
        	$output = 'rgb('.implode(",",$rgb).')';
        }

        //Return rgb(a) color string
        return $output;
	}	

	function unified_access_check_post_password() {
		$response = array(
			'variant' => 'error',
			'msg' => '',
		);
		if(!empty($_REQUEST['action']) && $_REQUEST['action'] == 'unified_access_check_post_password' && !empty($_REQUEST['protect_type']) ) {
			$password = !empty($_REQUEST['pass']) ? $_REQUEST['pass'] :'';
			if(!empty($password)) {
				$utk_unified_access_cookie_duration = get_option('utk_unified_access_cookie_duration');
				$utk_unified_access_cookie_duration = !empty($utk_unified_access_cookie_duration) ? esc_html($utk_unified_access_cookie_duration) : '1-d';
				$cookie_lifespan = 0;
				if($utk_unified_access_cookie_duration == 'per_session') {
				} elseif($utk_unified_access_cookie_duration == '1-d' ) {
					$cookie_lifespan = 1;
				} elseif($utk_unified_access_cookie_duration == '3-d' ) {
					$cookie_lifespan = 3;
				} elseif($utk_unified_access_cookie_duration == '7-d' ) {
					$cookie_lifespan = 7;
				} elseif($utk_unified_access_cookie_duration == '14-d' ) {
					$cookie_lifespan = 14;
				} elseif($utk_unified_access_cookie_duration == '30-d' ) {
					$cookie_lifespan = 30;
				}
				$expiration_time = 0;
				if($cookie_lifespan > 0) {
					$expiration_time = time() + 3600 * 24 * $cookie_lifespan;
				}
				$type = esc_html($_REQUEST['protect_type']);
				if($type == 'post' && !empty($_REQUEST['post_id'])) {				
					$post_id = intval($_REQUEST['post_id']);
					$post_type = get_post_type($post_id);							
					$unified_access_password = get_option('unified_access_password_'.$post_type);
					if(!empty($unified_access_password)) {
						if($unified_access_password == $password) {
							$cookie_name = 'unified-pt-'.$post_type;						
							$cookie_value = md5($unified_access_password);
							setcookie($cookie_name, $cookie_value, $expiration_time, "/");
							$response = array(
								'variant' => 'success',
								'msg' => 'password correct',
							);
						} else {
							$response = array(
								'variant' => 'error',
								'msg' => 'Incorrent Password Please try again.',
							);
						}
					} else {
						$response = array(
							'variant' => 'success',
							'msg' => '',
						);
					}
				} elseif($type == 'taxonomy' && !empty($_REQUEST['taxonomy_id'])) {
					$unified_access_taxonomy_data = get_option('unified_access_taxonomy_data');				
					$unified_access_taxonomy_data = !empty($unified_access_taxonomy_data) ? json_decode($unified_access_taxonomy_data,true) : array();		
					$taxonomy_data = array();				
					foreach($unified_access_taxonomy_data as $key => $value) {
						if(!empty($value['name'])) {
							$taxonomy_data[$value['name']] = array(
								'password' =>!empty($value['password']) ? $value['password'] : '',
								'role' => !empty($value['role']) ? $value['role'] : '',
							);
						}
					}
					$taxonomy_id = intval($_REQUEST['taxonomy_id']);
					$taxonomy_password = !empty( $taxonomy_data[$taxonomy_id]['password']) ? $taxonomy_data[$taxonomy_id]['password'] : '';
					if(!empty($taxonomy_password)) {
						if($taxonomy_password == $password) {
							$cookie_name = 'unified-ti-'.$taxonomy_id;						
							$cookie_value = md5($taxonomy_password);
							setcookie($cookie_name, $cookie_value, $expiration_time, "/");
							$response = array(
								'variant' => 'success',
								'msg' => 'password correct',
							);
						} else {
							$response = array(
								'variant' => 'error',
								'msg' => 'Incorrent Password Please try again.',
							);
						}
					} else {
						$response = array(
							'variant' => 'success',
							'msg' => '',
						);
					}
				}
			}
		}
		wp_send_json($response);
	}

	public function utk_access_premium_content_tab($menu_links) {
		$unified_access_wcs_data = get_option('unified_access_wcs_data');
		$unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_decode($unified_access_wcs_data,true) : array();
		if(!empty($unified_access_wcs_data)) {
			foreach($unified_access_wcs_data as $key => $value) {				
				if(!empty($value['role'])) {
					$u_role = esc_html($value['role']);
					$c_user = wp_get_current_user(); 
					$u_roles = ( array ) $c_user->roles;				
					if( !empty($u_role) && !empty($u_roles) && in_array($u_role,$u_roles)) {
						$tab_title = !empty($value['tab_title']) ? stripslashes($value['tab_title']) : '';
						$tab_title_slug = preg_replace('/[^A-Za-z0-9\-]/', '', $tab_title);
						$menu_links = array_slice( $menu_links, 0, 1, true )
						+ array( $tab_title_slug => $tab_title )
						+ array_slice( $menu_links, 1, null, true );
					}
				}
			}
		}		

		return $menu_links;		
	}

	public function utk_access_premium_content_endpoint() {
		$unified_access_wcs_data = get_option('unified_access_wcs_data');
		$unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_decode($unified_access_wcs_data,true) : array();		
		if(!empty($unified_access_wcs_data)) {
			foreach($unified_access_wcs_data as $key => $value) {				
				if(!empty($value['role'])) {
					$u_role = esc_html($value['role']);					
					$c_user = wp_get_current_user(); 
					$u_roles = ( array ) $c_user->roles;
					if( !empty($u_role) && !empty($u_roles) && in_array($u_role,$u_roles)) {					
						$tab_title = !empty($value['tab_title']) ? stripslashes($value['tab_title']) : '';
						$custom_link = !empty($value['custom_link']) ? stripslashes($value['custom_link']) : '';
						$custom_link = !empty($value['custom_page']) ? stripslashes($value['custom_page']) : '';
						if(empty($custom_link) && empty($custom_page)) {
							$tab_title_slug = preg_replace('/[^A-Za-z0-9\-]/', '', $tab_title); 
							add_rewrite_endpoint($tab_title_slug, EP_PAGES );
						}
					}
				}
			}
			flush_rewrite_rules();
		}		
	}

	public function utk_access_premium_content_url( $url, $endpoint, $value, $permalink) {

		$unified_access_wcs_data = get_option('unified_access_wcs_data');
		$unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_decode($unified_access_wcs_data,true) : array();		
		if(!empty($unified_access_wcs_data)) {
			foreach($unified_access_wcs_data as $key => $value) {				
				if(!empty($value['role'])) {
					$u_role = esc_html($value['role']);
					$c_user = wp_get_current_user();
					$u_roles = ( array ) $c_user->roles;
					if( !empty($u_role) && !empty($u_roles) && in_array($u_role,$u_roles)) {
						$tab_title = !empty($value['tab_title']) ? stripslashes($value['tab_title']) : '';
						$tab_title_slug = preg_replace('/[^A-Za-z0-9\-]/', '', $tab_title);
						if($tab_title_slug === $endpoint) {
							$custom_link = !empty($value['custom_link']) ? stripslashes($value['custom_link']) : '';
							$custom_page = !empty($value['custom_page']) ? stripslashes($value['custom_page']) : '';
							if(!empty($custom_link)) {
								$url= esc_url($custom_link);
							} elseif(!empty($custom_page)) {
								$url= esc_url(get_permalink($custom_page));
							}
						}
					}
				}
			}
		}
		return $url;
	}
	
}