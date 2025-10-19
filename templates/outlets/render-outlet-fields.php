<?php

/**
 * File for rendering input fields with values in the sultan outlets
 * getting this template in outlets file when rendering the fields
 */

if ( !defined( 'ABSPATH' ) ) exit;

?>
<div class="csm-form-div">
    <div class="csm-form-control">
        <label for="branch_code"> <?php echo __( 'Branch Code' , 'cafe-sultan-management' ) ?></label>
        <input type="text" id="branch_code" name="branch_code" value="<?php echo esc_attr( $branch_code ); ?>">
    </div>

    <div class="csm-form-control">
        <label for="status"><?php echo __( 'Status' , 'cafe-sultan-management' ) ?></label>
        <select id="status" name="status">
            <option value="open" <?php selected( $status, 'open' ); ?> >
                <?php echo __( 'Open' , 'cafe-sultan-management' ) ?>
            </option>
            <option value="close" <?php selected( $status, 'close' ); ?> >
                <?php echo __( 'Close' , 'cafe-sultan-management' ) ?>
            </option>
        </select>
    </div>
</div>

<div class="csm-form-div">
    <div class="csm-form-control">
        <label for="open_time">
            <?php echo __( 'Open Time' , 'cafe-sultan-management' ) ?>
        </label>
        <input type="time" id="open_time" name="open_time" value="<?php echo esc_attr( $open_time ); ?>">
    </div>

    <div class="csm-form-control">
        <label for="close_time">
            <?php echo __( 'Close Time' , 'cafe-sultan-management' ) ?> 
        </label>
        <input type="time" id="close_time" name="close_time" value="<?php echo esc_attr( $close_time ); ?>">
    </div>
</div>
<div class="csm-error-message"></div>

<div class="csm-form-div">
    <div class="csm-form-control">
        <label for="address">
            <?php echo __( 'Address' , 'cafe-sultan-management' ) ?>
        </label>
        <textarea id="address" name="address"><?php echo esc_textarea( $address ); ?></textarea>
    </div>
</div>