<?php

/**
 * File for the modal-box in daily inventory
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-expense-modal" class="csm-expense-modal" data-json="">
    <div id="csm-expense-modal-form" class="csm-expense-modal-form" data-mode="add">
        <h1> <?php echo __( 'Add Inventory', 'cafe-sultan-management' ); ?> </h1>
        <table cellpadding="10px" width="100%" id="table-data">
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="vendor_type"><?php echo __( 'Vendor Type', CSM_TEXT_DOMAIN ); ?></label>
                    <select name="vendor_type" class="vendor_type show-vendor-icon" id="vendor_type">
                        <option value="select_vendor_type" selected disabled> <?php echo __( 'Select Vendor Type', CSM_TEXT_DOMAIN ); ?> </option>
                        <option value="vendor"> <?php echo __( 'Vendor', CSM_TEXT_DOMAIN ); ?> </option>
                        <option value="employee"> <?php echo __( 'Employee', CSM_TEXT_DOMAIN ); ?> </option>
                        <option value="admin"><?php echo __( 'Admin', CSM_TEXT_DOMAIN ); ?> </option>
                    </select>
                </div>

                <div class="csm-form-control vendor-record-select-box">
                    <label for="vendor"><?php echo __( 'Vendor', 'cafe-sultan-management' ); ?></label>
                    <select name="vendor" class="vendor" id="vendor">
                        <option value="select_vendor" selected disabled> <?php echo __( 'Select Vendor', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>

                <div class="csm-form-control">
                    <label for="category"><?php echo __( 'Category', 'cafe-sultan-management' ); ?></label>
                    <select name="category" class="category" id="category">
                        <option value="select_category" selected disabled> <?php echo __('Select Category', 'cafe-sultan-management'); ?> </option>
                        <?php
                        if ( !empty( $this->category_records ) && is_array( $this->category_records ) ) { ?>
                            <?php
                            foreach ( $this->category_records as $record ) {
                                if ( !empty( $record->item_category ) ) {
                            ?>
                                    <option value="<?php echo esc_attr( $record->id ); ?>" data-category-name="<?php echo $record->item_category ?>">
                                        <?php echo esc_html( $record->item_category ); ?>
                                    </option>
                        <?php
                                }
                            }
                        } ?>
                        <option value="other"> <?php echo __( 'Other', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>
                <div class="csm-form-control custom-category-select-box">
                    <label for="custom_category_name"><?php echo __( 'Category Name', 'cafe-sultan-management' ); ?></label>
                    <input type="text" placeholder="" id="custom_category_name" name="custom_category_name" class="custom_category_name" >
                </div>
            </div>

            <div class="csm-item-container" id="csm-item-container">
                <div class="csm-form-div item-fields" data-meta-id="0">
                    <div class="csm-form-control">
                        <label for="item_name"><?php echo __( 'Item name', 'cafe-sultan-management' ); ?></label>
                        <select name="item_name[]" class="item-name" id="item_name">
                            <option disabled> <?php echo __('Select Item', 'cafe-sultan-management'); ?> </option>
                            <?php
                            if ( !empty( $this->item_records ) && is_array( $this->item_records ) ) { ?>
                                <?php
                                foreach ( $this->item_records as $record ) {
                                    if ( !empty( $record->item_name ) ) {
                                ?>
                                        <option value="<?php echo esc_attr( $record->id ); ?>" data-item-name="<?php echo $record->item_name ?>">
                                            <?php echo esc_html( $record->item_name ); ?>
                                        </option>
                            <?php
                                    }
                                }
                            } ?>
                        </select>
                    </div>
                    <div class="csm-form-control">
                        <label for="quantity"><?php echo __( 'Quantity', 'cafe-sultan-management' ); ?></label>
                        <div class="csm-input-group">
                            <input type="number" name="item_qty[]" data-unit-selector="item-unit" class="item_qty" id="item_qty">
                            <select name="item_unit[]" class="item-unit" id="item_unit">
                                <option value="gm"> <?php echo __( 'Gm', 'cafe-sultan-management' ); ?></option>
                                <option value="kg"> <?php echo __( 'Kg', 'cafe-sultan-management' ); ?></option>
                                <option value="dozen"> <?php echo __( 'Dozen', 'cafe-sultan-management' ); ?></option>
                                <option value="liter"> <?php echo __( 'Liter', 'cafe-sultan-management' ); ?></option>
                                <option value="item"> <?php echo __( 'Item', 'cafe-sultan-management' ); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="csm-form-control">
                        <label for="price_per_unit"><?php echo __( 'Price Per Unit', 'cafe-sultan-management' ); ?></label>
                        <input type="number" id="price_per_unit" name="price_per_unit[]" class="price_per_unit" readonly>
                    </div>
                    <div class="csm-form-control">
                        <label for="total_item_price"><?php echo __( 'Total item price', 'cafe-sultan-management' ); ?></label>
                        <input type="number" id="total_item_price" name="total_item_price[]" class="total_item_price">
                    </div>
                    <button class="remove_item_fields csm-disabled" type="button" disabled> 
                        <span class="dashicons dashicons-trash"></span>
                    </button>
                </div>
            </div>

            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="total_price"><?php echo __( 'Total Price', 'cafe-sultan-management' ); ?></label>
                    <input type="number" id="total_price" name="total_price" class="total_price" readonly>
                </div>
                <div class="csm-form-control">
                    <label for="delivery_charges"><?php echo __( 'Delivery Charges', 'cafe-sultan-management' ); ?></label>
                    <input type="number" id="delivery_charges" name="delivery_charges" class="delivery_charges">
                </div>
            </div>

            <div class="csm-main-insert-class">
                <div class="csm-insert-btn-class">
                    <button id="insert_expense" type="button" class="csm-insert-expense">
                        <span class="loader-message"></span>
                        <span class="button-text"><?php echo __('Publish', 'cafe-sultan-management'); ?></span>
                    </button>
                    <button id="csm_add_item_fields" type="button" class="csm-add-item-fields">
                        <?php echo __('Add Item Fields', 'cafe-sultan-management'); ?>
                    </button>
                    <button id="add_expense" type="button" class="csm-add-expense">
                        <?php echo __('Clear Fields ', 'cafe-sultan-management'); ?>
                    </button>
                </div>
            </div>

            <div class="loader-message"></div>
            <div class="csm-error-message"></div>
            <div class="csm-success-message"></div>
        </table>
        <div id="csm-expense-close-btn">X</div>
    </div>
</div>