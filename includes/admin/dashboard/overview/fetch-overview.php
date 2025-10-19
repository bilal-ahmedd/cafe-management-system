<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Fetch_Overview
 */
class Cafe_Sultan_Fetch_Overview {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Fetch_Overview ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {

        add_action( 'wp_ajax_fetch_outlet_details', [ $this , 'fetch_outlet_details' ] );
    }

    /**
     * Fetch outlet details in the overview modalbox when role is admin
     */
    public function fetch_outlet_details() {
        global $wpdb;
    
        $outlet_id = intval( $_POST['outlet_id'] );
    
        if ( $outlet_id ) {
            $outlet = get_post( $outlet_id );
    
            if ( $outlet ) {
                $branch_code = get_post_meta( $outlet_id, 'branch_code', true );
                $open_time = get_post_meta( $outlet_id, 'open_time', true );
                $close_time = get_post_meta( $outlet_id, 'close_time', true );
                $num_employees = $wpdb->get_var( $wpdb->prepare(
                    "SELECT COUNT(*) FROM {$wpdb->prefix}csm_employee_data WHERE post_id = %d",
                    $outlet_id
                ));

                $last_month_sell = $wpdb->get_var($wpdb->prepare(
                    "SELECT SUM(total_amount) 
                     FROM {$wpdb->prefix}csm_order
                     WHERE post_id = %d 
                     AND STR_TO_DATE(date, '%%W  %%e %%M %%Y') >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%%Y-%%m-01') 
                     AND STR_TO_DATE(date, '%%W  %%e %%M %%Y') <= LAST_DAY(CURDATE() - INTERVAL 1 MONTH);",
                    $outlet_id
                ));

                $current_month_sell = $wpdb->get_var($wpdb->prepare(
                    "SELECT SUM(total_amount) 
                     FROM {$wpdb->prefix}csm_order
                     WHERE post_id = %d 
                     AND STR_TO_DATE(date, '%%W  %%e %%M %%Y') >= DATE_FORMAT(CURDATE(), '%%Y-%%m-01') 
                     AND STR_TO_DATE(date, '%%W  %%e %%M %%Y') <= LAST_DAY(CURDATE());",
                    $outlet_id
                ));
    
                /**
                 * Fetch the outlet manager's name
                 */
                $args = [
                    'role'    => 'outlet_manager',
                    'meta_key'   => 'outlet',
                    'meta_value' => $outlet_id,
                    'number' => 1
                ];
                $users = get_users( $args );
                $branch_manager = !empty( $users ) ? $users[0]->display_name : __( 'N/A', CSM_TEXT_DOMAIN );
    
                $response = [
                    'success' => true,
                    'data' => [
                        'name' => $outlet->post_title,
                        'description' => wp_kses_post( $outlet->post_content ),
                        'branch_manager' => $branch_manager,
                        'branch_code' => $branch_code,
                        'open_time' => $open_time,
                        'close_time' => $close_time,
                        'num_employees' => $num_employees,
                        'last_month_sell' => $last_month_sell ? $last_month_sell : __( 'N/A', CSM_TEXT_DOMAIN ),
                        'current_month_sell' => $current_month_sell ? $current_month_sell : __( 'N/A', CSM_TEXT_DOMAIN ),
                        'is_admin' => in_array( 'administrator', (array) wp_get_current_user()->roles )
                    ]
                ];
    
                wp_send_json( $response );
            }
        }
    
        wp_send_json( 
            [
                'success' => false
                ]
            );
    }

    
    
}

Cafe_Sultan_Fetch_Overview::instance();
