<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Sale
 */
class Cafe_Sultan_Frontend_Sale extends CSM_Table_Query {
    
    private static $instance = null;
    private $outlet_id = 0;
    private $table_check = false;
    private $sale_records = [];
    private $menu_items = [];
    private $inventory = [];
    private $menu_functions = null;
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $sale_page = false;

    /**
     * Instance function
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Sale ) ) {
            
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Adding hook to enqueue js files in the function
     */
    private function hooks() {

        add_action( 'template_redirect', [ $this, 'check_sale_page' ] );
        add_action( 'wp_enqueue_scripts' , [ $this,'csm_sale_enqueue'] );
        add_action( 'wp_ajax_create_csm_sale_table', [ $this , 'create_csm_sale_table' ] );
        add_action( 'wp_ajax_insert_sale', [ $this , 'insert_sale'] );
        add_action( 'wp_ajax_update_sale_record', [ $this, 'update_sale_record' ] );
        add_action( 'wp_ajax_get_sale_filtered_data', [ $this, 'get_sale_filtered_data' ] );
        add_action( 'wp_ajax_load_paginated_sale_records', [ $this, 'load_paginated_sale_records' ] );
        add_action( 'wp_ajax_get_inventory_details', [ $this, 'get_inventory_details' ] );
        add_shortcode( 'recording_sale' , [ $this, 'display_table' ] );
    }

    public function check_sale_page() {
        
        if ( is_page( 'sales' ) ) {
            $this->sale_page = true;
        }
    }

