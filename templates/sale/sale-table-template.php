<?php
/**
 * File for the sale table in sale
 * getting sale table in the sale page, that will show the records and sales according to the filters or on page load.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>
 
<div class="csm-sale-filters csm-filters">
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    
    <form method="" action="">
        <div class="csm-filters-div">
        <input type="hidden" name="page" value="csm_sale">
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

        <button class="csm-sale-filter-btn">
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
        <div class="csm-search-div">
            <input type="search" name="sale_search" id="csm-sale-search-input" value="">
            <button class="csm-sale-search-btn">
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

<div class="sale-content-structure">
    <div class="csm-sale-table csm-table">
        <table class="table csm-table-striped">
            <thead>
                <tr>
                    <th><?php echo __( 'Date', 'cafe-sultan-management' ); ?></th>
                    <th><?php echo __( 'Total Sales', 'cafe-sultan-management' ); ?></th>
                    <th><?php echo __( 'Total Price', 'cafe-sultan-management' ); ?></th>
                    <th><?php echo __( 'Total Expense', 'cafe-sultan-management' ); ?></th>
                    <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ( empty( $this->sale_records ) ) {
                    require_once CSM_TEMPLATES_DIR . 'sale/no-record-table-template.php'; 
                } else {
                    foreach ( $this->sale_records as $record ) {
                        require CSM_TEMPLATES_DIR . 'sale/single-sale-row.php';
                    }
                }
                ?>
            </tbody>
        </table>
    </div>
    <div class="csm-sale-button csm-div-button">
    <div class="pagination">
        <span class="dashicons dashicons-image-rotate" style="display:none"></span>
        <button id="prev" class="pagination-btn" data-page="1" disabled><?php echo __( 'Previous', 'cafe-sultan-management' ); ?></button>
        <button id="first" class="pagination-btn active" data-page="1">1</button>
        <input type="number" id="page-input" value="1" min="1" max="" class="csm-pagination-select">
        <button id="go-to-page"><?php echo __( 'Go', 'cafe-sultan-management' ); ?></button>
        <button id="next" class="pagination-btn" data-page="2"><?php echo __( 'Next', 'cafe-sultan-management' ); ?></button>
    </div>
    </div>

    <div class="csm-menu-items-container">
        <div class="csm-sale-heading">
            <h2> <?php echo __( 'Add sale', 'cafe-sultan-management' ); ?></h2>
            <button id="insert_sale" type="button" class="csm-insert-sale">
                
                <span class="button-text">
                    <?php echo __( 'Submit', 'cafe-sultan-management' ); ?>
                </span>
                <span class="csm-loader-icon" style="display:none">
                <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Submitting..', 'cafe-sultan-management' ); ?>
            </span>
            </button>
        </div>
        <div class="csm-add-sale-container" id="csm-add-sale-container" data-mode="add">
            <?php 
                require_once CSM_TEMPLATES_DIR . 'sale/menu-items-display-template.php';   
            ?>
        </div>
    </div>
</div>

<div id="sale-loader-message"></div>

<div id="csm-message" style="display: none;">
    <span id="csm-message-text"></span>
    <span id="csm-message-close">&times;</span>
</div>
<div id="csm-error-message" style="display: none;">
    <span id="csm-error-text"></span>
    <span id="csm-message-close">&times;</span>
</div>