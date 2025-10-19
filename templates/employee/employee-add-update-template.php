<?php

/**
 * File for the modalbox in employee ( subemployee )
 * getting the modal-box popup when clicking on buttons to see their content 
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div id="csm-employee-modal" class="csm-employee-modal">
    <div id="csm-employee-modal-form" class="csm-employee-modal-form" data-mode="add">
        <h1> <?php echo __( 'Add Employee Data', 'cafe-sultan-management' ); ?> </h1>
        <table cellpadding="10px" width="100%" id="table-data">
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="full_name"><?php echo __( 'Full Name', 'cafe-sultan-management' ); ?></label>
                    <input type="text" id="full_name" name="full_name">
                </div>
                <div class="csm-form-control">
                    <label for="phone_number"><?php echo __( 'Phone Number', 'cafe-sultan-management' ); ?></label>
                    <input type="text" data-inputmask="'mask': '9999-99999999'" placeholder="XXXX-XXXXXXX" maxlength = "12" id="phone_number" name="phone_number">
                </div>
                <div class="csm-form-control">
                    <label for="cnic"><?php echo __( 'CNIC Number', 'cafe-sultan-management' ); ?></label>
                    <input type="text" data-inputmask="'mask': '99999-9999999-9'"  placeholder="XXXXX-XXXXXXX-X" id="cnic" name="cnic">
                </div>
            </div>
            
            <div class="csm-form-div">
                <div class="csm-form-control"> 
                    <label for="Email_address"><?php echo __( 'Email Address', 'cafe-sultan-management' ); ?></label>
                    <input type="email" id="email_address" name="email_address">
                </div>
                <div class="csm-form-control"> 
                    <label for="designation"><?php echo __( 'Designation', 'cafe-sultan-management' ); ?></label>
                    <input type="text" id="designation" name="designation">
                </div>
            </div>

            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Marital Status"><?php echo __( 'Marital Status', 'cafe-sultan-management' ); ?></label>
                    <select name="marital_status" class="marital_status" id="marital_status">
                        <option value="select_marital_status" selected disabled> <?php echo __( 'Select Marital Status', 'cafe-sultan-management' ); ?> </option>
                        <option value="married"> <?php echo __( 'Married', 'cafe-sultan-management' ); ?> </option>
                        <option value="unmarried"> <?php echo __( 'Unmarried', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>
                <div class="csm-form-control">
                    <label for="No of Children"><?php echo __( 'No of Children', 'cafe-sultan-management' ); ?></label>
                    <input type="text" id="children_count" name="children_count" class="children_count" >
                </div>
            </div>

            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="temporary address"><?php echo __( 'Temporary Address', 'cafe-sultan-management' ); ?></label>
                    <textarea name="temporary_address" id="temporary_address"></textarea>
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="Permanent address"><?php echo __( 'Permanent Address', 'cafe-sultan-management' ); ?></label>
                    <textarea name="permanent_address" id="permanent_address"></textarea>
                </div>
            </div>

            <h3> <?php echo __( 'Job Details', 'cafe-sultan-management' ); ?> </h3>
            
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="start_time"><?php echo __( 'Start Time', 'cafe-sultan-management' ); ?></label>
                    <input type="time" class="start_time" name="start_time" id="start_time" >
                </div>
                <div class="csm-form-control">
                    <label for="off_time"><?php echo __( 'Off Time', 'cafe-sultan-management' ); ?></label>
                    <input type="time" class="off_time" name="off_time" id="off_time" >
                </div>
                <div class="csm-form-control">
                    <label for="joining_date"><?php echo __( 'Joining Date', 'cafe-sultan-management' ); ?></label>
                    <input type="date" class="joining_date" name="joining_date" id="joining_date" >
                </div>
                <div class="csm-form-control">
                    <label for="exit_date"><?php echo __( 'Exit Date', 'cafe-sultan-management' ); ?></label>
                    <input type="date" class="exit_date" name="exit_date" id="exit_date" >
                </div>
            </div>
            <div class="csm-form-div">
                <div class="csm-form-control">
                    <label for="salary_type"><?php echo __( 'Salary Type', 'cafe-sultan-management' ); ?></label>
                    <select name="salary_type" class="salary_type" id="salary_type">
                        <option value="select_salary_type" selected disabled> <?php echo __( 'Select Salary Type', 'cafe-sultan-management' ); ?> </option>
                        <option value="daily"> <?php echo __( 'Daily', 'cafe-sultan-management' ); ?> </option>
                        <option value="weekly"> <?php echo __( 'Weekly', 'cafe-sultan-management' ); ?> </option>
                        <option value="monthly"> <?php echo __( 'Monthly', 'cafe-sultan-management' ); ?> </option>
                        <option value="comission"> <?php echo __( 'Comission', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>
                <div class="csm-form-control">
                    <label for="salary"><?php echo __( 'Salary', 'cafe-sultan-management' ); ?></label>
                    <input type="number" class="salary" name="salary" id="salary">
                </div>

                <div class="csm-form-control">
                    <label for="employee_status"><?php echo __( 'Employee Status', 'cafe-sultan-management' ); ?></label>
                    <select name="employee_status" class="employee_status" id="employee_status">
                        <option value="select_employee_status" selected disabled> <?php echo __( 'Select Employee Status', 'cafe-sultan-management' ); ?> </option>
                        <option value="active"> <?php echo __( 'Active', 'cafe-sultan-management' ); ?> </option>
                        <option value="on-leave"> <?php echo __( 'On Leave', 'cafe-sultan-management' ); ?> </option>
                        <option value="ex"> <?php echo __( 'Ex', 'cafe-sultan-management' ); ?> </option>
                    </select>
                </div>
            </div>

            <div class="csm-main-insert-class">
                <div class="csm-insert-btn-class">
                    <button id="insert_employee" type="button" class="csm-insert-employee">
                        <span class="loader-message"></span>
                        <span class="button-text"><?php echo __( 'Publish', 'cafe-sultan-management' ); ?></span>
                    </button>
                    <button id="add_employee" type="button" class="csm-add-employee">
                        <?php echo __( 'Clear Fields', 'cafe-sultan-management' ); ?></button>
                </div>
            </div>

            <div class="loader-message"></div>
            <div class="csm-error-message"></div>
            <div class="csm-success-message"></div>
        </table>
        <div id="csm-employee-close-btn">X</div>
    </div>
</div>