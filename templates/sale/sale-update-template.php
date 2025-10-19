<?php

/**
 * File for the modal box in sale
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-sale-modal" class="csm-sale-modal">
    <div id="csm-sale-modal-form" class="csm-sale-modal-form" data-mode="update">
        <h1></h1>
       <?php
            require CSM_TEMPLATES_DIR . 'sale/menu-items-display-template.php';
        ?>
        <div class="csm-main-insert-class">
            <div class="csm-insert-btn-class">
                <button id="update_sale" type="button" class="csm-insert-sale">
                    <span class="button-text"><?php echo __( 'Update', 'cafe-sultan-management' ); ?></span>
                </button>
            </div>
        </div>
        <div class="loader-message"></div>
        <div class="csm-success-message"></div>
        <div id="csm-sale-close-btn">X</div>
    </div>
</div>