<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Menu
 */
class Cafe_Sultan_Menu extends CSM_Table_Query {
    
    private static $instance = null;
    private $outlet_id = 0;
    private $table_check = false;
    private $menu_records = [];
    private $categories = [];
    private $menu_functions = null;
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $menu_page = false;
    private $total_records;
    private $total_pages;
    private $current_page;
    private $offset;

    /**
     * Instance function
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Menu ) ) {
            
            self::$instance = new self;
            
            if ( isset( $_GET['post_type'] ) && $_GET['post_type'] === 'csm_menu' || ( isset( $_GET['post'] ) && isset( $_GET['action'] ) && $_GET['action'] === 'edit' ) ) {

                self::$instance->menu_page = true;
            }

            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Adding hook to enqueue js files in the function
     */
    private function hooks() {

        add_action( 'pre_get_posts' , [ $this, 'csm_display_specific_menu' ] );
        add_action( 'admin_enqueue_scripts' , [ $this,'csm_menu_enqueue'] );
        add_action( 'add_meta_boxes', [ $this, 'csm_add_menu_meta_boxes'] );
        add_action( 'save_post', [ $this, 'csm_save_menu_meta'] );
        add_action( 'wp_ajax_create_csm_menu_table', [ $this , 'create_csm_menu_table' ] );
        add_action( 'wp_ajax_delete_ingredient_records', [ $this, 'delete_ingredient_records' ] );
        add_action( 'restrict_manage_posts', [ $this, 'add_filters_to_menu_list_table' ] );
        add_action( 'pre_get_posts', [ $this, 'filter_menu_posts_query' ] );
    }

    /**
     * Check if the user is outlet manager show the specific outlet only that is assigned to the manager
     * if no outlet is assigned it will not display any outlet
     * @param $query
     */
    public function csm_display_specific_menu( $query ) {

        
        if ( ! is_admin() || ! $query->is_main_query() || !$this->menu_page ) {
            return;
        }
    
        $this->user = wp_get_current_user();
        $is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $is_outlet_admin = in_array( 'outlet_admin', (array) $this->user->roles );
    
        if ( !$is_outlet_manager && !$is_outlet_admin ) {
            return;
        }
    
        $outlet_id = get_user_meta( $this->user->ID, 'outlet', true );
    
        if ( empty( $outlet_id ) ) {
            $query->set( 'post__in', [ 0 ] );
            return;
        }
    
        add_filter( 'posts_join', function( $join ) {
            global $wpdb;
            $join .= " INNER JOIN {$wpdb->prefix}csm_menu AS csm ON {$wpdb->posts}.ID = csm.id ";
            return $join;
        } );
    
        add_filter( 'posts_where', function( $where ) use ( $outlet_id ) {
            global $wpdb;
            $where .= $wpdb->prepare( " AND csm.outlet_id = %d", $outlet_id );
            return $where;
        } );
    }

