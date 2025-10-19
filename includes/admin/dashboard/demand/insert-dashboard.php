<?php

if ( !defined( 'ABSPATH' ) ) exit;

if ( file_exists( CSM_INCLUDES_DIR . 'db/db.query.php' ) ) {
    require_once CSM_INCLUDES_DIR . 'db/db.query.php';
}

class Cafe_Sultan_Insert_Dashboard extends CSM_Table_Query {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Insert_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_insert_dashboard', [ $this, 'insert_dashboard'] );
    }

    /**
     * 
     * Demand Table Records Template For After Insert
     * @param mixed $index
     * @param mixed $demand
     * @return bool|string
     */
    function demand_table_insert( $index, $demand ) {
        ob_start(); ?>
        <tr>
            <td><?php echo $index + 1; ?></td>
            <td><span class="display-value"><?php echo esc_html( $demand['food_item'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['today_sell_out'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['chicken_per_piece'] . ' ' . $demand['chicken_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['ketchup_per_piece'] . ' ' . $demand['ketchup_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['mayo_per_piece'] . ' ' . $demand['mayo_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['iceberg_per_piece'] . ' ' . $demand['iceberg_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['total_chicken'] . ' ' . $demand['chicken_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['total_ketchup'] . ' ' . $demand['ketchup_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['total_mayo'] . ' ' . $demand['mayo_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['total_iceberg'] . ' ' . $demand['iceberg_per_piece_unit'] ); ?></span></td>
            <td><span class="display-value"><?php echo esc_html( $demand['date'] ); ?></span></td>
            <td>
                <button type="button" class="csm-edit-demand" data-demand-id="<?php echo esc_attr($demand['id']); ?>"> <i class="fa fa-pencil" aria-hidden="true"></i> </button>
                <button type="button" class="csm-remove-demand" data-demand-id="<?php echo esc_attr($demand['id']); ?>"> <i class="fa fa-trash" aria-hidden="true"></i> </button>
            </td>
        </tr>
        <?php
        return ob_get_clean();
    }
    

    /**
     * Insert Options for dashboard (subdashboard)
     */
    public function insert_dashboard() {
        
        if ( isset( $_POST['food_item'], $_POST['total_sell_out'], $_POST['chicken_per_piece'], $_POST['chicken_per_piece_unit'], $_POST['total_chicken'] ) ) {
            
            $food_item = sanitize_text_field( $_POST['food_item'] );
            $total_sell_out = intval( $_POST['total_sell_out'] );
            $chicken_per_piece = intval( $_POST['chicken_per_piece'] );
            $chicken_per_piece_unit = sanitize_text_field( $_POST['chicken_per_piece_unit'] );
            $total_chicken = floatval( $_POST['total_chicken'] );
            $ketchup_per_piece = intval( $_POST['ketchup_per_piece'] );
            $ketchup_per_piece_unit = sanitize_text_field( $_POST['ketchup_per_piece_unit'] );
            $total_ketchup = floatval( $_POST['total_ketchup'] );
            $mayo_per_piece = intval( $_POST['mayo_per_piece'] );
            $mayo_per_piece_unit = sanitize_text_field( $_POST['mayo_per_piece_unit'] );
            $total_mayo = floatval( $_POST['total_mayo'] );
            $iceberg_per_piece = intval( $_POST['iceberg_per_piece'] );
            $iceberg_per_piece_unit = sanitize_text_field( $_POST['iceberg_per_piece_unit'] );
            $total_iceberg = floatval( $_POST['total_iceberg'] );

            global $wpdb;
            $table_name = $wpdb->prefix . 'csm_demand';

            $existing_dashboard = $wpdb->get_row( $wpdb->prepare(
                "SELECT * FROM $table_name WHERE food_item = %s AND today_sell_out = %d AND chicken_per_piece = %d AND chicken_per_piece_unit = %s AND total_chicken = %f",
                $food_item, $total_sell_out, $chicken_per_piece, $chicken_per_piece_unit, $total_chicken
            ));

            if ( is_null( $existing_dashboard ) ) {
                $demand_data = [
                        'food_item' => $food_item,
                        'today_sell_out' => $total_sell_out,
                        'chicken_per_piece' => $chicken_per_piece,
                        'chicken_per_piece_unit' => $chicken_per_piece_unit,
                        'ketchup_per_piece' => $ketchup_per_piece,
                        'ketchup_per_piece_unit' => $ketchup_per_piece_unit,
                        'total_ketchup' => $total_ketchup,
                        'mayo_per_piece' => $mayo_per_piece,
                        'mayo_per_piece_unit' => $mayo_per_piece_unit,
                        'total_mayo' => $total_mayo,
                        'iceberg_per_piece' => $iceberg_per_piece,
                        'iceberg_per_piece_unit' => $iceberg_per_piece_unit,
                        'total_iceberg' => $total_iceberg,
                        'total_chicken' => $total_chicken,
                        'date' => date( 'l j F Y' ) 
                ];

                $result = $this->csm_db_insert( 'csm_demand', $demand_data );

                $new_id = $wpdb->insert_id;

                $new_record = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM $table_name WHERE id = %d", $new_id ), ARRAY_A );

                $row_index = $wpdb->get_var( "SELECT COUNT(*) FROM $table_name" ) - 1;
                $html_row = $this->demand_table_insert( $row_index, $new_record );

                wp_send_json_success( 
                    [ 
                        'message' => 'Demand record added successfully.', 
                        'html_row' => $html_row 
                    ]
                );
            }
        }
    }

}

Cafe_Sultan_Insert_Dashboard::instance();
