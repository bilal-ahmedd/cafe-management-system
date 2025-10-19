<?php 

if ( !defined( 'ABSPATH' ) ) exit;

if ( file_exists( CSM_INCLUDES_DIR . 'db/db.query.php' ) ) {
    require_once CSM_INCLUDES_DIR . 'db/db.query.php';
}

class Cafe_Sultan_Insert_Order extends CSM_Table_Query {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Insert_Order ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_insert_order', [ $this , 'insert_order' ] );
    }

    /**
     * Insert Order in order and order_items table
     */
    public function insert_order() {
        global $wpdb;
    
        $order_table = $wpdb->prefix . 'csm_order';
        $order_items_table = $wpdb->prefix . 'csm_order_items';
    
        $order_items = $_POST['order_items'];
        
        $order_name = sanitize_text_field( $_POST['order_name'] );
        $order_status = sanitize_text_field( $_POST['order_status'] );
        $payment_type = sanitize_text_field( $_POST['payment_type'] );
        $amount_given = $payment_type === "cash" ? floatval( $_POST['amount_given'] ) : "0";
        $change_left = $payment_type === "cash" ? floatval( $_POST['change_left'] ) : "0";
        $total_amount = floatval( $_POST['total_amount'] );
        $outlet_id = intval( $_POST['outlet_id'] );
    
        $order_id = rand( 100000, 999999 );
    
        $order_data = [
            'order_id' => $order_id,
            'order_name' => $order_name,
            'post_id' => $outlet_id,
            'total_amount' => $total_amount,
            'status' => $order_status,
            'payment_type' => $payment_type,
            'amount_given' => $amount_given,
            'change_left' => $change_left,
            'date' => date( "l j F Y" )
        ];

        $result = $this->csm_db_insert( 'csm_order', $order_data );
    
        if ( $result ) {
            $order_db_id = $wpdb->insert_id;
    
            foreach ( $order_items as $item ) {
                $order_items_data = [
                    'order_id' => $order_db_id,  
                    'food_name' => sanitize_text_field( $item['food_name'] ),
                    'quantity' => intval( $item['quantity'] ),
                    'subtotal' => floatval( $item['subtotal'] ),
                ];

                $item_result = $this->csm_db_insert( 'csm_order_items', $order_items_data );
            }
    
            wp_send_json_success( 'Order has been successfully added.' );
        } else {
            wp_send_json_error( 'Failed to insert order.' );
        }
    }
    
    
}

Cafe_Sultan_Insert_Order::instance();