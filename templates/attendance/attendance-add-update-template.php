<?php

/**
 * File for the modalbox in attendance
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-attendance-modal" class="csm-attendance-modal">
    <div id="csm-attendance-modal-form" class="csm-attendance-modal-form" data-mode="add">
        <h1> <?php echo __( 'Add attendance record', 'cafe-sultan-management' ); ?> </h1>
        <table cellpadding="10px" width="100%" id="table-data">
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Employee"><?php echo __( 'Employees', 'cafe-sultan-management' ); ?></label>
                    <select id="csm_employee" class="csm-employee" name="csm_employee">
                        <?php 
                        if ( !empty( $this->employee_records ) && is_array( $this->employee_records ) ) { ?>
                            <?php
                            $single_employee = [];
                            foreach( $this->employee_records as $record ) {
                                if ( !empty( $record->name ) && !in_array( $record->id, $single_employee ) ) { 
                                    $single_employee[] = $record->id;
                                ?>
                                    <option value="<?php echo esc_attr( $record->id ); ?>">
                                        <?php echo esc_html( $record->name ); ?>
                                    </option>
                                    <?php
                                }
                            }  
                        } else { ?>
                            <option value=""><?php echo __( 'No Employee Found', 'cafe-sultan-management' ); ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="csm-form-control">
                    <label for="Check In"><?php echo __( 'Check In', 'cafe-sultan-management' ); ?></label>
                    <input type="time" id="check_in" name="check_in" class="check_in" disabled>
                </div>
            </div>

            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Check Out"><?php echo __( 'Check Out', 'cafe-sultan-management' ); ?></label>
                    <input type="time" id="check_out" name="check_out">
                </div>
                <div class="csm-form-control">
                    <label for="Attendance"><?php echo __( 'Attendance', 'cafe-sultan-management' ); ?></label>
                    <select name="attendance" class="attendance" id="attendance">
                        <option value="select_attendance" selected disabled> <?php echo __( 'Select Attendance', 'cafe-sultan-management' ); ?> </option>
                        <option value="present"> <?php echo __( 'Present', 'cafe-sultan-management' ); ?> </option>
                        <option value="absent"> <?php echo __( 'Absent', 'cafe-sultan-management' ); ?> </option>
                        <option value="leave"> <?php echo __( 'Leave', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Leave Reason" class="leave_reason"><?php echo __( 'Leave Reason', 'cafe-sultan-management' ); ?></label>
                    <textarea name="leave_reason" id="leave_reason" class="leave_reason" ></textarea>
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Advance"><?php echo __( 'Advance', 'cafe-sultan-management' ); ?></label>
                    <input type="number" id="advance" name="advance" class="advance">
                </div> 
                <div class="csm-form-control">
                    <label for="Reason"><?php echo __( 'Reason', 'cafe-sultan-management' ); ?></label>
                    <input type="text" id="reason" name="reason" class="reason">
                </div> 
            </div>

            <div class="csm-main-insert-class">
                <div class="csm-insert-btn-class">
                    <button id="insert_attendance" type="button" class="csm-insert-attendance">
                        <span class="loader-message"></span>
                        <span class="button-text"><?php echo __( 'Publish', 'cafe-sultan-management' ); ?></span>
                    </button>
                    <button id="add_attendance" type="button" class="csm-add-attendance">
                        <?php echo __( 'Clear Fields', 'cafe-sultan-management' ); ?></button>
                </div>
            </div>

            <div class="loader-message"></div>
            <div class="csm-error-message"></div>
            <div class="csm-success-message"></div>
        </table>
        <div id="csm-attendance-close-btn">X</div>
    </div>
</div>