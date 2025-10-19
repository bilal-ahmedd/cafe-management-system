<?php

/**
 * File for the vendor payment details in modal box
 */

 if ( !defined( 'ABSPATH' ) ) exit;

 ?>

<div id="csm-payment-vendor-modal" class="csm-payment-vendor-modal">
    <input type="text" class="vendor-id" name="vendor-id" data-vendor-id="">
    <div id="csm-payment-vendor-modal-form" class="csm-payment-vendor-modal-form">
    <h2 class="csm-header"></h2>
    <div class="csm-vendor-filters csm-filters">
    <h4><?php echo __( "Filters:" , 'cafe-sultan-management' ); ?></h4>
    <form method="" action="">
    <div class="csm-filters-div">
        <select id="csm-payment-status-filter" class="csm-payment-status-filter" name="payment_status_filter">
            <option value="all_payment_status"><?php echo __( 'Select Status', 'cafe-sultan-management' ); ?></option>
            <option value="paid"><?php echo __( 'Paid', 'cafe-sultan-management' ); ?></option>
            <option value="partial"><?php echo __( 'Partial', 'cafe-sultan-management' ); ?></option>
            <option value="unpaid"><?php echo __( 'Unpaid', 'cafe-sultan-management' ); ?></option>
        </select>

        <select id="csm-period-filter" class="csm-period-filter" name="period">
            <option value="all_period"><?php echo __( 'Select Period', 'cafe-sultan-management' ); ?></option>
            <option value="today"><?php echo __( 'Today', 'cafe-sultan-management' ); ?></option>
            <option value="yesterday"><?php echo __( 'Yesterday', 'cafe-sultan-management' ); ?></option>
            <option value="current_month"><?php echo __( 'Current Month', 'cafe-sultan-management' ); ?></option>
            <option value="last_month"><?php echo __( 'Last Month', 'cafe-sultan-management' ); ?></option>
            <option value="custom_date"><?php echo __( 'Custom Date', 'cafe-sultan-management' ); ?></option>
        </select>
        <input type="date" name="start_date" class="start-date" id="start_date" title="Start date" disabled>
        <input type="date" name="end_date" class="end-date" id="end_date" title="End date" disabled>
        <button class="csm-vendor-payment-filter-btn">
            <span class="search-icon">
                <i class="dashicons dashicons-search" aria-hidden="true"></i> <?php echo __( 'Filter', 'cafe-sultan-management' ); ?>
            </span>
            <span class="csm-loader-icon" style="display:none">
                <i class="dashicons dashicons-image-rotate" aria-hidden="true"></i> <?php echo __( 'Filtering..', 'cafe-sultan-management' ); ?>
            </span>
        </button>
        <button type="button" id="csm-payment-clear-filters-btn">
            <?php echo __( 'Clear Filters', 'cafe-sultan-management' ); ?>
        </button>
        </div>
    </form>
</div>
        
<div class="csm-vendor-payment-table">
    <h4> <?php echo __( 'Payment Status record(s) of the vendor', 'cafe-sultan-management' ); ?> </h4>

    <div class="csm-vendor-payment-table-content-fetching"></div>
    <div class="csm-vendor-payment-table-content">
        <div class="csm-details-row">
            <h3> <strong> <?php echo __( 'Payment Status', 'cafe-sultan-management' ); ?> </strong> </h3>
            <p class="paid"> <strong> <?php echo __( '', 'cafe-sultan-management' ); ?> </strong> </p>
            <p class="unpaid"> <strong> <?php echo __( '', 'cafe-sultan-management' ); ?> </strong> </p>
            <p class="partial"> <strong> <?php echo __( '', 'cafe-sultan-management' ); ?> </strong> </p>
        </div>
        <div class="csm-details-row">
            <h3> <strong> <?php echo __( 'Payment Overview', 'cafe-sultan-management' ); ?> </strong> </h3>
            <p class="total-payment"> <strong> <?php echo __( '', 'cafe-sultan-management' ); ?> </strong> </p>
        </div>
    </div>
</div>
<div class="csm-payment-vendor-table csm-table">
    <table cellpadding="10px" width="100%" id="table-data">
        <thead>
            <tr>
                <th> <?php echo __( 'Inventory Date', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Total Price', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Amount Paid', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Remaining Amount', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Payment Status', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Payment/Installments Details', 'cafe-sultan-management' ); ?> </th>
                <th> <?php echo __( 'Action', 'cafe-sultan-management' ); ?> </th>
            </tr>
        </thead>
        <tbody id="payment-list">
        </tbody>
    </table>
    <div class="modalbox-pagination">
        <span class="dashicons dashicons-image-rotate" style="display:none"></span>
        <button id="modalbox-prev" class="modalbox-pagination-btn" data-page="1" disabled><?php echo __( 'Previous', 'cafe-sultan-management' ); ?></button>
        <button id="modalbox-first" class="modalbox-pagination-btn active" data-page="1">1</button>
        <input type="number" id="modalbox-page-input" value="1" min="1" max="" class="csm-pagination-select">
        <button id="modalbox-go-to-page"><?php echo __( 'Go', 'cafe-sultan-management' ); ?></button>
        <button id="modalbox-next" class="modalbox-pagination-btn" data-page="2"><?php echo __( 'Next', 'cafe-sultan-management' ); ?></button>
    </div>
    <div class="loader-message"></div>
    <div class="csm-error-message"></div>
    <div class="csm-success-message"></div>
</div>
        <div id="csm-payment-vendor-close-btn">X</div>
    </div>
</div>