    /**
     * Menu Functionality Files added and nonce creation
     */
    public function csm_menu_enqueue() {
        
        if( !$this->menu_page ) {
            return false;
        }

        wp_enqueue_style( 'csm-menu-style', CSM_ASSETS_URL . 'admin/css/menu/csm-menu.css', [], '1.0', 'all' );
        wp_enqueue_script( 'csm-menu-script', CSM_ASSETS_URL . 'admin/js/menu/csm-menu.js', ['jquery'], CSM_VERSION, true );
        wp_localize_script( 'csm-menu-script', 'CSM_MENU', [
            'confirmation_text'     => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'            => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'          => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'            => __( 'Error', 'cafe-sultan-management' ),
            'insert_food'            => __( 'Add Food Items', 'cafe-sultan-management' ),
            'update_food'            => __( 'Update Food Items', 'cafe-sultan-management' ),
            'update'            => __( 'Update', 'cafe-sultan-management' ),
            'publish'            => __( 'Publish', 'cafe-sultan-management' ),
            'ingredient_text'            => __( 'Ingredient', 'cafe-sultan-management' ),
            'ingredient_quantity'            => __( 'Quantity', 'cafe-sultan-management' ),
            'gm_unit'            => __( 'Gm', 'cafe-sultan-management' ),
            'kg_unit'            => __( 'Kg', 'cafe-sultan-management' ),
            'item_unit'            => __( 'Item', 'cafe-sultan-management' ),
            'menu_html'             => '',
            'ingredient_remove_message'            => __( 'Are you sure you want to remove this ingredient row?', 'cafe-sultan-management' ),
            'delete_record_message'            => __( 'Are you sure you want to delete this menu?', 'cafe-sultan-management' ),
            'no_record_message'            => __( 'No ingredients found for this food item.', 'cafe-sultan-management' ),
            'fields_missing_message'            => __( 'Required fields are missing.', 'cafe-sultan-management' ),
            'ajaxUrl'               => admin_url( 'admin-ajax.php' ),
            'recording_message'            => __( 'Recording menu...', 'cafe-sultan-management' ),
            'update_message'            => __( 'Updating menu...', 'cafe-sultan-management' ),
            'ajax_request_failed'            => __( 'AJAX request failed:', 'cafe-sultan-management' ),
            'failed_insert_message'            => __( 'Failed to insert menu record.', 'cafe-sultan-management' ),
            'loader_delete_message'            => __( 'Deleting menu...', 'cafe-sultan-management' ),
            'success_delete_message'            => __( 'Menu record deleted successfully.', 'cafe-sultan-management' ),
            'error_delete_message'            => __( 'Failed to delete menu record.', 'cafe-sultan-management' ),
            'error_update_message'            => __( 'Failed to update menu record:', 'cafe-sultan-management' ),
            'create_table_nonce' => wp_create_nonce( 'create_menu_tables_nonce' ),
            'delete_ingredient_nonce' => wp_create_nonce( 'delete_ingredient_record_nonce' ),
            'menu_data_records' => wp_create_nonce( 'menu_data_records_nonce' ),
        ] );
    }

    /**
     * Meta box for menu other fields
     */
    public function csm_add_menu_meta_boxes() {
        add_meta_box(
            'menu_details_meta_box', 
            __( 'Menu Details', CSM_TEXT_DOMAIN ), 
            [ $this, 'render_menu_details_meta_box' ], 
            'csm_menu', 
            'advanced', 
            'default'
        );
    }

    /**
     * Render template for other fields of menu and displaying values if exist
     * @param mixed $post
     * @return void
     */
    public function render_menu_details_meta_box( $post ) { 

        global $wpdb;

        wp_nonce_field( 'menu_meta_box_nonce', 'menu_meta_box_nonce' );

        $table_exists = $this->csm_validate_table();
        if( empty( $table_exists ) ) {
            $this->table_check = true;
        }

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_menu_table';
            $table_names = $table_exists;
            require_once CSM_TEMPLATES_DIR . 'table-exist.php';
            require_once CSM_TEMPLATES_DIR . 'menu/menu-add-update-template.php';

            return;
        }

        $food_name = get_post_meta( $post->ID, 'food_name', true );
        $short_desc = get_post_meta( $post->ID, 'short_desc', true );
        $category = wp_get_object_terms( $post->ID, 'menu_category', [  'fields' => 'names'] );
        $category = !empty( $category ) ? $category[0] : '';
        
