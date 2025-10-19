<?php
/**
 * File for the expense table in daily inventory
 * getting inventory table in the daily inventory page, that will show the records and inventory details.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div class="csm-expense-filters csm-filters" id="csm-expense-filters" data-json="<?php echo esc_attr($this->data_json); ?>" >
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    
    <form method="" action="">
        <div class="csm-filters-div">
        <input type="hidden" name="page" value="csm_daily_expense">
        <select id="csm-category-filter" class="csm-category-filter" name="category">
            <option value="all_category"><?php echo __( 'Select Category', 'cafe-sultan-management' ); ?></option>
            <?php 
            if ( !empty( $this->category_records ) && is_array( $this->category_records ) ) { ?>
                <?php
                $unique_categories = [];
                foreach( $this->category_records as $record ) {
                    if ( !empty( $record->item_category ) ) { 
                    ?>
                        <option value="<?php echo esc_attr( $record->id ); ?>">
                            <?php echo esc_html( $record->item_category ); ?>
                        </option>
                        <?php
                    }
                }  
            } else { ?>
                <option value=""><?php echo __( 'No Categories Available', 'cafe-sultan-management' ); ?></option>
            <?php } ?>
        </select>
        <select id="csm-vendor-type-filter" class="csm-vendor-type-filter vendor_type" name="vendor_type">
            <option value="all_vendor_type"><?php echo __( 'Select Vendor Type', 'cafe-sultan-management' ); ?></option>
            <option value="vendor"><?php echo __( 'Vendor', 'cafe-sultan-management' ); ?></option>
            <option value="employee"><?php echo __( 'Employee', 'cafe-sultan-management' ); ?></option>
            <option value="admin"><?php echo __( 'Admin', 'cafe-sultan-management' ); ?></option>
        </select>
        <select id="csm-vendor-filter" class="csm-vendor-filter vendor" name="vendor">
            <option value="all_vendor"><?php echo __( 'Select Vendor', 'cafe-sultan-management' ); ?></option>
        </select>
        <select id="csm-period-filter" class="csm-period-filter" name="period">
            <option value="all_period"><?php echo __( 'Select Period', 'cafe-sultan-management' ); ?></option>
            <option value="today"><?php echo __( 'Today', 'cafe-sultan-management' ); ?></option>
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

        <button class="csm-expense-filter-btn">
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
<div class="csm-expense-filters csm-filters" id="csm-expense-filters">
    <form method="" action="">
        <div class="csm-expense-search-div csm-search-div">
            <input type="search" name="expense_search" id="csm-expense-search-input" value="">
            <button class="csm-expense-search-btn">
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

<div class="record-view-style">
    <div class="total-expense-count">
        <p> 
            <strong> <?php echo __( "Total Expense: Rs.", "cafe-sultan-management" ); ?></strong>
            <?php echo esc_html( !empty( $this->total_expense_count ) ? $this->total_expense_count : 0 ); ?>
        </p>
    </div>
    <div class="csm-button-div">
        <button class="csm-inventory-item-button"> 
            <?php echo __( 'Items', 'cafe-sultan-management' ); ?> 
        </button>
        <button class="csm-add-expense-button csm-add-button" data-item-field="<?php echo esc_attr( wp_json_encode( $this->item_records ) ); ?>" > 
            <?php echo __( 'Add Inventory', 'cafe-sultan-management' ); ?> 
        </button>
    </div>

    <span class="dashicons dashicons-grid-view" title="grid view" active></span>
    <span class="dashicons dashicons-list-view" title="list view" ></span>
</div>

 <div class="csm-expense-table csm-table" id="expenseTable">
    <table class="table csm-table-striped">
        <thead>
            <tr>
                <th><?php echo __( 'S.no', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Vendor', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Vendor Type', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Category', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Total Price', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Delivery Charges', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Date', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( empty( $this->expense_records ) ) {
                require_once CSM_TEMPLATES_DIR . 'daily-inventory/no-record-table-template.php'; 
            } else {
                $s_no = 1;
                foreach ( $this->expense_records as $record ) {
                    
                    require CSM_TEMPLATES_DIR . 'daily-inventory/single-daily-inventory-row.php';
                    $s_no++;
                }
            }
            ?>
        </tbody>
    </table>
</div>

<div class="csm-expense-grid" id="expenseGrid">
    <?php
        if ( empty( $this->expense_records ) ) {
            require_once CSM_TEMPLATES_DIR . 'daily-inventory/no-record-grid-template.php'; 
        } else {
            $s_no = 1;
            foreach ( $this->expense_records as $record ) {
                require CSM_TEMPLATES_DIR . 'daily-inventory/single-grid-view-template.php';
                $s_no++;
            }
        }
    ?>
</div>
<div id="expense-loader-message"></div>
<div class="csm-expense-button csm-div-button">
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