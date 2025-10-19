<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Demand_Modalbox
 */
class Cafe_Sultan_Demand_Modalbox {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Demand_Modalbox  ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }

    /**
     *  Demand Table HTML
     */
    public function render_demand_table() {
        ?>
        <div id="demand" class="tab-content demand" style="display:none;">
            <div class="csm-demand-header">
                <h3><?php echo __( "Demand" , CSM_TEXT_DOMAIN ); ?></h3>
                <div class="csm-demand-filter">
                    <?php 
                        global $wpdb;
                        $meat_table = $wpdb->prefix . 'csm_meat_expense';
                        $accessories_table = $wpdb->prefix . 'csm_accessories_expense';
                        $demand_table = $wpdb->prefix . 'csm_demand'; 
    
                        $total_chicken_query = "SELECT SUM(total_chicken) AS total_chicken_qty FROM $demand_table";
                        $total_chicken_result = $wpdb->get_var($total_chicken_query);
    
                        $chicken_stock_query = $wpdb->prepare(
                            "SELECT SUM(meat_qty) AS in_stock_chicken_qty
                            FROM $meat_table
                            WHERE meat_name = %s",
                            'Chicken'
                        );
                        $chicken_stock_result = $wpdb->get_var( $chicken_stock_query );
    
                        $unit_query = $wpdb->prepare(
                            "SELECT DISTINCT meat_unit
                            FROM $meat_table
                            WHERE meat_name = %s
                            LIMIT 1",
                            'Chicken'
                        );
                        $unit_result = $wpdb->get_var( $unit_query );
    
                        $chicken_stock_kg = ( $chicken_stock_result && $unit_result == 'gm' ) ? $chicken_stock_result / 1000 : $chicken_stock_result;
                        $remaining_chicken_stock_kg = $chicken_stock_kg - ( $total_chicken_result ? $total_chicken_result : 0 );
                        $remaining_chicken_stock_kg = $remaining_chicken_stock_kg < 0 ? 0 : number_format( $remaining_chicken_stock_kg, 2 );
    
                        $accessories = [ 'Ketchup', 'Mayo', 'Iceberg' ];
                        $stocks = [];
    
                        foreach ($accessories as $item) {
                            $total_item_query = "SELECT SUM(total_{$item}) AS total_{$item}_qty, {$item}_per_piece_unit
                                                FROM $demand_table";
                            $total_item_result = $wpdb->get_row($total_item_query);
                            
                            $total_qty = $total_item_result->{"total_{$item}_qty"};
                            $unit = $total_item_result->{"{$item}_per_piece_unit"};
    
                            if ($unit === 'gm') {
                                $total_qty = $total_qty / 1000;
                            }
    
                            $item_stock_query = $wpdb->prepare(
                                "SELECT SUM(access_qty) AS in_stock_{$item}_qty
                                FROM $accessories_table
                                WHERE access_name = %s",
                                $item
                            );
                            $item_stock_result = $wpdb->get_var($item_stock_query);
    
                            $remaining_stock_kg = $item_stock_result - ($total_qty ? $total_qty : 0);
                            $remaining_stock_kg = $remaining_stock_kg < 0 ? 0 : number_format($remaining_stock_kg, 2);
                            $stocks[$item] = $remaining_stock_kg;
                        }
                    ?>
                    <div class="csm-demand-qty">
                        <h4> <?php echo __("In Stock (Chicken):", CSM_TEXT_DOMAIN) ?></h4>
                        <span><?php echo esc_html($remaining_chicken_stock_kg . ' kg'); ?></span>
                    </div>
                    <div class="csm-demand-qty">
                        <h4> <?php echo __("In Stock (Ketchup):", CSM_TEXT_DOMAIN) ?></h4>
                        <span><?php echo esc_html($stocks['Ketchup'] . ' kg'); ?></span>
                    </div>
                    <div class="csm-demand-qty">
                        <h4> <?php echo __("In Stock (Mayonnaise):", CSM_TEXT_DOMAIN) ?></h4>
                        <span><?php echo esc_html($stocks['Mayo'] . ' kg'); ?></span>
                    </div>
                    <div class="csm-demand-qty">
                        <h4> <?php echo __("In Stock (Iceberg):", CSM_TEXT_DOMAIN) ?></h4>
                        <span><?php echo esc_html($stocks['Iceberg'] . ' kg'); ?></span>
                    </div>
                    <select id="date-filter">
                        <option value="all" selected>
                            <?php echo __('All', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="monday">
                            <?php echo __('Monday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="tuesday">
                            <?php echo __('Tuesday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="wednesday">
                            <?php echo __('Wednesday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="thursday">
                            <?php echo __('Thursday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="friday">
                            <?php echo __('Friday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="saturday">
                            <?php echo __('Saturday', CSM_TEXT_DOMAIN); ?>
                        </option>
                        <option value="sunday">
                            <?php echo __( 'Sunday', CSM_TEXT_DOMAIN ); ?>
                        </option>
                    </select>
                </div>
                </div>
                <div class="csm-demand-table">
                    <table class="table csm-table-striped">
                        <thead>
                            <tr>
                                <th> <?php echo __( 'S.No', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Food Item', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Todays Sell Out', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Chicken per Piece', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Ketchup per Piece', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Mayonnaise per Piece', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Iceberg per Piece', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Total Chicken', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Total Ketchup', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Total Mayonnaise', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Total Iceberg', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Date', CSM_TEXT_DOMAIN ); ?> </th>
                                <th> <?php echo __( 'Action', CSM_TEXT_DOMAIN ); ?> </th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                    <div id="csm-success-message"></div>
                    <div id="csm-error-message"></div>
                    <div id="loader-message"></div>
                </div>
                <div class="csm-demand-button">
                    <button class="csm-add-demand"> <?php echo __( "Add Demand Item" , CSM_TEXT_DOMAIN ) ?></button>
                </div>
            </div>
        <?php
    }
    
    
    /**
     * Get demand Insert Modalbox Template
     */
    public function insert_demand_modalbox() {

        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_menu';
        $menu_records = $wpdb->get_results( "SELECT * FROM $table_name" );

        ?>
        <div id="csm-demand-modal">
            <div id="csm-demand-modal-form">
            <h1> Add demand </h1>
            <table cellpadding="10px" width="100%" id="table-data">
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="food_item"><?php echo __('Food Item', CSM_TEXT_DOMAIN); ?></label>
                            <select name="food_name" class="food_select" id="food_item" >
                                <option value="">Select Food Item</option>
                                <?php foreach ($menu_records as $record): ?>
                                    <option value="<?php echo $record->food_name; ?>" data-category-id="<?php echo $record->category; ?>">
                                        <?php echo $record->food_name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="csm-form-control">
                            <label for="Today's Sell Out"><?php echo __( "Today's Sell Out ", CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number"  id="demand_today_sell" name="demand_today_sell">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Chicken Per Piece"><?php echo __( 'Chicken Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="demand_chicken" name="demand_chicken" data-unit-selector="demand-unit">
                                <select name="demand_unit" class="demand-unit" id="demand-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Chicken"><?php echo __( 'Total Chicken', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="demand_total_chicken" id="demand_total_chicken" readonly >
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Ketchup Per Piece"><?php echo __( 'Ketchup Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="demand_ketchup" name="demand_ketchup" data-unit-selector="demand-ketchup-unit">
                                <select name="demand_ketchup_unit" class="demand-unit" id="demand-ketchup-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Ketchup"><?php echo __( 'Total Ketchup', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="demand_total_ketchup" id="demand_total_ketchup" readonly >
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Mayonnaise Per Piece"><?php echo __( 'Mayonnaise Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="demand_mayo" name="demand_mayo" data-unit-selector="demand-mayo-unit">
                                <select name="demand_mayo_unit" class="demand-unit" id="demand-mayo-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Mayonnaise"><?php echo __( 'Total Mayonnaise', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="demand_total_mayo" id="demand_total_mayo" readonly >
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Iceberg Per Piece"><?php echo __( 'Iceberg Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="demand_iceberg" name="demand_iceberg" data-unit-selector="demand-iceberg-unit">
                                <select name="demand_iceberg_unit" class="demand-unit" id="demand-iceberg-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Iceberg"><?php echo __( 'Total Iceberg', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="demand_total_iceberg" id="demand_total_iceberg" readonly >
                        </div>
                    </div>

                    <button id="insert_demand" type="button" class="csm-insert-demand"> <?php echo __( 'Publish', CSM_TEXT_DOMAIN ); ?></button>
                    <button id="add_demand" type="button" class="csm-add-demand"> <?php echo __( 'Add demand', CSM_TEXT_DOMAIN ); ?></button>
                    <div class="loader-message"></div>
                    <div class="csm-error-message"></div>
                    <div class="csm-success-message"></div>
                </table>
                <div id="csm-demand-close-btn">X</div>
            </div>
        </div>
        <?php 
    }
    
    /**
     * Get demand Update Modalbox Template
     */
    public function update_demand_modalbox() {
        global $wpdb;
        $table_name = $wpdb->prefix . 'csm_menu';
        $menu_records = $wpdb->get_results( "SELECT * FROM $table_name" );

        ?>
        <div id="csm-update-demand-modal">
            <div id="csm-update-demand-modal-form">
            <h1> Update demand </h1>
            <table cellpadding="10px" width="100%" id="table-data">
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <input type="hidden" id="update_demand_id" name="update_demand_id">
                            <label for="food_item"><?php echo __('Food Item', CSM_TEXT_DOMAIN); ?></label>
                            <select name="update_food_name" class="update_food_select update_food_name" id="update_food_item" >
                                <option value="">Select Food Item</option>
                                <?php foreach ($menu_records as $record): ?>
                                    <option value="<?php echo $record->food_name; ?>" data-category-id="<?php echo $record->category; ?>">
                                        <?php echo $record->food_name; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="csm-form-control">
                            <label for="Today's Sell Out"><?php echo __( "Today's Sell Out ", CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number"  id="update_demand_today_sell" name="update_demand_today_sell">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Chicken Per Piece"><?php echo __( 'Chicken Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="update_demand_chicken" name="update_demand_chicken" data-unit-selector="demand-unit">
                                <select name="update_demand_unit" class="demand-unit" id="update-demand-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Chicken"><?php echo __( 'Total Chicken', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="update_demand_total_chicken" id="update_demand_total_chicken" readonly >
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Ketchup Per Piece"><?php echo __( 'Ketchup Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="update_demand_ketchup" name="update_demand_ketchup" data-unit-selector="demand-ketchup-unit">
                                <select name="update_demand_ketchup_unit" class="demand-unit" id="update-demand-ketchup-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Ketchup"><?php echo __( 'Total Ketchup', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="update_demand_total_ketchup" id="update_demand_total_ketchup" readonly >
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Mayonnaise Per Piece"><?php echo __( 'Mayonnaise Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="update_demand_mayo" name="update_demand_mayo" data-unit-selector="demand-mayo-unit">
                                <select name="update_demand_mayo_unit" class="demand-unit" id="update-demand-mayo-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Mayonnaise"><?php echo __( 'Total Mayonnaise', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="update_demand_total_mayo" id="update_demand_total_mayo" readonly >
                        </div>
                    </div>
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Iceberg Per Piece"><?php echo __( 'Iceberg Per Piece', CSM_TEXT_DOMAIN ); ?></label>
                            <div class="csm-input-group">
                                <input type="number" id="update_demand_iceberg" name="update_demand_iceberg" data-unit-selector="demand-iceberg-unit">
                                <select name="update_demand_iceberg_unit" class="demand-unit" id="update-demand-iceberg-unit">
                                    <option value="gm"> Gm</option>
                                    <option value="kg"> Kg</option>
                                </select>
                            </div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Total Iceberg"><?php echo __( 'Total Iceberg', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" name="update_demand_total_iceberg" id="update_demand_total_iceberg" readonly >
                        </div>
                    </div>

                    <button id="csm-update-demand" type="button" class="csm-update-demand"> <?php echo __( 'Update', CSM_TEXT_DOMAIN ); ?></button>
                    <div class="loader-message"></div>
                    <div class="csm-error-message"></div>
                    <div class="csm-success-message"></div>
                </table>
                <div id="csm-update-demand-close-btn">X</div>
            </div>
        </div>
        <?php 
    }


}

Cafe_Sultan_Demand_Modalbox::instance();