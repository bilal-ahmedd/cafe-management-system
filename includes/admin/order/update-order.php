<?php 

if ( !defined( 'ABSPATH' ) ) exit;

class Cafe_Sultan_Update_Order {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Update_Order ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }


    public function __construct() {
        add_action( 'wp_ajax_update_order_details', [ $this , 'update_order_details' ] );
    }

    /**
     * Update order details AJAX handler.
     */
    function update_order_details() {
        global $wpdb;
    
        $order_id = intval( $_POST['order_id'] );
        $updated_order = $_POST['order_data'];
        $updated_order_items = $_POST['order_items'];
    
        $order_items_table = $wpdb->prefix . 'csm_order_items';
        $items_updated = true;
        foreach ( $updated_order_items as $item ) {
            $item_data = [
                'food_name' => sanitize_text_field( $item['food_name'] ),
                'quantity' => intval( $item['quantity'] ),
                'subtotal' => floatval( $item['subtotal'] ),
            ];

            $item_where = [
                'order_id' => $order_id 
            ];

            $item_format =[ 
                '%s', '%d', '%f'
            ]
            ;
            $items_updated = $wpdb->update( 
                $order_items_table, $item_data, $item_where, $item_format 
            );

            if ( !$items_updated ) {
                break;
            }
        }
    
        $order_table = $wpdb->prefix . 'csm_order';
        $order_data = array(
            'status' => sanitize_text_field( $updated_order['status'] ),
            'payment_type' => sanitize_text_field( $updated_order['payment_type'] ),
            'total_amount' => floatval( $updated_order['total_amount'] ),
            'change_left' => floatval( $updated_order['change_left'] ),
            'amount_given' => floatval( $updated_order['amount_given'] ),
            'order_name' => sanitize_text_field( $updated_order['order_name'] ),
        );
        $order_where = [ 
            'id' => $order_id 
        ];

        $order_format = [ 
            '%s', '%s', '%f', '%f', '%f', '%s' 
        ];

        $order_updated = $wpdb->update( 
            $order_table, $order_data, $order_where, $order_format
        );
    
        if ( $order_updated !== false && $items_updated !== false ) {
            wp_send_json_success( 
                [
                    'message' => 'Order details updated successfully.' 
                ]
            );
        } else {
            wp_send_json_error( 
                [
                    'message' => 'Failed to update order details.' 
                ]
            );
        }
    
        wp_die();
    }
    
    
}

Cafe_Sultan_Update_Order::instance();