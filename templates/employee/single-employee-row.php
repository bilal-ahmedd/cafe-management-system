<?php
/**
 * Display single employee row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr data-employee="<?php echo esc_attr( $record->employee_data_json ); ?>">
    <td>
        <span class="display-value"> 
            <strong>
            <?php echo esc_html( ucfirst( $record->name ) ); ?>
            </strong>
        </span>
    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->phone_number )?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->cnic ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->designation ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->email ) ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->marital_status ) ?>
        </span>
    </td>
    <td>
        <?php 
            if ( $is_outlet_manager ) { 
        ?>
        <button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class="dashicons dashicons-money-alt"></span>
            <?php echo __( 'Salary', 'cafe-sultan-management' ) ?>
        </button>
        <?php } else { ?>
            <button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-edit-employee csm-button csm-edit-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-remove-employee csm-button csm-remove-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
        </button>
        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="<?php echo esc_html( $record->id ); ?>">
            <span class="dashicons dashicons-money-alt"></span>
            <?php echo __( 'Salary', 'cafe-sultan-management' ) ?>
        </button>
        <?php } ?>
    </td>
</tr>