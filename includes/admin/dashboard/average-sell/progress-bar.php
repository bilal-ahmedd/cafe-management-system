<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Admin
 */
class Cafe_Sultan_ProgressBar_Dashboard {
    
    private static $instance = null;

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_ProgressBar_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    public function __construct() {
        add_action( 'wp_ajax_get_average_sell', [ $this, 'get_average_sell' ] );
    }
    
    /**
     * 
     * Calculate total sell 
     * &
     * showing most sell food item
     * @return void
     */
    public function get_average_sell() {
        global $wpdb;
        $day = sanitize_text_field($_POST['day']);
        $table_name = $wpdb->prefix . 'demand';
    
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT today_sell_out, food_item FROM $table_name WHERE DATE_FORMAT(STR_TO_DATE(date, '%W %e %M %Y'), '%W') = %s",
                $day
            )
        );
    
        $total_sell_out = 0;
        $most_sold_item = '';
        $most_sold_quantity = 0;
    
        foreach ($results as $row) {
            $total_sell_out += $row->today_sell_out;
            if ($row->today_sell_out > $most_sold_quantity) {
                $most_sold_quantity = $row->today_sell_out;
                $most_sold_item = $row->food_item;
            }
        }
    
        wp_send_json_success( [
            'total_sell_out' => $total_sell_out,
            'most_sold_item' => $most_sold_item,
            'most_sold_quantity' => $most_sold_quantity
        ] );
    }
    

}

Cafe_Sultan_ProgressBar_Dashboard::instance();
?>
