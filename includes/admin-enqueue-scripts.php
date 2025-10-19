<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Post_Type
 */
class Cafe_Sultan_Enqueue_Script {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Admin  ) ) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }
    /**
     * Hooks
     */
    private function hooks() {
        add_action( 'admin_enqueue_scripts', [ $this, 'csm_enqueue_admin_scripts'] );
        add_action( 'wp_enqueue_scripts', [ $this, 'csm_enqueue_frontend_styles'] );
        add_action( 'admin_role_enqueue_scripts', [ $this, 'enqueue_role_based_custom_field_script' ] );
    } 

    /**
     * Enqueue Frontend Function
     */
    public function csm_enqueue_frontend_styles() {

        
        
        /**
         * Including external css files
        */
        wp_enqueue_style( 'csm-style', CSM_ASSETS_URL . 'frontend/css/csm-style.css', [], rand(999, 99999), 'all' );
        wp_enqueue_style( 'csm-ui', CSM_ASSETS_URL . 'frontend/css/csm-ui.css', [], rand(999, 99999), 'all' );
        wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', [], '4.7.0', 'all' );

        wp_enqueue_script( 'csm-script', CSM_ASSETS_URL. 'frontend/js/csm-scripts.js', ['jquery'], rand(999, 99999), true );

        wp_enqueue_style( 'select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0-rc.0' );

        wp_enqueue_script( 'select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], '4.1.0-rc.0', true );

        /**
         * Charjs Library
         */
        wp_enqueue_script( 'chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', [], null, true );
        wp_enqueue_script( 'input-mask-js', 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js', [], null, true );
        
    }

    /**
     * Enqueue Admin Function
     */
    public function csm_enqueue_admin_scripts() {

        $order_form_instance = Cafe_Sultan_Order_Modalbox::instance();
        
        
        /**
         * Including external css files
        */
        wp_enqueue_style( 'csm-admin-style', CSM_ASSETS_URL . 'admin/css/csm-style.css', [], rand(999, 99999), 'all' );
        wp_enqueue_style( 'csm-admin-ui', CSM_ASSETS_URL . 'admin/css/csm-ui.css', [], rand(999, 99999), 'all' );
        wp_enqueue_script( 'csm-admin-script', CSM_ASSETS_URL. 'admin/js/csm-scripts.js', ['jquery'], rand(999, 999), true );
        wp_enqueue_style( 'font-awesome', 'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css', [], '4.7.0', 'all' );

        wp_enqueue_style(
            'selectize-css', 
            'https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/css/selectize.bootstrap3.min.css', 
            [], 
            '0.12.6', 
            'all'
        );
    
        /**
         * Enqueue Selectize JS
         */
        wp_enqueue_script(
            'selectize-js', 
            'https://cdnjs.cloudflare.com/ajax/libs/selectize.js/0.12.6/js/standalone/selectize.min.js', 
            ['jquery'], 
            '0.12.6', 
            true
        );

        wp_enqueue_style( 'select2-css', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css', [], '4.1.0-rc.0' );

        wp_enqueue_script( 'select2-js', 'https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js', ['jquery'], '4.1.0-rc.0', true );


        /**
         * Charjs Library
         */
        wp_enqueue_script( 'chart-js', 'https://cdn.jsdelivr.net/npm/chart.js', [], null, true );
        
        /**
         * Dashboard External Js
         */
        wp_enqueue_script('progressbar-js', 'https://cdnjs.cloudflare.com/ajax/libs/progressbar.js/1.0.1/progressbar.min.js', [], null, true);
        wp_enqueue_script( 'csm-dashboard', CSM_ASSETS_URL. 'admin/js/dashboard/csm-dashboard.js', ['jquery'], 'CSM_VERSION', true );
        wp_enqueue_script( 'csm-overview', CSM_ASSETS_URL. 'admin/js/dashboard/csm-overview.js', ['jquery'], 'CSM_VERSION', true );
        wp_enqueue_script( 'csm-average-sell', CSM_ASSETS_URL. 'admin/js/dashboard/csm-average-sell.js', ['jquery'], 'CSM_VERSION', true );
        wp_enqueue_script( 'csm-demand', CSM_ASSETS_URL. 'admin/js/dashboard/csm-demand.js', ['jquery'], 'CSM_VERSION', true );
        
        
        /**
         * Orders Functionality
         */
        wp_enqueue_script( 'csm-order-script', CSM_ASSETS_URL. 'admin/js/csm-order.js', ['jquery'], 'CSM_VERSION', true );
        
        /**
        *  Enqueue the jsPDF library 
        */
        wp_enqueue_script( 'jsPDF', 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js', ['jquery'], '2.5.1', true );
        
        wp_localize_script( 'csm-backend-script', 'removeEmployeeRecord', [
            'ajaxUrl' => admin_url( 'admin.php' ),
            'nonce' => wp_create_nonce( 'delete_employee_record_nonce' ),
            'insert_nonce' => wp_create_nonce( 'insert_attendance_record_nonce' ),
            'fetch_nonce' => wp_create_nonce( 'fetch_employee_attendance_admin_nonce' ),
            'update_nonce' => wp_create_nonce( 'update_attendance_nonce' ),
            'delete_nonce' => wp_create_nonce( 'delete_attendance_nonce' ),
            'filter_nonce' => wp_create_nonce( 'filter_records_nonce' ),
            'delete_daily_nonce' => wp_create_nonce( 'remove_vegetable_record_nonce' ),
            'insert_vegetable' => wp_create_nonce( 'insert_vegetable_record_nonce' ),
            'update_daily_nonce' => wp_create_nonce( 'update_vegetable_record_nonce' ),
            'update_access_nonce' => wp_create_nonce( 'update_access_record_nonce' ),
            'update_meat_nonce' => wp_create_nonce( 'update_meat_record_nonce' ),
            'insert_meat' => wp_create_nonce( 'insert_meat_record_nonce' ),
            'delete_meat_nonce' => wp_create_nonce( 'remove_meat_record_nonce' ),
            'insert_access' => wp_create_nonce( 'insert_access_record_nonce' ),
            'delete_access_nonce' => wp_create_nonce( 'remove_access_record_nonce' ),
            'delete_vendor_nonce' => wp_create_nonce( 'delete_vendor_record_nonce' ),
            'delete_admin_nonce' => wp_create_nonce( 'delete_admin_record_nonce' ),
            'update_vendor_nonce' => wp_create_nonce( 'update_vendor_record_nonce' ),
            'update_delivery_nonce' => wp_create_nonce( 'update_delivery_record_nonce' ),
            'update_admin_nonce' => wp_create_nonce( 'update_admin_record_nonce' ),
            'delete_order_nonce' => wp_create_nonce( 'delete_order_record_nonce' ),
            'import_nonce' => wp_create_nonce('csm_import_nonce'),
            
            
            'delete_demand_nonce' => wp_create_nonce( 'delete_demand_record_nonce' ),
            'update_demand_nonce' => wp_create_nonce( 'update_demand_record_nonce' ),
            
            'menu_filter_nonce' => wp_create_nonce( 'menu_filter_record_nonce' ),

            /**
             * Get Html template from this function
             */
            'order_html' => $order_form_instance->get_order_html_template(),
            

        ]);
    }

    function enqueue_role_based_custom_field_script( $hook ) {
        if ( $hook === 'user-new.php' || $hook === 'profile.php' || $hook === 'user-edit.php' ) {
            wp_enqueue_script( 'role-based-custom-field-script', CSM_ASSETS_URL . 'js/csm_script.js', [ 'jquery' ], null, true );
        }
    }
}

Cafe_Sultan_Enqueue_Script::instance();