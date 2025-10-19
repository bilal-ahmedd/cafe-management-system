<?php

/**
 * File for the expense table in inventory
 * getting inventory grid view in the inventory page, when record not exist.
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<div class="expense-grid-item no-grid-record">
<h3><?php echo __( 'Vendor: ', 'cafe-sultan-management' ) .  __( 'No Vendor Available', 'cafe-sultan-management' ); ?></h3>
<p><?php echo __( 'Date: ', 'cafe-sultan-management' ) . __( 'Date not found', 'cafe-sultan-management' ); ?></p>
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
                    <tbody>
                        <tr> <td colspan="5"> <?php echo __( "No record found.", "cafe-sultan-management" ) ?> </td> </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="item-list-right">
            <ul class="item-list">
                <li> 
                    <strong> <?php echo __( 'Type: ', 'cafe-sultan-management' ) ?> </strong>
                    <?php echo __( "--", "cafe-sultan-management" ) ?> 
                </li>
                <li> 
                    <strong> <?php echo __( 'Category: ', 'cafe-sultan-management' ) ?> </strong>
                    <?php echo __( "--", "cafe-sultan-management" ) ?> 
                </li>
            <li> <strong> <?php echo __( 'Inventory Price: ', 'cafe-sultan-management' ) ?> </strong> <?php echo __( "--", "cafe-sultan-management" ) ?>  </li>
            <li> <strong> <?php echo __( 'Delivery Charges: ', 'cafe-sultan-management' ) ?> </strong> <?php echo __( "--", "cafe-sultan-management" ) ?>  </li>
            <li> <strong> <?php echo __( 'Total Price: ', 'cafe-sultan-management' ) ?> </strong> <?php echo __( "--", "cafe-sultan-management" ) ?>  </li>
            </ul>
        </div>
    </div>
</div>