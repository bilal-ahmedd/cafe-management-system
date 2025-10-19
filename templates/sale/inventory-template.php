<?php

/**
 * File for the modal box in sale
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-sale-inventory-modal" class="csm-sale-inventory-modal">
    <div id="csm-sale-inventory-modal-form" class="csm-sale-inventory-modal-form">
        <div class="csm-modal-header">
            <h2><?php echo __( 'Inventory Details', 'cafe-sultan-management' ); ?></h2> 
        </div>

        <div class="inventory-section">
            <h3> <?php echo __( "Yesterday's Inventory", 'cafe-sultan-management' ); ?> </h3>
            <div class="inventory-details">
                <p><strong><?php echo __( "Date: ....", 'cafe-sultan-management' ); ?></strong></p>
                <p><strong><?php echo __( "Total Inventory Cost: ....", 'cafe-sultan-management' ); ?></strong>
        </div>

        <div class="ingredient-section">
            <h4> <?php echo __( "Ingredient Details", 'cafe-sultan-management' ); ?> </h4>
            <table class="ingredient-table">
                <thead>
                    <tr>
                        <th> <?php echo __( "Ingredient", 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( "Stock", 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( "Remaining Stock", 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>

        <div class="inventory-section">
            <h3> <?php echo __( "Today's Inventory", 'cafe-sultan-management' ); ?> </h3>
            <div class="inventory-details">
                <p><strong><?php echo __( "Date: ....", 'cafe-sultan-management' ); ?></strong></p>
            </div>
        </div>

        <div class="ingredient-section">
            <h4> <?php echo __( "Ingredient Details", 'cafe-sultan-management' ); ?></h4>
            <table class="ingredient-table">
                <thead>
                    <tr>
                        <th><?php echo __( "Ingredient", 'cafe-sultan-management' ); ?></th>
                        <th><?php echo __( "Previous Stock", 'cafe-sultan-management' ); ?></th>
                        <th><?php echo __( "Newly Added", 'cafe-sultan-management' ); ?></th>
                        <th><?php echo __( "Remaining Today", 'cafe-sultan-management' ); ?></th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>

        <div class="inventory-summary">
            <h4> <?php echo __( "Inventory Summary", 'cafe-sultan-management' ); ?> </h4>
            <table class="summary-table">
                <thead>
                    <tr>
                        <th><?php echo __( "Remaining Items", 'cafe-sultan-management' ); ?></th>
                        <th><?php echo __( "Remaining Items Inventory", 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody>
                    
                </tbody>
            </table>
        </div>
        <div id="csm-sale-inventory-close-btn">X</div>
    </div>
</div>
