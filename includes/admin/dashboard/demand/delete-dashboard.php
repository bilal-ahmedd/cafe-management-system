<?php

if ( !defined( 'ABSPATH' ) ) exit;

if ( file_exists( CSM_INCLUDES_DIR . 'db/db.query.php' ) ) {
    require_once CSM_INCLUDES_DIR . 'db/db.query.php';
}

class Cafe_Sultan_Delete_Dashboard extends CSM_Table_Query {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Delete_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_delete_demand_record', [ $this, 'delete_demand_record'] );
    }

    /**
     * Insert Options for dashboard (subdashboard)
     */
    public function delete_demand_record() {
    
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_demand_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['demand_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing demand ID' ] );
        }

        $demand_id = intval( $_POST['demand_id'] );

        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_demand';
        $params = [
            [
                'field' => 'id',
                'value' => $demand_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $deleted = $this->csm_db_query( 'delete', 'csm_demand', $params );

        if ( $deleted ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => 'Failed to delete demand record' ] );
        }
    }

}

Cafe_Sultan_Delete_Dashboard::instance();
