<?php
/**
 * File for the menu display template in sale page
 * getting menu items on the page and in the update popup
 */

if ( !defined( 'ABSPATH' ) ) exit;

if ( !empty( $this->menu_items ) && is_array( $this->menu_items ) ) {

    foreach ( $this->menu_items as $record ) {
        
        if ( !empty( $record->food_name ) ) {
?>
            <div class="csm-form-div csm-sale-inputs" id="csm-sale-inputs">
                <div class="csm-form-control">
                    <label for="menu_item"> <?php echo __( 'Menu Items', 'cafe-sultan-management' ); ?> </label>
                    <input type="text" name="menu_item[]" id="menu_item" class="menu_item" value="<?php echo esc_html( $record->food_name ); ?>" readonly>
                </div>
                <div class="csm-form-control">
                    <label for="item_price"> <?php echo __( 'Item Price', 'cafe-sultan-management' ); ?> </label>
                    <input type="text" name="item_price[]" id="item_price" class="item_price" value="<?php echo $record->food_price ?>" readonly>
                </div>

                <div class="csm-form-control">
                    <label for="no_of_sale"> <?php echo __( 'No of sales', 'cafe-sultan-management' ); ?></label>
                    <input type="number" name="no_of_sale[]" class="no_of_sale" id="no_of_sale">
                </div>
                <div class="csm-form-control">
                    <label for="item_total_price"> <?php echo __( 'Item total price', 'cafe-sultan-management' ); ?></label>
                    <input type="number" name="item_total_price[]" class="item_total_price" id="item_total_price" readonly>
                </div>
            </div>
<?php
        }
    }
}