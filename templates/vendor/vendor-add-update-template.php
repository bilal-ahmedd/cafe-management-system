<?php

/**
 * File for the modal-box in vendor
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-vendor-modal" class="csm-vendor-modal">
    <div id="csm-vendor-modal-form" class="csm-vendor-modal-form" data-mode="add">
        <h1> <?php echo __( 'Add Employee Data', 'cafe-sultan-management' ); ?> </h1>
        <table cellpadding="10px" width="100%" id="table-data">
            <div class="csm-form-div">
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
                    <label for="custom_category_name"><?php echo __( 'Custom Category Name', 'cafe-sultan-management' ); ?></label>
                    <input type="text" placeholder="" id="custom_category_name" name="custom_category_name" class="custom_category_name" >
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="full_name"><?php echo __( 'Full Name', 'cafe-sultan-management' ); ?></label>
                    <input type="text" id="full_name" name="full_name" class="full_name">
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="phone_number"><?php echo __( 'Phone Number', 'cafe-sultan-management' ); ?></label>
                    <input type="text" data-inputmask="'mask': '9999-99999999'" placeholder="XXXX-XXXXXXX" maxlength = "12" id="phone_number" name="phone_number">
                </div>
                <div class="csm-form-control">
                    <label for="cnic"><?php echo __( 'CNIC Number', 'cafe-sultan-management' ); ?></label>
                    <input type="text" data-inputmask="'mask': '99999-9999999-9'"  placeholder="XXXXX-XXXXXXX-X" id="cnic" name="cnic">
                </div>
            </div>

            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="address"><?php echo __( 'Address', 'cafe-sultan-management' ); ?></label>
                    <textarea name="address" id="address" class="address" ></textarea>
                </div>
            </div>

            <div class="csm-main-insert-class">
                <div class="csm-insert-btn-class">
                    <button id="insert_vendor" type="button" class="csm-insert-vendor">
                        <span class="loader-message"></span>
                        <span class="button-text"><?php echo __( 'Publish', 'cafe-sultan-management' ); ?></span>
                    </button>
                    <button id="add_vendor" type="button" class="csm-add-vendor">
                        <?php echo __( 'Clear Fields', 'cafe-sultan-management' ); ?></button>
                </div>
            </div>

            <div class="loader-message"></div>
            <div class="csm-error-message"></div>
            <div class="csm-success-message"></div>
        </table>
        <div id="csm-vendor-close-btn">X</div>
    </div>
</div>