<?php
/**
 * File for the employee table in employee
 * getting employee table in the employee page, that will show the records and employee details.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div class="csm-employee-filters csm-filters" id="csm-employee-filters">
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    
    <form method="" action="">
        <div class="csm-filters-div">
        <input type="hidden" name="page" value="csm_employee">
        <select id="csm-status-filter" class="csm-status-filter" name="status">
            <option value="all_status"><?php echo __( 'Select Status', 'cafe-sultan-management' ); ?></option>
            <option value="active"><?php echo __( 'Active', 'cafe-sultan-management' ); ?></option>
            <option value="on-leave"><?php echo __( 'On Leave', 'cafe-sultan-management' ); ?></option>
            <option value="ex"><?php echo __( 'Ex', 'cafe-sultan-management' ); ?></option>
        </select>
        <select id="csm-salary-type-filter" class="csm-salaryr-type-filter" name="salary_type">
            <option value="all_salary_type"><?php echo __( 'Select Salary Type', 'cafe-sultan-management' ); ?></option>
            <option value="daily"><?php echo __( 'Daily', 'cafe-sultan-management' ); ?></option>
            <option value="weekly"><?php echo __( 'Weekly', 'cafe-sultan-management' ); ?></option>
            <option value="monthly"><?php echo __( 'Monthly', 'cafe-sultan-management' ); ?></option>
            <option value="comission"><?php echo __( 'Comission', 'cafe-sultan-management' ); ?></option>
        </select>
        <button class="csm-employee-filter-btn">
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
<div class="csm-employee-filters csm-filters">
    <form method="" action="">
        <div class="csm-search-div">
            <input type="search" name="employee_search" id="csm-employee-search-input" value="">
            <button class="csm-employee-search-btn">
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

<?php if ( !$is_outlet_manager ) { ?>
<div class="csm-employee-button csm-div-button csm-button-div">
    <button class="csm-add-employee-button csm-add-button"> 
        <?php echo __( 'Add Employee', 'cafe-sultan-management' ); ?> 
    </button>
</div>
<?php } ?>


 <div class="csm-employee-table csm-table">
    <table class="table csm-table-striped">
        <thead>
            <tr>
                <th><?php echo __( 'Full Name', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Phone Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'CNIC Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Designation', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Salary Type', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Salary', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( empty( $this->employee_records ) ) {
                require_once CSM_TEMPLATES_DIR . 'employee/no-record-table-template.php'; 
            } else {
                $s_no = 1;
                foreach ( $this->employee_records as $record ) {
                    
                    require CSM_TEMPLATES_DIR . 'employee/single-frontend-employee-row.php';
                    $s_no++;
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div id="employee-loader-message"></div>
<div class="csm-employee-button csm-div-button">
    <div class="pagination">
        <span class="dashicons dashicons-image-rotate" style="display:none"></span>
        <button id="prev" class="pagination-btn" data-page="1" disabled><?php echo __( 'Previous', 'cafe-sultan-management' ); ?></button>
        <button id="first" class="pagination-btn active" data-page="1">1</button>
        <input type="number" id="page-input" value="1" min="1" max="" class="csm-pagination-select">
        <button id="go-to-page"><?php echo __( 'Go', 'cafe-sultan-management' ); ?></button>
        <button id="next" class="pagination-btn" data-page="2"><?php echo __( 'Next', 'cafe-sultan-management' ); ?></button>
    </div>
</div>

<div id="csm-message" style="display: none;">
    <span id="csm-message-text"></span>
    <span id="csm-message-close">&times;</span>
</div>
<div id="csm-error-message"></div>