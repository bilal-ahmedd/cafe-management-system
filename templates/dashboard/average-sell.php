<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_AverageSell_Modalbox
 */
class Cafe_Sultan_AverageSell_Modalbox {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_AverageSell_Modalbox  ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    /**
     *  Demand Table HTML
     */
    public function render_average_sell_table() {
        global $wpdb;
        $current_user = wp_get_current_user();
        $user_role = $current_user->roles[0];
    
        $outlets = $wpdb->get_results(
            "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'sultan_outlets' AND post_status = 'publish'"
        );
    
        $menu_table = $wpdb->prefix . 'csm_menu';
        $menu_items = $wpdb->get_results( "SELECT * FROM $menu_table" );
    
        $user_id = $current_user->ID;
        $assigned_outlet = get_user_meta( $user_id, 'outlet', true );

        $gross_sale = 0;
        $total_sell = 0;
    
        if ( $user_role === 'administrator' ) {

            $gross_sale = $wpdb->get_var( "SELECT SUM(total_amount) FROM {$wpdb->prefix}csm_order" );
            $total_sell = $wpdb->get_var( "SELECT COUNT(*) FROM {$wpdb->prefix}csm_order" );

            $top_food_items = $wpdb->get_results(
                "SELECT food_name, COUNT(*) as total_sold 
                 FROM {$wpdb->prefix}csm_order_items 
                 GROUP BY food_name 
                 ORDER BY total_sold DESC 
                 LIMIT 3"
            );

            $outlet_sales_query = "1=1";

        } elseif ( $user_role === 'outlet_manager' && !empty( $assigned_outlet ) ) {
            
            $gross_sale = $wpdb->get_var($wpdb->prepare(
                "SELECT SUM(total_amount) FROM {$wpdb->prefix}csm_order WHERE post_id = %d",
                $assigned_outlet
            ));

            $total_sell = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM {$wpdb->prefix}csm_order WHERE post_id = %d",
                $assigned_outlet
            ));

