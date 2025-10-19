<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Check for files 
 * if file exist include it
 */
// $files_to_check = [
//     CSM_INCLUDES_DIR . 'db/db.query.php',
//     CSM_INCLUDES_DIR . 'db/models/class.menu.php',
//     CSM_INCLUDES_DIR . 'db/models/class.menu_ingred.php',
//     CSM_INCLUDES_DIR . 'admin/menu/menu-operations.php',
// ];

// foreach ( $files_to_check as $file ) {
    
//     if ( file_exists( $file ) ) {
//         require_once $file;
//     }
// }

/**
 * Class Cafe_Sultan_order_Modalbox
 */
class Cafe_Sultan_Order_Modalbox extends CSM_Table_Query {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_admin  ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    /**
     * Html template for foodname and qty when inserting record inside modal box
     */
    public function get_order_html_template() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_menu';

        $cafe_sultan_menu = Cafe_Sultan_Menu::instance();
        $non_existent_tables = $cafe_sultan_menu->csm_validate_table();

        if ( !empty( $non_existent_tables ) ) {
            
            return false;
        }
        $columns = ['food_name', 'food_price' ];
        $param = [];

        $menu_records = $this->csm_db_query( 'select', 'csm_menu', $param , $columns );
    
        ob_start();
        ?>
            <div class="csm-form-div food-item">
                <div class="csm-form-control custom-select-container">
                    <select name="food_name[]" class="food_select food_name" id="select-state">
                        <option value="">Select Food Item</option>
                        <?php foreach ($menu_records as $record): ?>
                            <option value="<?php echo $record->food_name; ?>" data-price="<?php echo $record->food_price; ?>">
                                <?php echo $record->food_name; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="csm-form-control">
                    <input type="number" class="order_qty" name="order_qty[]">
                </div>
                <div class="csm-form-control">
                    <input type="number" class="order_food_price" name="order_food_price[]" readonly>
                </div>
                <div class="csm-form-control">
                    <input type="number" class="order_subtotal" name="order_subtotal[]" readonly>
                </div>
                <button class="remove_food_item" type="button"> <i class='fa fa-trash' aria-hidden='true'></i> </button>
            </div>
        <?php
        return ob_get_clean();
    }
    
    /**
     * Get order Insert Modalbox Template
     */
    public function insert_order_modalbox() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_menu';

        $cafe_sultan_menu = Cafe_Sultan_Menu::instance();
        $non_existent_tables = $cafe_sultan_menu->csm_validate_table();

        if ( !empty( $non_existent_tables ) ) {
            
            return false;
        }
        
        $columns = ['food_name', 'food_price' ];
        $param = [];

        $menu_records = $this->csm_db_query( 'select', 'csm_menu', $param , $columns );
        ?>
        <div id="csm-order-modal">
            <div id="csm-order-modal-form">
                <h1> Add Order </h1>
                <div class="csm-form-div csm-add-food-item">
                        <button id="csm_add_food_item" class="csm_add_food_item" type="button"> <?php echo __( ' + Add another food item', CSM_TEXT_DOMAIN ); ?></button>
                    </div>
                <table cellpadding="10px" width="100%" id="table-data">
                    <div id="csm-food-items-container"> 
                        <div class="csm-form-div food-item">
                            <div class="csm-form-control custom-select-container">
                                <select name="food_name[]" class="food_select food_name" id="select-state">
                                    <option value="">Select Food Item</option>
                                    <?php foreach ($menu_records as $record): ?>
                                        <option value="<?php echo $record->food_name; ?>" data-price="<?php echo $record->food_price; ?>">
                                            <?php echo $record->food_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="csm-form-control">
                                <input type="number" class="order_qty" name="order_qty[]">
                            </div>
                            <div class="csm-form-control">
                                <input type="number" class="order_food_price" name="order_food_price[]" readonly>
                            </div>
                            <div class="csm-form-control">
                                <input type="number" class="order_subtotal" name="order_subtotal[]" readonly>
                            </div>
                            <button class="remove_food_item csm-disabled" type="button" disabled>
                                <i class='fa fa-trash' aria-hidden='true'></i>
                            </button>
                        </div>
                    </div>
    
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="order_name"><?php echo __( 'Order Name', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="text" id="order_name" name="order_name">
                        </div>
                        <div class="csm-form-control">
                            <label for="order_status"><?php echo __( 'Status', CSM_TEXT_DOMAIN ); ?></label>
                            <select name="order_status" id="order_status">
                                <option value="" selected disabled><?php echo __( 'Select status', CSM_TEXT_DOMAIN ); ?> </option>
                                <option value="paid"><?php echo __( 'Paid', CSM_TEXT_DOMAIN ); ?> </option>
                                <option value="unpaid"><?php echo __( 'Unpaid', CSM_TEXT_DOMAIN ); ?> </option>
                            </select>
                        </div>
                        <div class="csm-form-control">
                                <label for="order_status"><?php echo __( 'Payment Method', CSM_TEXT_DOMAIN ); ?></label>
                                <select name="payment_type" id="payment_type">
                                    <option value="" selected disabled><?php echo __( 'Select payment method', CSM_TEXT_DOMAIN ); ?> </option>
                                    <option value="cash"><?php echo __( 'Cash', CSM_TEXT_DOMAIN ); ?> </option>
                                    <option value="card"><?php echo __( 'Debit/Credit card', CSM_TEXT_DOMAIN ); ?> </option>
                                </select>
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control csm-show-amount" style="display: none;">
                            <label for="amount_given"><?php echo __( 'Amount Given', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" class="amount_given" id="amount_given" name="amount_given">
                        </div>
                        <div class="csm-form-control csm-show-amount" style="display: none;">
                            <label for="change_left"><?php echo __( ' Change Left ', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" id="change_left" name="change_left" readonly>
                        </div>
                        <div class="csm-form-control">
                            <label for="total_amount"><?php echo __( 'Total Amount', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" id="total_amount" class="total_amount" name="total_amount" readonly>
                        </div>
                    </div>

    
                    <button id="csm_insert_order" type="button" class="csm-insert-order"> <?php echo __( 'Insert Order', CSM_TEXT_DOMAIN ); ?></button>
                    <button id="add_order" type="button" class="csm-add-order"> <?php echo __( 'Add order', CSM_TEXT_DOMAIN ); ?></button>
                    <div class="loader-message"></div>
                    <div class="csm-error-message"></div>
                    <div class="csm-success-message"></div>
                </table>
                <div id="csm-order-close-btn">X</div>
            </div>
        </div>
        <?php 
    }


    public function view_order_modalbox() {
        ?>
        <div id="csm-view-order-modal">
            <div id="csm-view-order-modal-form">
                <div id="csm-view-order-header">
                    <h1></h1>
                        <span id="view_order_status_text"></span>
                        <select name="order_status" id="view_order_status" style="display:none">
                            <option value="" selected disabled><?php echo __( 'Select status', CSM_TEXT_DOMAIN ); ?></option>
                            <option value="paid"><?php echo __( 'Paid', CSM_TEXT_DOMAIN ); ?></option>
                            <option value="unpaid"><?php echo __( 'Unpaid', CSM_TEXT_DOMAIN ); ?></option>
                        </select>
                </div>
    
                <div id="csm-food-items-container">
                    <h3>Billing Details</h3>
                </div>
        
                <div class="csm-form-div">
                    <div class="csm-form-control">
                        <input type="hidden" id="view_order_id" value="">
                            <label for="order_name"><?php echo __( 'Order Name', CSM_TEXT_DOMAIN ); ?></label>
                            <span id="view_order_name_text"></span>
                            <input type="text" id="view_order_name" name="order_name" style="display:none">
                            
                    </div>
                    <div class="csm-form-control">
                            <label for="payment_type"><?php echo __( 'Payment Method', CSM_TEXT_DOMAIN ); ?></label>
                            <span id="view_payment_type_text"></span>
                            <select name="payment_type" id="view_payment_type" style="display:none">
                                <option value="" selected disabled><?php echo __( 'Select payment method', CSM_TEXT_DOMAIN ); ?></option>
                                <option value="cash"><?php echo __( 'Cash', CSM_TEXT_DOMAIN ); ?></option>
                                <option value="card"><?php echo __( 'Debit/Credit card', CSM_TEXT_DOMAIN ); ?></option>
                            </select>
                    </div>
                </div>
                <div class="csm-form-div">

                    <div class="csm-form-control">
                        <label for="view_amount_given"><?php echo __( 'Amount Given', CSM_TEXT_DOMAIN ); ?></label>
                        <span id="view_amount_given_text"></span>
                        <input type="number" id="view_amount_given" name="view_amount_given[]" style="display:none">
                    </div>
                    
                    <div class="csm-form-control">
                        <label for="view_change_left"><?php echo __( 'Change Left', CSM_TEXT_DOMAIN ); ?></label>
                        <span id="view_change_left_text"></span>
                        <input type="number" id="view_change_left" name="view_change_left[]" style="display:none" readonly>
                    </div>

                </div>
    
                <table class="inner-table" id="csm-order-items-table">
                    <thead>
                        <tr>
                            <th><?php echo __( 'Food Name', CSM_TEXT_DOMAIN ); ?></th>
                            <th><?php echo __( 'Quantity', CSM_TEXT_DOMAIN ); ?></th>
                            <th><?php echo __( 'Food Price', CSM_TEXT_DOMAIN ); ?></th>
                            <th><?php echo __( 'Subtotal', CSM_TEXT_DOMAIN ); ?></th>
                        </tr>
                    </thead>
                    <tbody>
                        </tbody>
                    </table>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="total_amount"><?php echo __( 'Total Amount', CSM_TEXT_DOMAIN ); ?></label>
                            <span id="view_total_amount_text"></span>
                            <input type="number" id="view_total_amount" name="total_amount[]" style="display:none" readonly>
                        </div>
                    </div>
                <button id="csm-edit-order" class="csm-edit-order" type="button"><?php echo __( 'Edit', CSM_TEXT_DOMAIN ); ?></button>
                <button id="csm-save-order" class="csm-save-order" type="button" style="display:none"><?php echo __( 'Save', CSM_TEXT_DOMAIN ); ?></button>
        
                <div class="loader-message"></div>
                <div class="csm-error-message"></div>
                <div class="csm-success-message"></div>
                <div id="csm-view-order-close-btn">X</div>
            </div>
        </div>
        <?php 
    }

}

Cafe_Sultan_order_Modalbox::instance();