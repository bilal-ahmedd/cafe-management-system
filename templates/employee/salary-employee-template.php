<?php

/**
 * File for the employee salary details in salary modal box in employee
 */

 if (!defined('ABSPATH')) exit;

 ?>

<div id="csm-salary-employee-modal" class="csm-salary-employee-modal">
    <div id="csm-salary-employee-modal-form" class="csm-salary-employee-modal-form">
    <h2 class="csm-header"></h2>
    <div class="csm-employee-filters csm-filters">
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    <form method="" action="">
    <div class="csm-filters-div">
        <select id="csm-period-filter" class="csm-period-filter" name="period">
            <option value="all_period"><?php echo __( 'Select Period', 'cafe-sultan-management' ); ?></option>
            <option value="current_month"><?php echo __( 'Current Month', 'cafe-sultan-management' ); ?></option>
            <option value="last_month"><?php echo __( 'Last Month', 'cafe-sultan-management' ); ?></option>
            <option value="custom_date"><?php echo __( 'Custom Date', 'cafe-sultan-management' ); ?></option>
        </select>
        <input type="date" name="start_date" class="start-date" id="start_date" title="Start date" disabled>
        <input type="date" name="end_date" class="end-date" id="end_date" title="End date" disabled>
        <button class="csm-employee-salary-filter-btn">
            <span class="search-icon">
                <i class="dashicons dashicons-search" aria-hidden="true"></i> <?php echo __( 'Filter', 'cafe-sultan-management' ); ?>
            </span>
            <span class="csm-loader-icon" style="display:none">
                <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Filtering..', 'cafe-sultan-management' ); ?>
            </span>
        </button>
        <button type="button" id="csm-salary-clear-filters-btn">
            <?php echo __( 'Clear Filters', 'cafe-sultan-management' ); ?>
        </button>
        </div>
    </form>
</div>
        
<div class="csm-employee-salary-table">
    <h4> <?php echo __( 'Employee record(s) for the month', 'cafe-sultan-management' ); ?> </h4>

    <div class="csm-employee-salary-table-content-fetching"></div>
    <div class="csm-employee-salary-table-content">
        <div class="csm-details-row">
            <h3> <strong> <?php echo __( 'Current/Selected Month(s)', 'cafe-sultan-management' ); ?> </strong> </h3>
            <p class="month"></p>
            <p class="last-salary"></p>
            <p class="total-paid"></p>
            <button class="update-paid"> <?php echo __( "To Pay", "cafe-sultan-management" ) ?> </button>
        </div>
        <div class="csm-details-row">
            <h3> <strong> <?php echo __( 'Attendance', 'cafe-sultan-management' ); ?> </strong> </h3>
            <p class="total-day"></p>
            <p class="absent"></p>
            <p class="present"></p>
            <p class="leave"></p>
        </div>
        <div class="csm-details-row">
            <h3> <strong> <?php echo __( 'Salary Overview', 'cafe-sultan-management' ); ?> </strong> </h3>
            <p class="total-advance"> <stro</p>
            <p class="earned-salary"></p>
            <p class="total-salary"></p>
        </div>
    </div>
</div>
<div class="csm-salary-employee-table csm-table">
    <table cellpadding="10px" width="100%" id="table-data">
        <thead>
            <tr>
                <th> <?php echo __( 'Date', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Attendance', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Advance', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Reason', 'cafe-sultan-management' ); ?> </th>
            </tr>
        </thead>
        <tbody id="salary-list">
        </tbody>
    </table>
</div>
        <div id="csm-salary-employee-close-btn">X</div>
    </div>
</div>

