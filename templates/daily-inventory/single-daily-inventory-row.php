<?php
/**
 * Display single employee row(s)
 */

 if ( !defined( 'ABSPATH' ) ) exit;

?>
<tr>
    <td><?php echo esc_html( $s_no ); ?></td>
    <td>
        <?php
            if ( class_exists( 'Cafe_Sultan_Daily_Expenses' ) ) {
                $vendor_name = Cafe_Sultan_Daily_Expenses::instance()->get_vendor_name( $record->vendor_type, $record->vendor );
            } elseif ( class_exists( 'Cafe_Sultan_Frontend_Inventory' ) ) {
                $vendor_name = Cafe_Sultan_Frontend_Inventory::instance()->get_vendor_name( $record->vendor_type, $record->vendor );
            }
        ?>
        <span class="display-value" data-vendor-id="<?php echo esc_attr( $record->vendor ); ?>">
            <?php echo esc_html( $vendor_name ); ?>
        </span>

    </td>
    <td>
        <span class="display-value">
        <?php echo esc_html( $record->vendor_type ); ?>
        </span>
    </td>
    <td>
        <span class="display-value" data-category-id="<?php echo $record->category ?>">
        <?php 
            if ( !empty( $this->category_records ) && is_array( $this->category_records ) ) {
                foreach ( $this->category_records as $category ) {
                    if ( $category->id == $record->category ) {
                        echo esc_html( $category->item_category );
                    }
                }
            } else {
                echo esc_html( '--' );
            }
            ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->total_price ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->delivery_charges ); ?>
        </span>
    </td>
    <td>
        <span class="display-value">
            <?php echo esc_html( $record->date ) ?>
        </span>
    </td>
    <td data-expense="<?php echo esc_attr( $record->inventory ); ?>">
    <?php
        $current_date = date( 'l j F Y' );
        $not_editable = $record->date !== $current_date;

        if ( ( $is_outlet_manager ) && $not_editable ) { ?>
            <button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
            </button>
            <button type="button" class="csm-edit-expense csm-button csm-edit-button <?php echo $not_editable ? "csm-disabled" : "" ?>" data-expense-id="<?php echo esc_html( $record->id ); ?>" disabled>
                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
            </button>
            <button type="button" class="csm-remove-expense csm-button csm-remove-button <?php echo $not_editable ? "csm-disabled" : "" ?>" data-expense-id="<?php echo esc_html( $record->id ); ?>" disabled>
                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
            </button>
        <?php 
        } else {
        ?>
            <button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
            </button>
            <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
            </button>
            <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="<?php echo esc_html( $record->id ); ?>">
                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
            </button>
        <?php
        }
        ?>
    </td>
</tr>