<?php

/**
 * Plugin Name:       U Pizza
 * Description:       Pizza builder for Woocommerce
 * Version:           1.0.0
 * Requires at least: 5.5
 * Requires PHP:      7.0.0
 * Author:            Mohammad Sobhy
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       u-pizza
 */

/// get_template_directory_uri in themes === plugins_url in plugins
/// get_template_directory in themes === plugin_dir_path in plugins

// Test to see if WooCommerce is active (including network activated).
// $plugin_path = trailingslashit( WP_PLUGIN_DIR ) . 'woocommerce/woocommerce.php';

// if (
//     in_array( $plugin_path, wp_get_active_and_valid_plugins() )
//     || in_array( $plugin_path, wp_get_active_network_plugins() )
// ) {

// }
defined('ABSPATH') || exit;

if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    exit;
}

if (!defined('U_PIZZA_PATH')) {
    define('U_PIZZA_PATH', plugin_dir_path(__FILE__));
}
if (!defined('U_PIZZA_DIR')) {
    define('U_PIZZA_DIR', __FILE__);
}

class U_Pizza_Install
{

    protected static $instance = null;

    public static function instance()
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }


    public function __construct()
    {
        $this->include();
        /**
         * As Alternative!!! Create table for Pizza Groups and Components
         */
        //         global $wpdb;
        //         $table_name_groups = $wpdb->prefix . 'pizza_groups';
        //         $table_name_component = $wpdb->prefix . 'pizza_components';
        //         $charset_collate = $wpdb->get_charset_collate();
        //         $sql_groups = "CREATE TABLE $table_name_groups (
        // 		id bigint(20) NOT NULL AUTO_INCREMENT,
        // 		group_name varchar(250) NOT NULL,
        // 		image text,
        // 		image_id int(11),
        // 		PRIMARY KEY  (id)
        // 	) $charset_collate;";

        //         $sql_components = "CREATE TABLE $table_name_component (
        // 	id bigint(20) NOT NULL AUTO_INCREMENT,
        // 	group_id bigint(20) NOT NULL,
        // 	name varchar(250) NOT NULL,
        // 	price int(11),
        // 	description text,
        // 	weight varchar(100),
        // 	image text,
        // 	image_id int(11),
        // 	meta tinyint(1) NOT NULL DEFAULT '0',
        // 	required tinyint(1) NOT NULL DEFAULT '0',
        // 	visible tinyint(1) NOT NULL DEFAULT '1',
        // 	CONSTRAINT FK_COMPONENTS_GROUPS
        //     FOREIGN KEY(group_id) REFERENCES {$wpdb->prefix}pizza_groups(id),
        // 	PRIMARY KEY  (id)
        // ) $charset_collate;";

        //         require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        //         dbDelta($sql_groups);
        //         dbDelta($sql_components);
    }
    public function include()
    {
        // require_once U_PIZZA_PATH . 'includes/u-pizza-product.php';
        require_once U_PIZZA_PATH . 'includes/traits/instantiable.php';
        require_once U_PIZZA_PATH . 'includes/pizza-functions.php';
        require_once U_PIZZA_PATH . 'includes/pizza-product.php';
        require_once U_PIZZA_PATH . 'includes/pizza.php';
        require_once U_PIZZA_PATH . 'includes/pizza-display.php';
        require_once U_PIZZA_PATH . 'includes/pizza-cart.php';
        require_once U_PIZZA_PATH . 'includes/pizza-checkout.php';


        U_Pizza::instance();
        U_Pizza_Display::instance();
        U_Pizza_Cart::instance();
        U_Pizza_Checkout::instance();
    }
}

function init_plugin_pizza()
{
    $errors = [];
    //php verison check
    if (!function_exists('phpversion') || version_compare(phpversion(), '7.0.0', '<')) {
        $errors[] = 'php_error';
    }
    // Wocommerce version check
    if (!defined('WC_VERSION') || version_compare(WC_VERSION, '5.0.0', '<')) {
        $errors[] = 'wc_error';
    }
    if (count($errors) > 0) {
        add_action('admin_notices', function () use ($errors) {
            if (in_array('php_error', $errors)) {

?>
                <div class="notice notice-error">
                    <p>
                        <?php _e('U Pizza requires at least 7.0.0 php version', 'u-pizza'); ?>
                    </p>
                </div>
            <?php
            }
            if (in_array('wc_error', $errors)) {

            ?>
                <div class="notice notice-error">
                    <p>
                        <?php _e('Woocommerce must be active and have at least 5.0.0 version', 'u-pizza'); ?>
                    </p>
                </div>
<?php

            }
        });
        return false;
    }
    U_Pizza_Install::instance();
}

add_action('plugins_loaded', 'init_plugin_pizza', 5);
