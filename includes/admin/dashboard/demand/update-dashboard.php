<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Update_Dashboard
 */
class Cafe_Sultan_Update_Dashboard {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Update_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_get_demand_record', [ $this, 'get_demand_record'] );
        add_action( 'wp_ajax_update_demand_record', [ $this, 'update_demand_record'] );
    }

    /**
     * Insert Options for dashboard (subdashboard)
     */
    public function get_demand_record() {
        $demand_id = isset( $_POST['demand_id'] ) ? intval( $_POST['demand_id'] ) : 0;
    
        if ( $demand_id ) {
            global $wpdb;
            $table_name = $wpdb->prefix . 'csm_demand';
    
            $demand = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE id = %d", $demand_id ) );
    
            if ( $demand ) {
                wp_send_json_success( $demand );
            } else {
                wp_send_json_error( "demand not found." );
            }
        } else {
            wp_send_json_error( "Invalid demand ID." );
        }
    }

    public function update_demand_record() {
        check_ajax_referer( 'update_demand_record_nonce', 'nonce' );

        $demand_id = isset( $_POST['demand_id'] ) ? intval( $_POST['demand_id'] ) : 0;

        if ( $demand_id ) {

            $food_item = isset( $_POST['food_item'] ) ? sanitize_text_field( $_POST['food_item'] ) : '';
            $today_sell_out = isset( $_POST['today_sell_out'] ) ? intval( $_POST['today_sell_out'] ) : '0';
            $chicken_per_piece = isset( $_POST['chicken_per_piece'] ) ? intval( $_POST['chicken_per_piece'] ) : '0';
            $chicken_per_piece_unit = isset( $_POST['chicken_per_piece_unit'] ) ? sanitize_text_field( $_POST['chicken_per_piece_unit'] ) : '';
            $ketchup_per_piece = isset( $_POST['ketchup_per_piece'] ) ? intval( $_POST['ketchup_per_piece'] ) : '0';
            $ketchup_per_piece_unit = isset( $_POST['ketchup_per_piece_unit'] ) ? sanitize_text_field( $_POST['ketchup_per_piece_unit'] ) : '';
            $mayo_per_piece = isset( $_POST['mayo_per_piece'] ) ? intval( $_POST['mayo_per_piece'] ) : '0';
            $mayo_per_piece_unit = isset( $_POST['mayo_per_piece_unit'] ) ? sanitize_text_field( $_POST['mayo_per_piece_unit'] ) : '';
            $iceberg_per_piece = isset( $_POST['iceberg_per_piece'] ) ? intval( $_POST['iceberg_per_piece'] ) : '0';
            $iceberg_per_piece_unit = isset( $_POST['iceberg_per_piece_unit'] ) ? sanitize_text_field( $_POST['iceberg_per_piece_unit'] ) : '';
            $total_chicken = isset( $_POST['total_chicken'] ) ? intval( $_POST['total_chicken'] ) : '0';
            $total_ketchup = isset( $_POST['total_ketchup'] ) ? intval( $_POST['total_ketchup'] ) : '0';
            $total_mayo = isset( $_POST['total_mayo'] ) ? intval( $_POST['total_mayo'] ) : '0';
            $total_iceberg = isset( $_POST['total_iceberg'] ) ? intval( $_POST['total_iceberg'] ) : '0';

            if ( $food_item && $today_sell_out && $chicken_per_piece && $chicken_per_piece_unit && $total_chicken ) {

                global $wpdb;
                $table_name = $wpdb->prefix . 'csm_demand';
    
                $data = [
                    'food_item' => $food_item,
                    'today_sell_out' => $today_sell_out,
                    'chicken_per_piece' => $chicken_per_piece,
                    'chicken_per_piece_unit' => $chicken_per_piece_unit,
                    'ketchup_per_piece' => $ketchup_per_piece,
                    'ketchup_per_piece_unit' => $ketchup_per_piece_unit,
                    'mayo_per_piece' => $mayo_per_piece,
                    'mayo_per_piece_unit' => $mayo_per_piece_unit,
                    'iceberg_per_piece' => $iceberg_per_piece,
                    'iceberg_per_piece_unit' => $iceberg_per_piece_unit,
                    'total_chicken' => $total_chicken,
                    'total_ketchup' => $total_ketchup,
                    'total_mayo' => $total_mayo,
                    'total_iceberg' => $total_iceberg,
                ];
    
                $where = [ 'id' => $demand_id ];
                $format = [ '%s', '%d', '%d', '%s', '%d', '%s','%d', '%s','%d', '%s', '%d', '%d', '%d', '%d' ];
                $where_format = [ '%d' ];
    
                $updated = $wpdb->update( $table_name, $data, $where, $format, $where_format );
    
                if ( $updated !== false ) {
                    wp_send_json_success( "Demand record updated successfully." );
                } else {
                    wp_send_json_error( "Failed to update demand record." );
                }
            } else {
                wp_send_json_error( "Invalid input data." );
            }
        } else {
            wp_send_json_error( "Invalid demand ID." );
        }
    }


}

Cafe_Sultan_Update_Dashboard::instance();