        $columns = [ 'food_price', 'status', 'tags', 'outlet_id' ];
        $param = [
            [
                'field' => 'id',
                'value' => $post->ID,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $custom_data = $this->csm_db_query( 'select', 'csm_menu', $param , $columns );
        
        $outlet_id = $custom_data[0]->outlet_id ?? 0;
        $food_price = $custom_data[0]->food_price ?? '';
        $status = $custom_data[0]->status ?? '';
        $tags = $custom_data[0]->tags ?? '';
        
        $columns = [ 'ingredient_name', 'ingredient_qty', 'ingredient_unit', 'menu_food_id', 'id' ];
        $param = [
            [
                'field' => 'menu_food_id',
                'value' => $post->ID,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $ingredients = $this->csm_db_query( 'select', 'csm_menu_ingredient', $param , $columns );

        require_once CSM_TEMPLATES_DIR . 'menu/menu-add-update-template.php';
    }
        
    /**
     * Inserting & Updating records of newly post type for menu
     * @param mixed $post_id
     * @return void
     */
    public function csm_save_menu_meta( $post_id ) {

        global $wpdb;

        if ( !isset( $_POST['menu_meta_box_nonce'] ) || !wp_verify_nonce( $_POST['menu_meta_box_nonce'], 'menu_meta_box_nonce') ) {
            return;
        }

        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        if ( !current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $food_name = isset( $_POST['food_name'] ) ? sanitize_text_field( $_POST['food_name'] ) : '';
        $short_desc = isset( $_POST['short_desc'] ) ? sanitize_text_field( $_POST['short_desc'] ) : '';
        $food_price = isset( $_POST['food_price'] ) ? intval( $_POST['food_price'] ) : 0;
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $status = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : '';
        $dine_in = isset( $_POST['dine_in'] ) ? 'dinein' : '';

        if ( isset( $_POST['category'] ) ) {
            $category = sanitize_text_field( $_POST['category'] );
            if ( $category === 'other' && !empty( $_POST['custom_category'] ) ) {
                $category = sanitize_text_field( $_POST['custom_category'] );
            }

            wp_set_object_terms( $post_id, [$category], 'menu_category' );
        }

        update_post_meta( $post_id, 'food_name', $food_name );
        update_post_meta( $post_id, 'short_desc', $short_desc );

        $table_name = $wpdb->prefix . 'csm_menu';

        $columns = [ 'id' ];
        $param = [
            [
                'field' => 'id',
                'value' => $post_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $existing_record = $this->csm_db_query( 'select', 'csm_menu', $param , $columns );

        $tags = $dine_in;

        if ( $existing_record ) {
            $result = $wpdb->update( $table_name, [
                    'outlet_id'   => $outlet_id,
                    'food_price'  => $food_price,
                    'status'      => $status,
                    'tags'        => $tags,
                ],
                [ 'id' => $post_id ],
                [ '%d', '%d', '%s', '%s' ],
                [ '%d' ]
            );
        } else {
            $menu_data = [
                'id'         => $post_id,
                'outlet_id'  => $outlet_id,
                'food_price' => $food_price,
                'status'     => $status,
                'tags'       => $tags,
            ];

            $result = $this->csm_db_insert( 'csm_menu', $menu_data );
        }

        if ( $result === false ) {
            error_log( "Failed to save menu data for post ID $post_id" );
        }

        $ingredients_table = $wpdb->prefix . 'csm_menu_ingredient';
        if ( !empty( $_POST['ingredient'] ) && is_array( $_POST['ingredient'] ) ) {
            $ingredient_names = $_POST['ingredient'];
            $ingredient_qtys = $_POST['ingredient_qty'];
            $ingredient_units = $_POST['ingredient_unit'];

            foreach ( $ingredient_names as $index => $ingredient_name ) {
                if ( !empty( $ingredient_name ) ) {
                    $ingredient_name = sanitize_text_field( $ingredient_name );
                    $ingredient_qty = isset( $ingredient_qtys[$index] ) ? intval( $ingredient_qtys[$index] ) : 0;
                    $ingredient_unit = isset( $ingredient_units[$index] ) ? sanitize_text_field( $ingredient_units[$index] ) : '';

                    $columns = [ 'id' ];
                    $param = [
                        [
                            'field' => 'menu_food_id',
                            'value' => $post_id,
                            'operator' => '=',
                            'type' => '%d'
                        ]
                    ];

                    $existing_ingredient_id = $this->csm_db_query( 'select', 'csm_menu_ingredient', $param , $columns );

                    if ( $existing_ingredient_id ) {
                        $wpdb->update(
                            $ingredients_table,
                            [
                                'ingredient_qty'    => $ingredient_qty,
                                'ingredient_unit'   => $ingredient_unit,
                            ],
                            [ 'id' => $existing_ingredient_id ],
                            [ '%d', '%s' ],
                            [ '%d' ]
                        );
                    } else {

                        $ingredient_data = [
                            'menu_food_id'      => $post_id,
                            'ingredient_name'   => $ingredient_name,
                            'ingredient_qty'    => $ingredient_qty,
                            'ingredient_unit'   => $ingredient_unit,
                        ];
        
                        $this->csm_db_insert( 'csm_menu_ingredient', $ingredient_data ); 
                    }
                }
            }
        }
    }

    /**
     * Add filters to the menu list table
     */
    public function add_filters_to_menu_list_table( $post_type ) {

        $this->user = wp_get_current_user();
        $is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $is_outlet_admin = in_array( 'outlet_admin', (array) $this->user->roles );

        if ( $post_type === 'csm_menu' ) {
            
            $outlets = get_posts( [
                'post_type'   => 'sultan_outlets',
                'post_status' => 'publish',
                'numberposts' => -1,
            ]);

            $default_outlet_id = isset( $_GET['outlet_id'] ) ? intval( $_GET['outlet_id'] ) : 0;

            if ( !$is_outlet_manager && !$is_outlet_admin ) {

                echo '<select name="outlet_id" id="outlet-id-filter">';
                echo '<option value="">' . __( 'Select Outlet', 'cafe-sultan-management' ) . '</option>';
                foreach ( $outlets as $outlet ) {
                    $selected = $default_outlet_id == $outlet->ID ? 'selected' : '';
                    echo '<option value="' . esc_attr( $outlet->ID ) . '" ' . $selected . '>' . esc_html( $outlet->post_title ) . '</option>';
                }
                echo '</select>';
            }
            
            $categories = get_terms( [
                'taxonomy' => 'menu_category',
                'hide_empty' => false,
            ]);

            echo '<select name="menu_category_filter" id="menu-category-filter">';
            echo '<option value="">' . __( 'Select Category', 'cafe-sultan-management' ) . '</option>';
            foreach ( $categories as $category ) {
                $selected = isset( $_GET['menu_category_filter'] ) && $_GET['menu_category_filter'] == $category->term_id ? 'selected' : '';
                echo '<option value="' . esc_attr( $category->term_id ) . '" ' . $selected . '>' . esc_html( $category->name ) . '</option>';
            }
            echo '</select>';

            $statuses = [
                'in-stock' => __( 'In Stock', 'cafe-sultan-management' ),
                'out-of-stock' => __( 'Out of Stock', 'cafe-sultan-management' ),
            ];
            echo '<select name="menu_status_filter" id="menu-status-filter">';
            echo '<option value="">' . __( 'Select Status', 'cafe-sultan-management' ) . '</option>';
            foreach ( $statuses as $key => $label ) {
                $selected = isset( $_GET['menu_status_filter'] ) && $_GET['menu_status_filter'] == $key ? 'selected' : '';
                echo '<option value="' . esc_attr( $key ) . '" ' . $selected . '>' . esc_html( $label ) . '</option>';
            }
            echo '</select>';

            $tags = [
                'dinein' => __( 'Only Dine-in', 'cafe-sultan-management' ),
                'parcel' => __( 'Ready To Parcel', 'cafe-sultan-management' ),
            ];
            echo '<select name="menu_tags_filter" id="menu-tags-filter">';
            echo '<option value="">' . __( 'Select Tags', 'cafe-sultan-management' ) . '</option>';
            foreach ( $tags as $key => $label ) {
                $selected = isset( $_GET['menu_tags_filter'] ) && $_GET['menu_tags_filter'] == $key ? 'selected' : '';
                echo '<option value="' . esc_attr( $key ) . '" ' . $selected . '>' . esc_html( $label ) . '</option>';
            }
            echo '</select>';
        }
    }

    /**
     * Filter in custom post type, apply query for selected filters
     */
    public function filter_menu_posts_query( $query ) {
        global $wpdb;

        if ( !is_admin() || !$query->is_main_query() || $query->get( 'post_type' ) !== 'csm_menu' ) {
            return;
        }

        $table_name = $wpdb->prefix . 'csm_menu';
        $where_clauses = [];

        if ( !empty( $_GET['menu_category_filter'] ) ) {
            $category_id = intval( $_GET['menu_category_filter'] );
            $query->set( 'tax_query', [
                [
                    'taxonomy' => 'menu_category',
                    'field'    => 'term_id',
                    'terms'    => $category_id,
                ]
            ]);
        }

        if ( !empty( $_GET['menu_status_filter'] ) ) {
            $status = esc_sql( $_GET['menu_status_filter'] );
            $where_clauses[] = "$table_name.status = '$status'";
        }

        if ( !empty( $_GET['menu_tags_filter'] ) ) {
            $tag = esc_sql( $_GET['menu_tags_filter'] );
            $where_clauses[] = "$table_name.tags = '$tag'";
        }

        if ( !empty( $_GET['outlet_id'] ) ) {

            $outlet_id = intval( $_GET['outlet_id'] );
            $where_clauses[] = "$table_name.outlet_id = '$outlet_id'";
        }

        if ( !empty( $where_clauses ) ) {

            add_filter( 'posts_join', function( $join ) use ( $table_name ) {
                global $wpdb;
                return $join . " INNER JOIN $table_name ON $wpdb->posts.ID = $table_name.id";
            } );

            add_filter( 'posts_where', function( $where ) use ( $where_clauses ) {
                return $where . ' AND ' . implode( ' AND ', $where_clauses );
            } );

            add_filter( 'posts_groupby', function( $groupby ) {
                return '';
            } );
        }
    }
    
    /**
     * Deleting ingredients record in custom post type menu record
     * @return void
     */
    public function delete_ingredient_records() {
        
        global $wpdb;

        check_ajax_referer( 'delete_ingredient_record_nonce', 'nonce' );
    
        if ( isset( $_POST['ingredient_id'] ) && !empty( $_POST['ingredient_id'] ) ) {
            $ingredient_id = intval( $_POST['ingredient_id'] );
    
            if ( $ingredient_id > 0 ) {

                $item_params = [
                    [
                        'field' => 'id',
                        'value' => $ingredient_id,
                        'operator' => '=',
                        'type' => '%d'
                    ]
                ];
                
                $deleted = $this->csm_db_query( 'delete', 'csm_menu_ingredient', $item_params );
    
                if ( $deleted ) {
                    wp_send_json_success( 'Ingredient deleted successfully.' );
                } else {
                    wp_send_json_error( 'Failed to delete ingredient.' );
                }
            }
        }
    
        wp_send_json_error('Invalid ingredient ID.');
    }
    
    /**
     * Create menu tables
     */
    public function create_csm_menu_table() {

        check_ajax_referer( 'create_menu_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_menu_category':
                            if ( !class_exists( 'CSM_Create_Menu_Category' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.menu_category.php';     
                            }
                            $menu_category = new CSM_Create_Menu_Category();
                            $menu_category->create_table();
                            break;

                        case 'csm_menu':
                            if ( !class_exists( 'CSM_Create_Menu' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.menu.php';
                            }
                            $menu = new CSM_Create_Menu();
                            $menu->create_table();
                            break;
    
                        case 'csm_menu_ingredient':
                            if ( !class_exists( 'CSM_Create_Menu_Ingredient' ) ) {
                               require_once CSM_INCLUDES_DIR . 'db/models/class.menu_ingred.php';
                            }
                            $menu_ingredient = new CSM_Create_Menu_Ingredient();
                            $menu_ingredient->create_table();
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
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $menu_table = $wpdb->prefix . 'csm_menu';
        $ingredient_table = $wpdb->prefix . 'csm_menu_ingredient';
        $category_table = $wpdb->prefix . 'csm_menu_category';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $category_table ) ) {
            $not_exist_tables[] = 'csm_menu_category';
        }
        if ( !$this->csm_table_exists( $menu_table ) ) {
            $not_exist_tables[] = 'csm_menu';
        }
        if ( !$this->csm_table_exists( $ingredient_table ) ) {
            $not_exist_tables[] = 'csm_menu_ingredient';
        }
    
        return $not_exist_tables;
    }
}

Cafe_Sultan_Menu::instance();