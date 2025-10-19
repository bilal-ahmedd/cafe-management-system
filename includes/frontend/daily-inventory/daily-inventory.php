<?php 

if ( !defined( 'ABSPATH' ) ) exit;


/**
 * Class Cafe_Sultan_Frontend_Inventory
 */
class Cafe_Sultan_Frontend_Inventory extends CSM_Table_Query {
    private static $instance = null;
    private $expense_page = false;
    private $table_check = false;
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $expense_records = [];
    private $total_expense_count = [];
    private $category_records = [];
    private $vendor_records = [];
    private $combined_records = [];
    private $item_records = [];
    private $data_json = [];
    /**
     * Instance function
     */
    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Frontend_Inventory ) ) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'template_redirect', [ $this, 'check_inventory_page' ] );
        add_action( 'wp_enqueue_scripts' , [ $this ,'csm_daily_expense_enqueue' ] );
        add_action( 'wp_ajax_create_csm_expense_table', [ $this , 'create_csm_expense_table' ] );
        add_action( 'wp_ajax_insert_expense', [ $this , 'insert_expense'] );
        add_action( 'wp_ajax_delete_expense_record', [ $this , 'delete_expense_record'] );
        add_action( 'wp_ajax_update_expense_record', [ $this , 'update_expense_record'] );
        add_action( 'wp_ajax_get_filter_data', [ $this , 'get_filter_data'] );
        add_action( 'wp_ajax_load_paginated_expense_records', [ $this , 'load_paginated_expense_records'] );
        add_action( 'wp_ajax_insert_item_records', [ $this , 'insert_item_records'] );
        add_action( 'wp_ajax_delete_item_record', [ $this , 'delete_item_record'] );
        add_action( 'wp_ajax_update_item_record', [ $this , 'update_item_record'] );
        add_action( 'wp_ajax_get_search_item_data', [ $this , 'get_search_item_data'] );
        add_shortcode( 'manage_inventory' , [ $this, 'display_table' ] );
    }

    /**
     * Checking page is inventory or not
     */
    public function check_inventory_page() {
        
        if ( is_page( 'inventory' ) ) {
            $this->expense_page = true;
        }
    }

    /**
     * Enqueue JS and CSS files 
     */
    public function csm_daily_expense_enqueue() {
        
        if( !$this->expense_page ) {
            return false;
        }

        wp_enqueue_style( 'csm-daily-inventory-style', CSM_ASSETS_URL . 'frontend/css/daily-inventory/csm-daily-inventory.css', [], rand(999,99999), 'all' );
        wp_enqueue_script( 'csm-daily-inventory-script', CSM_ASSETS_URL . 'frontend/js/daily-inventory/csm-daily-inventory.js', ['jquery'], rand(999,99999), true );
        wp_localize_script( 'csm-daily-inventory-script', 'CSM_EXPENSE', [

            'ajaxUrl'                               => admin_url( 'admin-ajax.php' ),
            'create_table_nonce'                    => wp_create_nonce( 'create_expense_tables_nonce' ),
            'insert_expense_nonce'                  => wp_create_nonce( 'insert_expense_record_nonce' ),
            'insert_item_nonce'                     => wp_create_nonce( 'insert_item_records_nonce' ),
            'delete_expense_nonce'                  => wp_create_nonce( 'delete_expense_record_nonce' ),
            'delete_item_nonce'                     => wp_create_nonce( 'delete_item_record_nonce' ),
            'update_expense_nonce'                  => wp_create_nonce( 'update_expense_record_nonce' ),
            'update_item_nonce'                     => wp_create_nonce( 'update_item_record_nonce' ),
            'expense_data_nonce'                    => wp_create_nonce( 'expense_data_records_nonce' ),
            'search_nonce'                          => wp_create_nonce( 'search_expense_record_nonce' ),
            'filter_nonce'                          => wp_create_nonce( 'filter_expense_record_nonce' ),
            'item_search_nonce'                     => wp_create_nonce( 'item_search_record_nonce' ),
            'item_name'                             => __( 'Item Name', 'cafe-sultan-management' ),
            'select_item_text'                      => __( 'Select Item', 'cafe-sultan-management' ),
            'select_category_text'                  => __( 'Select Category', 'cafe-sultan-management' ),
            'save_text'                             => __( 'Save', 'cafe-sultan-management' ),
            'saving_text'                           => __( 'Saving...', 'cafe-sultan-management' ),
            'quantity'                              => __( 'Quantity', 'cafe-sultan-management' ),
            'price_per_unit'                        => __( 'Price Per Unit', 'cafe-sultan-management' ),
            'total_price'                           => __( 'Total Item Price', 'cafe-sultan-management' ),
            'gm_unit'                               => __( 'Gm', 'cafe-sultan-management' ),
            'kg_unit'                               => __( 'Kg', 'cafe-sultan-management' ),
            'item_unit'                             => __( 'Item', 'cafe-sultan-management' ),
            'dozen_unit'                            => __( 'Dozen', 'cafe-sultan-management' ),
            'liter_unit'                            => __( 'Liter', 'cafe-sultan-management' ),
            'item_remove_message'                   => __( 'Are you sure you want to remove this item rows?', 'cafe-sultan-management' ),
            'confirmation_text'                     => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'                            => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'                          => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'                            => __( 'Error', 'cafe-sultan-management' ),
            'add_expense'                           => __( 'Add Inventory', 'cafe-sultan-management' ),
            'update_expense'                        => __( 'Update Inventory', 'cafe-sultan-management' ),
            'publish'                               => __( 'Publish', 'cafe-sultan-management' ),
            'update'                                => __( 'Update', 'cafe-sultan-management' ),
            'fields_missing_message'                => __( 'Inventory entry fields are missing', 'cafe-sultan-management' ),
            'recording_message'                     => __( 'Recording Inventory...', 'cafe-sultan-management' ),
            'recording_item_message'                => __( 'Recording Item(s)...', 'cafe-sultan-management' ),
            'recording_delivery_message'            => __( 'Recording Delivery Charges...', 'cafe-sultan-management' ),
            'ajax_request_failed'                   => __( 'Ajax request failed', 'cafe-sultan-management' ),
            'delete_record_message'                 => __( 'Are you sure you want to remove this record?', 'cafe-sultan-management' ),
            'delete_item_record_message'            => __( 'Are you sure you want to remove this item record?', 'cafe-sultan-management' ),
            'loader_delete_message'                 => __( 'Deleting Record...', 'cafe-sultan-management' ),
            'success_delete_message'                => __( 'Record remove successfully', 'cafe-sultan-management' ),
            'error_delete_message'                  => __( 'Error removing record', 'cafe-sultan-management' ),
            'update_message'                        => __( 'Updating Record...', 'cafe-sultan-management' ),
            'error_update_message'                  => __( 'Ajax failed in updating record', 'cafe-sultan-management' ),
            'no_record_message'                     => __( 'No records found.', 'cafe-sultan-management' ),
            'ajax_error_message'                    => __( 'An error occurred while fetching the filtered data.', 'cafe-sultan-management' ),
            'error_fetching_records'                => __( 'Error fetching records.', 'cafe-sultan-management' ),
            'select_vendor'                         => __( 'Select Vendor', 'cafe-sultan-management' ),
            'total_expense_count_text'              => __( 'Total Expense:', 'cafe-sultan-management' ),
            'rs_text'                               => __( 'Rs.', 'cafe-sultan-management' ),
            'load_more_text'                        => __( 'Load More', 'cafe-sultan-management' ),
            'no_more_record_text'                   => __( 'No More Record', 'cafe-sultan-management' ),
            'other_text'                            => __( 'Other', 'cafe-sultan-management' ),
            'inventory_price_text'                  => __( 'Inventory Price:', 'cafe-sultan-management' ),
            'total_price_text'                      => __( 'Total Price:', 'cafe-sultan-management' ),
            'delivery_charges_text'                 => __( 'Delivery Charges:', 'cafe-sultan-management' ),
            'category_text'                         => __( 'Category:', 'cafe-sultan-management' ),
            'type_text'                             => __( 'Type:', 'cafe-sultan-management' ),
            'date_text'                             => __( 'Date:', 'cafe-sultan-management' ),
            'vendor_text'                           => __( 'Vendor:', 'cafe-sultan-management' ),
            'sno_text'                              => __( 'S.no', 'cafe-sultan-management' ),
            'quantity_text'                         => __( 'Quantity', 'cafe-sultan-management' ),
            'price_per_unit_text'                   => __( 'Price per unit', 'cafe-sultan-management' ),
            'total_item_price_text'                 => __( 'Total item price', 'cafe-sultan-management' ),
            
        ] );
    }

     /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $inventory_table = $wpdb->prefix . 'csm_inventory';
        $inventory_item_table = $wpdb->prefix . 'csm_inventory_item';
        $inventory_category_table = $wpdb->prefix . 'csm_inventory_category';
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $admin_table = $wpdb->prefix . 'csm_admin_data';
        $items_table = $wpdb->prefix . 'csm_item';
        $inventory_payments_table = $wpdb->prefix . 'csm_inventory_payments';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $inventory_table ) ) {
            $not_exist_tables[] = 'csm_inventory';
        }

        if ( !$this->csm_table_exists( $inventory_item_table ) ) {
            $not_exist_tables[] = 'csm_inventory_item';
        }

        if ( !$this->csm_table_exists( $inventory_category_table ) ) {
            $not_exist_tables[] = 'csm_inventory_category';
        }

        if ( !$this->csm_table_exists( $vendor_table ) ) {
            $not_exist_tables[] = 'csm_vendor';
        }

        if ( !$this->csm_table_exists( $employee_table ) ) {
            $not_exist_tables[] = 'csm_employee_data';
        }
        if ( !$this->csm_table_exists( $admin_table ) ) {
            $not_exist_tables[] = 'csm_admin_data';
        }
        if ( !$this->csm_table_exists( $items_table ) ) {
            $not_exist_tables[] = 'csm_item';
        }
        if ( !$this->csm_table_exists( $inventory_payments_table ) ) {
            $not_exist_tables[] = 'csm_inventory_payments';
        }
    
        return $not_exist_tables;
    }

    /**
     * Create tables
     */
    public function create_csm_expense_table() {

        check_ajax_referer( 'create_expense_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_inventory':
                            if ( !class_exists( 'CSM_Create_Inventory' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory.php';     
                            }
                            $inventory_table = new CSM_Create_Inventory();
                            $inventory_table->create_table();
                            break;

                        case 'csm_inventory_item':
                            if ( !class_exists( 'CSM_Create_Inventory_Item' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_item.php';     
                            }
                            $inventory_item_table = new CSM_Create_Inventory_Item();
                            $inventory_item_table->create_table();
                            break;
                        
                        case 'csm_inventory_category':
                            if ( !class_exists( 'CSM_Create_Inventory_Category' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_category.php';     
                            }
                            $inventory_category_table = new CSM_Create_Inventory_Category();
                            $inventory_category_table->create_table();
                            break;
                        
                        case 'csm_vendor':
                            if ( !class_exists( 'CSM_Create_Vendor' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.vendor.php';     
                            }
                            $vendor_table = new CSM_Create_Vendor();
                            $vendor_table->create_table();
                            break;
                        
                        case 'csm_employee_data':
                            if ( !class_exists( 'CSM_Create_Employee' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.emp.php';     
                            }
                            $employee_table = new CSM_Create_Employee();
                            $employee_table->create_table();
                            break;
                        
                        case 'csm_admin_data':
                            if ( !class_exists( 'CSM_Create_Admin' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.admin.php';     
                            }
                            $admin_table = new CSM_Create_Admin();
                            $admin_table->create_table();
                            break;
                        case 'csm_item':
                            if ( !class_exists( 'CSM_Create_Item' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.items.php';     
                            }
                            $items_table = new CSM_Create_Item();
                            $items_table->create_table();
                            break;

                        case 'csm_inventory_payments':
                            if ( !class_exists( 'CSM_Create_Inventory_Payments' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_payments.php';     
                            }
                            $inventory_payments_table = new CSM_Create_Inventory_Payments();
                            $inventory_payments_table->create_table();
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
     * Insert Options for menu (submenu)
     */
    public function insert_expense() {
        
        global $wpdb;

        check_ajax_referer( 'insert_expense_record_nonce', 'nonce' );

        if ( !isset( $_POST['total_price'] ) || 
             !isset( $_POST['category'] ) ||
             !isset( $_POST['vendor_type'] ) || 
             !isset( $_POST['vendor'] ) ||
             !isset( $_POST['delivery_charges'] ) ||
             !isset( $_POST['item_fields'] ) ||
             !isset( $_POST['outlet_id'] ) ) {
                wp_send_json_error( [ 'message' => __( 'Failed to add expense record as required fields are empty', 'cafe-sultan-management' ) ] );
        }

        $category = sanitize_text_field( $_POST['category'] );
        $customCategory = sanitize_text_field( $_POST['customCategory'] );
        $total_price = intval( $_POST['total_price'] );
        $vendor_type = sanitize_text_field( $_POST['vendor_type'] );
        $vendor = sanitize_text_field( $_POST['vendor'] );
        $delivery_charges = intval( $_POST['delivery_charges'] );
        $item_fields = $_POST['item_fields'];
        $outlet_id = intval( $_POST['outlet_id'] );
        $current_time = new DateTime( 'now', new DateTimeZone('UTC') );
        $date = $current_time->format( 'l j F Y' );

        if( $category === "other" ) {

            $category_params = [
                [
                    'field' => 'item_category',
                    'value' => $customCategory,
                    'operator' => '=',
                    'type' => '%s'
                ],
                [
                    'field' => 'outlet_id',
                    'value' => $outlet_id,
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
                    'item_category' => $customCategory,
                    'outlet_id' => $outlet_id
                ];

                $category_result = $this->csm_db_insert( 'csm_inventory_category', $category_data );
                $category = $wpdb->insert_id;
                $item_category_name = $customCategory;
            }

        }

        $expense_data = [
            'outlet_id' => $outlet_id, 
            'category' => $category,
            'total_price' => $total_price,
            'vendor_type' => $vendor_type,
            'vendor' => $vendor,
            'delivery_charges' => $delivery_charges,
            'date' => $date,
        ];

        $result = $this->csm_db_insert( 'csm_inventory', $expense_data );
        $new_id = $wpdb->insert_id;
        
        foreach ( $item_fields as $item_field ) {
            $item_name = sanitize_text_field( $item_field['item_name'] );
            $item_qty = intval( $item_field['item_qty'] );
            $item_unit = sanitize_text_field( $item_field['item_unit'] );
            $price_per_unit = intval( $item_field['price_per_unit'] );
            $total_item_price = intval( $item_field['total_item_price'] );

            $items_data = [
                'inventory_id' =>  $new_id,
                'item_name' => $item_name,
                'item_qty' => $item_qty,
                'item_unit' => $item_unit,
                'price_per_unit' => $price_per_unit,
                'total_item_price' => $total_item_price
            ];

            $result = $this->csm_db_insert( 'csm_inventory_item', $items_data );
        }

        $vendor_params = [
            [
                'field' => 'id',
                'value' => $vendor,
                'operator' => '=',
                'type' => '%s'
            ]
        ];

        if( $vendor_type === "vendor" ) {

            $vendor_payment_data = [
                'inventory_id' => $new_id, 
                'vendor_id' => $vendor,
                'inventory_date' => $date,
                'total_price' => $total_price,
                'amount_paid' => 0,
                'remaining_amount' => 0,
                'payment_status' => "",
                'payment_details' => "",
            ];

            $result = $this->csm_db_insert( 'csm_inventory_payments', $vendor_payment_data );

            $columns = [ 'vendor_name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_vendor', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->vendor_name : $vendor;
        } else if ( $vendor_type === "employee" ) {

            $columns = [ 'name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_employee_data', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->name : $vendor;
        } else if ( $vendor_type === "admin" ) {

            $columns = [ 'admin_name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_admin_data', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->admin_name : $vendor;
        }

        $inventory_table = $wpdb->prefix . 'csm_inventory';
        $total_expense_price = $wpdb->get_var( $wpdb->prepare( "
            SELECT SUM(total_price + COALESCE(delivery_charges, 0))
            FROM $inventory_table
            WHERE outlet_id = %d AND date = %s
        ", $outlet_id, $date ) );

        wp_send_json_success( 
            [ 
                'message'       => __( 'Expense has been added successfully.', 'cafe-sultan-management' ), 
                'expense_data' => array_merge($expense_data, [
                    'category_name' => $item_category_name,
                    'vendor_name' => $vendor_name,
                ]),
                'item_field'       => $item_fields,
                'expense_id'       => $new_id,
                'total_expense_price' => $total_expense_price,
            ]
        );  
    }

    /**
     * Delete Options for expense
     */
    public function delete_expense_record() {
        
        global $wpdb;
        
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_expense_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['expense_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing expense ID' ] );
        }

        $expense_id = intval( $_POST['expense_id'] );

        $expense_params = [
            [
                'field' => 'id',
                'value' => $expense_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $item_params = [
            [
                'field' => 'inventory_id',
                'value' => $expense_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];
        
        $deleted_items = $this->csm_db_query( 'delete', 'csm_inventory_item', $item_params );
        $deleted_expense = $this->csm_db_query( 'delete', 'csm_inventory', $expense_params );

        if ( $deleted_expense || $deleted_items ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => __( 'Failed to delete expense record', 'cafe-sultan-management' ) ] );
        }
    }

     /**
     * Update expense records in the modalbox
     * @return void
     */
    public function update_expense_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_expense_record_nonce', 'nonce' );
        
        $expense_id = isset( $_POST['expense_id'] ) ? intval( $_POST['expense_id'] ) : 0;
        
        if ( !$expense_id ) {
            wp_send_json_error(__( "Invalid expense ID." , 'cafe-sultan-management' ) );
        }

        $category = sanitize_text_field( $_POST['category'] );
        $customCategory = sanitize_text_field( $_POST['customCategory'] );
        $total_price = intval( $_POST['total_price'] );
        $vendor_type = sanitize_text_field( $_POST['vendor_type'] );
        $vendor = sanitize_text_field( $_POST['vendor'] );
        $delivery_charges = intval( $_POST['delivery_charges'] );
        $item_fields = $_POST['item_fields'];
        $outlet_id = intval( $_POST['outlet_id'] );

        if( $category === "other" ) {

            $category_params = [
                [
                    'field' => 'item_category',
                    'value' => $customCategory,
                    'operator' => '=',
                    'type' => '%s'
                ],
                [
                    'field' => 'outlet_id',
                    'value' => $outlet_id,
                    'operator' => '=',
                    'type' => '%s'
                ]
            ];
    
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
            
            if ( !empty( $get_category ) ) {

                $category = $get_category[0]->id;
                $expense_category_name = $customCategory;

            } else {

                $expense_category_data = [ 
                    'item_category' => $customCategory,
                    'outlet_id' => $outlet_id
                ];

                $category_result = $this->csm_db_insert( 'csm_inventory_category', $expense_category_data );
                $category = $wpdb->insert_id;
                $expense_category_name = $customCategory;
            }

        } else {

            $category_params = [
                [
                    'field' => 'id',
                    'value' => $category,
                    'operator' => '=',
                    'type' => '%d'
                ]
            ];
        
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
            $expense_category_name = !empty( $get_category ) ? $get_category[0]->item_category : '';
        }
    
        if ( !$category && !$item_fields && !$total_price && !$vendor_type && !$vendor ) {
            wp_send_json_error( __( "Invalid input data.", 'cafe-sultan-management' ) );
        }

        $expense_table = $wpdb->prefix . 'csm_inventory';

        $data = [
            'outlet_id' => $outlet_id, 
            'category' => $category,
            'total_price' => $total_price,
            'vendor_type' => $vendor_type,
            'vendor' => $vendor,
            'delivery_charges' => $delivery_charges,
        ];

        $exist_params = [
            ['field' => 'outlet_id', 'value' => $outlet_id, 'operator' => '=', 'type' => '%d'],
            ['field' => 'id', 'value' => $expense_id, 'operator' => '=', 'type' => '%d'],
        ];
        $columns_exist = [ 'date' ];
        $existing_record = $this->csm_db_query( 'select', 'csm_inventory', $exist_params, $columns_exist );

        $date = $existing_record[0]->date;

        $where = [ 'id' => $expense_id ];
        $format = [ '%d','%s','%f','%s','%s','%d','%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $expense_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update expense record.", 'cafe-sultan-management' ) );
        }

        $item_table = $wpdb->prefix . 'csm_inventory_item';
        $delete_param = [];
        $i = 0;
        foreach ( $item_fields as $item ) {
            $item_name = sanitize_text_field( $item['item_name'] );
            $item_qty = (int) sanitize_text_field( $item['item_qty'] );
            $item_unit = sanitize_text_field( $item['item_unit'] );
            $price_per_unit = (int) sanitize_text_field( $item['price_per_unit'] );
            $total_item_price = intval( $item['total_item_price'] );
            $meta_id = (int) sanitize_text_field( $item['meta_id'] );
            $item_where = ['inventory_id' => $expense_id, 'id' => $meta_id];
            $item_data = ['inventory_id' => $expense_id, 'item_name' => $item_name, 'item_qty' => $item_qty, 'item_unit' => $item_unit, 'price_per_unit' => $price_per_unit, 'total_item_price' => $total_item_price, ];

            if( $meta_id ) {
                $updated = $wpdb->update( $item_table, $item_data, $item_where, ['%d', '%s','%s', '%s', '%f', '%f'], ['%d', '%s'] );
            } else {
                $this->csm_db_insert( 'csm_inventory_item', $item_data );
                $meta_id = $wpdb->insert_id;
            }

            $delete_param[$i]['value'] = $meta_id;
            $delete_param[$i]['operator'] = '!=';
            $delete_param[$i]['field'] = 'id';
            $delete_param[$i]['type'] = '%d';
            $i++;
        }

        $delete_param[$i]['value'] = $expense_id;
        $delete_param[$i]['operator'] = '=';
        $delete_param[$i]['field'] = 'inventory_id';
        $delete_param[$i]['type'] = '%d';

        
        $this->csm_db_query( 'delete', 'csm_inventory_item', $delete_param );

        $vendor_params = [
            [
                'field' => 'id',
                'value' => $vendor,
                'operator' => '=',
                'type' => '%s'
            ]
        ];

        if( $vendor_type === "vendor" ) {

            $payment_where = [ 'inventory_id' => $expense_id ];
            $payment_format = [ '%d', '%d' ];
            $payment_where_format = ['%d'];

            $inventory_payments_table = $wpdb->prefix . 'csm_inventory_payments';

            $payments_data = [
                'vendor_id' => $vendor,
                'total_price' => $total_price,
            ];

            $payment_updated = $wpdb->update( $inventory_payments_table, $payments_data, $payment_where, $payment_format, $payment_where_format );

            $columns = [ 'vendor_name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_vendor', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->vendor_name : $vendor;
        } else if ( $vendor_type === "employee" ) {

            $columns = [ 'name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_employee_data', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->name : $vendor;
        } else if ( $vendor_type === "admin" ) {

            $columns = [ 'admin_name' ];
    
            $vendor_record = $this->csm_db_query( 'select', 'csm_admin_data', $vendor_params , $columns );
            $vendor_name = !empty( $vendor_record ) ? $vendor_record[0]->admin_name : $vendor;
        }

        wp_send_json_success( [ 
            'message'    => __( 'Expense record updated successfully.', 'cafe-sultan-management' ), 
            'expense_data' => array_merge($data, [
                    'category_name' => $expense_category_name,
                    'vendor_name' => $vendor_name,
                    'date' => $date,
                ]),
        ] );
    }

    /**
     * Filtering records
     * @return void
     */
    function get_filter_data() {
        
        global $wpdb;
    
        if ( isset( $_POST['search_value'] ) ) {
            check_ajax_referer( 'search_expense_record_nonce', 'nonce' );  
        } else {
            check_ajax_referer( 'filter_expense_record_nonce', 'nonce' );
        }
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $category_filter = isset( $_POST['category_filter'] ) && $_POST['category_filter'] !== '' ? intval( $_POST['category_filter'] ) : '';
        $vendor_type_filter = isset( $_POST['vendor_type_filter'] ) && $_POST['vendor_type_filter'] !== 'all_vendor_type' ? sanitize_text_field( $_POST['vendor_type_filter'] ) : '';
        $vendor_filter = isset( $_POST['vendor_filter'] ) && $_POST['vendor_filter'] !== 'all_vendor' ? intval( $_POST['vendor_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';

        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 30; 
        $offset = ( $current_page - 1 ) * $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "inventory.outlet_id = %d", $outlet_id );
    
        if ( !empty( $vendor_type_filter ) && empty( $vendor_filter ) ) {
            
            $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s", $vendor_type_filter );
        }

        if ( !empty( $vendor_type_filter ) && !empty( $vendor_filter ) ) {

            if ( $vendor_type_filter === "vendor" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            } 
            elseif ( $vendor_type_filter === "employee" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            } 
            elseif ( $vendor_type_filter === "admin" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            }
        }

        if ( !empty( $category_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "inventory.category = %d", $category_filter );
        }
    
        if ( !empty( $period_filter ) ) {

            if ( 'today' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = CURDATE()";
            } 

            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            } 

            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }

            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEARWEEK(STR_TO_DATE(inventory.date, '%W %d %M %Y'), 3) = YEARWEEK(CURDATE() - INTERVAL WEEKDAY(CURDATE()) + 1 DAY, 3)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            }  
        } else {
            $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = CURDATE()";
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(inventory.date LIKE %s OR inventory_item.item_unit LIKE %s OR inventory_item.item_name LIKE %s)", $like_search, $like_search, $like_search );
        }

        $order_by = "";
        if ( empty( $vendor_type_filter ) && empty( $vendor_filter ) && empty( $period_filter ) && empty( $category_filter ) && empty( $search_value ) ) {

           $order_by = "ORDER BY inventory.id DESC"; 
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $inventory_table = $wpdb->prefix . 'csm_inventory';
        $inventory_item_table = $wpdb->prefix . 'csm_inventory_item';
        $category_table = $wpdb->prefix . 'csm_inventory_category';
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $admin_table = $wpdb->prefix . 'csm_admin_data';

        $expense_records = $wpdb->get_results( "
            SELECT
            inventory.id, 
            inventory.outlet_id, 
            inventory.category, 
            inventory.total_price, 
            inventory.vendor_type, 
            inventory.vendor, 
            inventory.delivery_charges, 
            inventory.date,
            category.id AS category_id,
            category.item_category,
            vendor.id AS vendor_id,
            vendor.vendor_name,
            employee.id AS employee_id,
            employee.name,
            admin.id AS admin_id,
            admin.admin_name,
            GROUP_CONCAT(
                CONCAT(
                    'id:', inventory_item.id, '&',
                    'item_name:', inventory_item.item_name, '&',
                    'item_qty:', inventory_item.item_qty, '&',
                    'item_unit:', inventory_item.item_unit,'&',
                    'price_per_unit:', inventory_item.price_per_unit,'&',
                    'total_item_price:', inventory_item.total_item_price
                ) ORDER BY inventory_item.item_name ASC SEPARATOR '; '
            ) AS inventory_item
            FROM $inventory_table AS inventory
            LEFT JOIN $inventory_item_table AS inventory_item ON inventory.id = inventory_item.inventory_id
            LEFT JOIN $category_table AS category ON inventory.category = category.id
            LEFT JOIN $vendor_table AS vendor ON inventory.vendor = vendor.id
            LEFT JOIN $employee_table AS employee ON inventory.vendor = employee.id
            LEFT JOIN $admin_table AS admin ON inventory.vendor = admin.id
            WHERE $where_sql
            GROUP BY inventory.id
            $order_by
            LIMIT $limit OFFSET $offset;
        " );

        $total_expense_price = $wpdb->get_var("
            SELECT SUM(total_price + COALESCE(delivery_charges, 0)) 
            FROM (
                SELECT DISTINCT inventory.id, inventory.total_price, inventory.delivery_charges
                FROM $inventory_table AS inventory
                LEFT JOIN $inventory_item_table AS inventory_item 
                ON inventory.id = inventory_item.inventory_id
                WHERE $where_sql
            ) AS subquery
        ");

        if ( $expense_records ) {

            wp_send_json_success( 
        [ 
                'records' => $expense_records,
                'limit' => $limit,
                'current_page' => $current_page,
                'total_expense_price' => $total_expense_price,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * Pagination work on page load
     */
    public function load_paginated_expense_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['expense_data_records'] ) ) {
            check_ajax_referer( 'expense_data_records_nonce', 'nonce' );  
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $category_filter = isset( $_POST['category_filter'] ) && $_POST['category_filter'] !== '' ? intval( $_POST['category_filter'] ) : '';
        $vendor_type_filter = isset( $_POST['vendor_type_filter'] ) && $_POST['vendor_type_filter'] !== 'all_vendor_type' ? sanitize_text_field( $_POST['vendor_type_filter'] ) : '';
        $vendor_filter = isset( $_POST['vendor_filter'] ) && $_POST['vendor_filter'] !== 'all_vendor' ? intval( $_POST['vendor_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';

        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 30; 
        $offset = ($current_page - 1)* $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }

        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "inventory.outlet_id = %d", $outlet_id );
    
        if ( !empty( $vendor_type_filter ) && empty( $vendor_filter ) ) {
            
            $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s", $vendor_type_filter );
        }

        if ( !empty( $vendor_type_filter ) && !empty( $vendor_filter ) ) {

            if ( $vendor_type_filter === "vendor" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            } 
            elseif ( $vendor_type_filter === "employee" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            } 
            elseif ( $vendor_type_filter === "admin" ) {
                $where_conditions[] = $wpdb->prepare( "inventory.vendor_type = %s AND inventory.vendor = %d", $vendor_type_filter, $vendor_filter );
            }
        }

        if ( !empty( $category_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "inventory.category = %d", $category_filter );
        }
    
        if ( !empty( $period_filter ) ) {

            if ( 'today' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = CURDATE()";
            }
            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }
            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }
            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEARWEEK(STR_TO_DATE(inventory.date, '%W %d %M %Y'), 3) = YEARWEEK(CURDATE() - INTERVAL WEEKDAY(CURDATE()) + 1 DAY, 3)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(inventory.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(inventory.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(inventory.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            } 
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(inventory.date LIKE %s OR inventory_item.item_unit LIKE %s OR inventory_item.item_name LIKE %s)", $like_search, $like_search, $like_search );
        }

        $order_by = "";
        if ( empty( $vendor_type_filter ) && empty( $vendor_filter ) && empty( $period_filter ) && empty( $category_filter ) && empty( $search_value ) ) {

           $order_by = "ORDER BY inventory.id DESC"; 
        }
        
        $where_sql = implode( ' AND ', $where_conditions );
        
        $inventory_table = $wpdb->prefix . 'csm_inventory';
        $inventory_item_table = $wpdb->prefix . 'csm_inventory_item';
        $category_table = $wpdb->prefix . 'csm_inventory_category';
        $vendor_table = $wpdb->prefix . 'csm_vendor';
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $admin_table = $wpdb->prefix . 'csm_admin_data';

        $expense_records = $wpdb->get_results( "
            SELECT
            inventory.id, 
            inventory.outlet_id, 
            inventory.category, 
            inventory.total_price, 
            inventory.vendor_type, 
            inventory.vendor, 
            inventory.delivery_charges, 
            inventory.date,
            category.id AS category_id,
            category.item_category,
            vendor.id AS vendor_id,
            vendor.vendor_name,
            employee.id AS employee_id,
            employee.name,
            admin.id AS admin_id,
            admin.admin_name,
            GROUP_CONCAT(
                CONCAT(
                    'id:', inventory_item.id, '&',
                    'item_name:', inventory_item.item_name, '&',
                    'item_qty:', inventory_item.item_qty, '&',
                    'item_unit:', inventory_item.item_unit,'&',
                    'price_per_unit:', inventory_item.price_per_unit,'&',
                    'total_item_price:', inventory_item.total_item_price
                ) ORDER BY inventory_item.item_name ASC SEPARATOR '; '
            ) AS inventory_item
            FROM $inventory_table AS inventory
            LEFT JOIN $inventory_item_table AS inventory_item ON inventory.id = inventory_item.inventory_id
            LEFT JOIN $category_table AS category ON inventory.category = category.id
            LEFT JOIN $vendor_table AS vendor ON inventory.vendor = vendor.id
            LEFT JOIN $employee_table AS employee ON inventory.vendor = employee.id
            LEFT JOIN $admin_table AS admin ON inventory.vendor = admin.id
            WHERE $where_sql
            GROUP BY inventory.id
            $order_by
            LIMIT $limit OFFSET $offset;
        " );

        if ( $expense_records ) {

            wp_send_json_success( 
        [ 
                'records' => $expense_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    
    /**
     * Insert Item names in the inventory. For the just selecting the names from the inventory popup
     * @return void
     */
    public function insert_item_records() {
        
        global $wpdb;

        check_ajax_referer( 'insert_item_records_nonce', 'nonce' );

        if ( !isset( $_POST['item_fields'] ) || !isset( $_POST['outlet_id'] ) ) {
                wp_send_json_error( [ 'message' => __( 'Failed to add item record as required fields/outlet are empty', 'cafe-sultan-management' ) ] );
        }

        $item_fields = $_POST['item_fields'];
        $outlet_id = intval( $_POST['outlet_id'] );
        
        $response_data = [];
        $category_name = [];

        foreach ( $item_fields as $item_field ) {
            $item_name = sanitize_text_field( $item_field['item_name'] );
            $category = intval( $item_field['category'] );
            $custom_category = sanitize_text_field( $item_field['custom_category'] );

            if ( $category === "other" ) {

                $category_params = [
                    [
                        'field' => 'item_category',
                        'value' => $custom_category,
                        'operator' => '=',
                        'type' => '%s'
                    ],
                    [
                        'field' => 'outlet_id',
                        'value' => $outlet_id,
                        'operator' => '=',
                        'type' => '%s'
                    ]
                ];
        
                $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
                if ( !empty( $get_category ) ) {
    
                    $category = $get_category[0]->id;
                    $item_category_name = $custom_category;
    
                } else {
    
                    $category_data = [
                        'item_category' => $custom_category,
                        'outlet_id' => $outlet_id 
                    ];
    
                    $category_result = $this->csm_db_insert( 'csm_inventory_category', $category_data );
                    $category = $wpdb->insert_id;
                    $item_category_name = $custom_category;
                }
    
            }

            $items_data = [
                'outlet_id' =>  $outlet_id,
                'item_name' =>  $item_name,
                'category' => $category,
            ];

            $result = $this->csm_db_insert( 'csm_item', $items_data );
            
            if ( !$result ) {
                wp_send_json_error( [ 'message' => __( 'Failed to insert item record(s).', 'cafe-sultan-management' ) ] );
            }
            
            $new_id = $wpdb->insert_id;
            
            $category_params = [
                [
                    'field' => 'id',
                    'value' => $category,
                    'operator' => '=',
                    'type' => '%d'
                ]
            ];
    
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );

            if ( !empty( $get_category ) ) {

                $category_name = $get_category[0]->item_category;
            }

            $response_data[] = [
                'item_name' => $item_name,
                'category' => $category,
                'category_name' => $category_name,
                'item_id' => $new_id,
            ];
        }

        wp_send_json_success( 
            [ 
                'message'       => __( 'Item name has been added successfully.', 'cafe-sultan-management' ),
                'item_field' => $response_data,    
            ]
        );  
    }

    /**
     * Delete Options for item
     */
    public function delete_item_record() {
        
        global $wpdb;
        
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_item_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['item_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing expense ID' ] );
        }

        $item_id = intval( $_POST['item_id'] );

        $item_params = [
            [
                'field' => 'id',
                'value' => $item_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];
        
        $deleted_items = $this->csm_db_query( 'delete', 'csm_item', $item_params );

        if ( $deleted_items ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => __( 'Failed to delete item record', 'cafe-sultan-management' ) ] );
        }
    }
    
     /**
     * Update item records in the modalbox
     * @return void
     */
    public function update_item_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_item_record_nonce', 'nonce' );
        
        $item_id = isset( $_POST['item_id'] ) ? intval( $_POST['item_id'] ) : 0;
        
        if ( !$item_id ) {
            wp_send_json_error(__( "Invalid item ID." , 'cafe-sultan-management' ) );
        }

        $item_name = sanitize_text_field( $_POST['item_name'] );
        $category = intval( $_POST['category'] );
        $custom_category = sanitize_text_field( $_POST['custom_category'] );
        $outlet_id = intval( $_POST['outlet_id'] );

        if ( $category === "other" ) {

            $category_params = [
                [
                    'field' => 'item_category',
                    'value' => $custom_category,
                    'operator' => '=',
                    'type' => '%s'
                ],
                [
                    'field' => 'outlet_id',
                    'value' => $outlet_id,
                    'operator' => '=',
                    'type' => '%s'
                ]
            ];
    
            $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );
            if ( !empty( $get_category ) ) {

                $category = $get_category[0]->id;
                $item_category_name = $custom_category;

            } else {

                $category_data = [
                    'item_category' => $custom_category,
                    'outlet_id' => $outlet_id 
                ];

                $category_result = $this->csm_db_insert( 'csm_inventory_category', $category_data );
                $category = $wpdb->insert_id;
                $item_category_name = $custom_category;
            }

        }

        $item_table = $wpdb->prefix . 'csm_item';

        $data = [
            'outlet_id' => $outlet_id, 
            'item_name' => $item_name,
            'category' => $category,
        ];

        $where = [ 'id' => $item_id ];
        $format = [ '%d','%s','%d' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $item_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update item record.", 'cafe-sultan-management' ) );
        }

        $category_params = [
            [
                'field' => 'id',
                'value' => $category,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $category_name = '';
        $get_category = $this->csm_db_query( 'select', 'csm_inventory_category', $category_params );

        if ( !empty( $get_category ) ) {

            $category_name = $get_category[0]->item_category;
        }

        wp_send_json_success( [ 
            'message'    => __( 'Item record updated successfully.', 'cafe-sultan-management' ), 
            'item_data' => array_merge( $data, [
                    'category_name' => $category_name,
            ] ),
        ] );
    }

    /**
     * Searching item names in the item modal box
     * @return void
     */
    public function get_search_item_data() {
        
        global $wpdb;
    
        check_ajax_referer( 'item_search_record_nonce', 'nonce' );
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "item.outlet_id = %d", $outlet_id );
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(item.item_name LIKE %s OR category.item_category LIKE %s)", $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $item_table = $wpdb->prefix . 'csm_item';
        $category_table = $wpdb->prefix . 'csm_inventory_category';

        $item_records = $wpdb->get_results( "
            SELECT
            item.id, 
            item.outlet_id, 
            item.item_name, 
            item.category, 
            category.item_category
            FROM $item_table AS item
            LEFT JOIN $category_table AS category ON item.category = category.id
            WHERE $where_sql
            ORDER BY item.id DESC
        " );
    
        if ( $item_records ) {

            wp_send_json_success( 
        [ 
                'records' => $item_records,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * Callback function of the daily expense class
     */
    public function display_table() {

        if( !$this->expense_page ) {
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

        $this->get_expense_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_expense_table';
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
        require_once CSM_TEMPLATES_DIR . 'daily-inventory/daily-inventory-table-template.php';
        require_once CSM_TEMPLATES_DIR . 'daily-inventory/daily-inventory-add-update-template.php';
        require_once CSM_TEMPLATES_DIR . 'daily-inventory/view-daily-inventory-template.php';
        require_once CSM_TEMPLATES_DIR . 'daily-inventory/item-daily-inventory-template.php';

        $content = ob_get_contents();

        ob_get_clean();
        return $content;
    }

    /**
     * Get expense records
     * @param $outlet_id
     */
    public function get_expense_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        } 

        $date = date( 'l j F Y' );
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "inventory.outlet_id = %d", $outlet_id );
        $where_conditions[] = $wpdb->prepare( "inventory.date = %s", $date );
        
        $where_sql = implode( ' AND ', $where_conditions );

        
        $inventory_table = $wpdb->prefix . 'csm_inventory';
        $inventory_item_table = $wpdb->prefix . 'csm_inventory_item';
        
        $total_expense_count = $wpdb->get_var( "
            SELECT SUM(total_price + COALESCE(delivery_charges, 0))
            FROM $inventory_table AS inventory
            WHERE $where_sql
        " );

        $this->total_expense_count = $total_expense_count;

        $this->expense_records = $wpdb->get_results( "
            SELECT
            inventory.id, 
            inventory.outlet_id, 
            inventory.category, 
            inventory.total_price, 
            inventory.vendor_type, 
            inventory.vendor, 
            inventory.delivery_charges, 
            inventory.date,
            GROUP_CONCAT(
                CONCAT(
                    'id:', inventory_item.id, '&',
                    'item_name:', inventory_item.item_name, '&',
                    'item_qty:', inventory_item.item_qty, '&',
                    'item_unit:', inventory_item.item_unit,'&',
                    'price_per_unit:', inventory_item.price_per_unit,'&',
                    'total_item_price:', inventory_item.total_item_price
                ) ORDER BY inventory_item.item_name ASC SEPARATOR '; '
            ) AS inventory
            FROM $inventory_table AS inventory
            LEFT JOIN $inventory_item_table AS inventory_item ON inventory.id = inventory_item.inventory_id
            WHERE $where_sql
            GROUP BY inventory.id
            ORDER BY inventory.id DESC
            LIMIT 30 OFFSET 0;" );

        $params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $this->category_records = $this->csm_db_query( 'select', 'csm_inventory_category', $params );
    
        $vendor_columns = [ 'id', 'vendor_name' ];
        $vendor_data = $this->csm_db_query( 'select', 'csm_vendor', $params, $vendor_columns );
    
        $this->vendor_records = $vendor_data;
        $employee_columns = [ 'id', 'name' ];
        $employee_data = $this->csm_db_query( 'select', 'csm_employee_data', $params, $employee_columns );
    
        $admin_columns = [ 'id', 'admin_name' ];
        $admin_data = $this->csm_db_query( 'select', 'csm_admin_data', $params, $admin_columns );

        $combined_data['vendors'] = [];
        foreach (  $vendor_data as $vendor ) {
            if ( isset( $vendor->id ) ) {
                $combined_data['vendors'][] = [
                    'id' => $vendor->id,
                    'type' => 'vendor',
                    'name' => $vendor->vendor_name
                ];
            }
        }

        $combined_data['employees'] = [];
        foreach ( $employee_data as $employee ) {
            if ( isset( $employee->id ) ) {
                $combined_data['employees'][] = [
                    'id' => $employee->id,
                    'type' => 'employee',
                    'name' => $employee->name
                ];
            }
        }

        $combined_data['admins'] = [];
        foreach ( $admin_data as $admin ) {
            if ( isset( $admin->id ) ) {
                $combined_data['admins'][] = [
                    'id' => $admin->id,
                    'type' => 'admin',
                    'name' => $admin->admin_name
                ];
            }
        }

        $this->data_json = wp_json_encode([
            'combined' => $combined_data
        ]);

        $this->combined_records = $combined_data;

        $order = 'id DESC';
        $item_columns = [ 'id', 'item_name', 'category' ];
        $this->item_records = $this->csm_db_query( 'select', 'csm_item', $params, $item_columns, $order );

    }

    /**
     * Checking the vendor type and then set the name in the column vendor in the table
     * @param string $vendor_type
     * @param int $vendor_id
     * @return mixed
     */
    public function get_vendor_name( $vendor_type, $vendor_id ) {

        if ( !isset( $this->combined_records ) || empty( $this->combined_records ) ) {
            return '';
        }
    
        $group_key = '';
    
        switch ( $vendor_type ) {
            case 'vendor':
                $group_key = 'vendors';
                break;
            case 'employee':
                $group_key = 'employees';
                break;
            case 'admin':
                $group_key = 'admins';
                break;
            default:
                return '';
        }
    
        if ( isset( $this->combined_records[$group_key] ) ) {
            foreach ( $this->combined_records[$group_key] as $record ) {
                if ( $record['id'] == $vendor_id ) {
                    return $record['name'];
                }
            }
        }

        return '';
    }    
}

Cafe_Sultan_Frontend_Inventory::instance();