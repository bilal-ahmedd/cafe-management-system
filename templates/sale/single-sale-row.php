<?php
/**
 * Display single sale row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->date ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->total_sale ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->total_price ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->total_expense ); ?>
        </span>
    </td>
    <td data-sale-meta="<?php echo esc_attr( $record->sale_meta ); ?>">
        <button type="button" class="csm-inventory-sale csm-button csm-view-button" data-sale-id="<?php echo esc_html( $record->id ); ?>">
            <span class="dashicons dashicons-store"></span>
        </button>
        <button type="button" class="csm-view-sale csm-button csm-view-button" data-sale-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-edit-sale csm-button csm-edit-button" data-sale-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
    </td>
</tr>