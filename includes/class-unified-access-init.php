<?php
/**
 * Handles initialization of custom functionality.
 *
 * @package Unified_Access
 * @subpackage Unified_Access/includes
 */

class Unified_Access_Init
{
    public function init()
    {
        add_shortcode("my_account_area", [$this, "my_account_area_shortcode"]);
        add_shortcode("unified_checkout", [$this, "unified_checkout_form"]);
        add_shortcode("unified_access_button", [$this, "unified_access_btn"]);
        add_action("init", [$this, "handle_unified_login_form"]);
        add_filter("show_admin_bar", [
            $this,
            "unified_customer_hide_admin_bar",
        ]);
    }

    public function my_account_area_shortcode()
    {
        ob_start();
        $this->my_account_area_page_content();
        return ob_get_clean();
    }

    public function my_account_area_page_content()
    {
        if (!is_user_logged_in()) {
            echo $this->get_login_form();
            return;
        }
        $my_account_area_page = get_page_by_path("my-account-area");
        $sub_pages = get_pages([
            "child_of" => $my_account_area_page->ID,
            "sort_column" => "menu_order",
        ]);

        if ($sub_pages) {
            echo '<div class="unified-account-tabs">';
            echo '<ul class="unified-tab-list">';
            foreach ($sub_pages as $index => $page) {
                $active_class = $index === 0 ? "active" : "";
                echo '<li class="unified-account-tab ' .
                    esc_attr($active_class) .
                    '" data-tab="unified-account-tab-' .
                    esc_attr($page->ID) .
                    '">' .
                    esc_html($page->post_title) .
                    "</li>";
            }
            echo "</ul>";
            echo '<div class="unified-account-tab-content">';
            foreach ($sub_pages as $index => $page) {
                $active_class = $index === 0 ? "active" : "";
                echo '<div id="unified-account-tab-' .
                    esc_attr($page->ID) .
                    '" class="unified-account-tab-pane ' .
                    esc_attr($active_class) .
                    '">';
                if ($page->post_name === "my-account-area") {
                    $this->display_post_type_access_content();
                } else {
                    echo apply_filters("the_content", $page->post_content);
                }
                echo "</div>";
            }
            echo "</div>";
            echo "</div>";
        }
    }

