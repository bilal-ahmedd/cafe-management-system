<?php

/**
 * File for the sale filters in sale
 * getting records in the table by using filters according to needs , will appear on sale
 */

 if ( !defined('ABSPATH')) exit;

 ?>

<div id="csm-view-sale-modal" class="csm-view-sale-modal">
    <div id="csm-view-sale-modal-form" class="csm-view-sale-modal-form">
        <h2> <?php echo __( '', 'cafe-sultan-management' ); ?> </h2>
        <div class="csm-table">
            <table cellpadding="10px" width="100%" id="table-data">
                <thead>
                    <tr>
                        <th> <?php echo __( 'Menu item', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'No of Sale', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Price', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Profit', 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody id="sale-list">
                </tbody>
            </table>
        </div>
        <div id="csm-view-sale-close-btn">X</div>
    </div>
</div>

