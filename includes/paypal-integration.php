<?php
/**
 * Paypal handle response
 *
 * @link       https://www.unifiedwebdesign.com
 * @since      1.0.0
 *
 * @package    Unified_Access
 * @subpackage Unified_Access/includes
 */

if (!defined('ABSPATH')) {
    exit; 
}

function handle_paypal_response() {
    $paypalPayment = new PayPalPayment();
    if (isset($_GET['paypal_action']) && $_GET['paypal_action'] === 'success') {        

        $first_name = isset($_GET["first_name"]) ? sanitize_text_field($_GET["first_name"])  : "";
        $email = isset($_GET["email"]) ? sanitize_email($_GET["email"]) : "";

        if (is_user_logged_in()) {

            $current_user_id = get_current_user_id();
            $user_info = get_userdata($current_user_id);
        
            if ($user_info) {
                // Update role if not an admin
                if (!user_can($current_user_id, 'administrator')) {
                    $user_info->set_role("unified_customer");
                }
            } else {
                return esc_html__("Failed to retrieve user information. Please try again.","utk-unified-access");
            }

        } else {

            $base_username = sanitize_user($first_name);
            $unified_username = $base_username;
            $counter = 1;

            while (username_exists($unified_username)) {
                $unified_username = $base_username . $counter;
                $counter++;
            }

            $unified_password = wp_generate_password(12, false);
            $user_id = wp_create_user($unified_username, $unified_password, $email);
            $user_info = get_userdata($user_id);
            
            if ($user_info) {
                $user_info->set_role("unified_customer");
            } else {
                return esc_html__("Failed to retrieve user information. Please try again.","utk-unified-access");
            }

            // Directly register the user and send the email
            $order_id = create_unified_order(
                $user_id,
                $first_name,
                $email,
                $unified_password,
                'completed'
            );

            unified_send_register_user_email($order_id);

            // Log in the user
            wp_set_current_user($user_id);
            wp_set_auth_cookie($user_id);
        }

        if ($paypalPayment->handlePaymentSuccess()) {
            wp_redirect(home_url('/my-account-area'));
            exit;
        } else {
            // TODO: need to determine how this works.. we don't have a /payment-failure page at the moment.
            wp_redirect(home_url('/payment-failure'));
            exit;
        }

    } elseif (isset($_GET['paypal_action']) && $_GET['paypal_action'] === 'cancel') {

        $paypalPayment->handlePaymentCancel();
        wp_redirect(home_url('/unified-checkout'));
        exit;

    }
}
add_action('init', 'handle_paypal_response');

function unified_send_register_user_email($order_id) {

    $status = get_option("order_status_$order_id");

    if ($status === "completed") {

        $user_id = get_option("order_user_id_$order_id");
        $utk_first_name = get_option("order_first_name_$order_id");
        $utk_email = get_option("order_email_$order_id");

        if ($user_id) {

            $user_info = get_userdata($user_id);
            if ($user_info) {
                // Set the user's role
                $user_info->set_role("unified_customer");

                // Fetch email customization options and properly unescape content
                $email_subject = stripslashes(get_option('utk_email_subject', __('Your Access Details', 'utk-unified-access')));
                $email_header = stripslashes(get_option('utk_email_header', __('Your Purchase is Complete!', 'utk-unified-access')));
                $email_body = stripslashes(get_option('utk_email_body', __('Hello [name],\n\nThank you for your purchase! Your account has been created successfully.', 'utk-unified-access')));
                $email_footer = stripslashes(get_option('utk_email_footer', __('If you have any questions, please contact support.', 'utk-unified-access')));

                // Replace placeholders in the email body
                $email_body = str_replace('[name]', esc_html($user_info->display_name), $email_body);
                
                // Convert newlines to HTML breaks
                $email_body = nl2br($email_body);

                // Generate password reset link using network_site_url instead of wp_login_url
                $key = get_password_reset_key($user_info);
                // TODO: this is not compaitible with sites that use a custom login page.  Need to find a way to get the login url from the site OR create a custom login field for admin.  Eg, replace wp-login.php with a custom url the site uses.
                $reset_link = network_site_url('wp-login.php') . "?action=rp&key=" . $key . "&login=" . rawurlencode($user_info->user_login);

                // Construct the email body with proper HTML structure
                $body = '<!DOCTYPE html>
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
                            .header { font-size: 24px; font-weight: bold; margin-bottom: 20px; }
                            .content { margin-bottom: 20px; }
                            .footer { font-size: 12px; color: #666; margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; }
                            p { margin: 0 0 15px 0; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">' . $email_header . '</div>
                            <div class="content">
                                <p>' . $email_body . '</p>
                                <p>If this is a new account, we recommend setting your password. You can use the link below:</p>
                                <p><a href="' . esc_url($reset_link) . '" style="color: #2271b1; text-decoration: underline;">Set Your Password</a></p>
                            </div>
                            <div class="footer">
                                ' . $email_footer . '
                            </div>
                        </div>
                    </body>
                    </html>';

                $headers = [
                    "Content-Type: text/html; charset=UTF-8",
                    "From: " . get_bloginfo('name') . " <" . get_option('admin_email') . ">"
                ];

                // Send the email to the user
                $to = sanitize_email($user_info->user_email);
                wp_mail($to, $email_subject, $body, $headers);

                // Send a customized email to the admin
                $admin_email = get_option("admin_email");
                $admin_subject = __('New Purchase Notification', 'utk-unified-access');

                // Define "From" name and email dynamically
                $from_name = get_bloginfo('name');
                $from_email = get_option('admin_email');

                // Construct a simplified email for the admin
                $admin_body = '<!DOCTYPE html>
                    <html>
                    <head>
                        <style>
                            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                            .container { width: 100%; max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
                            .header { font-size: 18px; font-weight: bold; margin-bottom: 15px; }
                            .content { margin-bottom: 20px; }
                            p { margin: 0 0 15px 0; }
                        </style>
                    </head>
                    <body>
                        <div class="container">
                            <div class="header">New Purchase Notification</div>
                            <div class="content">
                                <p><strong>Customer Name:</strong> ' . esc_html($user_info->display_name) . '</p>
                                <p><strong>Email:</strong> ' . esc_html($user_info->user_email) . '</p>
                                <p><strong>Order ID:</strong> ' . esc_html($order_id) . '</p>
                                <p>The customer has successfully completed a purchase and their account has been created or updated.</p>
                            </div>
                        </div>
                    </body>
                </html>';

                // Ensure "From" header is correctly populated
                $admin_headers = [
                    "Content-Type: text/html; charset=UTF-8",
                    "From: " . esc_html($from_name) . " <" . sanitize_email($from_email) . ">"
                ];

                // Send the email to the admin
                wp_mail($admin_email, $admin_subject, $admin_body, $admin_headers);
            }
        }
    }
}

function create_unified_order($user_id, $first_name, $email, $password,$status) {
    $order_id = random_int(1000, 9999);
    add_option("order_status_$order_id",$status);
    add_option("order_user_id_$order_id", $user_id);
    add_option("order_first_name_$order_id", $first_name);
    add_option("order_email_$order_id", $email);
    add_option("order_password_$order_id", $password);    
    return $order_id;
}

function handle_confirmation() {
    if (isset($_GET['confirm_purchase']) && $_GET['confirm_purchase'] === 'yes') {
        wp_redirect(home_url('/my-account-area?purchase=confirmed'));
        exit;
    }
}
add_action('init', 'handle_confirmation');
