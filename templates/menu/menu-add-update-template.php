<?php

/**
 * File for custom post type meta box template
 */

if ( !defined( 'ABSPATH' ) ) exit;

$columns = [ 'ID', 'post_title' ];
$param = [
    [
        'field' => 'post_type',
        'value' => 'sultan_outlets',
        'operator' => '=',
        'type' => '%s'
    ],
    [
        'field' => 'post_status',
        'value' => 'publish',
        'operator' => '=',
        'type' => '%s'
    ],
    [
        'field' => 'post_title',
        'value' => 'testing',
        'operator' => '!=',
        'type' => '%s'
    ],
];

$outlets = $this->csm_db_query( 'select', 'posts', $param , $columns );

$this->user = wp_get_current_user();
$is_outlet_manager = in_array('outlet_manager', (array) $this->user->roles);
$is_outlet_admin = in_array('outlet_admin', (array) $this->user->roles);
$input_outlet_id = get_user_meta($this->user->ID, 'outlet', true);
?>

<table cellpadding="10px" width="100%" id="table-data">
    <div class="csm-form-div">
        <?php if ( !$is_outlet_manager && !$is_outlet_admin ) { ?>
        <div class="csm-form-control">
            <label for="select_outlet"><?php echo __('Select Outlet', 'cafe-sultan-management'); ?></label>
            <select id="" class="csm-outlet-select" name="outlet_id">
            <option value="" disabled selected><?php echo __( 'Select Outlet', 'cafe-sultan-management' ); ?></option>
            <?php if ( !empty( $outlets ) && is_array( $outlets ) ) { ?>
                <?php foreach ( $outlets as $outlet ) { 
                    $selected =  $outlet_id == $outlet->ID ? 'selected' : "" ?>
                    <option value="<?php echo esc_attr( $outlet->ID ); ?>" <?php echo  $selected; ?>>
                        <?php echo esc_html( $outlet->post_title ); ?>
                    </option>
                <?php } ?>
            <?php } else { ?>
                <option value=""><?php echo __( 'No Outlets Available', 'cafe-sultan-management' ); ?></option>
            <?php } ?>
        </select>
        </div>
        <?php } else {
        ?>
        <input type="hidden" name="outlet_id" value="<?php echo esc_attr( $input_outlet_id ); ?>" />
        <?php
        } ?>
        <div class="csm-form-control">
            <label for="category"><?php echo __('Category', 'cafe-sultan-management'); ?></label>
            <select name="category" class="category" id="category">
                <option value="" disabled <?php echo empty( $category ) ? 'selected' : ''; ?>><?php echo __('Select Category', 'cafe-sultan-management'); ?></option>
                <?php
                    $categories = get_terms( array(
                        'taxonomy' => 'menu_category',
                        'hide_empty' => false,
                    ) );

                    if ( !empty( $categories ) && is_array( $categories ) ) {
                        foreach ( $categories as $category_record ) {
                            $selected = ( $category === $category_record->slug ) ? 'selected' : '';
                            ?>
                            <option value="<?php echo esc_attr( $category_record->slug ); ?>" <?php echo $selected; ?>>
                                <?php echo esc_html( $category_record->name ); ?>
                            </option>
                            <?php
                        }
                    }
                ?>
                <option value="other"><?php echo __('Other', 'cafe-sultan-management'); ?></option>
            </select>
        </div>
        <div class="csm-form-control" id="custom-category-hide">
            <label for="Category"><?php echo __( 'Add Custom Category', 'cafe-sultan-management' ); ?></label>
            <input type="text" id="custom_category" name="custom_category" disabled>
        </div>
    </div>

    <div class="csm-form-div">
        <div class="csm-form-control">
            <label for="food_price"><?php echo __('Food Price', 'cafe-sultan-management'); ?></label>
            <input type="number" id="food_price" name="food_price" value="<?php echo isset( $food_price ) ? esc_attr( $food_price ) : ''; ?>">
        </div>
        <div class="csm-form-control">
            <label for="Status"><?php echo __( 'Status', 'cafe-sultan-management' ); ?></label>
            <select name="status" class="status" id="status">
                <option value="in-stock" <?php echo ( isset( $status ) && $status === 'in-stock' ) ? 'selected' : ''; ?>><?php echo __('In Stock', 'cafe-sultan-management'); ?></option>
                <option value="out-of-stock" <?php echo ( isset( $status ) && $status === 'out-of-stock' ) ? 'selected' : ''; ?>><?php echo __('Out of Stock', 'cafe-sultan-management'); ?></option>
            </select>
        </div>

    </div>

    <div id="csm-ingredients-container">
    <?php if (!empty($ingredients)) {
        foreach ($ingredients as $ingredient) { ?>
            <div class="csm-form-div ingredient-item">
                <div class="csm-form-control">
                    <label><?php echo __('Ingredient', 'cafe-sultan-management'); ?></label>
                    <input type="text" class="ingredient" name="ingredient[]" value="<?php echo esc_attr($ingredient->ingredient_name); ?>">
                </div>
                <div class="csm-form-control">
                    <label><?php echo __('Quantity', 'cafe-sultan-management'); ?></label>
                    <div class="csm-input-group">
                        <input type="number" name="ingredient_qty[]" value="<?php echo esc_attr($ingredient->ingredient_qty); ?>">
                        <select name="ingredient_unit[]">
                            <option value="gm" <?php selected($ingredient->ingredient_unit, 'gm'); ?>><?php echo __('Gm', 'cafe-sultan-management'); ?></option>
                            <option value="kg" <?php selected($ingredient->ingredient_unit, 'kg'); ?>><?php echo __('Kg', 'cafe-sultan-management'); ?></option>
                            <option value="item" <?php selected($ingredient->ingredient_unit, 'item'); ?>><?php echo __('Item', 'cafe-sultan-management'); ?></option>
                        </select>
                    </div>
                </div>
                <button class="remove_ingredient" type="button" data-ingredient-id="<?php echo $ingredient->id; ?>">
                    <span class="dashicons dashicons-trash"></span>
                </button>
            </div>
        <?php }
        } else { ?>
            <div class="csm-form-div ingredient-item">
                <div class="csm-form-control">
                    <label><?php echo __('Ingredient', 'cafe-sultan-management'); ?></label>
                    <input type="text" class="ingredient" name="ingredient[]">
                </div>
                <div class="csm-form-control">
                    <label><?php echo __('Quantity', 'cafe-sultan-management'); ?></label>
                    <div class="csm-input-group">
                        <input type="number" name="ingredient_qty[]">
                        <select name="ingredient_unit[]">
                            <option value="gm"><?php echo __('Gm', 'cafe-sultan-management'); ?></option>
                            <option value="kg"><?php echo __('Kg', 'cafe-sultan-management'); ?></option>
                            <option value="item"><?php echo __('Item', 'cafe-sultan-management'); ?></option>
                        </select>
                    </div>
                </div>
                <button class="remove_ingredient" type="button" data-ingredient-id="0"><span class="dashicons dashicons-trash"></span></button>
            </div>
        <?php } ?>
    </div>

    <div class="csm-main-insert-class">
        <div class="csm-insert-btn-class">
            <button id="csm_add_ingredient" type="button" class="csm-add-ingredient-fields">
                <?php echo __( 'Add Ingredient', 'cafe-sultan-management' ); ?></button>
        </div>
        <div class="csm-insert-checkbox">
            <input type="checkbox" id="dine_in" name="dine_in" value="dinein" <?php echo  ( isset( $tags ) && $tags === 'dinein' ) ? 'checked' : ''; ?>>
            <label for="dine_in"><?php echo __( 'Dine in', 'cafe-sultan-management' ); ?></label>
        </div>
    </div>

    <div class="loader-message"></div>
    <div class="csm-error-message"></div>
    <div class="csm-success-message"></div>
</table>