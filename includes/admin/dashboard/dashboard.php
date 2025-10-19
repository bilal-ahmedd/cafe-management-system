<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Admin
 */
class Cafe_Sultan_Dashboard {
    
    private static $instance = null;

    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Dashboard ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }


    public function dashboard_page() {
        $this->display_content();
        $this->dashboard_modalbox();
    }

    /**
     * Calling modalbox from the template folder template/dashboard/demand
     */
    public function dashboard_modalbox() {
        echo Cafe_Sultan_Demand_Modalbox::instance()->insert_demand_modalbox();
        echo Cafe_Sultan_Demand_Modalbox::instance()->update_demand_modalbox();
    }
    

    public function display_content() {
        ?>
        <h1> <?php echo __( 'Dashboard' , CSM_TEXT_DOMAIN ) ?></h1>
        <div class="wrap">
            <h2 class="nav-tab-wrapper">
                <a href="#overview" class="nav-tab nav-tab-active"> <?php echo __( 'Overview' , CSM_TEXT_DOMAIN ) ?> </a>
                <a href="#average-sell" class="nav-tab"> <?php echo __( 'Average Sell' , CSM_TEXT_DOMAIN ) ?> </a>
                <a href="#demand" class="nav-tab"> <?php echo __( 'Demand' , CSM_TEXT_DOMAIN ) ?></a>
            </h2>
            
            <?php
            /**
             * Average Sell Tab
             */
            Cafe_Sultan_AverageSell_Modalbox::instance()->render_average_sell_table();
            /**
             * Demand Tab 
             */
            Cafe_Sultan_Demand_Modalbox::instance()->render_demand_table();
            
            /**
             * Overview Content
             */
            Cafe_Sultan_Overview::instance()->render_overview_content();
            Cafe_Sultan_Overview_Modalbox::instance()->csm_overview_modalbox();
            ?>

        </div>
        <?php
    }

}

Cafe_Sultan_Dashboard::instance();
?>
