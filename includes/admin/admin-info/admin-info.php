<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Admin_Info
 */
class Cafe_Sultan_Admin_Info extends CSM_Table_Query {
    
    private static $instance = null;
    private $admin_page = false;
    private $table_check = false;
    private $user;
    private $is_outlet_manager = true;
    private $admin_records = [];

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Admin_Info ) ) {
            self::$instance = new self;

            if( isset( $_GET['page'] ) && $_GET['page'] === 'csm_admin' ) {
                self::$instance->admin_page = true;
            }
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'admin_enqueue_scripts' , [ $this,'csm_admin_enqueue' ] );
        add_action( 'wp_ajax_create_csm_admin_table', [ $this , 'create_csm_admin_table' ] );
        add_action( 'wp_ajax_insert_admin_records', [ $this , 'insert_admin_records'] );
        add_action( 'wp_ajax_delete_admin_record', [ $this, 'delete_admin_record' ] );
        add_action( 'wp_ajax_update_admin_record', [ $this, 'update_admin_record' ] );
        add_action( 'wp_ajax_get_admin_filtered_data', [ $this, 'get_admin_filtered_data' ] );
        add_action( 'wp_ajax_load_paginated_admin_records', [ $this, 'load_paginated_admin_records' ] );
    }

    /**
     * Enqueue JS and CSS files 
     */
    public function csm_admin_enqueue() {
        
        if( !$this->admin_page ) {
            return false;
        }

        wp_enqueue_script( 'input-mask-js', 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js', [], null, true );
        wp_enqueue_style( 'csm-admin-info-style', CSM_ASSETS_URL . 'admin/css/admin-info/csm-admin.css', [], '1.0', 'all' );
        wp_enqueue_script( 'csm-admin-info-script', CSM_ASSETS_URL . 'admin/js/admin-info/csm-admin.js', ['jquery'], CSM_VERSION, true );
        wp_localize_script( 'csm-admin-info-script', 'CSM_ADMIN', [
            'ajaxUrl'                => admin_url( 'admin-ajax.php' ),
            'create_table_nonce'     => wp_create_nonce( 'create_admin_tables_nonce' ),
            'delete_admin_nonce'     => wp_create_nonce( 'delete_admin_record_nonce' ),
            'update_admin_nonce'     => wp_create_nonce( 'update_admin_record_nonce' ),
            'admin_data_nonce'       => wp_create_nonce( 'admin_data_records_nonce' ),
            'insert_admin_nonce'     => wp_create_nonce( 'insert_admin_detail_nonce' ),
            'search_admin_nonce'     => wp_create_nonce( 'search_admin_record_nonce' ),
            'confirmation_text'      => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'             => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'           => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'             => __( 'Error', 'cafe-sultan-management' ),
            'add_admin'              => __( 'Add Admin Details', 'cafe-sultan-management' ),
            'update_admin'           => __( 'Update Admin Details', 'cafe-sultan-management' ),
            'publish'                => __( 'Publish', 'cafe-sultan-management' ),
            'update'                 => __( 'Update', 'cafe-sultan-management' ),
            'fields_missing_message' => __( 'Admin Details fields are missing', 'cafe-sultan-management' ),
            'recording_message'      => __( 'Recording Admin...', 'cafe-sultan-management' ),
            'ajax_request_failed'    => __( 'Ajax request failed', 'cafe-sultan-management' ),
            'delete_record_message'  => __( 'Are you sure you want to remove this record?', 'cafe-sultan-management' ),
            'loader_delete_message'  => __( 'Deleting Record...', 'cafe-sultan-management' ),
            'success_delete_message' => __( 'Record remove successfully', 'cafe-sultan-management' ),
            'error_delete_message'   => __( 'Error removing record', 'cafe-sultan-management' ),
            'update_message'         => __( 'Updating Record...', 'cafe-sultan-management' ),
            'error_update_message'   => __( 'Ajax failed in updating record', 'cafe-sultan-management' ),
            'no_record_message'      => __( 'No records found.', 'cafe-sultan-management' ),
            'ajax_error_message'     => __( 'An error occurred while fetching the filtered data.', 'cafe-sultan-management' ),
            
        ] );
    }

    /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $admin_table = $wpdb->prefix . 'csm_admin_data';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $admin_table ) ) {
            $not_exist_tables[] = 'csm_admin_data';
        }
    
        return $not_exist_tables;
    }

    /**
     * Create Admin tables
     */
    public function create_csm_admin_table() {

        check_ajax_referer( 'create_admin_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_admin_data':
                            if ( !class_exists( 'CSM_Create_Admin' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.admin.php';     
                            }
                            $admin_table = new CSM_Create_Admin();
                            $admin_table->create_table();
                            break;
    
                        default:
                            wp_send_json_error( [ 'message' => sprintf(__( 'Unknown table: %s', 'cafe-sultan-management' ), esc_html( $table_name ) ) ] );
                            return;
                    }
                }
                
                wp_send_json_success(__( 'Tables created successfully.', 'cafe-sultan-management' ) );
            } else {
                wp_send_json_error( [ 'message' => __( 'Invalid table names format.', 'cafe-sultan-management' ) ] );
            }
        } else {
            wp_send_json_error( [ 'message' => __( 'No table names provided.', 'cafe-sultan-management') ] );
        }
    
        wp_die();
    }

    /**
     * Insert Options for admin
     */
    public function insert_admin_records() {
        
        global $wpdb;

        check_ajax_referer( 'insert_admin_detail_nonce', 'nonce' );

        if ( !isset( $_POST['outlet_id'] ) ) {

            wp_send_json_error( [ 'message' => __( 'Outlet id is not valid', 'cafe-sultan-management' ) ] );
        }

        if ( !isset( $_POST['name'] ) ) {

            wp_send_json_error( [ 'message' => __( 'Failed to add record as name field is empty', 'cafe-sultan-management' ) ] );
        }

        $name = sanitize_text_field( $_POST['name'] );
        $phone_number = sanitize_text_field( $_POST['phone_number'] );
        $cnic = sanitize_text_field( $_POST['cnic'] );
        $address = sanitize_text_field( $_POST['address'] );
        $outlet_id = intval( $_POST['outlet_id'] );

        $admin_data = [
            'outlet_id' => $outlet_id, 
            'admin_name' => $name, 
            'admin_phone' => $phone_number, 
            'admin_cnic' => $cnic,
            'admin_address' => $address,
        ];

        $result = $this->csm_db_insert( 'csm_admin_data', $admin_data );
        $new_id = $wpdb->insert_id;

        wp_send_json_success( 
            [ 
                'message'       => __( 'Admin has been added successfully.', 'cafe-sultan-management' ), 
                'admin_data'  => array_merge( $admin_data, [ 'id' => $new_id ] )
            ]
        );  
    }

    /**
     * Delete Option for admin
     */
    public function delete_admin_record() {
        
        global $wpdb;
        
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_admin_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['admin_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing admin ID' ] );
        }

        $admin_id = intval( $_POST['admin_id'] );

        $admin_params = [
            [
                'field' => 'id',
                'value' => $admin_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $deleted_admin = $this->csm_db_query( 'delete', 'csm_admin_data', $admin_params );

        if ( $deleted_admin ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => __( 'Failed to delete admin record', 'cafe-sultan-management' ) ] );
        }
    }

    /**
     * Update admin records in the modalbox
     * @return void
     */
    public function update_admin_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_admin_record_nonce', 'nonce' );
        
        $admin_id = isset( $_POST['admin_id'] ) ? intval( $_POST['admin_id'] ) : 0;
        
        if ( !$admin_id ) {
            wp_send_json_error( __( "Invalid admin ID." , 'cafe-sultan-management' ) );
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : '';
        $full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( $_POST['full_name'] ) : '';
        $phone_number = isset( $_POST['phone_number'] ) ? sanitize_text_field( $_POST['phone_number'] ) : '';
        $cnic = isset( $_POST['cnic'] ) ? sanitize_text_field( $_POST['cnic'] ) : '';
        $address = isset( $_POST['address'] ) ? sanitize_text_field( $_POST['address'] ) : '';
    
        if ( !$full_name ) {
            wp_send_json_error( __( "Invalid input data.", 'cafe-sultan-management' ) );
        }

        $admin_table = $wpdb->prefix . 'csm_admin_data';

        $data = [
            'outlet_id' => $outlet_id, 
            'admin_name' => $full_name, 
            'admin_phone' => $phone_number, 
            'admin_cnic' => $cnic,
            'admin_address' => $address,
        ];

        $where = ['id' => $admin_id];
        $format = [ '%d','%s','%s','%s','%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $admin_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update admin record.", 'cafe-sultan-management' ) );
        }

        wp_send_json_success( [ 
            'message'    => __( 'admin record updated successfully.', 'cafe-sultan-management' ), 
            'admin_data'  => array_merge( $data ),
        ] );
    }

    /**
     * Filtering records
     * @return void
     */
    public function get_admin_filtered_data() {
    
        global $wpdb;
    
        check_ajax_referer( 'search_admin_record_nonce', 'nonce' );
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;

        $limit = 20; 
        $offset = ( $current_page - 1 ) * $limit;
    
        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "outlet_id = %d", $outlet_id );
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(admin_name LIKE %s OR admin_phone LIKE %s OR admin_cnic LIKE %s OR admin_address LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $admin_table = $wpdb->prefix . 'csm_admin_data';
    
        $admin_records = $wpdb->get_results( "
            SELECT
                id, outlet_id, admin_name, admin_phone, admin_cnic, admin_address
            FROM $admin_table
            WHERE $where_sql
            LIMIT $limit OFFSET $offset;
        " );
    
        if ( $admin_records ) {
            wp_send_json_success( 
                [ 
                    'records' => $admin_records,
                    'limit' => $limit,
                    'current_page' => $current_page,
                ] 
            );
        } else {
            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * Pagination work on page load
     */
    public function load_paginated_admin_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['admin_data_nonce'] ) ) {
            check_ajax_referer( 'admin_data_records_nonce', 'nonce' );  
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 20; 
        $offset = ($current_page - 1)* $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }

        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "outlet_id = %d", $outlet_id );
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(admin_name LIKE %s OR admin_phone LIKE %s OR admin_cnic LIKE %s OR admin_address LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
        
        $admin_table = $wpdb->prefix . 'csm_admin_data';
        
        $admin_records = $wpdb->get_results( "
            SELECT
                id, outlet_id, admin_name, admin_phone, admin_cnic, admin_address
            FROM $admin_table
            WHERE $where_sql
            LIMIT $limit OFFSET $offset;
        " );
    
        if ( $admin_records ) {

            wp_send_json_success( 
        [ 
                'records' => $admin_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * Callback function of the admin class
     */
    public function display_table() {

        if( !$this->admin_page ) {
            return false;
        }

        $selected_outlet = 0;
        $table_exists = $this->csm_validate_table();
        if( empty( $table_exists ) ) {
            $this->table_check = true;
        }
        
        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $is_outlet_manager = $this->is_outlet_manager;
        if ( $this->is_outlet_manager ) {
            $outlet_id = get_user_meta( $this->user->ID, 'outlet', true );
        } else {
            $outlet_id = ( isset( $_GET['outlet'] ) && !empty( $_GET['outlet'] ) ) ? intval( $_GET['outlet'] ) : 0;
        }

        $this->get_admin_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_admin_table';
            $table_names = $table_exists;
            require_once CSM_TEMPLATES_DIR . 'table-exist.php';
        }

        require_once CSM_TEMPLATES_DIR . 'outlet-select-template.php';
        require_once CSM_TEMPLATES_DIR . 'admin-info/admin-table-template.php';
        require_once CSM_TEMPLATES_DIR . 'admin-info/admin-add-update-template.php';
    }

    /**
     * Get admin records
     * @param $outlet_id
     */
    public function get_admin_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        } 

        $limit = 20; 
        $offset = 0;
        
        $columns = [ 'id', 'outlet_id', 'admin_name', 'admin_phone', 'admin_cnic', 'admin_address' ];

        $params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $order = "admin_name ASC";

        $admin_records = $this->csm_db_query( 'select', 'csm_admin_data', $params , $columns, $order, $limit, $offset );

        foreach ( $admin_records as $record ) {
    
            $record->admin_data_json = wp_json_encode( [
                'id' => $record->id,
                'outlet_id' => $record->outlet_id,
                'admin_name' => $record->admin_name,
                'admin_phone' => $record->admin_phone,
                'admin_cnic' => $record->admin_cnic,
                'admin_address' => $record->admin_address,
            ] );
        }
    
        $this->admin_records = $admin_records;
    }
}

Cafe_Sultan_Admin_Info::instance();
