<?php
/**
 * Display single attendance row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr>
    <td>
        <span class="display-value" data-employee-id="<?php echo $record->employee_id ?>">
        <?php 
            if ( !empty( $this->employee_records ) && is_array( $this->employee_records ) ) {
                foreach ( $this->employee_records as $employee ) {
                    if ( $employee->id == $record->employee_id ) {
                        echo esc_html( $employee->name );
                    }
                }
            } else {
                echo esc_html( '--' );
            }
            ?>
        </span>
    </td>
    <td>
        <span class="display-value"> 
            <?php echo esc_html( $record->check_in ) ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->check_out ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->attendance ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->leave_reason ? $record->leave_reason : "--" ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->advance ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->advance_pay_reason ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->date ); ?>
        </span>
    </td>
    <td data-attendance="<?php echo esc_attr( $record->attendance_data_json ); ?>">
        <?php
        $current_date = date( 'l j F Y' );
        $not_editable = $record->date !== $current_date;

        if ( $is_outlet_manager && $not_editable ) { ?>
        <button type="button" class="csm-edit-attendance csm-button csm-edit-button <?php echo $not_editable ? "csm-disabled" : "" ?>" title="Edit Attendance" data-attendance-id="<?php echo esc_html( $record->id ); ?>" disabled>
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
        <?php } else { ?>
            <button type="button" class="csm-edit-attendance csm-button csm-edit-button" title="Edit Attendance" data-attendance-id="<?php echo esc_html( $record->id ); ?>">
            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
        </button>
        <?php } ?>
    </td>
</tr>