            $top_food_items = $wpdb->get_results(
                $wpdb->prepare(
                    "SELECT food_name, COUNT(*) as total_sold 
                     FROM {$wpdb->prefix}csm_order_items 
                     WHERE outlet_id = %d 
                     GROUP BY food_name 
                     ORDER BY total_sold DESC 
                     LIMIT 3",
                    $assigned_outlet
                )
            );
            $outlet_sales_query = $wpdb->prepare( "post_id = %d", $assigned_outlet );
        } else {
            $top_food_items = [];
        }

        $weekly_sales = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT WEEK(STR_TO_DATE(date, '%W %e %M %Y'), 1) as week, SUM(total_amount) as total_sales
                FROM {$wpdb->prefix}csm_order
                WHERE $outlet_sales_query 
                AND YEAR(STR_TO_DATE(date, '%W %e %M %Y')) = YEAR(CURDATE())
                GROUP BY WEEK(STR_TO_DATE(date, '%W %e %M %Y'), 1);"
            )
        );
    
        $monthly_sales = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT MONTHNAME(STR_TO_DATE(date, '%W %e %M %Y')) as month_name, MONTH(STR_TO_DATE(date, '%W %e %M %Y')) as month, SUM(total_amount) as total_sales
                FROM {$wpdb->prefix}csm_order
                WHERE $outlet_sales_query 
                AND YEAR(STR_TO_DATE(date, '%W %e %M %Y')) = YEAR(CURDATE())
                GROUP BY MONTH(STR_TO_DATE(date, '%W %e %M %Y'));"
            )
        );
    
        $yearly_sales = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT YEAR(STR_TO_DATE(date, '%W %e %M %Y')) as year, SUM(total_amount) as total_sales
                FROM {$wpdb->prefix}csm_order
                WHERE $outlet_sales_query 
                GROUP BY YEAR(STR_TO_DATE(date, '%W %e %M %Y'));"
            )
        );

        wp_localize_script('csm-average-sell', 'csmAverageSellData', [
            'weeklySales' => $weekly_sales,
            'monthlySales' => $monthly_sales,
            'yearlySales' => $yearly_sales,
        ]);
    
        ?>
        <div id="average-sell" class="tab-content">
            <div class="csm-average-header">
                <h3><?php echo __( "Average Sell" , CSM_TEXT_DOMAIN ); ?></h3>
            </div>
    
            <div class="csm-average-filters">
                <h4><?php echo __( "Filters:" , CSM_TEXT_DOMAIN ); ?></h4>
    
                <?php if ( $user_role === 'administrator' ) { ?>
                    <select id="csm-outlet-filter" class="csm-outlet-filter">
                        <option value="all_outlets"><?php echo __( 'All Outlets', CSM_TEXT_DOMAIN ); ?></option>
                        <?php if ( !empty( $outlets ) ) { ?>
                            <?php foreach ( $outlets as $outlet ) { ?>
                                <option value="<?php echo esc_attr( $outlet->ID ); ?>">
                                    <?php echo esc_html( $outlet->post_title ); ?>
                                </option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value=""><?php echo __( 'No Outlets Available', CSM_TEXT_DOMAIN ); ?></option>
                        <?php } ?>
                    </select>

                <?php } elseif ( $user_role === 'outlet_manager' && !empty($assigned_outlet) ) { ?>

                    <select id="csm-outlet-filter" class="csm-outlet-filter" disabled >
                        <option value="<?php echo esc_attr( $assigned_outlet ); ?>" selected>
                            <?php echo esc_html( get_the_title( $assigned_outlet ) ); ?>
                        </option>
                    </select>

                <?php } ?>

                <div class="csm-time-select">
                    <select id="csm-time-filter" class="csm-time-filter">
                        <option value="all_time"><?php echo __( 'All Time', CSM_TEXT_DOMAIN ); ?></option>
                        <option value="this_week"><?php echo __( 'This Week', CSM_TEXT_DOMAIN ); ?></option>
                        <option value="last_week"><?php echo __( 'Last Week', CSM_TEXT_DOMAIN ); ?></option>
                        <option value="current_month"><?php echo __( 'Current Month', CSM_TEXT_DOMAIN ); ?></option>
                        <option value="last_month"><?php echo __( 'Last Month', CSM_TEXT_DOMAIN ); ?></option>
                        <option value="custom"><?php echo __( 'Custom', CSM_TEXT_DOMAIN ); ?></option>
                    </select>
                    <div id="custom-date-fields" class="custom-date-fields" style="display:none;">
                        <input type="date" id="csm-start-date" placeholder="Start Date">
                        <input type="date" id="csm-end-date" placeholder="End Date">
                    </div>
                </div>
    
                <div class="menu-select">
                    <select id="menu-filter" class="menu-filter" style="width: 100%;">
                        <option value="all_outlets"><?php echo __( 'All Menu Items', CSM_TEXT_DOMAIN ); ?></option>
                        <?php if ( !empty( $menu_items ) ) { ?>
                            <?php foreach ( $menu_items as $item ) { ?>
                                <option value="<?php echo esc_attr( $item->id ); ?>">
                                    <?php echo esc_html( $item->food_name ); ?>
                                </option>
                            <?php } ?>
                        <?php } else { ?>
                            <option value=""><?php echo __( 'No Menu Items Available', CSM_TEXT_DOMAIN ); ?></option>
                        <?php } ?>
                    </select>
                </div>
    
                <button id="csm-average-filter-btn"><?php echo __( 'Filter', CSM_TEXT_DOMAIN ); ?></button>
            </div>

            <div class="csm-average-widgets">
                <div class="widget">
                    <span><?php echo __( "Gross Sale:", CSM_TEXT_DOMAIN ) ?> </span>
                    <p><?php echo "Rs. " . number_format( $gross_sale ?? 0 , 2 ); ?></p>
                </div>
                <div class="widget">
                    <span><?php echo __( "Total Sale:", CSM_TEXT_DOMAIN ) ?> </span>
                    <p><?php echo number_format( $total_sell, 0 ); ?></p>
                </div>
                <div class="widget">
                    <span><?php echo __( "Total Expense:", CSM_TEXT_DOMAIN ) ?> </span>
                    <p><?php echo number_format(  0 ); ?></p>
                </div>
                <div class="widget">
                    <?php
                    if ( !empty( $top_food_items ) ) {
                    ?>
                        <span><?php echo __( "Top 3 Food Items Sold:", CSM_TEXT_DOMAIN ); ?></span>

                        <div class="top-food-items-header">
                            <h4 class="header-food-item"><?php echo __( "Food Item", CSM_TEXT_DOMAIN ); ?></h4>
                            <h4 class="header-quantity-sold"><?php echo __( "Sold", CSM_TEXT_DOMAIN ); ?></h4>
                        </div>

                        <ul class="top-food-items-list">
                            <?php
                            foreach ( $top_food_items as $item ) {
                            ?>
                                <li>
                                    <p class="food-item-name"><?php echo esc_html( $item->food_name ); ?></p>
                                    <p class="food-item-quantity"><?php echo number_format( $item->total_sold, 0 ); ?></p>
                                </li>
                            <?php
                            }
                            ?>
                        </ul>
                    <?php
                    } else {
                    ?>
                        <span><?php echo __( "Top 3 Food Items Sold:", CSM_TEXT_DOMAIN ); ?></span>

                        <ul class="top-food-items-list">
                            <span><?php echo __( '-', CSM_TEXT_DOMAIN ); ?></span>
                        </ul>
                    <?php
                    }
                    ?>
                </div>

            </div>

            <div class="csm-dashboard-graph">
                <canvas id="averageSellChart" width="400" height="200"></canvas>
            </div>
        </div>
    
        <?php
    }
    
}

Cafe_Sultan_AverageSell_Modalbox::instance();