<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Filter_Dashboard
 */
class Cafe_Sultan_Filter_Dashboard {
    
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Filter_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_filter_demand_records', [ $this, 'filter_demand_records'] );
    }

    /**
     * Insert Options for dashboard (subdashboard)
     */
    public function filter_demand_records() {
        global $wpdb;
        $selected_date = sanitize_text_field( $_POST['date'] );
        $demand_table = $wpdb->prefix . 'csm_demand';
    
        if ( $selected_date === 'all' ) {
           
            $date_query = "SELECT * FROM $demand_table";
        } else {
            
            $date_query = $wpdb->prepare("
                SELECT *
                FROM $demand_table
                WHERE DATE_FORMAT(STR_TO_DATE(date, '%W %e %M %Y'), '%W') = %s
            ", $selected_date );
        }
    
        $results = $wpdb->get_results( $date_query );
    
        if ( $results ) {
            foreach ( $results as $index => $row ) {
                echo '<tr>';
                echo '<td>' . ($index + 1) . '</td>';
                echo '<td>' . esc_html( $row->food_item ) . '</td>';
                echo '<td>' . esc_html( $row->today_sell_out ) . '</td>';
                echo '<td>' . esc_html( $row->chicken_per_piece ) . " " . esc_html( $row->chicken_per_piece_unit )  . '</td>';
                echo '<td>' . esc_html( $row->ketchup_per_piece ) . " " . esc_html( $row->ketchup_per_piece_unit )  . '</td>';
                echo '<td>' . esc_html( $row->mayo_per_piece ) . " " . esc_html( $row->mayo_per_piece_unit )  . '</td>';
                echo '<td>' . esc_html( $row->iceberg_per_piece ) . " " . esc_html( $row->iceberg_per_piece_unit )  . '</td>';
                echo '<td>' . esc_html( $row->total_chicken ) . " kg" . '</td>';
                echo '<td>' . esc_html( $row->total_ketchup ) . " kg" . '</td>';
                echo '<td>' . esc_html( $row->total_mayo ) . " kg" . '</td>';
                echo '<td>' . esc_html( $row->total_iceberg ) . " kg" . '</td>';
                echo '<td>' . esc_html( $row->date ) . '</td>';
                echo '<td>
                <button class="csm-edit-demand" data-demand-id="' . esc_attr( $row->id ) . '"> <i class="fa fa-pencil" aria-hidden="true"></i> </button>
                <button class="csm-remove-demand" data-demand-id="' . esc_attr( $row->id ) . '"><i class="fa fa-trash" aria-hidden="true"></i> </button>
                </td>';
                echo '</tr>';
            }
        } else {
            echo '<tr><td colspan="13">' . __( "No records found", CSM_TEXT_DOMAIN ) . '</td></tr>';
        }
    
        wp_die();
    }
    

}

Cafe_Sultan_Filter_Dashboard::instance();
