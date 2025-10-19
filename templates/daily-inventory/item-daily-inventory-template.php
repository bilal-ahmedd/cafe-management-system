<?php

/**
 * File for the item details in item modal box in inventory
 */

 if ( !defined( 'ABSPATH' ) ) exit;

 ?>

<div id="csm-item-expense-modal" class="csm-item-expense-modal">
    <div id="csm-item-expense-modal-form" class="csm-item-expense-modal-form" data-categories="<?php echo esc_attr( wp_json_encode( $this->category_records ) ); ?>">
        <div class="item-header">
            <h2> <?php echo __( 'Inventory Item Details' , 'cafe-sultan-management' ) ?> </h2>
            <div class="csm-item-button">
                <button class="csm-save-items csm-disabled" id="csm_save_items" disabled> 
                    <span class="dashicons dashicons-cloud-upload"></span>    
                    <?php echo __( 'Save' , 'cafe-sultan-management' ) ?> </button>
                <button class="csm-insert-items" id="insert_items" > Add Items </button>
            </div>
        </div>
        <div class="csm-expense-filters csm-filters" id="csm-expense-filters">
            <form method="" action="">
                <div class="csm-expense-search-div csm-search-div">
                    <input type="search" name="expense_search" id="csm-item-expense-search-input" value="">
                    <button class="csm-item-expense-search-btn">
                        <span class="search-icon">
                            <i class="dashicons dashicons-search" aria-hidden="true"></i> <?php echo __( 'Search', 'cafe-sultan-management' ); ?>
                        </span>
                        <span class="csm-loader-icon" style="display:none">
                            <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Searching..', 'cafe-sultan-management' ); ?>
                        </span>
                    </button>
                </div>
            </form>
        </div>
        <div class="csm-table csm-item-table">
            <table cellpadding="10px" width="100%" id="table-data">
                <thead>
                    <tr>
                        <th> <?php echo __( 'Item name', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Category', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Action', 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody>
                <?php
                    if ( empty( $this->item_records ) ) {
                       ?>
                       <tr class="no-record-tr">
                            <td colspan="4"><?php echo __( 'No records found.', 'cafe-sultan-management' ); ?></td>
                        </tr>
                       <?php
                    } else {
                        foreach ( $this->item_records as $record ) {
                          ?>  
                            <tr>
                            <td>
                                <span class="display-value">
                                <?php echo esc_html( $record->item_name ); ?>
                                </span>
                            </td>
                            <td>
                                <span class="display-value" data-category-id="<?php echo $record->category ?>">
                                <?php 
                                    if ( !empty( $this->category_records ) && is_array( $this->category_records ) ) {
                                        foreach ( $this->category_records as $category ) {
                                            if ( $category->id == $record->category ) {
                                                echo esc_html( $category->item_category );
                                            }
                                        }
                                    } else {
                                        echo esc_html( '--' );
                                    }
                                    ?>
                                </span>
                            </td>
                            <td>
                                <button type="button" class="csm-edit-item csm-button csm-edit-button" data-item-id="<?php echo esc_html( $record->id ); ?>">
                                    <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                </button>
                                <button type="button" class="csm-remove-items csm-button csm-remove-button" data-item-id="<?php echo esc_html( $record->id ); ?>">
                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                </button>
                            </td>
                        </tr>
                        <?php
                        }
                    }
                ?>
                </tbody>
            </table>
        </div>
        <div id="csm-item-expense-close-btn">X</div>
        <div class="loader-message"></div>
        <div class="csm-error-message"></div>
        <div id="csm-message" style="display: none;">
            <span id="csm-message-text"></span>
            <span id="csm-message-close" class="csm-message-close" >&times;</span>
        </div>
    </div>
</div>

