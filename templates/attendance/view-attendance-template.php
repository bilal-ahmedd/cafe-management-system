<?php

/**
 * File for the attendance to view attendance records
 * getting records in the table
 */

 if ( !defined( 'ABSPATH' ) ) exit;

 ?>

<div id="csm-view-attendance-modal" class="csm-view-attendance-modal">
    <div id="csm-view-attendance-modal-form" class="csm-view-attendance-modal-form">
        <h2> <?php echo __( 'View Attendances Detail', 'cafe-sultan-management' ); ?> </h2>
        <div class=" csm-table">
            <table cellpadding="10px" width="100%" id="table-data">
                <thead>
                    <tr>
                        <th> <?php echo __( 'S.no', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Check in', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Check out', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Attendance', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Leave Reason', 'cafe-sultan-management' ); ?> </th>
                        <th> <?php echo __( 'Date', 'cafe-sultan-management' ); ?> </th>
                    </tr>
                </thead>
                <tbody id="attendance-list">
                </tbody>
            </table>
        </div>
        <div id="csm-view-attendance-close-btn">X</div>
    </div>
</div>

