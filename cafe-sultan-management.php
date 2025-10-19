<?php
/**
 * Plugin Name: Cafe Sultan Management
 * Plugin URI: ldninjas.com
 * Description: This plugin is used for cafe inventory management.
 * Author: ldninjas
 * Author URI: ldninjas.com
 * Version: 1.0
 * Plugin URL: ldninjas.com
 * Text Domain: cafe-sultan-management
 * License: GPLv2 or later
 */
if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Management
 * Main plugin class responsible for initialization.
 */
class Cafe_Sultan_Management {
    
    const VERSION = '1.0';
    
    /**
     * @var self
     */
    private static $instance = null;
    
    /**
     * @return self
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Management ) ) {
            self::$instance = new self;
            self::$instance->setup_constants();
            self::$instance->includes();
            
        }

        return self::$instance;
    }

    /**
     * Define constants used throughout the plugin.
     */
    private function setup_constants() {
        
        define( 'CSM_DIR', plugin_dir_path(__FILE__) );
        define( 'CSM_DIR_FILE', CSM_DIR . basename(__FILE__) );
        define( 'CSM_INCLUDES_DIR', trailingslashit( CSM_DIR . 'includes' ) );
        define( 'CSM_TEMPLATES_DIR', trailingslashit( CSM_DIR . 'templates' ) );
        define( 'CSM_BASE_DIR', plugin_basename(__FILE__));
        define( 'CSM', trailingslashit( plugins_url('', __FILE__) ) );
        define( 'CSM_ASSETS_URL', trailingslashit( CSM . 'assets/' ) );
        define( 'CSM_TEXT_DOMAIN', 'cafe-sultan-management' );
        define( 'CSM_VERSION', self::VERSION );
    }

    /**
     * Include required files.
     */
    private function includes() {
        
        $require_files = [

            CSM_INCLUDES_DIR . 'db/db.query.php',
            CSM_INCLUDES_DIR . 'admin/admin.php',
            CSM_INCLUDES_DIR . 'admin/admin-post-type.php',
            CSM_INCLUDES_DIR . 'admin-enqueue-scripts.php',

            // CSM_INCLUDES_DIR . 'admin/order/order.php',
            // CSM_INCLUDES_DIR . 'admin/order/insert-order.php',
            // CSM_INCLUDES_DIR . 'admin/order/fetch-order.php',
            // CSM_INCLUDES_DIR . 'admin/order/update-order.php',
            // CSM_INCLUDES_DIR . 'admin/order/delete-order.php',
            // CSM_INCLUDES_DIR . 'admin/order/import-order.php',

            CSM_INCLUDES_DIR . 'admin/dashboard/dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/average-sell/progress-bar.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/demand/fetch-dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/demand/insert-dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/demand/delete-dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/demand/filter-dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/demand/update-dashboard.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/overview/overview.php',
            CSM_INCLUDES_DIR . 'admin/dashboard/overview/fetch-overview.php',
            
            CSM_TEMPLATES_DIR . 'admin-modalbox.php',
            CSM_TEMPLATES_DIR . 'orders-modalbox.php',
            CSM_TEMPLATES_DIR . 'dashboard/demand.php',
            CSM_TEMPLATES_DIR . 'dashboard/average-sell.php',
            CSM_TEMPLATES_DIR . 'dashboard/overview.php',
        ];

        foreach ( $require_files as $file ) {

            if ( file_exists( $file ) ) {
                require_once $file;
            }
        }

        if ( is_admin() ) {

            require_once CSM_INCLUDES_DIR . 'admin/menu/menu.php';
            require_once CSM_INCLUDES_DIR . 'admin/outlets.php';
            require_once CSM_INCLUDES_DIR . 'admin/employee/employee.php';
            require_once CSM_INCLUDES_DIR . 'admin/attendance/attendance.php';
            require_once CSM_INCLUDES_DIR . 'admin/daily-inventory/daily-inventory.php';
            require_once CSM_INCLUDES_DIR . 'admin/vendor/vendors.php';
            require_once CSM_INCLUDES_DIR . 'admin/admin-info/admin-info.php';
            require_once CSM_INCLUDES_DIR . 'admin/sale/sale.php';
        }
        
        if ( !is_admin() ) {

            require_once CSM_INCLUDES_DIR . 'frontend/attendance/attendance.php';
            require_once CSM_INCLUDES_DIR . 'frontend/daily-inventory/daily-inventory.php';
            require_once CSM_INCLUDES_DIR . 'frontend/sale/sale.php';
            require_once CSM_INCLUDES_DIR . 'frontend/employee/employee.php';
            require_once CSM_INCLUDES_DIR . 'frontend/vendor/vendors.php';
            require_once CSM_INCLUDES_DIR . 'frontend/sale/sale.php';
        }
    }
}

Cafe_Sultan_Management::instance();

function customize_outlet_manager_menu() {
    if ( current_user_can( 'outlet_manager' ) ) {
        remove_menu_page( 'index.php' );
        remove_menu_page( 'edit.php' );
        remove_menu_page( 'upload.php' );
        remove_menu_page( 'edit.php?post_type=page' );
        remove_menu_page( 'edit-comments.php' );
        remove_menu_page( 'themes.php' );
        remove_menu_page( 'plugins.php' );
        remove_menu_page( 'users.php' );
        remove_menu_page( 'tools.php' );
        remove_menu_page( 'options-general.php' );
    }
}
add_action( 'admin_menu',  'customize_outlet_manager_menu' );

/**
 * Creating table on plugin activation through the functions.php file
 */
function csm_plugin_activation() {

    require_once CSM_INCLUDES_DIR . 'functions.php';
    csm_configure_db();
}

register_activation_hook( __FILE__ , 'csm_plugin_activation' );

