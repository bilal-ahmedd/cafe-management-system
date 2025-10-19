<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Overview_Modalbox
 */
class Cafe_Sultan_Overview_Modalbox {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Overview_Modalbox  ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    /**
     * Outlet details in the Modalbox For the specific outlet
     */
    public function csm_overview_modalbox() {

        ?>
        <div id="csm-overview-modal">
            <div id="csm-overview-modal-form">
                <div class="csm-overview-content">
                    <div class="csm-dashboard-leftside">
                        <div class="csm-dasboard-header">
                            <h3 id="modal-outlet-name">
                                <?php echo __( "Cafe Sultan Management - ", CSM_TEXT_DOMAIN ); ?> <span id="outlet-name-placeholder"></span>
                            </h3>
                            <h4>
                                <b>
                                    <?php echo esc_html__( "Description:", CSM_TEXT_DOMAIN ); ?>
                                </b>
                            </h4>
                            <p id="outlet-description-placeholder"></p>
                        </div>
                    </div>
                    <div class="csm-dashboard-rightside">
                        <div class="csm-dasboard-header">
                            <h3><?php echo __( "Outlet Details ", CSM_TEXT_DOMAIN ); ?></h3>
                            <ul>
                                <li><strong><?php echo __( "Outlet:", CSM_TEXT_DOMAIN ); ?></strong> <span id="outlet-name-detail"></span></li>
                                <li><strong><?php echo __( "Manager:", CSM_TEXT_DOMAIN ); ?></strong> <span id="branch-manager-placeholder"></span></li>
                                <li id="branch-code-placeholder" class="">
                                    <strong><?php echo __( "Branch Code:", CSM_TEXT_DOMAIN ); ?></strong> <span id="branch-code"></span>
                                </li>
                                <li id="open-time-placeholder" class="">
                                    <strong><?php echo __( "Open Time:", CSM_TEXT_DOMAIN ); ?></strong> <span id="open-time"></span>
                                </li>
                                <li id="close-time-placeholder" class="">
                                    <strong><?php echo __( "Close Time:", CSM_TEXT_DOMAIN ); ?></strong> <span id="close-time"></span>
                                </li>
                                <li><strong><?php echo __( "Number of Employees:", CSM_TEXT_DOMAIN ); ?></strong> <span id="num-employees"></span></li>
                                <li id="last-month-sell-placeholder" class="">
                                    <strong><?php echo __( "Last Month Total Sell:", CSM_TEXT_DOMAIN ); ?></strong> <span class="highlight last-month"> <span id="last-month-sell"></span> </span>
                                </li>
                                <li id="current-month-sell-placeholder" class="">
                                    <strong><?php echo __( "Current Month Total Sell:", CSM_TEXT_DOMAIN ); ?></strong> <span class="highlight current-month"> <span id="current-month-sell"></span> </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div id="csm-overview-close-btn">X</div>
            </div>
        </div> 
        <?php 
    }
     
}

Cafe_Sultan_Overview_Modalbox::instance();