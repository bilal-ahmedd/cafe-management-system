<?php 

if ( !defined( 'ABSPATH' ) ) exit;

if ( file_exists( CSM_INCLUDES_DIR . 'db/db.query.php' ) ) {
    require_once CSM_INCLUDES_DIR . 'db/db.query.php';
}

class Cafe_Sultan_Delete_Order extends CSM_Table_Query {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Delete_Order ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }


    public function __construct() {

        add_action( 'wp_ajax_delete_order_record', [ $this , 'delete_order_record' ] );
    }

    function delete_order_record() {
        check_ajax_referer('delete_order_record_nonce', 'nonce');
    
        if (!current_user_can('manage_options')) {
            wp_send_json_error(array('message' => 'Permission denied.'));
        }
    
        global $wpdb;
        $order_id = isset($_POST['order_id']) ? intval($_POST['order_id']) : 0;
    
        if ($order_id <= 0) {
            wp_send_json_error(array('message' => 'Invalid order ID.'));
        }
    
        $order_table = $wpdb->prefix . 'csm_order'; 
        $order_items_table = $wpdb->prefix . 'csm_order_items';
    
        $items_params = [
            [
                'field' => 'order_id',
                'value' => $order_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];
        $order_params = [
            [
                'field' => 'id',
                'value' => $order_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $deleted_items = $this->csm_db_query( 'delete', 'csm_order_items', $items_params );
        $deleted_order = $this->csm_db_query( 'delete', 'csm_order', $order_params );

    
        if ($deleted_order && $deleted_items !== false) {
            wp_send_json_success(array('message' => 'Order deleted successfully.'));
        } else {
            wp_send_json_error(array('message' => 'Failed to delete order.'));
        }
    
        wp_die();
    }
    
    
    
}

Cafe_Sultan_Delete_Order::instance();