<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Frontend_Vendors
 */
class Cafe_Sultan_Frontend_Vendors extends CSM_Table_Query {
    
    private static $instance = null;
    private $vendor_page = false;
    private $table_check = false;
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $vendor_records = [];
    private $category_records = [];

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Frontend_Vendors ) ) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'template_redirect', [ $this, 'check_vendor_page' ] );
        add_action( 'wp_enqueue_scripts' , [ $this, 'csm_vendor_enqueue' ] );
        add_action( 'wp_ajax_create_csm_vendor_table', [ $this , 'create_csm_vendor_table' ] );
        add_action( 'wp_ajax_insert_vendor_records', [ $this , 'insert_vendor_records'] );
        add_action( 'wp_ajax_delete_vendor_record', [ $this, 'delete_vendor_record' ] );
        add_action( 'wp_ajax_update_vendor_record', [ $this, 'update_vendor_record' ] );
        add_action( 'wp_ajax_get_vendor_filtered_data', [ $this, 'get_vendor_filtered_data' ] );
        add_action( 'wp_ajax_load_paginated_vendor_records', [ $this, 'load_paginated_vendor_records' ] );
        add_action( 'wp_ajax_get_payment_record', [ $this, 'get_payment_record' ] );
        add_action( 'wp_ajax_update_payment_status', [ $this, 'update_payment_status' ] );
        add_action( 'wp_ajax_get_payment_filter_records', [ $this, 'get_payment_filter_records' ] );
        add_action( 'wp_ajax_load_paginated_payment_records', [ $this, 'load_paginated_payment_records' ] );
        add_shortcode( 'vendor_listing', [ $this, 'display_table' ] );
    }
    
    /**
     * Checking page is vendor or not
     */
    public function check_vendor_page() {

        if ( is_page( 'vendor' ) ) {
            $this->vendor_page = true;
        }
    }

    /**
     * Enqueue JS and CSS files 
     */
    public function csm_vendor_enqueue() {
        
        if ( !$this->vendor_page ) {
            return false;
        }

        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles ) && !in_array( 'administrator', (array) $this->user->roles );
        
        $outlet_manager = false;
        if ( $this->is_outlet_manager ) {
            $outlet_manager = true;
        }

        wp_enqueue_script( 'input-mask-js', 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js', [], null, true );
        wp_enqueue_style( 'csm-vendor-style', CSM_ASSETS_URL . 'frontend/css/vendor/csm-vendor.css', [], rand(999, 99999), 'all' );
        wp_enqueue_script( 'csm-vendor-script', CSM_ASSETS_URL . 'frontend/js/vendor/csm-vendor.js', ['jquery'], rand(999, 99999), true );
        wp_localize_script( 'csm-vendor-script', 'CSM_VENDOR', [
            'ajaxUrl'                           => admin_url( 'admin-ajax.php' ),
            'outlet_manager'                    => $outlet_manager,
            'create_table_nonce'                => wp_create_nonce( 'create_vendor_tables_nonce' ),
            'delete_vendor_nonce'               => wp_create_nonce( 'delete_vendor_record_nonce' ),
            'update_vendor_nonce'               => wp_create_nonce( 'update_vendor_record_nonce' ),
            'vendor_data_nonce'                 => wp_create_nonce( 'vendor_data_records_nonce' ),
            'insert_vendor_nonce'               => wp_create_nonce( 'insert_vendor_detail_nonce' ),
            'search_vendor_nonce'               => wp_create_nonce( 'search_vendor_record_nonce' ),
            'payment_nonce'                     => wp_create_nonce( 'payment_vendor_record_nonce' ),
            'payment_status_nonce'              => wp_create_nonce( 'payment_status_record_nonce' ),
            'payment_pagination_nonce'          => wp_create_nonce( 'payment_pagination_record_nonce' ),
            'payment_filter_nonce'              => wp_create_nonce( 'payment_filter_record_nonce' ),
            'confirmation_text'                 => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'                        => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'                      => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'                        => __( 'Error', 'cafe-sultan-management' ),
            'add_vendor'                        => __( 'Add Vendor Details', 'cafe-sultan-management' ),
            'update_vendor'                     => __( 'Update Vendor Details', 'cafe-sultan-management' ),
            'publish'                           => __( 'Publish', 'cafe-sultan-management' ),
            'update'                            => __( 'Update', 'cafe-sultan-management' ),
            'fields_missing_message'            => __( 'Vendor Details fields are missing', 'cafe-sultan-management' ),
            'recording_message'                 => __( 'Recording Vendor...', 'cafe-sultan-management' ),
            'ajax_request_failed'               => __( 'Ajax request failed', 'cafe-sultan-management' ),
            'delete_record_message'             => __( 'Are you sure you want to remove this record?', 'cafe-sultan-management' ),
            'loader_delete_message'             => __( 'Deleting Record...', 'cafe-sultan-management' ),
            'success_delete_message'            => __( 'Record remove successfully', 'cafe-sultan-management' ),
            'error_delete_message'              => __( 'Error removing record', 'cafe-sultan-management' ),
            'update_message'                    => __( 'Updating Record...', 'cafe-sultan-management' ),
            'error_update_message'              => __( 'Ajax failed in updating record', 'cafe-sultan-management' ),
            'no_record_message'                 => __( 'No records found.', 'cafe-sultan-management' ),
            'ajax_error_message'                => __( 'An error occurred while fetching the filtered data.', 'cafe-sultan-management' ),
            'payment_detail_text'               => __( 'Payment Details - ', 'cafe-sultan-management' ),
            'fetching_records_text'             => __( 'Fetching Records...', 'cafe-sultan-management' ),
            'retrieving_text'                   => __( 'Retrieving Data...', 'cafe-sultan-management' ),
            'payment_text'                      => __( 'Payments', 'cafe-sultan-management' ),
            'rs_text'                           => __( 'Rs.', 'cafe-sultan-management' ),
            'unpaid_text'                       => __( 'Unpaid', 'cafe-sultan-management' ),
            'partial_text'                      => __( 'Partial', 'cafe-sultan-management' ),
            'paid_text'                         => __( 'Paid', 'cafe-sultan-management' ),
            'total_unpaid_amount_text'          => __( 'Total Unpaid Amount', 'cafe-sultan-management' ),
            'load_more_text'                    => __( 'Load More', 'cafe-sultan-management' ),
            'no_more_record_text'               => __( 'No More Record', 'cafe-sultan-management' ),
        ] );
    }

    /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $category_table = $wpdb->prefix . 'csm_inventory_category';
        $inventory_payments_table = $wpdb->prefix . 'csm_inventory_payments';
        $inventory_payment_details_table = $wpdb->prefix . 'csm_inventory_payment_details';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $vendor_table ) ) {
            $not_exist_tables[] = 'csm_vendor';
        }
        if ( !$this->csm_table_exists( $category_table ) ) {
            $not_exist_tables[] = 'csm_inventory_category';
        }
        if ( !$this->csm_table_exists( $inventory_payments_table ) ) {
            $not_exist_tables[] = 'csm_inventory_payments';
        }
        if ( !$this->csm_table_exists( $inventory_payment_details_table ) ) {
            $not_exist_tables[] = 'csm_inventory_payment_details';
        }
    
        return $not_exist_tables;
    }

    /**
     * Create Vendor tables
     */
    public function create_csm_vendor_table() {

        check_ajax_referer( 'create_vendor_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_vendor':
                            if ( !class_exists( 'CSM_Create_Vendor' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.vendor.php';     
                            }
                            $vendor_table = new CSM_Create_Vendor();
                            $vendor_table->create_table();
                            break;
                        
                        case 'csm_inventory_category':
                            if ( !class_exists( 'CSM_Create_Inventory_Category' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_category.php';     
                            }
                            $vendor_table = new CSM_Create_Inventory_Category();
                            $vendor_table->create_table();
                            break;

                        case 'csm_inventory_payments':
                            if ( !class_exists( 'CSM_Create_Inventory_Payments' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_payments.php';     
                            }
                            $inventory_payments_table = new CSM_Create_Inventory_Payments();
                            $inventory_payments_table->create_table();
                            break;
                        
                        case 'csm_inventory_payment_details':
                            if ( !class_exists( 'CSM_Create_Inventory_Payment_Details' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_payment_details.php';     
                            }
                            $inventory_payment_details_table = new CSM_Create_Inventory_Payment_Details();
                            $inventory_payment_details_table->create_table();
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
     * Insert Options for vendor
     */
    public function insert_vendor_records() {
        
        global $wpdb;

        check_ajax_referer( 'insert_vendor_detail_nonce', 'nonce' );

        if ( !isset( $_POST['outlet_id'] ) ) {

            wp_send_json_error( [ 'message' => __( 'Outlet id is not valid', 'cafe-sultan-management' ) ] );
        }

        if ( !isset( $_POST['name'] ) ) {

            wp_send_json_error( [ 'message' => __( 'Failed to add record as name field is empty', 'cafe-sultan-management' ) ] );
        }

        $name = sanitize_text_field( $_POST['name'] );
        $category = sanitize_text_field( $_POST['category'] );
        $customCategory = sanitize_text_field( $_POST['customCategory'] );
        $phone_number = sanitize_text_field( $_POST['phone_number'] );
        $cnic = sanitize_text_field( $_POST['cnic'] );
        $address = sanitize_text_field( $_POST['address'] );
        $outlet_id = intval( $_POST['outlet_id'] );

        if( $category === "other" ) {

            $category_params = [
                [
                    'field' => 'item_category',
                    'value' => $customCategory,
                    'operator' => '=',
                    'type' => '%s'
                ]
            ];
    
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
            if ( !empty( $get_category ) ) {

                $category = $get_category[0]->id;
                $item_category_name = $customCategory;

            } else {

                $category_data = [ 
                    'item_category' => $customCategory 
                ];

                $category_result = $this->csm_db_insert( 'csm_inventory_category', $category_data );
                $category = $wpdb->insert_id;
                $item_category_name = $customCategory;
            }
        }

        $vendor_data = [
            'outlet_id' => $outlet_id, 
            'vendor_name' => $name, 
            'category' => $category, 
            'vendor_phone' => $phone_number, 
            'vendor_cnic' => $cnic,
            'vendor_address' => $address,
        ];

        $result = $this->csm_db_insert( 'csm_vendor', $vendor_data );
        $new_id = $wpdb->insert_id;

        wp_send_json_success( 
            [ 
                'message'       => __( 'Vendor has been added successfully.', 'cafe-sultan-management' ), 
                'vendor_data'  => array_merge( $vendor_data, [ 'id' => $new_id, 'category_name' => $item_category_name, ] )
            ]
        );  
    }

    /**
     * Delete Option for vendor
     */
    public function delete_vendor_record() {
        
        global $wpdb;
        
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_vendor_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['vendor_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing vendor ID' ] );
        }

        $vendor_id = intval( $_POST['vendor_id'] );

        $vendor_params = [
            [
                'field' => 'id',
                'value' => $vendor_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $deleted_vendor = $this->csm_db_query( 'delete', 'csm_vendor', $vendor_params );

        if ( $deleted_vendor ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => __( 'Failed to delete vendor record', 'cafe-sultan-management' ) ] );
        }
    }

    /**
     * Update vendor records in the modalbox
     * @return void
     */
    public function update_vendor_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_vendor_record_nonce', 'nonce' );
        
        $vendor_id = isset( $_POST['vendor_id'] ) ? intval( $_POST['vendor_id'] ) : 0;
        
        if ( !$vendor_id ) {
            wp_send_json_error( __( "Invalid vendor ID." , 'cafe-sultan-management' ) );
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : '';
        $full_name = isset( $_POST['full_name'] ) ? sanitize_text_field( $_POST['full_name'] ) : '';
        $category = sanitize_text_field( $_POST['category'] );
        $customCategory = sanitize_text_field( $_POST['customCategory'] );
        $phone_number = isset( $_POST['phone_number'] ) ? sanitize_text_field( $_POST['phone_number'] ) : '';
        $cnic = isset( $_POST['cnic'] ) ? sanitize_text_field( $_POST['cnic'] ) : '';
        $address = isset( $_POST['address'] ) ? sanitize_text_field( $_POST['address'] ) : '';
    
        if ( !$full_name ) {
            wp_send_json_error( __( "Invalid input data.", 'cafe-sultan-management' ) );
        }

        if( $category === "other" ) {

            $category_params = [
                [
                    'field' => 'item_category',
                    'value' => $customCategory,
                    'operator' => '=',
                    'type' => '%s'
                ]
            ];
    
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
            if ( !empty( $get_category ) ) {

                $category = $get_category[0]->id;
                $item_category_name = $customCategory;

            } else {

                $category_data = [
                    'item_category' => $customCategory 
                ];

                $category_result = $this->csm_db_insert( 'csm_inventory_category', $category_data );
                $category = $wpdb->insert_id;
                $item_category_name = $customCategory;
                
            }

        }

        $vendor_table = $wpdb->prefix . 'csm_vendor';

        $data = [
            'outlet_id' => $outlet_id, 
            'vendor_name' => $full_name, 
            'category' => $category, 
            'vendor_phone' => $phone_number, 
            'vendor_cnic' => $cnic,
            'vendor_address' => $address,
        ];

        $where = ['id' => $vendor_id];
        $format = [ '%d','%s','%d','%s','%s','%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $vendor_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update vendor record.", 'cafe-sultan-management' ) );
        }

        wp_send_json_success( [ 
            'message'    => __( 'vendor record updated successfully.', 'cafe-sultan-management' ), 
            'vendor_data'  => array_merge( $data, [ 'category_name' => $item_category_name ] ),
        ] );
    }

    /**
     * Filtering records
     * @return void
     */
    public function get_vendor_filtered_data() {
    
        global $wpdb;
    
        check_ajax_referer( 'search_vendor_record_nonce', 'nonce' );
    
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
        $where_conditions[] = $wpdb->prepare( "vendor.outlet_id = %d", $outlet_id );
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(vendor.vendor_name LIKE %s OR vendor.vendor_phone LIKE %s OR vendor.vendor_cnic LIKE %s OR vendor.vendor_address LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $category_table = $wpdb->prefix . 'csm_inventory_category';
    
        $vendor_records = $wpdb->get_results( "
            SELECT
                vendor.id, 
                vendor.outlet_id, 
                vendor.vendor_name, 
                vendor.category, 
                vendor.vendor_phone, 
                vendor.vendor_cnic, 
                vendor.vendor_address,
                category.item_category
            FROM $vendor_table as vendor
            LEFT JOIN $category_table AS category ON vendor.category = category.id
            WHERE $where_sql
            ORDER BY id DESC
            LIMIT $limit OFFSET $offset;
        " );

        $inventory_payment_table = $wpdb->prefix . 'csm_inventory_payments';
        foreach( $vendor_records as $vendor_record ) {

            $vendor_id = intval( $vendor_record->id );
            $remaining_amount = $wpdb->get_var( $wpdb->prepare( "
                SELECT SUM(remaining_amount) 
                FROM $inventory_payment_table 
                WHERE vendor_id = %d
            ",  $vendor_id ) );

            $vendor_record->remaining_amount = $remaining_amount ?: 0;
        }
    
        if ( $vendor_records ) {
            wp_send_json_success( 
                [ 
                    'records' => $vendor_records,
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
    public function load_paginated_vendor_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['vendor_data_nonce'] ) ) {
            check_ajax_referer( 'vendor_data_records_nonce', 'nonce' );  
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
        $where_conditions[] = $wpdb->prepare( "vendor.outlet_id = %d", $outlet_id );
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(vendor.vendor_name LIKE %s OR vendor.vendor_phone LIKE %s OR vendor.vendor_cnic LIKE %s OR vendor.vendor_address LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
        
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $category_table = $wpdb->prefix . 'csm_inventory_category';
        
        $vendor_records = $wpdb->get_results( "
            SELECT
                vendor.id, 
                vendor.outlet_id, 
                vendor.vendor_name, 
                vendor.category, 
                vendor.vendor_phone, 
                vendor.vendor_cnic, 
                vendor.vendor_address,
                category.item_category
            FROM $vendor_table as vendor
            LEFT JOIN $category_table AS category ON vendor.category = category.id
            WHERE $where_sql
            ORDER BY id DESC
            LIMIT $limit OFFSET $offset;
        " );

        $inventory_payment_table = $wpdb->prefix . 'csm_inventory_payments';
        foreach( $vendor_records as $vendor_record ) {

            $vendor_id = intval( $vendor_record->id );
            $remaining_amount = $wpdb->get_var( $wpdb->prepare( "
                SELECT SUM(remaining_amount) 
                FROM $inventory_payment_table 
                WHERE vendor_id = %d
            ",  $vendor_id ) );

            $vendor_record->remaining_amount = $remaining_amount ?: 0;
        }
    
        if ( $vendor_records ) {

            wp_send_json_success( 
        [ 
                'records' => $vendor_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * { Payment modal box ajax runs from here, for filter, pagination, & fetching }
     * Get payment records for the payment popup box
     * @return void
     */
    public function get_payment_record() {
        
        global $wpdb;
    
        if ( ! check_ajax_referer( 'payment_vendor_record_nonce', 'nonce', false ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid nonce.', 'cafe-sultan-management' ),
            ] );
        }
        
        $vendor_id = intval( $_POST['vendor_id'] );
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
    
        if ( !$vendor_id || !$outlet_id ) {
            wp_send_json_error( [
                'message' => __( 'Outlet or Vendor ID is invalid.', 'cafe-sultan-management' )
            ] );
        }

        $menu_data = [ 
            'type'          => 'SELECT',
            'menu_table'    => [ 
                'csm_inventory_payments'              => [ 'id', 'inventory_id', 'vendor_id', 'inventory_date', 'total_price', 'amount_paid', 'remaining_amount', 'payment_status', 'payment_details' ],
                'csm_inventory_payment_details'   =>  [ 'id', 'payment_id', 'amount_paid', 'date' ]
            ],
            'join'          => 'LEFT JOIN',
            'on'            => [ 
                'csm_inventory_payments'              => [ 'id' ], 
                'csm_inventory_payment_details'   => [ 'payment_id' ],
            ],
            'where'         => [ 'table' => 'csm_inventory_payments', 'col' => 'vendor_id', 'val' => $vendor_id, 'operator' => '=', 'type' => '%d' ],
            'order_by'      => [ 'table' => 'csm_inventory_payment_details', 'col' =>  'id', 'operator' => 'DESC' ],
            'limit'         => 30,
            'offset'        => 0,
            'group_by'      => [ 'table' => 'csm_inventory_payments', 'col' =>  'id' ],
            'similar_rows'  => [ true, 'payment_details' ]
        ];
    
        $payment_records = $this->csm_db_join_query( $menu_data );
    
        $columns = [ 'id', 'inventory_id', 'vendor_id', 'inventory_date', 'total_price', 'amount_paid', 'remaining_amount', 'payment_details' ];

        if ( !empty( $payment_records ) ) {

            wp_send_json_success( [
                'records' => $payment_records,
            ] );
        } else {

            wp_send_json_error( [
                'message' => __( 'No records found.', 'cafe-sultan-management' ),
            ]);
        }
    }
    
    /**
     * Update payment status in the inventory table
     * @return void
     */
    public function update_payment_status() {
        
        global $wpdb;
    
        if ( ! check_ajax_referer( 'payment_status_record_nonce', 'nonce', false ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid nonce.', 'cafe-sultan-management' ),
            ] );
        }
        
        $payment_id = intval( $_POST['payment_id'] );
        $total_price = isset( $_POST['total_price'] ) ? intval( $_POST['total_price'] ) : 0;
        $amount_paid = isset( $_POST['amount_paid'] ) ? intval( $_POST['amount_paid'] ) : 0;
        $specific_amount_paid = isset( $_POST['specific_amount_paid'] ) ? intval( $_POST['specific_amount_paid'] ) : 0;
        $remaining_amount = isset( $_POST['remaining_amount'] ) ? intval( $_POST['remaining_amount'] ) : 0;
        $payment_status = isset( $_POST['payment_status'] ) ? sanitize_text_field( $_POST['payment_status'] ) : 0;
        $date = date( "l j F Y" );
    
        if ( !$payment_id ) {
            wp_send_json_error( [
                'message' => __( 'Inventory ID is invalid.', 'cafe-sultan-management' )
            ] );
        }

        $inventory_payments_table = $wpdb->prefix . 'csm_inventory_payments';
        $inventory_payment_details_table = $wpdb->prefix . 'csm_inventory_payment_details';

        $data = [
            'amount_paid' => $amount_paid,
            'remaining_amount' => $remaining_amount,
            'payment_status' => $payment_status,
        ];

        $where = ['id' => $payment_id];
        $format = [ '%d','%d','%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $inventory_payments_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update payment status record.", 'cafe-sultan-management' ) );
        }

        $payment_details_params = [
            [ 'field' => 'payment_id', 'value' => $payment_id, 'operator' => '=', 'type' => '%d' ],
            [ 'field' => 'date', 'value' => $date, 'operator' => '=', 'type' => '%s'],
        ];

        $columns_exist = [ 'amount_paid' ];
        $existing_record = $this->csm_db_query( 'select', 'csm_inventory_payment_details', $payment_details_params, $columns_exist );

        if( !empty( $existing_record ) ) {

            $details_data = [
                'amount_paid' => $specific_amount_paid,
            ];

            $where = [ 'payment_id' => $payment_id, 'date' => $date  ];
            $format = [ '%d' ];
            $where_format = ['%d', '%s'];
    
            $updated = $wpdb->update( $inventory_payment_details_table, $details_data, $where, $format, $where_format );
        } else {
            
            $details_data = [
                'payment_id' => $payment_id,
                'amount_paid' => $specific_amount_paid,
                'date' => $date,
            ];

            $payment_details = $this->csm_db_insert( 'csm_inventory_payment_details', $details_data );
        }

        wp_send_json_success( [ 
            'message'    => __( 'Payment status updated successfully.', 'cafe-sultan-management' ), 
            'records'  => $data,
            'details_records'  => $details_data,
        ] );
    }

    /**
     * Filtering records for salary popup box
     * @return void
     */
    public function get_payment_filter_records() {
    
        global $wpdb;
    
        check_ajax_referer( 'payment_filter_record_nonce', 'nonce' );
    
        $vendor_id = isset( $_POST['vendor_id'] ) ? intval( $_POST['vendor_id'] ) : 0;
        $payment_status_filter = isset( $_POST['payment_status_filter'] ) && $_POST['payment_status_filter'] !== 'all_payment_status' ? sanitize_text_field( $_POST['payment_status_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "vendor_id = %d", $vendor_id );
        
        if ( !empty( $payment_status_filter ) ) {
            
            $where_conditions[] = $wpdb->prepare( "inventory_payments.payment_status = %s", $payment_status_filter );
        }

        if ( !empty( $period_filter ) ) {

            if ( 'today' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) = CURDATE()";
            } 
            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }
            if ( 'current_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
                $all_months[] = date( 'F' );
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
                $all_months[] = date( 'F', strtotime( 'last month' ) );
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            }
        }

        $where_sql = implode( ' AND ', $where_conditions );
    
        $inventory_payment_table = $wpdb->prefix . 'csm_inventory_payments';
        $inventory_payment_details = $wpdb->prefix . 'csm_inventory_payment_details';

        $limit = 30;
        $offset = 0;
    
        $inventory_records = $wpdb->get_results( "
            SELECT
            inventory_payments.id,
            inventory_payments.inventory_id,
            inventory_payments.vendor_id,
            inventory_payments.inventory_date,   
            inventory_payments.total_price,
            inventory_payments.amount_paid,
            inventory_payments.remaining_amount, 
            inventory_payments.payment_status, 
            inventory_payments.payment_details,
            GROUP_CONCAT(
                CONCAT(
                    'id:', inventory_payment_details.id, '&',
                    'payment_id:', inventory_payment_details.payment_id, '&',
                    'amount_paid:', inventory_payment_details.amount_paid, '&',
                    'date:', inventory_payment_details.date
                ) ORDER BY inventory_payment_details.id DESC SEPARATOR '; '
            ) AS payment_details
            FROM $inventory_payment_table AS inventory_payments
            LEFT JOIN $inventory_payment_details AS inventory_payment_details 
                ON inventory_payments.id = inventory_payment_details.payment_id
            WHERE $where_sql
            GROUP BY inventory_payments.id
            ORDER BY inventory_payments.id DESC
            LIMIT $limit OFFSET $offset;
        ");

        if ( !$inventory_records ) {
    
            wp_send_json_error( 
                [ 
                    'message' => __( 'Failed to filter records', 'cafe-sultan-management' ),
                ] 
            );
        } 

        wp_send_json_success( 
            [ 
                'records' => $inventory_records,
            ] 
        );
    }

    /**
     * Pagination work on page load for payments in modal box
     */
    public function load_paginated_payment_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['payment_pagination_nonce'] ) ) {
            check_ajax_referer( 'payment_pagination_record_nonce', 'nonce' );  
        }

        $vendor_id = isset( $_POST['vendor_id'] ) ? intval( $_POST['vendor_id'] ) : 0;
        $payment_status_filter = isset( $_POST['payment_status_filter'] ) && $_POST['payment_status_filter'] !== 'all_payment_status' ? sanitize_text_field( $_POST['payment_status_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 30; 
        $offset = ( $current_page - 1 )* $limit;
        
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "vendor_id = %d", $vendor_id );
        
        if ( !empty( $payment_status_filter ) ) {
            
            $where_conditions[] = $wpdb->prepare( "inventory_payments.payment_status = %s", $payment_status_filter );
        }

        if ( !empty( $period_filter ) ) {

            if ( 'today' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) = CURDATE()";
            } 
            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }
            if ( 'current_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
                $all_months[] = date( 'F' );
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
                $all_months[] = date( 'F', strtotime( 'last month' ) );
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(inventory_payments.inventory_date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            }
        }

        $where_sql = implode( ' AND ', $where_conditions );
    
        $inventory_payment_table = $wpdb->prefix . 'csm_inventory_payments';
        $inventory_payment_details = $wpdb->prefix . 'csm_inventory_payment_details';
    
        $payment_records = $wpdb->get_results( "
            SELECT
            inventory_payments.id,
            inventory_payments.inventory_id,
            inventory_payments.vendor_id,
            inventory_payments.inventory_date,   
            inventory_payments.total_price,
            inventory_payments.amount_paid,
            inventory_payments.remaining_amount, 
            inventory_payments.payment_status, 
            inventory_payments.payment_details,
            GROUP_CONCAT(
                CONCAT(
                    'id:', inventory_payment_details.id, '&',
                    'payment_id:', inventory_payment_details.payment_id, '&',
                    'amount_paid:', inventory_payment_details.amount_paid, '&',
                    'date:', inventory_payment_details.date
                ) ORDER BY inventory_payment_details.id DESC SEPARATOR '; '
            ) AS payment_details
            FROM $inventory_payment_table AS inventory_payments
            LEFT JOIN $inventory_payment_details AS inventory_payment_details 
                ON inventory_payments.id = inventory_payment_details.payment_id
            WHERE $where_sql
            GROUP BY inventory_payments.id
            ORDER BY inventory_payments.id DESC
            LIMIT $limit OFFSET $offset;
        ");
    
        if ( !$payment_records ) {

            wp_send_json_error( 'No records found.' );
        } 

        wp_send_json_success( 
        [ 
                'records' => $payment_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
        );
    }

    /**
     * Callback function of the vendor class
     */
    public function display_table() {

        if( !$this->vendor_page ) {
            return false;
        }

        $selected_outlet = 0;
        $table_exists = $this->csm_validate_table();
        if( empty( $table_exists ) ) {
            $this->table_check = true;
        }
        
        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $this->is_outlet_admin = in_array( 'outlet_admin', (array) $this->user->roles );
        $is_outlet_manager = $this->is_outlet_manager;
        $is_outlet_admin = $this->is_outlet_admin;
        if ( $this->is_outlet_manager || $this->is_outlet_admin ) {
            $outlet_id = get_user_meta( $this->user->ID, 'outlet', true );
        } else {
            $outlet_id = ( isset( $_GET['outlet'] ) && !empty( $_GET['outlet'] ) ) ? intval( $_GET['outlet'] ) : 0;
        }

        $this->get_vendor_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_vendor_table';
            $table_names = $table_exists;
            require_once CSM_TEMPLATES_DIR . 'table-exist.php';
        }

        ob_start();

        if ( ! current_user_can( 'administrator' ) && ! current_user_can( 'supervisor' ) && ! current_user_can( 'outlet_manager' ) && ! current_user_can( 'outlet_admin' ) ) {
            return '<div class="dpm-no-access-message">
                    <strong>' . __( 'Error:', 'cafe-sultan-management' ) . '</strong> ' . __( 'You do not have permission to access this page.', 'cafe-sultan-management' ) . '
                </div>';
        }

        require_once CSM_TEMPLATES_DIR . 'outlet-select-template.php';
        require_once CSM_TEMPLATES_DIR . 'vendor/vendor-table-frontend-template.php';
        require_once CSM_TEMPLATES_DIR . 'vendor/vendor-add-update-template.php';
        require_once CSM_TEMPLATES_DIR . 'vendor/payment-vendor-template.php';

        $content = ob_get_contents();

        ob_get_clean();
        return $content;
    }

    /**
     * Get vendor records
     * @param $outlet_id
     */
    public function get_vendor_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        } 

        $limit = 20; 
        $offset = 0;
        
        $columns = [ 'id', 'outlet_id', 'vendor_name', 'category', 'vendor_phone', 'vendor_cnic', 'vendor_address' ];

        $params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $order = "id DESC";

        $vendor_records = $this->csm_db_query( 'select', 'csm_vendor', $params , $columns, $order, $limit, $offset );
        $inventory_payment_table = $wpdb->prefix . 'csm_inventory_payments';

        foreach ( $vendor_records as $record ) {

            $vendor_id = intval($record->id);
            $remaining_amount = $wpdb->get_var( $wpdb->prepare( "
                SELECT SUM(remaining_amount) 
                FROM $inventory_payment_table 
                WHERE vendor_id = %d
            ",  $vendor_id ) );

            $record->remaining_amount = $remaining_amount ?: 0;

            $record->vendor_data_json = wp_json_encode( [
                'id' => $record->id,
                'outlet_id' => $record->outlet_id,
                'vendor_name' => $record->vendor_name,
                'vendor_phone' => $record->vendor_phone,
                'vendor_cnic' => $record->vendor_cnic,
                'vendor_address' => $record->vendor_address,
                'remaining_amount' => $record->remaining_amount,
            ] );
        }
    
        $this->vendor_records = $vendor_records;

        $this->category_records = $this->csm_db_query( 'select', 'csm_inventory_category' );
    
    }
}

Cafe_Sultan_Frontend_Vendors::instance();
