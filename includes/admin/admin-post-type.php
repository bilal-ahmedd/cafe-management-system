<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Post_Type
 */
class Cafe_Sultan_Post_Type {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Admin )  ) {
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }
    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'init', [ $this, 'add_custom_capabilities_and_roles' ] );
        add_action( 'init', [ $this, 'csm_post_type_event' ] );
        add_action( 'init', [ $this, 'csm_menu_post_type_event' ] );
    }

    /**
     * Add custom capabilities and roles
     */
    public function add_custom_capabilities_and_roles() {
        
        remove_role('outlet_manager');
        remove_role('outlet_admin');
        add_role(
            'outlet_manager',
            __( 'Outlet Manager' ),
            [
                'read' => true,
                'manage_options' => true,
                'wf2fa_activate_2fa_others' => true,
                'wf2fa_activate_2fa_self' => true,
                'wf2fa_manage_settings' => true,
            ]
        );
        add_role(
            'outlet_admin',
            __( 'Outlet Admin' ),
            [
                'read' => true,
                'manage_options' => true,
                'wf2fa_activate_2fa_others' => true,
                'wf2fa_activate_2fa_self' => true,
                'wf2fa_manage_settings' => true,
            ]
        );

        $roles = [ 'administrator', 'outlet_manager', 'outlet_admin' ];
        foreach ( $roles as $the_role ) {
            $role = get_role( $the_role );

            if ( $role ) {
                $role->add_cap( 'edit_sultan_outlet' );
                $role->add_cap( 'read_sultan_outlet' );
                $role->add_cap( 'edit_sultan_outlets' );
                $role->add_cap( 'edit_others_sultan_outlets' );
                $role->add_cap( 'publish_sultan_outlets' );
                $role->add_cap( 'read_private_sultan_outlets' );
                $role->add_cap( 'edit_menu' );
                $role->add_cap( 'read_menu' );
                $role->add_cap( 'edit_menus' );
                $role->add_cap( 'edit_others_menu' );
                $role->add_cap( 'publish_menu' );
                $role->add_cap( 'read_private_menu' );
            }
        }
    }

    /**
     *  Create Post Type
     */
    public function csm_post_type_event() {
        /**
        * Create Post Type Sultan Outlets
        */
        $labels = [
            'name'               => __( 'Outlets', CSM_TEXT_DOMAIN ),
            'singular_name'      => __( 'Sultan Outlet', CSM_TEXT_DOMAIN ),
            'menu_name'          => __( 'Sultan Outlets', CSM_TEXT_DOMAIN ),
            'name_admin_bar'     => __( 'Sultan Outlet', CSM_TEXT_DOMAIN ),
            'add_new'            => __( 'Add New', CSM_TEXT_DOMAIN ),
            'add_new_item'       => __( 'Add New Sultan Outlet', CSM_TEXT_DOMAIN ),
            'new_item'           => __( 'New Sultan Outlet', CSM_TEXT_DOMAIN ),
            'edit_item'          => __( 'Edit Sultan Outlet', CSM_TEXT_DOMAIN ),
            'view_item'          => __( 'View Sultan Outlet', CSM_TEXT_DOMAIN ),
            'all_items'          => __( 'Sultan Outlets', CSM_TEXT_DOMAIN ),
            'search_items'       => __( 'Search Sultan Outlets', CSM_TEXT_DOMAIN ),
            'parent_item_colon'  => __( 'Parent Sultan Outlets:', CSM_TEXT_DOMAIN ),
            'not_found'          => __( 'No Sultan Outlets found.', CSM_TEXT_DOMAIN ),
            'not_found_in_trash' => __( 'No Sultan Outlets found in Trash.', CSM_TEXT_DOMAIN )
        ];

        $capabilities = [
            'edit_post'          => 'edit_sultan_outlet',
            'read_post'          => 'read_sultan_outlet',
            'delete_post'        => 'delete_sultan_outlet',
            'edit_posts'         => 'edit_sultan_outlets',
            'edit_others_posts'  => 'edit_others_sultan_outlets',
            'publish_posts'      => 'publish_sultan_outlets',
            'read_private_posts' => 'read_private_sultan_outlets',
        ];
    
        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => false,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'sultan_outlets' ],
            'capability_type'    => 'sultan_outlet',
            'capabilities'       => $capabilities,
            'has_archive'        => true,
            'hierarchical'       => false,
            'supports'           => [ 'title', 'editor', 'thumbnail' ],
            'menu_icon'          => 'dashicons-store',
        ];

        register_post_type( 'sultan_outlets', $args );
    }
    
    /**
     *  Create Menu Post Type
     */
    public function csm_menu_post_type_event() {
        /**
        * Create Post Type Menu
        */
        $labels = [
            'name'               => __( 'Menu', CSM_TEXT_DOMAIN ),
            'singular_name'      => __( 'Menu', CSM_TEXT_DOMAIN ),
            'menu_name'          => __( 'Menu', CSM_TEXT_DOMAIN ),
            'name_admin_bar'     => __( 'Menu', CSM_TEXT_DOMAIN ),
            'add_new'            => __( 'Add New Menu', CSM_TEXT_DOMAIN ),
            'add_new_item'       => __( 'Add New Menu', CSM_TEXT_DOMAIN ),
            'new_item'           => __( 'New Menu', CSM_TEXT_DOMAIN ),
            'edit_item'          => __( 'Edit Menu', CSM_TEXT_DOMAIN ),
            'view_item'          => __( 'View Menu', CSM_TEXT_DOMAIN ),
            'all_items'          => __( 'Menu', CSM_TEXT_DOMAIN ),
            'search_items'       => __( 'Search Menu', CSM_TEXT_DOMAIN ),
            'parent_item_colon'  => __( 'Parent Menu:', CSM_TEXT_DOMAIN ),
            'not_found'          => __( 'No Menu found.', CSM_TEXT_DOMAIN ),
            'not_found_in_trash' => __( 'No Menu found in Trash.', CSM_TEXT_DOMAIN )
        ];

        $capabilities = [
            'edit_post'          => 'edit_menu',
            'read_post'          => 'read_menu',
            'delete_post'        => 'delete_menu',
            'edit_posts'         => 'edit_menus',
            'edit_others_posts'  => 'edit_others_menu',
            'publish_posts'      => 'publish_menu',
            'read_private_posts' => 'read_private_menu',
        ];
    
        $args = [
            'labels'             => $labels,
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => false,
            'show_in_rest'       => true,
            'query_var'          => true,
            'rewrite'            => [ 'slug' => 'csm_menu' ],
            'capability_type'    => 'menu',
            'capabilities'       => $capabilities,
            'has_archive'        => true,
            'hierarchical'       => false,
            'supports'           => [ 'title', 'editor', 'thumbnail' ],
            'menu_icon'          => 'dashicons-store',
        ];

        register_post_type( 'csm_menu', $args );

        $taxonomy_args = [
            'labels' => [
                'name'          => __( 'Categories', CSM_TEXT_DOMAIN ),
                'singular_name' => __( 'Category', CSM_TEXT_DOMAIN )
            ],
            'hierarchical'      => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'query_var'         => true,
            'rewrite'           => [ 'slug' => 'menu-category' ],
        ];

        register_taxonomy( 'menu_category', 'csm_menu', $taxonomy_args );
    }
}

Cafe_Sultan_Post_Type::instance();