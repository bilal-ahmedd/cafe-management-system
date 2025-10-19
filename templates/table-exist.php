<?php

if ( !defined( 'ABSPATH' ) ) exit;

if ( !is_array( $table_names ) ) {
    $table_names = array( $table_names );
}

?>
<div class="csm-table-creation-message">
    <p class="csm-para-content"></p>
    <p class="csm-para">
        <?php 
        $tables_list = implode( ', ', array_map( 'esc_html', $table_names ) );
        echo sprintf( __( 'The following table(s) do not exist: %s. Click to create them.', 'cafe-sultan-management' ), $tables_list ); 
        ?>
        <a href="#" 
           class="create-tables-link" 
           data-action="<?php echo esc_attr( $ajax_action ); ?>" 
           data-tables='<?php echo json_encode( $table_names ); ?>'>
            <?php echo __( 'Create Tables', 'cafe-sultan-management' ); ?>
        </a>
    </p>
</div>
