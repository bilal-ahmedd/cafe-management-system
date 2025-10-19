<?php

/**
 * Template for the outlet select box.
 *
 * @param string $title The title to display on the left side of the select box.
 * @param array  $outlets The array of outlet objects to populate the select box options.
 * @param int    $selected_outlet The ID of the selected outlet (if any).
 * @param bool   $is_admin If the current user is an admin.
 */

if ( !defined( 'ABSPATH' ) ) exit;

if (isset($_GET['outlet'] ) ) {
    $selected_outlet = intval( $_GET['outlet'] );
}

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
?>

<?php if ( !$is_outlet_manager && !$is_outlet_admin ) { ?>
    <div class="csm-outlet-select-wrapper">
        <h2 class="csm-outlet-title"><?php echo __( 'Outlet', 'cafe-sultan-management' ); ?>:</h2>
        <select id="csm-outlet-select" class="csm-outlet-select" name="outlet">
            <?php if ( !empty( $outlets ) && is_array( $outlets ) ) { ?>
                <?php foreach ( $outlets as $outlet ) { ?>
                    <option value="<?php echo esc_attr( $outlet->ID ); ?>" <?php selected( $selected_outlet, $outlet->ID ); ?>>
                        <?php echo esc_html( $outlet->post_title ); ?>
                    </option>
                <?php } ?>
            <?php } else { ?>
                <option value=""><?php echo __( 'No Outlets Available', 'cafe-sultan-management' ); ?></option>
            <?php } ?>
        </select>
    </div>
<?php }  else {
    ?>
    <input type="hidden" value="<?php echo $outlet_id ?>" id="csm-outlet-select" >
<?php }

