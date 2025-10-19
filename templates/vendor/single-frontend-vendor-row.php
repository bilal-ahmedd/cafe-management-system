<?php
/**
 * Display single vendor row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr>
    <td>
        <span class="display-value"> 
            <strong>
            <?php echo esc_html( ucfirst( $record->vendor_name ) ); ?>
            </strong>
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
    <?php
    if ( !$is_outlet_manager ) {
    ?>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->vendor_phone )?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->vendor_cnic ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->vendor_address ); ?>
        </span>
    </td>
    <?php } ?>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->remaining_amount ); ?>
        </span>
    </td>
    <td data-vendor="<?php echo esc_attr( $record->vendor_data_json ); ?>">
        <?php 
        if ( !$is_outlet_manager ) {
        ?>
        <button type="button" class="csm-edit-vendor csm-button csm-edit-button" data-vendor-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-remove-vendor csm-button csm-remove-button" data-vendor-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
        </button>
        <?php } ?>
        <button type="button" class="csm-payment-vendor csm-button csm-payment-button" data-vendor-id="<?php echo esc_html( $record->id ); ?>">
            <span class="dashicons dashicons-money-alt"></span>
            <?php echo __( 'Payments', 'cafe-sultan-management' ) ?>
        </button>
    </td>
</tr>