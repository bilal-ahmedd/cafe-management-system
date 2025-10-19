<?php
/**
 * File for the attendance table in attendance ( subattendance )
 * getting attendance table in the attendance page, that will show the records and attendances according to the filters or on page load.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>
 
<div class="csm-attendance-filters csm-filters">
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    
    <form method="" action="">
        <div class="csm-filters-div">
        <input type="hidden" name="page" value="csm_attendance">
        <select id="csm-employee-filter" class="csm-employee-filter" name="employee">
            <option value="select employee" selected><?php echo __( 'Select Employee', 'cafe-sultan-management' ); ?></option>
            <?php 
            if ( !empty( $this->employee_records ) && is_array( $this->employee_records ) ) { ?>
                <?php
                foreach( $this->employee_records as $record ) {
                    if ( !empty( $record->name ) ) { 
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
        <select id="csm-attendance-filter" class="csm-attendance-filter" name="csm-attendance-filter">
            <option value="all_attendance"><?php echo __( 'Select Attendance', 'cafe-sultan-management' ); ?></option>
            <option value="present"><?php echo __( 'Present', 'cafe-sultan-management' ); ?></option>
            <option value="absent"><?php echo __( 'Absent', 'cafe-sultan-management' ); ?></option>
            <option value="leave"><?php echo __( 'On Leave', 'cafe-sultan-management' ); ?></option>
        </select>
        <select id="csm-period-filter" class="csm-period-filter" name="period">
            <option value="all_period"><?php echo __( 'Select Period', 'cafe-sultan-management' ); ?></option>
            <option value="yesterday"><?php echo __( 'Yesterday', 'cafe-sultan-management' ); ?></option>
            <option value="this_week"><?php echo __( 'This week', 'cafe-sultan-management' ); ?></option>
            <option value="last_week"><?php echo __( 'Last week', 'cafe-sultan-management' ); ?></option>
            <option value="this_month"><?php echo __( 'This month', 'cafe-sultan-management' ); ?></option>
            <option value="last_month"><?php echo __( 'Last month', 'cafe-sultan-management' ); ?></option>
            <option value="this_year"><?php echo __( 'This year', 'cafe-sultan-management' ); ?></option>
            <option value="last_year"><?php echo __( 'Last year', 'cafe-sultan-management' ); ?></option>
            <option value="custom_date"><?php echo __( 'Custom date', 'cafe-sultan-management' ); ?></option>
        </select>
        <input type="date" name="start_date" class="start-date" id="start_date" title="Start date" disabled>
        <input type="date" name="end_date" class="end-date" id="end_date" title="End date" disabled>
            

        <button class="csm-attendance-filter-btn">
            <span class="search-icon">
                <i class="dashicons dashicons-search" aria-hidden="true"></i> <?php echo __( 'Filter', 'cafe-sultan-management' ); ?>
            </span>
            <span class="csm-loader-icon" style="display:none">
                <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Filtering..', 'cafe-sultan-management' ); ?>
            </span>
        </button>

        <button type="button" id="csm-clear-filters-btn">
            <?php echo __( 'Clear Filters', 'cafe-sultan-management' ); ?>
        </button>
        </div>
    </form>
</div>
<div class="csm-attendance-filters csm-filters">
    <form method="" action="">
        <div class="csm-search-div">
            <input type="search" name="attendance_search" id="csm-attendance-search-input" value="">
            <button class="csm-attendance-search-btn">
                <span class="search-icon">
                    <i class="dashicons dashicons-search" aria-hidden="true"></i> <?php echo __( 'Search', 'cafe-sultan-management' ); ?>
                </span>
                <span class="csm-loader-icon" style="display:none">
                    <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Searching..', 'cafe-sultan-management' ); ?>
                </span>
            </button>
        </div>
    </form>
</div>

<div class="csm-div-button csm-button-div">
    <button class="csm-add-attendance-button csm-add-button"> 
        <?php echo __( 'Add Attendance', 'cafe-sultan-management' ); ?> 
    </button>
</div>

 <div class="csm-attendance-table csm-table">
    <table class="table csm-table-striped">
        <thead>
            <tr>
                <th><?php echo __( 'Employee Name', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Check In', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Check Out', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Attendance', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Leave Reason', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Advance', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Reason', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Date', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( empty( $this->attendance_records ) ) {
                require_once CSM_TEMPLATES_DIR . 'attendance/no-record-table-template.php'; 
            } else {
                
                $s_no =
                 1;
                foreach ( $this->attendance_records as $record ) {
                    
                    require CSM_TEMPLATES_DIR . 'attendance/single-attendance-row.php';
                    $s_no++;
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div id="attendance-loader-message"></div>
<div class="csm-attendance-button csm-div-button">
    <button id="load_more_btn" data-page="1" class="load-more-btn"> 
        <span class="dashicons dashicons-image-rotate" style="display:none"></span>
        <?php echo __( "Load More", "cafe-sultan-management" ); ?> 
    </button>
</div>

<div id="csm-message" style="display: none;">
    <span id="csm-message-text"></span>
    <span id="csm-message-close">&times;</span>
</div>
<div id="csm-error-message"></div>