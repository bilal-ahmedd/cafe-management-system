<?php
/**
 * File for the vendor table in vendor
 * getting vendor table in the vendor page, that will show the records and vendor details.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div class="csm-vendor-filters csm-filters">
    <form method="" action="">
        <div class="csm-search-div">
            <input type="search" name="vendor_search" id="csm-vendor-search-input" value="">
            <button class="csm-vendor-search-btn">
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
<?php
if ( !$is_outlet_manager ) {
?>
<div class="csm-div-button csm-button-div">
    <button class="csm-add-vendor-button csm-add-button"> 
        <?php echo __( 'Add Vendor', 'cafe-sultan-management' ); ?> 
    </button>
</div>
<?php
}?>
 <div class="csm-vendor-table csm-table">
    <table class="table csm-table-striped">
        <thead>
            <tr>
                <th><?php echo __( 'Vendor Name', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Category', 'cafe-sultan-management' ); ?></th>
                <?php
                if ( !$is_outlet_manager ) {
                ?>
                <th><?php echo __( 'Phone Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'CNIC Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Address', 'cafe-sultan-management' ); ?></th>
                <?php }
                ?>
                <th><?php echo __( 'Pending Balance', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( empty( $this->vendor_records ) ) {
                require_once CSM_TEMPLATES_DIR . 'vendor/no-record-table-template.php'; 
            } else {
                foreach ( $this->vendor_records as $record ) {
                    
                    require CSM_TEMPLATES_DIR . 'vendor/single-frontend-vendor-row.php';
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div id="vendor-loader-message"></div>
<div class="csm-vendor-button csm-div-button">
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