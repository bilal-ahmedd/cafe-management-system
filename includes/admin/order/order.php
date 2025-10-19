<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Admin
 */
class Cafe_Sultan_Orders {
    
    private static $instance = null;

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Orders ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        
    }

    public function orders_page() {

        Cafe_Sultan_Insert_Order::instance();
        Cafe_Sultan_Fetch_Order::instance();
        Cafe_Sultan_Update_Order::instance();
        Cafe_Sultan_Delete_Order::instance();
        Cafe_Sultan_Import_Order::instance();

        $this-> display_orders();
        $this-> display_insert_modalBox();
    }

    public function display_insert_modalBox() {
        echo Cafe_Sultan_Order_Modalbox::instance()->insert_order_modalbox();
        echo Cafe_Sultan_Order_Modalbox::instance()->view_order_modalbox();
    }

    public function display_orders() {
        global $wpdb;
        $current_user = wp_get_current_user();
        
        $is_admin = in_array( 'administrator', (array) $current_user->roles );
        $is_outlet_manager = in_array( 'outlet_manager', (array) $current_user->roles );
        
        $order_table = $wpdb->prefix . 'csm_order';
        $outlet_id = 0;
        
        if ( $is_admin ) {
            
            $outlets = $wpdb->get_results(
                "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'sultan_outlets' AND post_status = 'publish'"
            );
            
            $selected_outlet = isset($_POST['outlet']) ? intval($_POST['outlet']) : 0;
            
            if ( $selected_outlet ) {

                $outlet_id = $selected_outlet;
                $orders = $wpdb->get_results( $wpdb->prepare("SELECT * FROM $order_table WHERE post_id = %d ORDER BY id DESC", $selected_outlet) );
            } else {
                $orders = $wpdb->get_results( "SELECT * FROM $order_table ORDER BY id DESC" );
            }
        } else if ( $is_outlet_manager ) {
            
            $outlet_id = get_user_meta( $current_user->ID, 'outlet', true );
            $orders = $wpdb->get_results( $wpdb->prepare("SELECT * FROM $order_table WHERE post_id = %d ORDER BY id DESC", $outlet_id) );
        }
    
        ?>
        <div class="csm-order-header">
            <h1><?php echo __( 'Orders History', CSM_TEXT_DOMAIN ); ?></h1>
            <div class="csm-header-options">
                <button class="csm-import-button" id="csm-import-button"><?php echo __( 'Import', CSM_TEXT_DOMAIN ); ?></button>
                <?php if ( $is_admin && !empty( $outlets ) ) : ?>
                    <div class="csm_outlet_dropdown"> 
                    <form method="post" id="csm-outlet-filter-form">
                        <select name="outlet" id="csm-outlet-filter" onchange="document.getElementById( 'csm-outlet-filter-form' ).submit();">
                            <option value=""><?php echo __( 'All Outlets', CSM_TEXT_DOMAIN ); ?></option>
                            <?php foreach ( $outlets as $outlet ) : ?>
                                <option value="<?php echo esc_attr( $outlet->ID ); ?>" <?php selected( $selected_outlet, $outlet->ID ); ?>>
                                    <?php echo esc_html( $outlet->post_title ); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </form>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    
        <form id="csm-import-form" class="csm-import-form" action="" method="post" enctype="multipart/form-data" style="display: none;">
            <input type="hidden" name="action" value="csm_handle_file_upload">
            <input type="file" name="csm_import_file" id="csm-import-file" accept=".csv,.xlsx,.xls">
            <label for="csm-import-file" class="csm-file-label"><?php echo __( 'Choose File', CSM_TEXT_DOMAIN ); ?></label>
            <span class="csm-file-name" id="csm-file-name"><?php echo __( 'No file chosen', CSM_TEXT_DOMAIN ); ?></span>
            <button class="csm-import-submit" id="csm-import-submit"><?php echo __( 'Upload', CSM_TEXT_DOMAIN ); ?></button>
        </form>
        
        <div id="csm-message" style="display:none;">
            <span class="csm-message-text"></span>
            <span class="csm-message-close">&times;</span>
        </div>
        
        <div class="csm-error" style="display:none;">
            <span class="csm-message-text"></span>
            <span class="csm-message-close">&times;</span>
        </div>

        <input type="hidden" name="outlet_id" id="outlet_id" value="<?php echo esc_attr( $outlet_id ); ?>">

        <div class="csm-order-table">
            <table class="table csm-table-striped">
                <thead>
                    <tr>
                        <th><?php echo __( 'Order', CSM_TEXT_DOMAIN ); ?></th> 
                        <th><?php echo __( 'Date', CSM_TEXT_DOMAIN ); ?></th>
                        <th><?php echo __( 'Status', CSM_TEXT_DOMAIN ); ?></th>
                        <th><?php echo __( 'Total', CSM_TEXT_DOMAIN ); ?></th>
                        <th><?php echo __( '', CSM_TEXT_DOMAIN ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ( !empty( $orders ) ) : ?>
                        <?php foreach ( $orders as $order ) : ?>
                            
                            <tr>
                                <td>
                               
                                <span class="order_name_text">
                                        <?php echo wp_kses_post( "#" . "<strong>" . $order->order_id . "</strong>" . " " . $order->order_name ); ?>
                                    </span>    
                                </td>
                                <td><?php echo esc_html( $order->date ); ?></td>
                                <td>
                                    <span class="order_status_text">
                                        <?php echo esc_html( $order->status ); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="order_total_text">
                                        <?php echo esc_html( "Rs. " . $order->total_amount ); ?></td>
                                    </span>    
                                <td>
                                    <button type="button" class="csm-view-order" id="csm-view-order" data-order-id="<?php echo esc_attr( $order->id ); ?>">
                                        <i class="fa fa-eye" aria-hidden="true"></i>
                                    </button>
                                    <button type="button" class="csm-remove-order" id="csm-remove-order" data-order-id="<?php echo esc_attr( $order->id ); ?>">
                                        <i class="fa fa-trash" aria-hidden="true"></i>
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="8"><?php echo __( 'No orders found', CSM_TEXT_DOMAIN ); ?></td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
            <div class="loader-message"></div>
        </div>
        <div class="csm-order-button">
            <button class="csm-add-order-button" id="csm-add-order-button"><?php echo __( 'Add Order', CSM_TEXT_DOMAIN ); ?></button>
        </div>
        <?php
    }

}

Cafe_Sultan_Orders::instance();
