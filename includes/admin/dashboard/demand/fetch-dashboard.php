<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Fetch_Dashboard
 */
class Cafe_Sultan_Fetch_Dashboard {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Fetch_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_fetch_demand_records', [ $this, 'fetch_demand_records'] );
    }

    /**
     * 
     * Demand Table Records Template Fetching 
     * @param mixed $index
     * @param mixed $demand
     * @return bool|string
     */
    public function demand_table_template($index, $demand) {
        ob_start(); ?>
        <tr>
            <td><?php echo $index + 1; ?></td>
            <td><span class="display-value"><?php echo $demand->food_item; ?></span></td>
            <td><span class="display-value"><?php echo $demand->today_sell_out; ?></span></td>
            <td><span class="display-value"><?php echo $demand->chicken_per_piece . ' ' . $demand->chicken_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->ketchup_per_piece . ' ' . $demand->ketchup_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->mayo_per_piece . ' ' . $demand->mayo_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->iceberg_per_piece . ' ' . $demand->iceberg_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->total_chicken . ' ' . $demand->chicken_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->total_ketchup . ' ' . $demand->ketchup_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->total_mayo . ' ' . $demand->mayo_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->total_iceberg . ' ' . $demand->iceberg_per_piece_unit; ?></span></td>
            <td><span class="display-value"><?php echo $demand->date; ?></span></td>
            <td>
                <button type="button" class="csm-edit-demand" data-demand-id="<?php echo $demand->id; ?>"> <i class="fa fa-pencil" aria-hidden="true"></i> </button>
                <button type="button" class="csm-remove-demand" data-demand-id="<?php echo $demand->id; ?>"> <i class="fa fa-trash" aria-hidden="true"></i> </button>
            </td>
        </tr>
        <?php
        return ob_get_clean();
    }

    /**
     * Insert Options for dashboard (subdashboard)
     */
    public function fetch_demand_records() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_demand';
        $demand_records = $wpdb->get_results( "SELECT * FROM $table_name" );
        
        $html_rows = [];
        foreach ( $demand_records as $index => $demand ) {
            $html_rows[] = $this->demand_table_template( $index, $demand );
        }
    
        wp_send_json( $html_rows );
    }
    
}

Cafe_Sultan_Fetch_Dashboard::instance();
