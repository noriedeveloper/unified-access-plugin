<?php
/**
 * Provide an admin area view for the plugin
 *
 * This file is used to markup the admin-facing aspects of the plugin.
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/admin/partials
 */

?>

<section class="toggle-content-right-area" id="unified-access-wrapper-panel">
    <form method="post" action="">
        <?php wp_nonce_field('utk_save_settings_nonce', 'utk_save_settings_nonce_field'); ?>
        <div class="utk-top-title-button-wrapper">
            <h2 class="title-main"><?php esc_html_e('Unified Access Settings', 'utk-unified-access'); ?></h2>
            <div class="btnsavechnages">
                <p class="submit"><input type="submit" name="utk_access_save_btn" id="utk_access_save_btn" class="button button-primary" value="<?php esc_attr_e('Save Changes', 'utk-unified-access'); ?>"></p>
            </div>
        </div> 
        
        <div class="uac-tab-setting-form">
            <ul class="tabs">
                <li class="tab" data-target="#uac-dashboard">
                    <a href="#uac-dashboard"><?php esc_html_e('Access Control', 'utk-unified-access'); ?></a>
                </li>
                <li class="tab" data-target="#uac-style">
                    <a href="#uac-style"><?php esc_html_e('Style & Messaging', 'utk-unified-access'); ?></a>
                </li>
                <li class="tab" data-target="#uac-wc-setting">
                    <a href="#uac-wc-setting"><?php _e( 'WooCommerce Account Tab', 'utk-unified-access' ); ?></a>
                </li>
                <li class="tab" data-target="#uac-payment">
                    <a href="#uac-payment"><?php esc_html_e('Payment Gateways', 'utk-unified-access'); ?></a>
                </li>
                <li class="tab" data-target="#uac-order">
                    <a href="#uac-order"><?php esc_html_e('Payment History', 'utk-unified-access'); ?></a>
                </li>
		
            </ul> 
            <div id="uac-dashboard" class="tab-content">
                <div class="unified-access-popup-default-settings">         
                    <?php wp_nonce_field('unified_access_nonce', 'unified_access_nonce'); ?>
                    
                    <div class="unified-popup-settings-label">
                        <span><?php esc_html_e('Protect Posts, Pages, Categories and Tags', 'utk-unified-access'); ?></span>
                    </div>
                    <?php
                        $utk_unified_protect_type = get_option('utk_unified_access_protect_type');
                        $utk_unified_protect_type = !empty($utk_unified_protect_type) ? esc_html($utk_unified_protect_type) : 'post';
                    ?>            
                    <div class="btn-alignments-cust">
                        <h3 class="sub-head-cust"><?php esc_html_e('Protect content By:', 'utk-unified-access'); ?></h3>
                        <label><input type="radio" class="utk-unified-protect-type" name="utk_unified_protect_type" value="post" <?php checked($utk_unified_protect_type, 'post'); ?>><?php esc_html_e('Post type', 'utk-unified-access'); ?></label>
                        <label><input type="radio" class="utk-unified-protect-type" name="utk_unified_protect_type" value="taxonomy" <?php checked($utk_unified_protect_type, 'taxonomy'); ?>><?php esc_html_e('Taxonomy', 'utk-unified-access'); ?></label>
                    </div>
                    <div class="protect-posttype" <?php echo $utk_unified_protect_type == 'post' ? 'style="display:block;"' : 'style="display:none;"'; ?>>
                        <?php            
                        $post_types = get_post_types(array('public' => true), 'objects');    
                        unset($post_types['page']);
                        unset($post_types['product']);
                        unset($post_types['attachment']);    
                        ?>
                        <?php foreach ($post_types as $post_type) :            
                                $password = get_option('unified_access_password_'.$post_type->name);
                                $password  = !empty($password ) ? $password  : '';
                                $user_role = get_option('unified_access_user_role_'.$post_type->name);
                                $user_role  = !empty($user_role ) ? $user_role  : '';
                                $amount = get_option('unified_access_amount_'.$post_type->name);
                                $amount = !empty($amount) ? $amount : '';
                                $payment_gatway = get_option('unified_access_paypal_'.$post_type->name);
                                $payment_gatway = !empty($payment_gatway) ? $payment_gatway : '';
                                $payment_gateway_field_id = 'payment_gateway_field_' . $post_type->name;
                                $utk_unified_access_activate_paypal = get_option('utk_unified_access_paypal_active');

                            ?>
                            <div class="unified-access-settings">
                                <?php 
                                $post_field_id = 'protected_post_type_' . esc_attr($post_type->name);
                                $post_list_field_id = 'protected_post_type_list_' . esc_attr($post_type->name);
                                ?>  
                                <div class="unified-access-post">
                                    <label for="<?php echo esc_attr($post_field_id); ?>"><?php esc_html_e('Post Type', 'utk-unified-access'); ?></label> 
                                    <input type="text" name="protected_post_type_list" id="<?php echo esc_attr($post_list_field_id); ?>" value ="<?php echo esc_attr($post_type->name); ?>" disabled>
                                    <input type="hidden" name="protected_post_type[]" id="<?php echo esc_attr($post_field_id); ?>" value ="<?php echo esc_attr($post_type->name); ?>">           
                                </div>
                                <?php 
                                $field_id = 'post_type_password_'.$post_type->name;
                                $unified_access_user = 'post_type_user_role_'.$post_type->name;
                                ?>                
                                <div class="unified-access-password">
                                   <div class="unified-password-post-access">
                                        <label for="<?php echo $field_id;?>" ><?php _e('Set Password' , 'utk-unified-access' ); ?></label>
                                        <input type="password" class="password-input" name="protected_post_password[]" id="<?php echo $field_id;?>" value="<?php echo $password; ?>">
                                        <span class="unified-access-toggle-password dashicons dashicons-hidden" aria-hidden="true"></span>
                                        <span class="unified-clear-password dashicons dashicons-no-alt"></span>
                                    </div>
                                    <div class="unified_user_role_post_access">
                                        <label class="user_role_label" for="<?php echo esc_attr($unified_access_user); ?>"><?php esc_html_e('Set Role (Only visible for selected user role)', 'utk-unified-access'); ?></label>
                                        <select class="unified_access_user_role_dropdpwn" id="<?php echo esc_attr($unified_access_user); ?>" name="utk_access_protected_user_role[]">
                                            <option value=""><?php esc_html_e('Select Role', 'utk-unified-access'); ?></option>
                                            <?php wp_dropdown_roles($user_role); ?>
                                        </select>                         
                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="protect-taxonomy" <?php echo $utk_unified_protect_type == 'taxonomy' ? 'style="display:block;"' : 'style="display:none;"'; ?>>
                        <?php
                            $post_taxonomies = get_taxonomies(['public' => true], 'objects'); 
                            $options_data = '';                            
                            $options_arr = array();
                            foreach ($post_taxonomies as $t_key => $t_value) {
                                $post_name = esc_html($t_value->name);
                                $post_label = esc_html($t_value->label);
                                $post_categories = get_categories(array(
                                    'taxonomy'   => $post_name,
                                    'orderby'    => 'name',
                                    'order'      => 'ASC',
                                    'hide_empty' => false,
                                ));                     
                                if (!empty($post_categories)) {
                                    $options_data .= '<optgroup label="' . esc_attr($post_label) . '">';
                                    $options_arr[$post_label] = [];
                                    foreach ($post_categories as $c_key => $c_value) {
                                        $options_arr[$post_label][esc_html($c_value->term_id)] = esc_html($c_value->name) . ' (ID:' . esc_html($c_value->term_id) . ')';
                                    }
                                    $options_data .= '</optgroup>';
                                }
                            }
                        ?>
                        <div class="unified-access-repeater-container">
                            <?php
                            $unified_access_taxonomy_data = get_option('unified_access_taxonomy_data');
                            $unified_access_taxonomy_data = !empty($unified_access_taxonomy_data) ? json_decode($unified_access_taxonomy_data, true) : array();
                            $unified_access_taxonomy_data = !empty($unified_access_taxonomy_data) ? $unified_access_taxonomy_data : array( 
                                array(
                                'name' => '',
                                'role' => '',
                                )
                            ); 
                            if(!empty($unified_access_taxonomy_data)) { 
                                foreach($unified_access_taxonomy_data as $key => $value) {
                                $password = !empty($value['password']) ? $value['password'] : '';
                                $user_role = !empty($value['role']) ? $value['role'] : '';
                                ?>
                                <div class="unified-access-repeater-item">
                                    <div class="unified-access-post">
                                        <label><?php esc_html_e('Taxonomy', 'utk-unified-access'); ?></label> 
                                        <select name="protected_taxonomy[]" class="protected-taxonomy">
                                            <option value=""><?php esc_html_e('Select Taxonomy', 'utk-unified-access'); ?></option>
                                            <?php 
                                                $option_data = '';
                                                foreach ($options_arr as $opt => $val) {
                                                    $option_data .= '<optgroup label="' . esc_attr($opt) . '">';
                                                    foreach ($val as $opt2 => $val2) {
                                                        $selected = !empty($value['name']) && $value['name'] == $opt2 ? 'selected=selected' : '';
                                                        $option_data .= '<option value="' . esc_attr($opt2) . '" ' . esc_attr($selected) . '>' . esc_html($val2) . '</option>';
                                                    }
                                                    $option_data .= '</optgroup>';
                                                }
                                                echo $option_data;
                                            ?>
                                        </select>                  
                                    </div>            
                                    <div class="unified-access-password">
                                      <div class="unified-password-taxonomy-access">
                                        <label for="<?php echo $field_id;?>" ><?php _e('Set Password' , 'utk-unified-access' ); ?></label>
                                        <input type="password" class="password-input" name="protected_taxonomy_password[]" id="<?php echo $field_id;?>" value="<?php echo $password; ?>">
                                        <span class="unified-access-toggle-password dashicons dashicons-hidden" aria-hidden="true"></span>
                                        <span class="unified-clear-password dashicons dashicons-no-alt"></span>
                                      </div> 
                                      <div class="unifieduser_role_main">
                                            <label class="user_role_label" for="<?php echo esc_attr($unified_access_user); ?>"><?php esc_html_e('Set Role (Only visible for selected user role)', 'utk-unified-access'); ?></label>
                                            <select class="unified_access_user_role_dropdpwn" value="<?php echo esc_attr($user_role); ?>" id="<?php echo esc_attr($unified_access_user); ?>" name="utk_access_protected_taxonomy_user_role[]">
                                                <option value=""><?php esc_html_e('Select Role', 'utk-unified-access'); ?></option>
                                                <?php wp_dropdown_roles($user_role); ?>
                                            </select>
                                      </div>
                                        <div class="unified-access-field-action">
                                            <input type="button" class="field-remove-btn add-remove-taxonomy" value="<?php esc_attr_e('Remove', 'utk-unified-access'); ?>">
                                        </div>
                                    </div>
                                </div>
                            <?php } } ?>    
                        </div>                          
                        <input type="button" class="field-add-btn add-remove-taxonomy" value="<?php esc_attr_e('Add', 'utk-unified-access'); ?>">
                    </div>
                </div>

                <?php
                $utk_unified_access_button_label = get_option('utk_unified_access_button_label');
                $utk_unified_access_button_label = !empty($utk_unified_access_button_label) ? esc_html(stripslashes($utk_unified_access_button_label)) : esc_html("Submit");
                $utk_unified_access_desc_label = get_option('utk_unified_access_desc_label');
                $utk_unified_access_desc_label = !empty($utk_unified_access_desc_label) ? esc_html(stripslashes($utk_unified_access_desc_label)) :esc_html("You'll need to login to see this content.") ;
                $utk_c_duration = get_option('utk_unified_access_cookie_duration');
                ?>
                <div class="unified-access-popup-default-settings"> 
                    <div class="unified-popup-settings-label">
                        <span><?php esc_html_e('Popup Cookie Settings', 'utk-unified-access'); ?></span>
                    </div>
                    <div class="unified-popup-cookie-duration">
                        <label for="utk-unified-popup-cookie-duration"><?php esc_html_e('Cookie Expiration Days', 'utk-unified-access'); ?></label>
                        <select id="utk-unified-popup-cookie-duration" name="utk_unified_popup_cookie_duration"> 
                            <option value="1-d" <?php selected($utk_c_duration, '1-d'); ?>><?php esc_html_e('1 Day', 'utk-unified-access'); ?></option>
                            <option value="3-d" <?php selected($utk_c_duration, '3-d'); ?>><?php esc_html_e('3 Days', 'utk-unified-access'); ?></option>
                            <option value="7-d" <?php selected($utk_c_duration, '7-d'); ?>><?php esc_html_e('7 Days', 'utk-unified-access'); ?></option>
                            <option value="14-d" <?php selected($utk_c_duration, '14-d'); ?>><?php esc_html_e('14 Days', 'utk-unified-access'); ?></option>
                            <option value="30-d" <?php selected($utk_c_duration, '30-d'); ?>><?php esc_html_e('30 Days', 'utk-unified-access'); ?></option>
                            <option value="per_session" <?php selected($utk_c_duration, 'per_session'); ?>><?php esc_html_e('Per Session', 'utk-unified-access'); ?></option>
                        </select>
                    </div>
                </div>
            </div>
            
              <div id="uac-style" class="tab-content">
                <?php
                $utk_unified_access_warning_msg = get_option('utk_unified_access_warning_msg');
                $utk_unified_access_warning_msg = !empty($utk_unified_access_warning_msg) ? stripslashes($utk_unified_access_warning_msg) : '';
                $utk_unified_access_warning_button_link = get_option('utk_unified_access_warning_button_link');
                $utk_unified_access_warning_button_link = !empty($utk_unified_access_warning_button_link) ? stripslashes($utk_unified_access_warning_button_link) : '';
                $utk_unified_access_warning_button_text = get_option('utk_unified_access_warning_button_text');
                $utk_unified_access_warning_button_text = !empty($utk_unified_access_warning_button_text) ? stripslashes($utk_unified_access_warning_button_text) : '';
                $website_url = home_url();    
                ?>
                <div class="unified-access-popup-default-settings"> 
                    <div class="unified-popup-settings-label">
                        <span><?php _e('Role-Based Protection Settings' , 'utk-unified-access' ); ?> </span>
                    </div>
                    <h2><?php _e('Message Content' , 'utk-unified-access' ); ?></h2>
                    <div class="unified-access-warning-field">
                        <label for="utk-unified-access-warning-msg"><?php _e('No Access Message' , 'utk-unified-access' ); ?></label>
                        <input type="text" id="utk-unified-access-warning-msg" name="utk_unified_access_warning_msg" value="<?php echo $utk_unified_access_warning_msg; ?>" placeholder="Sorry, you do not have access to this content.">
                    </div>
                    <div class="unified-access-warning-field">
                        <label for="utk-unified-access-warning-button-text"><?php _e('Button Text' , 'utk-unified-access' ); ?></label>
                        <input type="text" id="utk-unified-access-warning-button-text" name="utk_unified_access_warning_button_text" value="<?php echo $utk_unified_access_warning_button_text; ?>" placeholder="Get Access Here">
                    </div>
                    <div class="unified-access-warning-field">
                        <label for="utk-unified-access-warning-button-link"><?php _e('Button Link' , 'utk-unified-access' ); ?></label>
                        <input id="utk-unified-access-warning-button-link" type="text" name="utk_unified_access_warning_button_link" value="<?php echo $utk_unified_access_warning_button_link; ?>" placeholder="<?php echo $website_url; ?>">
                    </div>
                </div>
                
                <?php 
                // popup text style

                $utk_unified_access_popup_text_color = get_option('utk_unified_access_popup_text_color');
                $utk_unified_access_popup_btn_bg_color = get_option('utk_unified_access_popup_btn_bg_color');
                $utk_unified_access_popup_btn_text_color = get_option('utk_unified_access_popup_btn_text_color');
                $popup_text_color = !empty( $utk_unified_access_popup_text_color ) ? esc_html($utk_unified_access_popup_text_color) : '#000';
                $popup_btn_bg_color = !empty( $utk_unified_access_popup_btn_bg_color ) ? esc_html($utk_unified_access_popup_btn_bg_color) : '#2e91ca';
                $popup_btn_text_color = !empty( $utk_unified_access_popup_btn_text_color ) ? esc_html($utk_unified_access_popup_btn_text_color) : '#fff';

                
                ?>  
                <div class="unified-access-popup-default-settings">
                    <div class="unified-popup-settings-label">
                        <span><?php _e('Password Protection Settings' , 'utk-unified-access' ); ?> </span>
                    </div>
                    <h2><?php _e('Popup Content' , 'utk-unified-access' ); ?></h2>
                    <div class="unified-access-desc">
                        <div class="popup-text-details">
                            <label for="utk-unified-desc-label" ><?php _e('Popup Description label' , 'utk-unified-access' ); ?></label>
                            <input type="text" class="utk-unified-desc-label" name="utk_unified_desc_label" id="utk-unified-desc-label" placeholder="You'll need to login to see this content." value="<?php echo $utk_unified_access_desc_label; ?>">               
                        </div>
                        <div class="popup-text-style">
                            <label for="popup_background"><?php _e('Popup Description color','utk-unified-popups'); ?></label>
                            <input type="text" id="popup_text_color" name="popup_text_color" value="<?php echo $popup_text_color; ?>" class="unified-access-color-picker"><br>
                            <span class="unified-desc desc"><?php _e('Change the Popup Description color','utk-unified-popups'); ?>.</span>
                        </div>
                    </div>
                    <hr>
                    <div class="unified-access-button">
                        <div class="popup-button-details">
                            <label for="utk-unified-button-label" ><?php _e('Popup button label' , 'utk-unified-access' ); ?></label>
                            <input type="text" class="utk-unified-button-label" name="utk_unified_button_label" id="utk-unified-button-label" value="<?php echo $utk_unified_access_button_label; ?>" placeholder="Submit">
                        </div>
                        <div class="popup-button-text-style">
                            <div class="inner-both-btn">
                                <label for="popup_background"><?php _e('Popup Button Background Color','utk-unified-popups'); ?></label>
                                <input type="text" id="popup_btn_bg_color" name="popup_btn_bg_color" value="<?php echo $popup_btn_bg_color; ?>" class="unified-access-color-picker"><br>
                                <span class="unified-desc desc"><?php _e('Change the Popup Button Background Color','utk-unified-popups'); ?>.</span>
                            </div>
                            <div class="inner-both-btn">
                                <label for="popup_background"><?php _e('Popup Button Text Color','utk-unified-popups'); ?></label>
                                <input type="text" id="popup_btn_text_color" name="popup_btn_text_color" value="<?php echo $popup_btn_text_color; ?>" class="unified-access-color-picker"><br>
                                <span class="unified-desc desc"><?php _e('Change the Popup Button Text Color','utk-unified-popups'); ?>.</span>
                            </div>
                        </div>
                    </div>
                </div>         
                <?php 
                    $utk_unified_access_popup_background = get_option('utk_unified_access_popup_background');
                    $utk_unified_access_popup_background_opacity = get_option('utk_unified_access_popup_background_opacity');
                    $utk_unified_access_popup_inner_background = get_option('utk_unified_access_popup_inner_background');
                    $popup_background = !empty( $utk_unified_access_popup_background ) ? esc_html($utk_unified_access_popup_background) : '#ffffff'; 
                    $popup_background_opacity = !empty( $utk_unified_access_popup_background_opacity ) ? esc_html($utk_unified_access_popup_background_opacity) : '0.7';                        
                    $popup_inner_background = !empty( $utk_unified_access_popup_inner_background ) ? esc_html($utk_unified_access_popup_inner_background) : '#ffffff';
                ?>
                <div class="unified-access-popup-default-settings"> 
                    <!-- <div class="unified-popup-settings-label">
                        <span><?php //_e('Popup Background Style ' , 'utk-unified-access' ); ?> </span>
                    </div> -->
                    <h2><?php _e('Background Styles ' , 'utk-unified-access' ); ?></h2>
                    <div class="unified-popup-background">
                        <label for="popup_background"><?php _e('Popup background color','utk-unified-popups'); ?></label>
                        <input type="text" id="popup_background" name="popup_background" value="<?php echo $popup_background; ?>" class="unified-access-color-picker"><br>
                        <span class="unified-desc desc"><?php _e('Change the Popup background color','utk-unified-popups'); ?>.</span>
                    </div>
                    <div class="unified-popup-background-transparaency">
                        <label for="popup_opacity_background"><?php _e('Popup background Transparency','utk-unified-popups'); ?></label>
                        <input type="number" min="0" max ="1" step="0.1" id="popup_opacity_background" name="popup_opacity_background" value="<?php echo $popup_background_opacity; ?>" >
                        <span class="unified-desc desc"><?php _e('Change the Popup background opacity','utk-unified-popups'); ?>.</span>
                    </div>
                    <div class="unified-popup-inner-back-color">
                        <label for="popup_inner_background"><?php _e('Popup background inner color','utk-unified-popups'); ?></label>   
                        <input id="popup_inner_background" type="text" name="popup_inner_background" value="<?php echo $popup_inner_background; ?>" class="unified-access-color-picker" ><br>
                        <span class="unified-desc desc"><?php _e('Change the popup inner background color','utk-unified-popups'); ?>.</span>         
                    </div>
                </div>
              </div> 
	       <div id="uac-wc-setting" class="tab-content">
                <div class="unified-access-popup-default-settings tab-align">
                    <div class="quick-start-guide">
                        <h3><?php esc_html_e('Quick Start: Adding Tabs to WooCommerce My Account', 'utk-unified-access'); ?></h3>
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Choose the Role:', 'utk-unified-access'); ?></strong>
                                <?php esc_html_e('Select the role for which this tab should be visible. Typically, this will be "Customer" (WooCommerce\'s default role).', 'utk-unified-access'); ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Name the Tab:', 'utk-unified-access'); ?></strong>
                                <?php esc_html_e('Enter the name you’d like to appear in the WooCommerce My Account page navigation.', 'utk-unified-access'); ?>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Select the Tab\'s Functionality:', 'utk-unified-access'); ?></strong>
                                <ul>
                                    <li><?php esc_html_e('Custom Link: Enter a URL (on-site or off-site) for the tab to redirect to.', 'utk-unified-access'); ?></li>
                                    <li><?php esc_html_e('Select Page: Link the tab to a WordPress page, post, or post type protected by the plugin\'s role-based access controls.', 'utk-unified-access'); ?></li>
                                    <li><?php esc_html_e('Tab Content: Add custom content here to display within the tab.', 'utk-unified-access'); ?></li>
                                </ul>
                            </li>
                            <li>
                                <strong><?php esc_html_e('Leverage WooCommerce\'s Built-In Features:', 'utk-unified-access'); ?></strong>
                                <?php esc_html_e('This tab seamlessly integrates with WooCommerce, allowing you to use its payment features, customer management, and more.', 'utk-unified-access'); ?>
                            </li>
                        </ol>
                        <p class="learn-more-link">
                            <?php _e('Learn more about this feature here: ', 'utk-unified-access'); ?>
                            <a href="https://unifiedplugins.com/documentation/unified-access-docs/" target="_blank">
                                <?php _e('Unified Access Documentation', 'utk-unified-access'); ?>
                            </a>.
                        </p>
                    </div>
                    
                    <div class="protect-wc-tab">

                        <div class="unified-access-wc-repeater-container">
                            <?php
                            $all_post_types = get_post_types(['public' => true], 'objects');
                            $options_data = '';
                            $select_page_options_arr = array();

                            foreach ($all_post_types as $key => $val) {
                                $post_name = !empty($val->name) ? $val->name : '';
                                $args = array(
                                    'posts_per_page' => '-1',
                                    'post_type' => $post_name,
                                    'post_status' => 'publish',
                                    'orderby' => 'date',
                                    'order' => 'DESC',
                                    'fields' => 'ids',
                                );                                    
                                $ajaxposts = new WP_Query($args);							
                                if ($ajaxposts->have_posts()) {
                                    $select_page_options_arr[$val->label] = [];
                                    $options_data .= '<optgroup label="' . $val->label . '">';
                                    if($val->label == 'Posts' )  {
                                        $options_data .= '<option value="all_post">All Posts</option>';
                                        $select_page_options_arr[$val->label]['all_post']  = __('All Posts');
                                    }							
                                    foreach ($ajaxposts->posts as $key2 => $val2) {
                                        $select_page_options_arr[$val->label][$val2] = get_the_title($val2) . ' (ID:' . $val2 . ')';
                                        $options_data .= '<option value="' . $val2 . '">' . get_the_title($val2) . ' (ID:' . $val2 . ')</option>';
                                    }
                                    $options_data .= '</optgroup>';
                                }
                                wp_reset_query();                                
                            }

                            $unified_access_wcs_data = get_option('unified_access_wcs_data');
                            $unified_access_wcs_data = !empty($unified_access_wcs_data) ? json_decode($unified_access_wcs_data,true) : array();
                            $unified_access_wcs_data = !empty($unified_access_wcs_data) ? $unified_access_wcs_data : array( 
                                array(
                                    'tab_title' => '',
                                    'tab_content' => '',
                                    'role' => '',
                                    'custom_link' => '',
                                    'custom_page' => '',
                                )
                            );

                            if(!empty($unified_access_wcs_data)) { 
                                foreach($unified_access_wcs_data as $key => $value) {
                                    $tab_title = !empty($value['tab_title']) ? stripslashes($value['tab_title']) : '';
                                    $tab_content = !empty($value['tab_content']) ? stripslashes($value['tab_content']) : '';
                                    $user_role = !empty($value['role']) ? $value['role'] : '';
                                    $custom_link = !empty($value['custom_link']) ? $value['custom_link'] : '';
                                    $custom_page = !empty($value['custom_page']) ? $value['custom_page'] : '';
                                ?>
                                <div class="unified-access-wc-repeater-item">
                                    <div class="unified-access-post">
                                        <label><?php _e('Role' , 'utk-unified-access' ); ?></label>
                                        <select class="unified_access_wc_user_role_dropdpwn" value="<?php echo $user_role; ?>" name="utk_access_protected_wcs_role[]">                                        
                                                <option value=""><?php _e('Select Role' , 'utk-unified-access' ); ?></option>
                                                <?php wp_dropdown_roles($user_role); ?>
                                            </select>                                               
                                        </select>
                                    </div>
                                    <div class="unified-access-wc-tab-content">
                                        <label><?php _e('Tab name' , 'utk-unified-access' ); ?></label>
                                        <input type="text" class="unified_access_wc_tab_title" name="utk_access_protected_wcs_tab_title[]" value="<?php echo $tab_title; ?>" >
                                        <div class="user_custom_link">
                                            <label class="custom_link_label" ><?php _e('Custom Link' , 'utk-unified-access' ); ?></label>
                                            <input type="text" name="utk_access_protected_wcs_custom_link[]" class="unified_access_wc_custom_link" value="<?php echo $custom_link; ?>">
                                        </div>
                                        <div class="user_custom_page">
                                            <label class="custom_page_label" ><?php _e('Select Page' , 'utk-unified-access' ); ?></label>
                                            <select name="utk_access_protected_wcs_custom_page[]" class="unified_access_wc_custom_page" >
                                                <?php
                                                $option_data = '<option value="">Select Page</option>';
                                                foreach($select_page_options_arr as $opt => $value) {
                                                    $option_data.='<optgroup label="' . $opt  . '">';
                                                    foreach($value as $opt2 => $val2) {
                                                        $selected = $custom_page == $opt2 ? 'selected=selected' : '';
                                                        $option_data .= '<option value="' . $opt2  . '" '.$selected.' >'. $val2.'</option>';
                                                    }
                                                    $option_data .= '</optgroup>';
                                                }
                                                echo $option_data;
                                                ?>
                                            </select>
                                        </div>
                                        <div class="user_role_main">
                                            <label class="user_role_label" ><?php _e('Tab Content' , 'utk-unified-access' ); ?></label>
                                            <!-- <textarea name="utk_access_protected_wcs_tab_content[]" class="unified_access_wc_tab_content" ><?php echo $tab_content; ?></textarea> -->
                                                <?php
                                            wp_editor( $tab_content, 'utk-editor-id-'. $key, array(
                                            'textarea_name' => 'utk_access_protected_wcs_tab_content[]', // Name of the textarea
                                            'textarea_rows' => 15, // Number of rows
                                            'teeny'         => false, // Whether to output the "teeny" editor (true/false)
                                            'media_buttons' => true, // Whether to include media buttons (true/false)
                                            'quicktags'     => true, // Whether to include quicktags (true/false)
                                            ) );
                                            ?>
                                        </div>
                                        <div class="unified-access-field-action">
                                            <input type="button" class="field-remove-btn" value="<?php _e('Remove','utk-unified-access' ); ?>">
                                        </div>
                                    </div>                                
                                </div>
                            <?php } } ?>    
                        </div>	                        
                        <input type="button" class="field-add-btn" value="<?php _e('Add' , 'utk-unified-access' ); ?>">
                    </div>
                </div>
            </div>
	      

            <!-- <div class="tab-content" id="uac-dashboard">
                <h3><?php //_e('Access Control Settings', 'utk-unified-access'); ?></h3>
            </div>
            <div class="tab-content" id="uac-style" style="display:none;">
                <h3><?php //_e('Style & Messaging Settings', 'utk-unified-access'); ?></h3>
            </div> -->
            <div class="tab-content" id="uac-payment" style="display:none;">
                <?php 
                $amount_field_id = 'post_type_amount_'.$post_type->name;
                $product_field_id = 'post_type_product_'.$post_type->name;
                $paypal_field_id = 'post_type_paypal_'.$post_type->name;
                $amount = get_option('unified_access_amount_post');
                $unified_access_product_name = get_option('unified_access_product_post');
                $amount = !empty($amount) ? esc_html($amount) : '';
                $unified_access_product_name = !empty($unified_access_product_name) ? esc_html($unified_access_product_name) : '';
                $payment_gatway = get_option('unified_access_paypal_'.$post_type->name);
                $payment_gatway = !empty($payment_gatway) ? $payment_gatway : '';
                $payment_gateway_field_id = 'payment_gateway_field_' . $post_type->name;
                $utk_unified_access_activate_paypal = get_option('utk_unified_access_paypal_active');
                ?>
                <div class="quick-start-guide">
                <h3><?php esc_html_e('Quick Start: Getting Started with Paypal Payments! ', 'utk-unified-access'); ?></h3>
                <ol>
                    <li>
                        <strong><?php esc_html_e('Enable PayPal Payments:', 'utk-unified-access'); ?></strong>
                        <ul>
                            <li><?php esc_html_e('Toggle "Activate PayPal Settings" to enable payment processing.', 'utk-unified-access'); ?></li>
                            <li><?php esc_html_e('Add your PayPal sandbox or live credentials.', 'utk-unified-access'); ?></li>
                        </ul>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Setup Pages & Templates (Automatically Created):', 'utk-unified-access'); ?></strong>
                        <ul>
                            <li><?php esc_html_e('Checkout Page: Customers complete purchases here.', 'utk-unified-access'); ?></li>
                            <li>
                                <?php esc_html_e('My Account Page:', 'utk-unified-access'); ?>
                                <ul>
                                    <li><?php esc_html_e('Includes "Dashboard" and "Member Access" tabs for restricted content.', 'utk-unified-access'); ?></li>
                                    <li><?php esc_html_e('Edit these tabs to include downloads, feeds, or links to protected posts/pages.', 'utk-unified-access'); ?></li>
                                </ul>
                            </li>
                        </ul>
                    </li>
                    <li>
                        <strong><?php esc_html_e('Test the Process:', 'utk-unified-access'); ?></strong>
                        <ul>
                            <li><?php esc_html_e('After payment, users are assigned the specified role.', 'utk-unified-access'); ?></li>
                            <li><?php esc_html_e('WordPress automatically sends login details, and users are redirected to their dashboard.', 'utk-unified-access'); ?></li>
                        </ul>
                    </li>
                </ol>
                <p class="learn-more-link">
                    <?php _e('Learn more about this feature here: ', 'utk-unified-access'); ?>
                    <a href="https://unifiedplugins.com/documentation/unified-access-docs/" target="_blank">
                        <?php _e('Unified Access Documentation', 'utk-unified-access'); ?>
                    </a>.
                </p>
            </div>

                <div class="unified-access-post unified-product">
                    <label for="<?php echo $product_field_id; ?>"><?php _e('Product Name', 'utk-unified-access'); ?></label>
                        <input type="text" name="protected_post_product[]" class="protected_post_product" id="<?php echo $product_field_id; ?>" value="<?php echo $unified_access_product_name; ?>" placeholder="Enter Product Name">  
                </div>
                <div class="unified-access-post unified-amount">
                    <label for="<?php echo $amount_field_id; ?>"><?php _e('Amount', 'utk-unified-access'); ?></label>
                    <input type="text" name="protected_post_amount[]" class="protected_post_amount" id="<?php echo $amount_field_id; ?>" value="<?php echo $amount; ?>" placeholder="Enter Amount">  
                </div>
                <div class="unified-access-post">
                    <label for="<?php echo esc_attr($payment_gateway_field_id); ?>"><?php _e('Payment Gateway', 'utk-unified-access'); ?></label>
                        <select name="protected_post_payment_gateway[]" id="<?php echo esc_attr($payment_gateway_field_id); ?>">
                        <option value="paypal" <?php selected($payment_gatway, 'paypal'); ?>><?php _e('PayPal', 'utk-unified-access'); ?></option>
                        </select>           
                </div>

                <div class="unified-popup-background-transparency">
                    <label for="utk_unified_access_paypal_active" class="unified-active-paypal"><?php _e('Activate PayPal Settings:', 'utk-unified-access'); ?></label>
                    <label class="utk-unified-access-switch">
                        <input type="checkbox" id="utk_unified_access_paypal_active" name="utk_unified_access_paypal_active" value="1" <?php checked($utk_unified_access_activate_paypal, '1'); ?>>
                        <span class="utk-unified-access-slider round"></span>
                    </label>
                </div>
                <div id="utk-unified-access-paypal-settings-fields">
                    <div class="form-field" id="unified_payment_mode_field">
                        <label><?php _e('Payment Mode', 'utk-unified-access'); ?></label>
                        <div class="unified-payment-mode-sandbox">
                        <label for="utk-unified-access-mode-sandbox"><input type="radio" id="utk-unified-access-mode-sandbox" name="utk_unified_access_payment_mode" value="sandbox" <?php checked(get_option('utk_unified_access_payment_mode'), 'sandbox'); ?> checked />
                        <?php _e('Sandbox', 'utk-unified-access'); ?></label>
                    </div>
                    <div class="unified-payment-mode-live">
                       <label for="utk-unified-access-mode_live"> <input type="radio" id="utk-unified-access-mode_live" name="utk_unified_access_payment_mode" value="live" <?php checked(get_option('utk_unified_access_payment_mode'), 'live'); ?> />
                        <?php _e('Live', 'utk-unified-access'); ?></label>
                    </div>
                    </div>
                    <div id="sandbox-details">
                        <div class="unified-popup-background-transparaency">
                            <label for="utk_unified_access_sandbox_client_id"><?php _e('Sandbox Client ID:', 'utk-unified-access'); ?></label>
                            <input type="text" id="utk_unified_access_sandbox_client_id" name="utk_unified_access_sandbox_client_id" value="<?php echo esc_attr(get_option('utk_unified_access_sandbox_client_id')); ?>">
                        </div>
                        <div class="unified-popup-background-transparaency">
                            <label for="utk_unified_access_sandbox_secret_key"><?php _e('Sandbox Secret Key:', 'utk-unified-access'); ?></label>
                            <input type="text" id="utk_unified_access_sandbox_secret_key" name="utk_unified_access_sandbox_secret_key" value="<?php echo esc_attr(get_option('utk_unified_access_sandbox_secret_key')); ?>">
                        </div>
                    </div>
                  

                    <div id="live-paypal-details" style="display:none;">
                        <div class="unified-popup-background-transparaency">
                            <label for="utk_unified_access_live_client_id"><?php _e('Live Client ID:', 'utk-unified-access'); ?>
                            </label>
                            <input type="text" id="utk_unified_access_live_client_id" name="utk_unified_access_live_client_id" value="<?php echo esc_attr(get_option('utk_unified_access_live_client_id')); ?>">
                        </div>
                        <div class="unified-popup-background-transparaency">
                            <label for="utk_unified_access_live_secret_key"><?php _e('Live Secret Key:', 'utk-unified-access'); ?>
                            </label>
                            <input type="text" id="utk_unified_access_live_secret_key" name="utk_unified_access_live_secret_key" value="<?php echo esc_attr(get_option('utk_unified_access_live_secret_key')); ?>">
                        </div>
                        
                    </div>
                    <?php 
                        $unified_checkout_page = get_page_by_path('unified-checkout');
                        $unified_customer_role = get_role('unified_customer');

                        if ( empty( $unified_checkout_page ) || empty( $unified_customer_role ) ) { ?>
                            <div class="btnsavechnages" id="generate-checkout-page-add-customer-role">
                                <button id="utk_generate_checkout_btn" class="button button-primary generate-checkout-page"><?php esc_attr_e( 'Generate Checkout Page & Customer Role', 'utk-unified-access' ); ?></button>
                            </div>
                            
                        <?php
                        }
                        $unified_checkout_page = get_page_by_path('unified-checkout'); 
                        if ($unified_checkout_page !== null) { ?>
                            <div class="btnsavechnages" id="go-to-checkout-page">
                                <button class="button button-primary"><a target="_blank" class="button button-primary checkout-cust-main" href="<?php echo get_permalink($unified_checkout_page->ID); ?>"><?php esc_attr_e('Go to Checkout Page', 'utk-unified-access'); ?></a></button>
                            </div>
                        <?php 
                        }else{ ?>
                            <div class="btnsavechnages" id="go-to-checkout-page"></div>
                        <?php
                        } ?>

                    <div class="email-settings-section">
                        <h3><?php esc_html_e('Email Customization', 'utk-unified-access'); ?></h3>
                        <p><?php esc_html_e('Customize the content of the emails sent to users after purchase.', 'utk-unified-access'); ?></p>

                        <div class="email-customization-fields">
                        <?php
                            $email_subject = stripslashes(get_option('utk_email_subject', __('Your Access Details', 'utk-unified-access')));
                            $email_header = stripslashes(get_option('utk_email_header', __('Your Purchase is Complete!', 'utk-unified-access')));
                            $email_body = stripslashes(get_option('utk_email_body', __("Hello [name],\n\nThank you for your purchase! Your account has been created successfully.", 'utk-unified-access')));
                            $email_footer = stripslashes(get_option('utk_email_footer', __('If you have any questions, please contact support.', 'utk-unified-access')));
                            ?>

                            <div class="email-field">
                                <label for="utk_email_subject"><?php esc_html_e('Email Subject', 'utk-unified-access'); ?></label>
                                <input type="text" id="utk_email_subject" name="utk_email_subject" value="<?php echo esc_attr($email_subject); ?>">
                            </div>

                            <div class="email-field">
                                <label for="utk_email_header"><?php esc_html_e('Email Header (e.g., bold title)', 'utk-unified-access'); ?></label>
                                <textarea id="utk_email_header" name="utk_email_header"><?php echo esc_textarea($email_header); ?></textarea>
                            </div>

                            <div class="email-field">
                                <label for="utk_email_body"><?php esc_html_e('Email Body', 'utk-unified-access'); ?></label>
                                <textarea id="utk_email_body" name="utk_email_body" rows="6"><?php echo esc_textarea($email_body); ?></textarea>
                                <p class="description">
                                    <?php esc_html_e('You can use placeholders like [name] to include the user\'s name dynamically.', 'utk-unified-access'); ?>
                                </p>
                            </div>

                            <div class="email-field">
                                <label for="utk_email_footer"><?php esc_html_e('Email Footer', 'utk-unified-access'); ?></label>
                                <textarea id="utk_email_footer" name="utk_email_footer"><?php echo esc_textarea($email_footer); ?></textarea>
                            </div>
                            <div class="email-field-actions">
                                <?php wp_nonce_field('utk_reset_email_settings', 'utk_reset_email_nonce'); ?>
                                <button type="button" id="reset-email-fields" class="button button-secondary">
                                    <?php esc_html_e('Reset to Defaults', 'utk-unified-access'); ?>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           <div class="tab-content" id="uac-order" style="display:none;">
            <h3><?php _e('Payment History', 'utk-unified-access'); ?></h3>
            <p>
                <?php _e('Note: This payment history does not include WooCommerce orders. Please refer to the WooCommerce Orders page in your WordPress dashboard to manage and view orders processed through WooCommerce.', 'utk-unified-access'); ?>
            </p>
            <table class="utk-unified-access-list-table">
                <thead>
                    <tr>
                        <th><?php esc_html_e('Order ID', 'utk-unified-access'); ?></th>
                        <th><?php esc_html_e('Username', 'utk-unified-access'); ?></th>
                        <th><?php esc_html_e('Payer Email', 'utk-unified-access'); ?></th>
                        <th><?php esc_html_e('Status', 'utk-unified-access'); ?></th>
                        

                    </tr>
                </thead>
                <tbody>
                    <?php
                    global $wpdb;
                    $utk_order_ids = $wpdb->get_col("SELECT option_name FROM $wpdb->options WHERE option_name LIKE 'order_status_%'");
                    
                    if (!empty($utk_order_ids)) {
                        foreach ($utk_order_ids as $utk_order_id_option) {
                            $unified_order_id = str_replace('order_status_', '', $utk_order_id_option);
                            $unified_status = get_option("order_status_$unified_order_id");
                            $unified_user_id = get_option("order_user_id_$unified_order_id");
                            $user_info = get_userdata($unified_user_id);
                            $unified_username = $user_info ? $user_info->display_name : '';
                            $unified_email = get_option("order_email_$unified_order_id");
                            $user_info = get_userdata($unified_user_id);

                            if (!$user_info) {
                                continue;
                            }    
                            $unified_username = !empty($user_info->display_name) ? $user_info->display_name : $user_info->user_login;

                            echo '<tr>';
                            echo '<td>' . esc_html($unified_order_id) . '</td>';
                            echo '<td>' . esc_html($unified_username) . '</td>';
                            echo '<td>' . esc_html($unified_email) . '</td>';
                            echo '<td>' . esc_html($unified_status) . '</td>';
                            echo '</tr>';
                        }
                    } else {
                        echo '<tr><td colspan="4">' . __('No payment history found.', 'utk-unified-access') . '</td></tr>';
                    }
                    ?>
                </tbody>
            </table>
           </div>

        </div>    
    </form>
</section>



