<?php
/**
 * Display single admin row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr>
    <td><?php echo esc_html( $s_no ); ?></td>
    <td>
        <span class="display-value"> 
            <strong>
            <?php echo esc_html( ucfirst( $record->admin_name ) ); ?>
            </strong>
        </span>
    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->admin_phone )?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->admin_cnic ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->admin_address ); ?>
        </span>
    </td>
    <td data-admin="<?php echo esc_attr( $record->admin_data_json ); ?>">
        <button type="button" class="csm-edit-admin csm-button csm-edit-button" data-admin-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-remove-admin csm-button csm-remove-button" data-admin-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
        </button>
    </td>
</tr>