    public function get_login_form()
    {
        ob_start(); ?>
        <div class="unified-login-container">
            <h2><?php esc_html_e("Please Log In", "utk-unified-access"); ?></h2>
            <p><?php esc_html_e(
                "You must be logged in to proceed with the checkout.",
                "utk-unified-access"
            ); ?></p>
            <form id="unified-login-form" class="utk-unified-access-login-form"  method="post" action="">
                <?php wp_nonce_field(
                    "unified_login_nonce_action",
                    "unified_login_nonce_field"
                ); ?>
                <div class="form-group">
                    <label for="unified_username"><?php esc_html_e(
                        "Username",
                        "utk-unified-access"
                    ); ?></label>
                    <input type="text" id="unified_username" name="unified_username" class="unified_username">
                </div>
                <div class="form-group">
                    <label for="password"><?php esc_html_e(
                        "Password",
                        "utk-unified-access"
                    ); ?></label>
                    <input type="password" id="unified_password" name="unified_password" class="unified_password">
                </div>
                <div class="form-group">
                    <input type="submit" name="utk_login_btn" class="utk_login_btn" value="<?php esc_attr_e(
                        "Log In",
                        "utk-unified-access"
                    ); ?>" class="button-primary">
                </div>
            </form>
        </div>
        <?php return ob_get_clean();
    }

    public function unified_access_btn()
    {
        ob_start();
        $amount = get_option("unified_access_amount_post");
        $unified_access_product_name = get_option("unified_access_product_name");
        $amount = !empty($amount) ? esc_html($amount) : "No Amount";
        $unified_access_product_name = !empty($unified_access_product_name) ? esc_html($unified_access_product_name) : "No Products found";
        ?>
        <form action="<?php echo esc_url(
            get_permalink(get_page_by_path("unified-checkout"))
        ); ?>" method="get" id="unified-checkout-button-form" class="unified-access-btn">
            <input type="hidden" name="amount" value="<?php echo esc_attr(
                $amount
            ); ?>">
            <button type="submit" class="unified-login-submit"><?php esc_html_e(
                "Buy Now",
                "utk-unified-access"
            ); ?></button>
        </form>
        <?php return ob_get_clean();
    }

    public function unified_checkout_form()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            // Check nonce field for security
            if (
                !isset($_POST["unified_checkout_nonce_field"]) ||
                !wp_verify_nonce(
                    $_POST["unified_checkout_nonce_field"],
                    "unified_checkout_nonce_action"
                )
            ) {
                return esc_html__(
                    "Security check failed or invalid request.",
                    "utk-unified-access"
                );
            }

            // Process the form submission
            $amount = isset($_POST["amount"])
                ? sanitize_text_field(wp_unslash($_POST["amount"]))
                : "0.00";
            $utk_first_name = isset($_POST["first_name"])
                ? sanitize_text_field($_POST["first_name"])
                : "";
            $utk_email = isset($_POST["email"])
                ? sanitize_email($_POST["email"])
                : "";

            $paypalPayment = new PayPalPayment();
            $paymentLink = $paypalPayment->createPayment($amount,$utk_email,$utk_first_name);

            $payment_successful = !empty($paymentLink);
            if ($payment_successful) {
                wp_redirect($paymentLink);
                exit();
            } else {
                return esc_html__(
                    "Payment creation failed. Please try again.",
                    "utk-unified-access"
                );
            }
        }

        // Display the checkout form
        ob_start();
        $amount = get_option("unified_access_amount_post");
        $unified_access_product_name = get_option("unified_access_product_post");
        $amount = !empty($amount) ? esc_html($amount) : "";
        $utk_unified_access_paypal_active = get_option("utk_unified_access_paypal_active");

        if ($utk_unified_access_paypal_active == "1") { ?>

        <form  method="post" action="" class="utk-unified-access-form-checkout">
            <?php wp_nonce_field(
                "unified_checkout_nonce_action",
                "unified_checkout_nonce_field"
            ); ?>
            <input type="hidden" name="amount" value="<?php echo esc_attr(
                $amount
            ); ?>">
             <div class="form-group">
                <h3 class="unified-access-product-name"  for="utk_product_name"><?php esc_html_e(
                    "$unified_access_product_name",
                    "utk-unified-access"
                ); ?></h3>
            </div>
            
            <div class="form-group utk-first-main">
                <label class="utk-form-first-name" for="utk_first_name"><?php esc_html_e(
                    "First Name",
                    "utk-unified-access"
                ); ?></label>
                <input type="text" id="utk_first_name" name="first_name"  class="form-control unified-access-first-cls" required>
            </div>
            <div class="form-group utk-email-main">
                <label class="utk-form-first-email" for="utk_email"><?php esc_html_e(
                    "Email",
                    "utk-unified-access"
                ); ?></label>
                <input type="email" id="utk_email" name="email" class="form-control unified-access-first-cls" required>
            </div>
            <?php 
            if ( !empty( $amount ) ) {
                    $translated_amount = esc_html__(
                        '$%s',
                        "utk-unified-access"
                    );
                ?>

                <div class="form-group main-total-utk">
                    <div class="inner-utk-price">
                    <h5 class="unified-access-total-label" for="utk_product_total"><?php esc_html_e(
                        "Total :",
                        "utk-unified-access"
                    ); ?></h5>
                    <h5 class="unified-access-total-price"><?php printf($translated_amount, esc_html($amount));?></h5>
                
            <?php 
            }
            ?>
            
            <div class="form-group utk-paypal-btn">
                <input type="submit" name="submit" class="utk-unified-access-checkout-form" value="<?php esc_attr_e(
                    "Proceed to PayPal",
                    "utk-unified-access"
                ); ?>" class="button-primary">
            </div>
                    </div>
            </div>
        </form>
        <?php } else { ?>

        <p><?php esc_html_e(
            "No payment methods are currently available. Please contact the admin for assistance. If you need help placing your order, feel free to reach out to us.",
            "utk-unified-access"
        ); ?></p>

        <?php }

            return ob_get_clean();
    }

    public function handle_unified_login_form()
    {
        if (
            $_SERVER["REQUEST_METHOD"] === "POST" &&
            isset($_POST["unified_login_nonce_field"]) &&
            wp_verify_nonce(
                $_POST["unified_login_nonce_field"],
                "unified_login_nonce_action"
            )
        ) {
            $unified_username = isset($_POST["unified_username"])
                ? sanitize_user($_POST["unified_username"])
                : "";
            $unified_password = isset($_POST["unified_password"])
                ? sanitize_text_field($_POST["unified_password"])
                : "";

            $creds = [
                "user_login" => $unified_username,
                "user_password" => $unified_password,
                "remember" => true,
            ];

            $user = wp_signon($creds, false);

            if (is_wp_error($user)) {
                echo '<div class="error">' .
                    esc_html($user->get_error_message()) .
                    "</div>";
            } else {
                wp_set_current_user($user->ID);
                wp_redirect(
                    esc_url_raw(
                        get_permalink(get_page_by_path("my-account-area"))
                    )
                );
                exit();
            }
        }
    }

    public function unified_customer_hide_admin_bar($show)
    {
        if (is_user_logged_in() && current_user_can("unified_customer")) {
            return false;
        }
        return $show;
    }
}
