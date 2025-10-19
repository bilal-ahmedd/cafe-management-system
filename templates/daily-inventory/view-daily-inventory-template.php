<?php

/**
 * File for the inventory details for view modal box in inventory
 */

 if ( !defined( 'ABSPATH' ) ) exit;

 ?>

<div id="csm-view-expense-modal" class="csm-view-expense-modal">
    <div id="csm-view-expense-modal-form" class="csm-view-expense-modal-form" data-delivery="<?php echo esc_attr( wp_json_encode( $this->delivery_records ) ); ?>">
        <div class="header">
            <h2></h2>
            <p></p>
        </div>
        <div class="csm-table">
            <table cellpadding="10px" width="100%" id="table-data">
                <thead>
                    <tr>
                        <th> <?php echo __( 'S.no', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Item name', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Quantity', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Price per unit', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Total item price', 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody id="item-list">
                </tbody>
            </table>
        </div>
        <div id="csm-view-expense-close-btn">X</div>
    </div>
</div>

