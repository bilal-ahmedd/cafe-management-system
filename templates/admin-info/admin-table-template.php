<?php
/**
 * File for the admin table in admin
 * getting admin table in the admin page, that will show the records and admin details.
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>

<div class="csm-admin-filters csm-filters">
    <form method="" action="">
        <div class="csm-search-div">
            <input type="search" name="admin_search" id="csm-admin-search-input" value="">
            <button class="csm-admin-search-btn">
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

 <div class="csm-admin-table csm-table">
    <table class="table csm-table-striped">
        <thead>
            <tr>
                <th><?php echo __( 'S.no', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Admin Name', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Phone Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'CNIC Number', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Address', 'cafe-sultan-management' ); ?></th>
                <th><?php echo __( 'Action', 'cafe-sultan-management' ); ?></th>
            </tr>
        </thead>
        <tbody>
            <?php
            if ( empty( $this->admin_records ) ) {
                require_once CSM_TEMPLATES_DIR . 'admin-info/no-record-table-template.php'; 
            } else {
                $s_no = 1;
                foreach ( $this->admin_records as $record ) {
                    
                    require CSM_TEMPLATES_DIR . 'admin-info/single-admin-row.php';
                    $s_no++;
                }
            }
            ?>
        </tbody>
    </table>
</div>
<div id="admin-loader-message"></div>
<div class="csm-admin-button csm-div-button">
    <button class="csm-add-admin-button csm-add-button"> 
        <?php echo __( 'Add Employee', 'cafe-sultan-management' ); ?> 
    </button>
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