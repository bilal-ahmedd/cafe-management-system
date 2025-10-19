<?php

/**
 * Display single employee row(s)
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>
<div class="expense-grid-item">
    <h3 data-vendor-id="<?php echo esc_attr($record->vendor); ?>"> 
    <?php
            if ( class_exists( 'Cafe_Sultan_Daily_Expenses' ) ) {
                $vendor_name = Cafe_Sultan_Daily_Expenses::instance()->get_vendor_name( $record->vendor_type, $record->vendor );
            } elseif ( class_exists( 'Cafe_Sultan_Frontend_Inventory' ) ) {
                $vendor_name = Cafe_Sultan_Frontend_Inventory::instance()->get_vendor_name( $record->vendor_type, $record->vendor );
            }
        ?>
        <?php echo __( 'Vendor: ', 'cafe-sultan-management' ) . esc_html( $vendor_name ); ?> 
    </h3>
    <p> <?php echo __( 'Date: ', 'cafe-sultan-management' ) . esc_html( $record->date ); ?> </p>
    <div class="list-style-div">
        <div class="item-list-left">
            <div class="csm-table">
                <table cellpadding="10px" width="100%" id="table-data">
                    <thead>
                        <tr>
                            <th > <?php echo __( 'S.no', 'cafe-sultan-management' ); ?> </th>
                            <th> <?php echo __( 'Item name', 'cafe-sultan-management' ); ?> </th>
                            <th> <?php echo __( 'Quantity', 'cafe-sultan-management' ); ?> </th>
                            <th> <?php echo __( 'Price per unit', 'cafe-sultan-management' ); ?> </th>
                            <th> <?php echo __( 'Total item price', 'cafe-sultan-management' ); ?> </th>
                        </tr>
                    </thead>
                    <tbody id="">
                    <?php 
                        $inventory = $record->inventory;

                        if ( !empty( $inventory ) ) {

                            $items = explode( ';', $inventory );
                            $parsedInventory = [];
                            foreach ( $items as $itemString ) {

                                $itemData = [];
                                $properties = explode( '&', $itemString );
                                foreach ( $properties as $property ) {

                                    $keyValue = explode( ':', $property, 2 );
                                    if ( count($keyValue) == 2 ) {

                                        $key = trim( $keyValue[0] );
                                        $value = trim( $keyValue[1] );
                                        $itemData[$key] = $value;
                                    }
                                }

                                if ( !empty( $itemData ) ) {
                                    $parsedInventory[] = $itemData;
                                }
                            }
                        }

                    if ( !empty( $parsedInventory ) ) {
                        $counter = 1;
                        foreach ( $parsedInventory as $item ) { ?>
                            <tr>
                                <td><?php echo esc_html( $counter++ ); ?></td>
                                <td><?php echo esc_html( $item['item_name'] ?? '' ); ?></td>
                                <td><?php echo esc_html( $item['item_qty'] ?? '' ) . ' ' . esc_html( $item['item_unit'] ?? '' ); ?></td>
                                <td><?php echo esc_html( $item['price_per_unit'] ?? '' ); ?></td>
                                <td><?php echo esc_html( $item['total_item_price'] ?? '' ); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="5"><?php echo __( 'No records found.', 'cafe-sultan-management' ); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
                </table>
            </div>
            <ul> 
                <li data-expense="<?php echo esc_html( $record->inventory ); ?>">
                <?php
                    $current_date = date( 'l j F Y' );
                    $not_editable = $record->date !== $current_date;

                    if ( $is_outlet_manager && $not_editable ) { ?>
                    <button type="button" class="csm-edit-expense csm-button csm-edit-button <?php echo $not_editable ? "csm-disabled" : "" ?>" data-expense-id="<?php echo esc_html( $record->id ); ?>" disabled>
                        <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                    </button>
                    <button type="button" class="csm-remove-expense csm-button csm-remove-button <?php echo $not_editable ? "csm-disabled" : "" ?>" data-expense-id="<?php echo esc_html( $record->id ); ?>" disabled>
                        <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                    </button>
                    <?php } else { ?>
                        <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                        </button>
                        <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                        </button>
                    <?php } ?>
                </li>
            </ul>
        </div>
        <div class="item-list-right">
            <ul class="item-list">
                <li> 
                    <strong> <?php echo __( 'Type: ', 'cafe-sultan-management' ) ?> </strong>
                    <?php echo esc_html( $record->vendor_type ); ?> 
                </li>
                <li data-category-id="<?php echo $record->category ?>"> 
                    <strong> <?php echo __( 'Category: ', 'cafe-sultan-management' ) ?> </strong>
                    <?php if ( !empty( $this->category_records ) && is_array( $this->category_records ) ) {
                        foreach ( $this->category_records as $category ) {
                            if ( $category->id == $record->category ) {
                                echo esc_html( $category->item_category );
                            }
                        }
                    } else {
                        echo esc_html( '--' );
                    }
                    ?>  
                </li>
                <li> <strong> <?php echo __( 'Inventory Price: ', 'cafe-sultan-management' ) ?> </strong> <?php echo esc_html( $record->total_price ); ?> </li>
                <li> <strong> <?php echo __( 'Delivery Charges: ', 'cafe-sultan-management' ) ?> </strong> <?php echo esc_html( $record->delivery_charges ); ?> </li>
                <li> <strong> <?php echo __( 'Total Price: ', 'cafe-sultan-management' ) ?> </strong> <?php echo esc_html( $record->total_price + $record->delivery_charges ); ?> </li>
            </ul>
        </div>
    </div>
</div>