<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Overview
 */
class Cafe_Sultan_Overview {
    
    private static $instance = null;

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Overview ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }
    
    /**
     *  Overview HTML Content
     */
    public function render_overview_content() {

        $current_user = wp_get_current_user();
        global $wpdb;
    
        $is_admin = in_array( 'administrator', (array) $current_user->roles );
        $outlet_sales_query = "";
        $weekly_sales = [];
        $monthly_sales = [];
        $yearly_sales = [];

        if ( $is_admin ) {
            $outlet_name = __( 'All Outlets', CSM_TEXT_DOMAIN );
            $outlet_heading = __( 'All Outlets', CSM_TEXT_DOMAIN );

            $outlets = $wpdb->get_results(
                "SELECT ID, post_title FROM {$wpdb->posts} WHERE post_type = 'sultan_outlets' AND post_status = 'publish'"
            );

            if ( !empty( $outlets ) ) {

                $outlet_description = '<ol>';
                foreach ( $outlets as $outlet ) {

                    $outlet_description .= '<li class="csm-outlet-list"><a href="" id="csm-outlet-detail" data-outlet-id="' . esc_attr( $outlet->ID ) . '">' . esc_html( $outlet->post_title ) . '</a></li>';
                }

                $outlet_description .= '</ol>';
            } else {

                $outlet_description = __( 'No outlets found.', CSM_TEXT_DOMAIN );
            }

            $manager_user = get_user_by( 'id', $current_user->ID );
            $manager_name = $manager_user ? $manager_user->display_name : __( 'N/A', CSM_TEXT_DOMAIN );
            $user_roles = $manager_user ? $manager_user->roles : array();
            $branch_manager = $manager_name;
            $role_label = in_array( 'administrator', $user_roles ) ? __( 'Administrator', CSM_TEXT_DOMAIN ) : ( in_array( 'outlet_manager', $user_roles ) ? __( 'Manager', CSM_TEXT_DOMAIN ) : __( 'N/A', CSM_TEXT_DOMAIN ) );

            $display_name_with_role = $branch_manager . ' ( ' . $role_label . ' )';

            $close_time = $open_time = $branch_code = $last_month_sell = $current_month_sell = __( 'N/A', CSM_TEXT_DOMAIN );

            $num_employees = $wpdb->get_var(
                "SELECT COUNT(*) FROM {$wpdb->prefix}csm_employee_data"
            );

            $outlet_sales_query = "1=1";

        } else if ( in_array( 'outlet_manager', ( array ) $current_user->roles ) ) {

            $outlet_id = get_user_meta( $current_user->ID, 'outlet', true );
        
            if ( $outlet_id ) {
                $outlet = get_post( $outlet_id );
        
                if ( $outlet ) {

                    $outlet_heading = "Cafe Sultan Management - " . $outlet->post_title;
                    $outlet_name = $outlet->post_title;
                    $outlet_description = $outlet->post_content;
        
                    $branch_code = get_post_meta( $outlet_id, 'branch_code', true );
                    $open_time = get_post_meta( $outlet_id, 'open_time', true );
                    $close_time = get_post_meta( $outlet_id, 'close_time', true );
                    $manager_user = get_user_by('id', $current_user->ID);
                    $manager_name = $manager_user ? $manager_user->display_name : __( 'N/A', CSM_TEXT_DOMAIN );
                    $user_roles = $manager_user ? $manager_user->roles : array();
                    $role_label = '';

                    if ( in_array( 'administrator', $user_roles ) ) {
                        $role_label = ' ( ' . __( 'Administrator', CSM_TEXT_DOMAIN ) . ' )';
                    } else if ( in_array( 'outlet_manager', $user_roles ) ) {
                        $role_label = ' ( ' . __( 'Manager', CSM_TEXT_DOMAIN ) . ' )';
                    }

                    $display_name_with_role = $manager_name . $role_label;
                    
                    $num_employees = $wpdb->get_var($wpdb->prepare(
                        "SELECT COUNT(*) FROM {$wpdb->prefix}csm_employee_data WHERE post_id = %d",
                        $outlet_id
                    ) );
                } else {
                    $outlet_name = __( 'No Outlet Found', CSM_TEXT_DOMAIN);
                    $outlet_description = __( 'No Description Available', CSM_TEXT_DOMAIN );
                    $branch_code = __( 'N/A', CSM_TEXT_DOMAIN );
                    $open_time = __( 'N/A', CSM_TEXT_DOMAIN );
                    $close_time = __( 'N/A', CSM_TEXT_DOMAIN );
                    $num_employees = __( 'N/A', CSM_TEXT_DOMAIN );
                }
            } else {
                $outlet_name = __( 'No Outlet Assigned', CSM_TEXT_DOMAIN );
                $outlet_description = __( 'No Description Available', CSM_TEXT_DOMAIN );
                $branch_code = __( 'N/A', CSM_TEXT_DOMAIN );
                $open_time = __( 'N/A', CSM_TEXT_DOMAIN );
                $close_time = __( 'N/A', CSM_TEXT_DOMAIN );
                $num_employees = __( 'N/A', CSM_TEXT_DOMAIN );
            }
            $outlet_sales_query = $wpdb->prepare("post_id = %d", $outlet_id);
        } else {
            $outlet_name = __( 'Not an Outlet Manager', CSM_TEXT_DOMAIN );
            $outlet_description = __( 'No Description Available', CSM_TEXT_DOMAIN );
            $branch_code = __( 'N/A', CSM_TEXT_DOMAIN );
            $open_time = __( 'N/A', CSM_TEXT_DOMAIN );
            $close_time = __( 'N/A', CSM_TEXT_DOMAIN );
            $num_employees = __( 'N/A', CSM_TEXT_DOMAIN );
        }

        $last_month_sell = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT SUM(total_amount) 
                FROM {$wpdb->prefix}csm_order
                WHERE $outlet_sales_query 
                AND STR_TO_DATE(date, '%W %e %M %Y') >= DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m-01') 
                AND STR_TO_DATE(date, '%W %e %M %Y') <= LAST_DAY(CURDATE() - INTERVAL 1 MONTH);"
            )
        );
    
        $current_month_sell = $wpdb->get_var(
            $wpdb->prepare(
                "SELECT SUM(total_amount) 
                FROM {$wpdb->prefix}csm_order 
                WHERE $outlet_sales_query 
                AND STR_TO_DATE(date, '%W %e %M %Y') >= DATE_FORMAT(CURDATE(), '%Y-%m-01') 
                AND STR_TO_DATE(date, '%W %e %M %Y') <= LAST_DAY(CURDATE());"
            )
        );
    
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
    
        wp_localize_script('csm-overview', 'csmData', [
            'weeklySales' => $weekly_sales,
            'monthlySales' => $monthly_sales,
            'yearlySales' => $yearly_sales,
        ]);
        
        ?>
        <div id="overview" class="tab-content overview">
            <div class="csm-overview-content">
                <div class="csm-dashboard-leftside">
                    <div class="csm-dasboard-header">
                        <h3>
                            <?php echo esc_html( $outlet_heading ); ?>
                        </h3>
                        <h4>
                            <b class="<?php echo $is_admin ? 'hidden-element' : ''; ?>">
                                <?php echo esc_html__( "Description:", CSM_TEXT_DOMAIN ); ?>
                            </b>
                        </h4>
                        <p><?php echo wp_kses_post($outlet_description); ?></p>
                    </div>
                </div>
                <div class="csm-dashboard-rightside">
                    <div class="csm-dasboard-header">
                        <h3><?php echo __( "Outlet Details " , CSM_TEXT_DOMAIN ) ?></h3> 
                        <ul>
                        <li><strong><?php echo __( "Outlet:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html($outlet_name); ?></li>
                            <li><strong><?php echo __( "Branch:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html( $display_name_with_role ); ?></li>
                            <li class="<?php echo $is_admin ? 'hidden-element' : ''; ?>"><strong><?php echo __( "Branch Code:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html( $branch_code ); ?></li>
                            <li class="<?php echo $is_admin ? 'hidden-element' : ''; ?>"><strong><?php echo __( "Open Time:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html( $open_time ); ?></li>
                            <li class="<?php echo $is_admin ? 'hidden-element' : ''; ?>"><strong><?php echo __( "Close Time:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html( $close_time ); ?></li>
                            <li><strong><?php echo __( "Number of Employees:", CSM_TEXT_DOMAIN ); ?></strong> <?php echo esc_html( $num_employees ); ?></li>
                            <li>
                                <strong><?php echo __( "Last Month Total Sell:", CSM_TEXT_DOMAIN ); ?></strong> <span class="highlight last-month"> <?php echo __( 'Rs. ', CSM_TEXT_DOMAIN ) . esc_html( $last_month_sell ); ?> </span>
                            </li>
                            <li >
                                <strong><?php echo __( "Current Month Total Sell:", CSM_TEXT_DOMAIN ); ?></strong> <span class="highlight current-month"> <?php echo __( 'Rs. ', CSM_TEXT_DOMAIN ) . esc_html( $current_month_sell ); ?> </span>
                            </li>
                        </ul>   
                    </div>
                </div>
            </div>
        
            <div class="csm-dashboard-graph">
                <canvas id="salesChart" width="400" height="200"></canvas>
            </div>
        </div>
        <?php
    }

}

Cafe_Sultan_Overview::instance();
?>