    /**
     * Inserting Sales record for menu items
     * @return void
     */
    public function insert_sale() {
        global $wpdb;
    
        check_ajax_referer( 'insert_sale_record_nonce', 'nonce' );
    
        if ( !isset( $_POST['sales'] ) || !isset( $_POST['outlet_id'] ) ) {
            wp_send_json_error( [
                'message' => __( 'Failed to add sales record as required fields are empty', 'cafe-sultan-management' ),
            ] );
        }
    
        $outlet_id = intval( $_POST['outlet_id'] );
        $total_sale = intval( $_POST['total_sale'] );
        $total_price = intval( $_POST['total_price'] );
        $current_time = new DateTime( 'now', new DateTimeZone('UTC') );
        $date = $current_time->format( 'l j F Y' );
        $sales = $_POST['sales'];
    
        $params = [
            ['field' => 'outlet_id', 'value' => $outlet_id, 'operator' => '=', 'type' => '%d'],
            ['field' => 'date', 'value' => $date, 'operator' => '=', 'type' => '%s'],
        ];
        $existing_record = $this->csm_db_query( 'select', 'csm_sale', $params );
    
        if ( !empty( $existing_record ) ) {
            wp_send_json_error( [
                'message' => __( "Record already exists for today's date", 'cafe-sultan-management' ),
            ]);
        }
    
        $total_expense = 0;
        $ingredients_map = [];
    
        foreach ( $sales as $sale ) {
            $menu_item = sanitize_text_field( $sale['menu_item'] );
            $item_sale = intval( $sale['no_of_sale'] );
    
            $menu_item_id = $wpdb->get_var( $wpdb->prepare("
                SELECT id 
                FROM {$wpdb->prefix}csm_menu 
                WHERE food_name = %s
            ", $menu_item ) );
    
            if ( !$menu_item_id ) {
                wp_send_json_error( [
                    'message' => __( 'Menu item not found: ', 'cafe-sultan-management' ) . $menu_item,
                ] );
            }
    
            $ingredients = $wpdb->get_results( $wpdb->prepare( "
                SELECT ingredient_name, ingredient_qty, ingredient_unit
                FROM {$wpdb->prefix}csm_menu_ingredient
                WHERE menu_food_id = %d
            ", $menu_item_id ), ARRAY_A );
    
            foreach ( $ingredients as $ingredient ) {
                $ingredient_name = $ingredient['ingredient_name'];
                $ingredient_qty = floatval( $ingredient['ingredient_qty'] );
                $total_required_qty = $ingredient_qty * $item_sale;
    
                $ingredient_price_per_unit = $wpdb->get_var( $wpdb->prepare( "
                    SELECT price_per_unit
                    FROM {$wpdb->prefix}csm_inventory_item AS ii
                    INNER JOIN {$wpdb->prefix}csm_inventory AS i ON ii.inventory_id = i.id
                    WHERE ii.item_name = %s
                    AND i.outlet_id = %d
                    AND i.date <= %s
                    ORDER BY i.date DESC
                    LIMIT 1
                ", $ingredient_name, $outlet_id, $date ) );
    
                $ingredient_cost = floatval( $ingredient_price_per_unit );
                $total_expense += $total_required_qty * $ingredient_cost;
    
                if ( isset( $ingredients_map[$ingredient_name] ) ) {
                    $ingredients_map[$ingredient_name]['total_required_qty'] += $total_required_qty;
                } else {
                    $ingredients_map[$ingredient_name] = [
                        'ingredient_name' => $ingredient_name,
                        'total_required_qty' => $total_required_qty,
                        'ingredient_unit' => $ingredient['ingredient_unit'],
                    ];
                }
            }
        }
    
        $sale_data = [
            'outlet_id' => $outlet_id,
            'total_sale' => $total_sale,
            'total_price' => $total_price,
            'total_expense' => $total_expense,
            'date' => $date,
        ];
        $result = $this->csm_db_insert( 'csm_sale', $sale_data );
        $new_id = $wpdb->insert_id;
    
        $meta_ids = [];
        foreach ( $sales as $sale ) {
            $menu_item = sanitize_text_field( $sale['menu_item'] );
            $menu_item_price = intval( $sale['item_price'] );
            $item_sale = intval( $sale['no_of_sale'] );
            $item_price = floatval( $sale['item_total_price'] );
    
            $sale_meta_data = [
                'sale_id' => $new_id,
                'food_item' => $menu_item,
                'food_item_price' => $menu_item_price,
                'item_sale' => $item_sale,
                'item_total_price' => $item_price,
            ];
            $this->csm_db_insert( 'csm_sale_meta', $sale_meta_data );
            $meta_ids[] = $wpdb->insert_id;
        }
    
        $unit_to_kg = [
            'kg' => 1000,
            'gm' => 1,
            'item' => 1,
            'dozen' => 12,
        ];
    
        foreach ( $ingredients_map as $ingredient_name => $data ) {
            $ingredient_unit = $data['ingredient_unit'];
            $total_required_qty = $data['total_required_qty'];
            $required_in_kg = $total_required_qty * ( $unit_to_kg[strtolower( $ingredient_unit )] ?? 1 );
    
            $inventory = $wpdb->get_row( $wpdb->prepare( "
                SELECT ii.id, ii.item_qty, ii.item_unit
                FROM {$wpdb->prefix}csm_inventory_item AS ii
                INNER JOIN {$wpdb->prefix}csm_inventory AS i ON ii.inventory_id = i.id
                WHERE ii.item_name = %s
                AND i.date = %s
                AND i.outlet_id = %d
            ", $ingredient_name, $date, $outlet_id ), ARRAY_A );
    
            if ( $inventory ) {
                $current_stock = floatval($inventory['item_qty']);
                $current_unit = $inventory['item_unit'];
    
                $previous_record = $wpdb->get_row($wpdb->prepare("
                    SELECT remaining_stock, current_stock_unit 
                    FROM {$wpdb->prefix}csm_inventory_management
                    WHERE item_name = %s
                    AND outlet_id = %d
                    AND date < %s
                    ORDER BY date DESC
                    LIMIT 1
                ", $ingredient_name, $outlet_id, $date ), ARRAY_A );
    
                $previous_stock = $previous_record ? floatval( $previous_record['remaining_stock'] ) : 0;
                $previous_stock_unit = $previous_record ? $previous_record['current_stock_unit'] : $current_unit;
    
                $previous_stock_in_kg = $previous_stock * ( $unit_to_kg[strtolower( $previous_stock_unit )] ?? 1 );
                $current_stock_in_kg = $current_stock * ( $unit_to_kg[strtolower( $current_unit )] ?? 1 );
    
                $total_stock_in_kg = $previous_stock_in_kg + $current_stock_in_kg;
                $remaining_stock_in_kg = max( 0, $total_stock_in_kg - $required_in_kg );
                $remaining_stock_in_original_unit = $remaining_stock_in_kg / ( $unit_to_kg[strtolower( $current_unit )] ?? 1 );
    
                $inventory_management_data = [
                    'outlet_id' => $outlet_id,
                    'item_name' => $ingredient_name,
                    'previous_stock' => $previous_stock,
                    'previous_stock_unit' => $previous_stock_unit,
                    'current_stock' => $current_stock,
                    'current_stock_unit' => $current_unit,
                    'remaining_stock' => $remaining_stock_in_original_unit . ' ' . $current_unit,
                    'date' => $date,
                ];
    
                $this->csm_db_insert( 'csm_inventory_management', $inventory_management_data );
            }
        }
    
        wp_send_json_success( [
            'message' => __( 'Sales record has been added successfully.', 'cafe-sultan-management' ),
            'sale_data' => $sale_data,
            'sale_meta_data' => $sales,
            'meta_ids' => $meta_ids,
            'sale_id' => $new_id,
            'date' => $date,
        ] );
    }
    

    /**
     * Update sale and sale meta records in the table
     * @return void
     */
    public function update_sale_record() {
        global $wpdb;
    
        check_ajax_referer( 'update_sale_record_nonce', 'nonce' );
    
        $sale_id = isset( $_POST['sale_id'] ) ? intval( $_POST['sale_id'] ) : 0;
        $date = isset( $_POST['date'] ) ? sanitize_text_field( $_POST['date'] ) : "";
    
        if ( !$sale_id ) {
            wp_send_json_error( __( "Invalid ID." , 'cafe-sultan-management' ) );
        }
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $total_sale = intval( $_POST['total_sale'] );
        $total_price = intval( $_POST['total_price'] );
        $sales = isset( $_POST['sales'] ) ? $_POST['sales'] : [];
    
        if ( !$sales ) {
            wp_send_json_error( __( 'Invalid sale meta records.', 'cafe-sultan-management' ) );
        }
    
        $sale_table = $wpdb->prefix . 'csm_sale';
    
        $ingredients_map = [];
        $meta_ids = [];
        $total_expense = 0;
    
        foreach ( $sales as $sale ) {
            $menu_item = sanitize_text_field( $sale['menu_item'] );
            $menu_item_price = intval( $sale['item_price'] );
            $item_sale = intval( $sale['no_of_sale'] );
            $item_price = floatval( $sale['item_total_price'] );
            $meta_id = (int) sanitize_text_field( $sale['meta_id'] );
    
            $sale_data = [
                'sale_id' => $sale_id,
                'food_item' => $menu_item,
                'food_item_price' => $menu_item_price,
                'item_sale' => $item_sale,
                'item_total_price' => $item_price,
            ];
    
            if ( $meta_id ) {
                $sale_where = [ 'sale_id' => $sale_id, 'id' => $meta_id ];
    
                $wpdb->update(
                    $wpdb->prefix . 'csm_sale_meta',
                    $sale_data,
                    $sale_where,
                    [ '%d', '%s', '%d', '%d', '%f' ],
                    [ '%d', '%d' ]
                );
            } else {
                $this->csm_db_insert( 'csm_sale_meta', $sale_data );
                $meta_ids = $wpdb->insert_id;
            }
    
            $menu_item_id = $wpdb->get_var( $wpdb->prepare( "
                SELECT id 
                FROM {$wpdb->prefix}csm_menu 
                WHERE food_name = %s
            ", $menu_item ) );
    
            if ( !$menu_item_id ) {
                wp_send_json_error( [
                    'message' => __( 'Menu item not found: ', 'cafe-sultan-management' ) . $menu_item,
                ] );
            }
    
            $ingredients = $wpdb->get_results( $wpdb->prepare( "
                SELECT ingredient_name, ingredient_qty, ingredient_unit
                FROM {$wpdb->prefix}csm_menu_ingredient
                WHERE menu_food_id = %d
            ", $menu_item_id ), ARRAY_A );
    
            foreach ( $ingredients as $ingredient ) {
                $ingredient_name = $ingredient['ingredient_name'];
                $ingredient_qty = floatval( $ingredient['ingredient_qty'] );
                $total_required_qty = $ingredient_qty * $item_sale;
    
                $ingredient_price_per_unit = $wpdb->get_var( $wpdb->prepare( "
                    SELECT price_per_unit
                    FROM {$wpdb->prefix}csm_inventory_item AS ii
                    INNER JOIN {$wpdb->prefix}csm_inventory AS i ON ii.inventory_id = i.id
                    WHERE ii.item_name = %s
                    AND i.outlet_id = %d
                    AND i.date <= %s
                    ORDER BY i.date DESC
                    LIMIT 1
                ", $ingredient_name, $outlet_id, $date ) );
    
                $ingredient_cost = floatval( $ingredient_price_per_unit );
                $total_expense += $total_required_qty * $ingredient_cost; // Accumulate total expense
    
                if ( isset( $ingredients_map[$ingredient_name] ) ) {
                    $ingredients_map[$ingredient_name]['total_required_qty'] += $total_required_qty;
                } else {
                    $ingredients_map[$ingredient_name] = [
                        'ingredient_name' => $ingredient_name,
                        'total_required_qty' => $total_required_qty,
                        'ingredient_unit' => $ingredient['ingredient_unit'],
                    ];
                }
            }
        }
    
        $data = [
            'total_sale' => $total_sale,
            'total_price' => $total_price,
            'total_expense' => $total_expense,
        ];
    
        $where = [ 'id' => $sale_id ];
        $wpdb->update( $sale_table, $data, $where, [ '%d', '%f', '%f' ], [ '%d' ] );
    
        $unit_to_kg = [
            'kg' => 1000,
            'gm' => 1, 
            'item' => 1,  
            'dozen' => 12 
        ];
    
        $inventory_management_table = $wpdb->prefix . 'csm_inventory_management';
    
        foreach ( $ingredients_map as $ingredient_name => $ingredient_data ) {
            $ingredient_unit = $ingredient_data['ingredient_unit'];
            $total_required_qty = $ingredient_data['total_required_qty'];
    
            $required_in_kg = $total_required_qty * ( $unit_to_kg[strtolower( $ingredient_unit )] ?? 1 );
    
            $inventory = $wpdb->get_row( $wpdb->prepare("
                SELECT ii.id, ii.item_qty, ii.item_unit
                FROM {$wpdb->prefix}csm_inventory_item AS ii
                INNER JOIN {$wpdb->prefix}csm_inventory AS i ON ii.inventory_id = i.id
                WHERE ii.item_name = %s
                AND i.date = %s
                AND i.outlet_id = %d
            ", $ingredient_name, $date, $outlet_id ), ARRAY_A );
    
            if ( $inventory ) {
                
                $current_stock = floatval( $inventory['item_qty'] );
                $current_unit = $inventory['item_unit'];
    
                $previous_record = $wpdb->get_row( $wpdb->prepare( "
                    SELECT remaining_stock, current_stock_unit 
                    FROM {$wpdb->prefix}csm_inventory_management
                    WHERE item_name = %s
                    AND outlet_id = %d
                    AND date < %s
                    ORDER BY date DESC
                    LIMIT 1
                ", $ingredient_name, $outlet_id, $date ), ARRAY_A );
    
                $previous_stock = $previous_record ? floatval( $previous_record['remaining_stock'] ) : 0;
                $previous_stock_unit = $previous_record ? $previous_record['current_stock_unit'] : $current_unit;
    
                $previous_stock_in_kg = $previous_stock * ( $unit_to_kg[strtolower( $previous_stock_unit )] ?? 1 );
                $current_stock_in_kg = $current_stock * ( $unit_to_kg[strtolower( $current_unit )] ?? 1 );
    
                $total_stock_in_kg = $previous_stock_in_kg + $current_stock_in_kg;
                $remaining_stock_in_kg = max( 0, $total_stock_in_kg - $required_in_kg );
                $remaining_stock_in_original_unit = $remaining_stock_in_kg / ( $unit_to_kg[strtolower( $current_unit )] ?? 1 );
    
                $inventory_management_data = [
                    'outlet_id' => $outlet_id,
                    'item_name' => $ingredient_name,
                    'previous_stock' => $previous_stock,
                    'previous_stock_unit' => $previous_stock_unit,
                    'current_stock' => $current_stock,
                    'current_stock_unit' => $current_unit,
                    'remaining_stock' => $remaining_stock_in_original_unit . ' ' . $current_unit,
                ];
    
                $where = [ 'item_name' => $ingredient_name, 'date' => $date, 'outlet_id' => $outlet_id ];
    
                $wpdb->update(
                    $inventory_management_table,
                    $inventory_management_data,
                    $where,
                    [ '%d', '%s', '%f', '%s', '%f', '%s', '%s' ],
                    [ '%s', '%s', '%d' ]
                );
            }
        }

        wp_send_json_success( [
            'message' => __( 'Records updated successfully.', 'cafe-sultan-management' ),
            'sale_data' => $data,
            'sale_meta_data' => $sales,
            'meta_id' => $meta_ids,
        ] );
    }
    
    

    /**
     * Display default menu table
     */
    public function display_table() {

        if( !$this->sale_page ) {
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
        
        $this->get_sale_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_sale_table';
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
        require_once CSM_TEMPLATES_DIR . 'sale/sale-table-template.php';
        require_once CSM_TEMPLATES_DIR . 'sale/sale-update-template.php';
        require_once CSM_TEMPLATES_DIR . 'sale/view-sale-template.php';
        require_once CSM_TEMPLATES_DIR . 'sale/inventory-template.php';

        $content = ob_get_contents();

        ob_get_clean();
        return $content;
        
    }
    
    /**
     * Create menu tables
     */
    public function create_csm_sale_table() {

        check_ajax_referer( 'creates_sale_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_sale':
                            if ( !class_exists( 'CSM_Create_Sale' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.sale.php';     
                            }
                            $sale = new CSM_Create_Sale();
                            $sale->create_table();
                            break;
                        
                        case 'csm_sale_meta':
                            if ( !class_exists( 'CSM_Create_Sale_Meta' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.sale_meta.php';     
                            }
                            $sale_meta = new CSM_Create_Sale_Meta();
                            $sale_meta->create_table();
                            break;

                        case 'csm_inventory_management':
                            if ( !class_exists( 'CSM_Create_Inventory_Management' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_management.php';     
                            }
                            $inventory_management = new CSM_Create_Inventory_Management();
                            $inventory_management->create_table();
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
     * Menu Functionality Files added and nonce creation
     */
    public function csm_sale_enqueue() {
        
        if( !$this->sale_page ) {
            return false;
        }

        wp_enqueue_style( 'csm-sale-style', CSM_ASSETS_URL . 'admin/css/sale/csm-sale.css', [], '1.0', 'all' );
        wp_enqueue_script( 'csm-sale-script', CSM_ASSETS_URL . 'admin/js/sale/csm-sale.js', ['jquery'], CSM_VERSION, true );
        wp_localize_script( 'csm-sale-script', 'CSM_SALE', [
            'ajaxUrl'               => admin_url( 'admin-ajax.php' ),
            'confirmation_text'     => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'            => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'          => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'            => __( 'Error', 'cafe-sultan-management' ),
            'invalid_text'            => __( 'Invalid data format', 'cafe-sultan-management' ),
            'total_text'            => __( 'TOTAL :', 'cafe-sultan-management' ),
            'rs_text'            => __( 'Rs.', 'cafe-sultan-management' ),
            'fetching_records_text'            => __( 'Fetching Records...', 'cafe-sultan-management' ),
            'update_heading'            => __( 'Update sales record', 'cafe-sultan-management' ),
            'ingredient_quantity'            => __( 'Quantity', 'cafe-sultan-management' ),
            'gm_unit'            => __( 'Gm', 'cafe-sultan-management' ),
            'kg_unit'            => __( 'Kg', 'cafe-sultan-management' ),
            'item_unit'            => __( 'Item', 'cafe-sultan-management' ),
            'no_record_message'            => __( 'No record found.', 'cafe-sultan-management' ),
            'fields_missing_message'            => __( 'Required fields are missing.', 'cafe-sultan-management' ),
            'recording_message'            => __( 'Recording sale...', 'cafe-sultan-management' ),
            'update_message'            => __( 'Updating sale...', 'cafe-sultan-management' ),
            'ajax_request_failed'            => __( 'AJAX request failed:', 'cafe-sultan-management' ),
            'loader_delete_message'            => __( 'Deleting record...', 'cafe-sultan-management' ),
            'error_update_message'            => __( 'Failed to update sale record:', 'cafe-sultan-management' ),
            'create_table_nonce' => wp_create_nonce( 'creates_sale_tables_nonce' ),
            'insert_sale_nonce' => wp_create_nonce( 'insert_sale_record_nonce' ),
            'delete_menu_nonce' => wp_create_nonce( 'delete_menu_record_nonce' ),
            'delete_ingredient_nonce' => wp_create_nonce( 'delete_ingredient_record_nonce' ),
            'update_sale_nonce' => wp_create_nonce( 'update_sale_record_nonce' ),
            'filter_nonce' => wp_create_nonce( 'filter_record_nonce' ),
            'search_nonce' => wp_create_nonce( 'search_record_nonce' ),
            'sale_data_records' => wp_create_nonce( 'sale_data_records_nonce' ),
            'inventory_nonce' => wp_create_nonce( 'inventory_details_records_nonce' ),
        ] );
    }

    /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $sale_table = $wpdb->prefix . 'csm_sale';
        $sale_meta_table = $wpdb->prefix . 'csm_sale_meta';
        $inventory_management = $wpdb->prefix . 'csm_inventory_management';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $sale_table ) ) {
            $not_exist_tables[] = 'csm_sale';
        }
        if ( !$this->csm_table_exists( $sale_meta_table ) ) {
            $not_exist_tables[] = 'csm_sale_meta';
        }
        if ( !$this->csm_table_exists( $inventory_management ) ) {
            $not_exist_tables[] = 'csm_inventory_management';
        }
    
        return $not_exist_tables;
    }
        
    public function get_sale_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        }
        
        $limit = 20; 
        $offset = 0;

        $sale_data = [ 
            'type'          => 'SELECT',
            'menu_table'    => [ 
                'csm_sale'              => [ 'id', 'outlet_id', 'total_sale', 'total_price', 'total_expense', 'date' ], 
                'csm_sale_meta'   =>  [ 'id', 'sale_id', 'food_item', 'food_item_price', 'item_sale', 'item_total_price' ]
            ],
            'join'          => 'LEFT JOIN',
            'on'            => [ 
                'csm_sale'              => [ 'id' ], 
                'csm_sale_meta'   => [ 'sale_id' ],
            ],
            'where'         => [ 'table' => 'csm_sale', 'col' => 'outlet_id', 'val' => $outlet_id, 'operator' => '=', 'type' => '%d' ],
            'order_by'      => [ 'table' => 'csm_sale', 'col' =>  'date', 'operator' => 'DESC' ],
            'limit'         => $limit,
            'offset'        => $offset,
            'group_by'      => [ 'table' => 'csm_sale', 'col' =>  'id' ],
            'similar_rows'  => [ true, 'sale_meta' ]
        ];
      
        $this->sale_records = $this->csm_db_join_query( $sale_data );

        $menu_data = [ 
            'type'          => 'SELECT',
            'menu_table'    => [ 
                'csm_menu'              => [ 'id', 'outlet_id', 'food_name', 'short_desc', 'category', 'food_price', 'tags', 'status' ], 
                'csm_menu_ingredient'   =>  [ 'id', 'ingredient_name', 'ingredient_qty', 'ingredient_unit' ]
            ],
            'join'          => 'LEFT JOIN',
            'on'            => [ 
                'csm_menu'              => [ 'id' ], 
                'csm_menu_ingredient'   => [ 'menu_food_id' ],
            ],
            'where'         => [ 'table' => 'csm_menu', 'col' => 'outlet_id', 'val' => $outlet_id, 'operator' => '=', 'type' => '%d' ],
            'order_by'      => [ 'table' => 'csm_menu_ingredient', 'col' =>  'ingredient_name', 'operator' => 'ASC' ],
            'limit'         => 20,
            'offset'        => 0,
            'group_by'      => [ 'table' => 'csm_menu', 'col' =>  'id' ],
            'similar_rows'  => [ true, 'ingredients' ]
        ];
    
        $this->menu_items =  $this->csm_db_join_query( $menu_data );

    }

    /**
     * Filtering records
     * @return void
     */
    function get_sale_filtered_data() {
        
        global $wpdb;
    
        if ( isset( $_POST['search_value'] ) ) {
            check_ajax_referer( 'search_record_nonce', 'nonce' );  
        } else {
            check_ajax_referer( 'filter_record_nonce', 'nonce' );
        }
    
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $search_value = isset($_POST['search_value'] ) ? sanitize_text_field($_POST['search_value'] ) : '';

        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 20; 
        $offset = ( $current_page - 1 ) * $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "sale.outlet_id = %d", $outlet_id );
    
        if ( !empty( $period_filter ) ) {

            if ( 'yesterday' === $period_filter ) {
                $where_conditions[] = "DATE(STR_TO_DATE(sale.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }            
            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(sale.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }
            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 WEEK) AND WEEK(STR_TO_DATE(sale.date, '%W %d %M %Y')) = WEEK(CURDATE() - INTERVAL 1 WEEK)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(sale.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(sale.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(sale.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            }            
            
        }

        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(sale.total_sale LIKE %s OR sale.total_price LIKE %s OR sale.date LIKE %s)", $like_search, $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $sale_table = $wpdb->prefix . 'csm_sale';
        $sale_meta_table = $wpdb->prefix . 'csm_sale_meta';
    
        $sale_records = $wpdb->get_results( "
            SELECT
                sale.id,
                sale.outlet_id,
                sale.total_sale, 
                sale.total_price, 
                sale.total_expense, 
                sale.date,
                GROUP_CONCAT(
                    CONCAT(
                        'id:', sale_meta.id, '&',
                        'sale_id:', sale_meta.sale_id, '&',
                        'food_item:', sale_meta.food_item, '&',
                        'food_item_price:', sale_meta.food_item_price, '&',
                        'item_sale:', sale_meta.item_sale, '&',
                        'item_total_price:', sale_meta.item_total_price
                    ) ORDER BY sale_meta.food_item ASC SEPARATOR '; '
                ) AS sale_meta
            FROM $sale_table AS sale
            LEFT JOIN $sale_meta_table AS sale_meta ON sale.id = sale_meta.sale_id
            WHERE $where_sql
            GROUP BY sale.id
            LIMIT $limit OFFSET $offset
        " );
    
        if ( $sale_records ) {

            wp_send_json_success( 
        [ 
                'records' => $sale_records,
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
    public function load_paginated_sale_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['sale_data_records'] ) ) {
            check_ajax_referer( 'sale_data_records_nonce', 'nonce' );  
        }

        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $search_value = isset($_POST['search_value'] ) ? sanitize_text_field($_POST['search_value'] ) : '';

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 20; 
        $offset = ( $current_page - 1 ) * $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "sale.outlet_id = %d", $outlet_id );


        if ( !empty( $period_filter ) ) {

            if ( 'yesterday' === $period_filter ) {
                $where_conditions[] = "DATE(STR_TO_DATE(sale.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }            
            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(sale.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }
            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 WEEK) AND WEEK(STR_TO_DATE(sale.date, '%W %d %M %Y')) = WEEK(CURDATE() - INTERVAL 1 WEEK)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(sale.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(sale.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(sale.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(sale.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            }            
            
        }
        
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(sale.total_sale LIKE %s OR sale.date LIKE %s)", $like_search, $like_search );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $sale_table = $wpdb->prefix . 'csm_sale';
        $sale_meta_table = $wpdb->prefix . 'csm_sale_meta';
    
        $sale_records = $wpdb->get_results( "
            SELECT
                sale.id,
                sale.outlet_id,
                sale.total_sale, 
                sale.total_price, 
                sale.total_expense, 
                sale.date,
                GROUP_CONCAT(
                    CONCAT(
                        'id:', sale_meta.id, '&',
                        'sale_id:', sale_meta.sale_id, '&',
                        'food_item:', sale_meta.food_item, '&',
                        'food_item_price:', sale_meta.food_item_price, '&',
                        'item_sale:', sale_meta.item_sale, '&',
                        'item_total_price:', sale_meta.item_total_price
                    ) ORDER BY sale_meta.food_item ASC SEPARATOR '; '
                ) AS sale_meta
            FROM $sale_table AS sale
            LEFT JOIN $sale_meta_table AS sale_meta ON sale.id = sale_meta.sale_id
            WHERE $where_sql
            GROUP BY sale.id
            LIMIT $limit OFFSET $offset
        " );
    
        if ( $sale_records ) {

            wp_send_json_success( 
        [ 
                'records' => $sale_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }
    
    /**
     * Inventory Records fetching for the analysis
     * @return void
     */
    public function get_inventory_details() {

        global $wpdb;
        check_ajax_referer( 'inventory_details_records_nonce', 'nonce' );
    
        $date = isset( $_POST['date'] ) ? sanitize_text_field( $_POST['date'] ) : '';
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
    
        if ( empty( $date ) || empty( $outlet_id ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid data provided.', 'cafe-sultan-management' )
            ] );
        }

        $columns = [ 'total_price' ];

        $yesterday_params = [
            [ 'field' => 'outlet_id', 'value' => $outlet_id, 'operator' => '=', 'type' => '%d' ],
            [ 'field' => 'date', 'value' => $date, 'operator' => '<', 'type' => '%s' ],
        ];

        $yesterday_inventory = $this->csm_db_query( 'select', 'csm_inventory', $yesterday_params, $columns );

        
        $yesterday_inventory_management_records = $this->csm_db_query( 'select', 'csm_inventory_management', $yesterday_params );

        $params = [
            [ 'field' => 'outlet_id', 'value' => $outlet_id, 'operator' => '=', 'type' => '%d' ],
            [ 'field' => 'date', 'value' => $date, 'operator' => '=', 'type' => '%s' ],
        ];

        $today_inventory = $this->csm_db_query( 'select', 'csm_inventory', $params, $columns );
        $inventory_management_records = $this->csm_db_query( 'select', 'csm_inventory_management', $params );

        wp_send_json_success( 
     [
                'today_date' => $date,
                'today_inventory' => $today_inventory,
                'today_inventory_management' => $inventory_management_records,
                'yesterday_inventory' => $yesterday_inventory,
                'yesterday_inventory_management' => $yesterday_inventory_management_records,
                // 'yesterday_sales' => $yesterday_sales,
                // 'current_sales' => $current_sales,
                // 'today_total_inventory_cost' => $today_total_inventory_cost,
                // 'yesterday_total_inventory_cost' => $yesterday_total_inventory_cost,
                // 'matched_records' => $matched_records,
                // 'used_ingredients' => $used_ingredients,
            ]
        );

        
    }
    
    
}

Cafe_Sultan_Frontend_Sale::instance();