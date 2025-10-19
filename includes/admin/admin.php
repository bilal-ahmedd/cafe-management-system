<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Admin
 */
class Cafe_Sultan_Admin {
    
    private static $instance = null;

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Admin ) ) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {
        
        add_action( 'admin_menu', [ $this, 'csm_add_admin_pages' ] );

        add_action('show_user_profile', [ $this, 'outlet_manager_custom_fields' ] );
        add_action( 'edit_user_profile', [ $this, 'outlet_manager_custom_fields' ] );
        add_action( 'user_new_form', [ $this, 'outlet_manager_custom_fields' ] ); 
        add_action( 'personal_options_update', [ $this, 'save_outlet_manager_custom_fields' ] );
        add_action( 'edit_user_profile_update', [ $this, 'save_outlet_manager_custom_fields' ] );
        add_action( 'user_register', [ $this, 'save_outlet_manager_custom_fields' ] );
        
        /**
         * Settings Link in plugin Listing
         */
        add_filter( 'plugin_action_links_' . CSM_BASE_DIR, [ $this, 'plugin_settings' ] );
    }

    /**
     * Main Menus And Submenus
     */
    public function csm_add_admin_pages() {
        
        add_menu_page(
            __( 'Cafe Sultan Management', 'cafe-sultan-management' ),
            __( 'Cafe Sultan Management', 'cafe-sultan-management' ),
            'manage_options',
            'cafe_sultan_management',
            [ Cafe_Sultan_Dashboard::instance(), 'dashboard_page' ],
            'dashicons-store',
            50
        );

        add_submenu_page(
            'cafe_sultan_management',
            __( 'Dashboard', 'cafe-sultan-management' ),
            __( 'Dashboard', 'cafe-sultan-management' ),
            'manage_options',
            'cafe_sultan_management',
            [ Cafe_Sultan_Dashboard::instance(), 'dashboard_page' ]
        );

        $pages = [
            [
                'page_title' => __( 'Outlets', 'cafe-sultan-management' ),
                'menu_title' => __( 'Outlets', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'edit.php?post_type=sultan_outlets',
                'callback' => '',
            ],
            [
                'page_title' => __( 'Employee', 'cafe-sultan-management' ),
                'menu_title' => __( 'Employee', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_employee',
                'callback' => [ Cafe_Sultan_Employee::instance(), 'display_table' ]
            ],
            [
                'page_title' => __( 'Attendance', 'cafe-sultan-management' ),
                'menu_title' => __( 'Attendance', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_attendance',
                'callback' => [ Cafe_Sultan_Attendance::instance(), 'display_table' ]
            ],
            [
                'page_title' => __( 'Menu', 'cafe-sultan-management' ),
                'menu_title' => __( 'Menu', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'edit.php?post_type=csm_menu',
                'callback' => '',
            ],
            [
                'page_title' => __( 'Inventory', 'cafe-sultan-management' ),
                'menu_title' => __( 'Inventory', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_inventory',
                'callback' => [ Cafe_Sultan_Daily_Expenses::instance(), 'display_table' ]
            ],
            [
                'page_title' => __( 'Vendors', 'cafe-sultan-management' ),
                'menu_title' => __( 'Vendors', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_vendor',
                'callback' => [ Cafe_Sultan_Vendors::instance(), 'display_table' ]
            ],
            [
                'page_title' => __( 'Admin', 'cafe-sultan-management' ),
                'menu_title' => __( 'Admin', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_admin',
                'callback' => [ Cafe_Sultan_Admin_Info::instance(), 'display_table' ]
            ],
            [
                'page_title' => __( 'Sales', 'cafe-sultan-management' ),
                'menu_title' => __( 'Sales', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'csm_sales',
                'callback' => [ Cafe_Sultan_Sale::instance(), 'display_table' ]
            ],
            // [
            //     'page_title' => __( 'Orders', 'cafe-sultan-management' ),
            //     'menu_title' => __( 'Orders', 'cafe-sultan-management' ),
            //     'capability' => 'manage_options',
            //     'menu_slug' => 'orders',
            //     'callback' => [Cafe_Sultan_Orders::instance(), 'orders_page']
            // ],

            [
                'page_title' => __( 'Reports' , 'cafe-sultan-management' ),
                'menu_title' => __( 'Reports' , 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'reports',
                'callback' => [$this, 'reports_page']
            ],

            [
                'page_title' => __( 'Notices' , 'cafe-sultan-management' ),
                'menu_title' => __( 'Notices' , 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'notices',
                'callback' => [$this, 'notices_page']
            ],

            [
                'page_title' => __( 'Settings', 'cafe-sultan-management' ),
                'menu_title' => __( 'Settings', 'cafe-sultan-management' ),
                'capability' => 'manage_options',
                'menu_slug' => 'settings',
                'callback' => [ $this, 'settings_page' ]
            ],
        ];

        foreach ( $pages as $page ) {
            add_submenu_page(
                'cafe_sultan_management',
                $page['page_title'],
                $page['menu_title'],
                $page['capability'],
                $page['menu_slug'],
                $page['callback']
            );
        }
    }

    /**
     * WHen adding new user 
     * if the role is  "outlet manager || outlet_admin " select box will appear
     * @param $user
     */
    public function outlet_manager_custom_fields( $user ) {

        $is_new_user = !isset( $user->ID );
        $selected_outlet = $is_new_user ? '' : get_the_author_meta( 'outlet', $user->ID );
        
        $is_outlet_manager = $is_new_user || ( isset( $user->roles ) && in_array( 'outlet_manager', $user->roles ) ) || ( isset( $_GET['role'] ) && $_GET['role'] === 'outlet_manager' );
        
        $is_outlet_admin = $is_new_user || ( isset( $user->roles ) && in_array( 'outlet_admin', $user->roles ) ) || ( isset( $_GET['role'] ) && $_GET['role'] === 'outlet_admin' );
        
        if ( $is_outlet_manager || $is_outlet_admin ) {
            ?>
            <h3 class="outlet_manager"><?php _e( "Outlet Manager/Admin Details", 'cafe-sultan-management' ); ?></h3>
            <table class="form-table" id="outlet-selection">
                <tr>
                    <th>
                        <label for="outlet" class="outlet_label"><?php _e( "Outlet", 'cafe-sultan-management' ); ?></label>
                    </th>
                    <td>
                        <select name="outlet" id="outlet" class="regular-text">
                            <option value=""><?php _e( 'Select an Outlet', 'cafe-sultan-management' ); ?></option>
                            <?php
                            $outlets = get_posts( [
                                'post_type' => 'sultan_outlets',
                                'numberposts' => -1,
                                'post_status' => 'publish',
                            ] );
    
                            foreach ( $outlets as $outlet ) {
                                echo '<option value="' . esc_attr( $outlet->ID ) . '" ' . selected($selected_outlet, $outlet->ID, false) . '>' . esc_html( $outlet->post_title ) . '</option>';
                            }
                            ?>
                        </select>
                        <br />
                        <span class="description"><?php _e( "Please select the outlet, you want to assigned to this manager/admin.", 'cafe-sultan-management' ); ?></span>
                    </td>
                </tr>
            </table>
            <?php
        }
    }
    
    public function save_outlet_manager_custom_fields( $user_id ) {
        if ( !current_user_can( 'edit_user', $user_id ) ) {
            return false;
        }

        if ( isset( $_POST['outlet'] ) ) {
            update_user_meta( $user_id, 'outlet', sanitize_text_field( $_POST['outlet'] ) );
        }
    }
    
    /**
     * Callback function In Submenu
     * Redirecting To Dashboard Page
     */
    public function plugin_index() {
        require_once CSM_TEMPLATES_DIR . 'cafe-dashboard.php';
    }
    
    /**
     * Plugins Settings
     * @param $links
     */
    public function plugin_settings( $links ) {

        $settings_link = '<a href="' . admin_url('admin.php?page=settings') . '"> Settings </a>';
        array_push($links, $settings_link);
        return $links;
    }

    /**
     * CallBack Function In Submenu
     * Redirecting To Settings Page
     */
    public function settings_page() {
        require_once CSM_TEMPLATES_DIR . 'csm-settings.php';
    }
}

Cafe_Sultan_Admin::instance();
