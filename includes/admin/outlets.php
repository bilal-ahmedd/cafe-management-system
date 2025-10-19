<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Outlets
 */
class Cafe_Sultan_Outlets extends CSM_Table_Query {
    
    private static $instance = null;
    private $sultan_outlet_post_type = false;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $user;

    /**
     * Instance function
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Outlets ) ) {
            self::$instance = new self;

            if ( isset( $_GET['post_type'] ) && $_GET['post_type'] === 'sultan_outlets' || ( isset( $_GET['post'] ) && isset( $_GET['action'] ) && $_GET['action'] === 'edit' ) ) {

                self::$instance->sultan_outlet_post_type = true;
            }
            
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'admin_enqueue_scripts' , [ $this,'csm_sultan_outlet_enqueue'] );
        add_action( 'add_meta_boxes', [ $this, 'csm_add_outlet_meta_box' ] );
        add_action( 'save_post_sultan_outlets', [ $this, 'csm_save_outlet_meta_data' ] );
        add_action( 'pre_get_posts' , [ $this, 'csm_display_specific_outlet' ] );

    }

    /**
     * Menu Functionality Files added and nonce creation
     */
    public function csm_sultan_outlet_enqueue() {
        
        if( !$this->sultan_outlet_post_type ) {
            return false;
        }

        wp_enqueue_script( 'csm-sultan-outlet-script', CSM_ASSETS_URL . 'js/outlets/csm-outlets.js', ['jquery'], CSM_VERSION, true );
        
    }

    /**
     * Add Outlet Meta box
     */
    public function csm_add_outlet_meta_box() {

        add_meta_box(
            'outlet_meta_box',
            'Outlet Details',
            [ $this, 'render_outlet_meta_box' ],
            'sultan_outlets',
            'normal',
            'default'
        );
    }

    /**
     * Shows the value in the fields if stored in the database
     * @param $post
     */
    public function render_outlet_meta_box( $post ) {
        
        wp_nonce_field( 'outlet_meta_box_nonce', 'outlet_meta_box_nonce' );

        $branch_code = get_post_meta( $post->ID, 'branch_code', true );
        $address = get_post_meta( $post->ID, 'address', true );
        $status = get_post_meta ( $post->ID, 'status', true );
        $open_time = get_post_meta( $post->ID, 'open_time', true );
        $close_time = get_post_meta( $post->ID, 'close_time', true );   
        
        require_once CSM_TEMPLATES_DIR . 'outlets/render-outlet-fields.php';
    }

    /**
     * Save Sultan Outlet Meta Data
     * @param $post_id
     */
    public function csm_save_outlet_meta_data( $post_id ) {

        if ( !isset( $_POST[ 'outlet_meta_box_nonce' ] ) ) {
            return;
        }

        /**
         * Verify that the nonce is valid
         */
        if ( !wp_verify_nonce( $_POST[ 'outlet_meta_box_nonce' ], 'outlet_meta_box_nonce' ) ) {
            return;
        }

        /**
         * Check if this is an autosave
         */
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }

        /**
         *  Check the user's permissions
         */
        if ( !current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        /**
         * Update or add meta data for outlet
         */
        $fields = [ 'branch_code', 'address', 'status', 'open_time', 'close_time' ];

        $open_time = strtotime($_POST['open_time']);
        $close_time = strtotime($_POST['close_time']);

        if ( empty( $open_time ) || empty( $close_time ) ) {
            return;
        }

        foreach ( $fields as $field ) {

            if ( isset( $_POST[ $field ] ) ) {
                
                update_post_meta( $post_id, $field, sanitize_text_field( $_POST[ $field ] ) );
            }
        }
    }

    /**
     * Check if the user is outlet manager show the specific outlet only that is assigned to the manager
     * if no outlet is assigned it will not display any outlet
     * @param $query
     */
    public function csm_display_specific_outlet( $query ) {

        if( !$this->sultan_outlet_post_type ) {
            return false;
        }

        $this->user = wp_get_current_user();
        $is_outlet_manager = $this->is_outlet_manager;
        $is_outlet_admin = $this->is_outlet_admin;
        $is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $is_outlet_admin = in_array( 'outlet_admin', (array) $this->user->roles );
        if ( !$is_outlet_manager && !$is_outlet_admin ) {
            return;
        }
            
        $outlet_id = get_user_meta( $this->user->ID, 'outlet', true );
        if ( empty( $outlet_id ) ) {
            $query->set( 'post__in', array( 0 ) ); 
        }
        
        $query->set( 'p', $outlet_id );
    }
    
}

Cafe_Sultan_Outlets::instance();
