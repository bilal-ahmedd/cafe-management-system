<?php 

if ( !defined( 'ABSPATH' ) ) exit;

class Cafe_Sultan_Fetch_Order {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Fetch_Order ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }


    public function __construct() {

        add_action( 'wp_ajax_fetch_order_details', [ $this , 'fetch_order_details' ] );
    }

    /**
     * Fetch Records in modalbox table
     */
    function fetch_order_details() {
        global $wpdb;
    
        $order_id = intval($_POST['order_id']);
        $order_table = $wpdb->prefix . 'csm_order';
        $order_items_table = $wpdb->prefix . 'csm_order_items';
    
        $table_name = $wpdb->prefix . 'csm_menu';
        $menu_records = $wpdb->get_results("SELECT * FROM $table_name");
    
        $order = $wpdb->get_row($wpdb->prepare("SELECT * FROM $order_table WHERE id = %d", $order_id));
        $order_items = $wpdb->get_results($wpdb->prepare("SELECT * FROM $order_items_table WHERE order_id = %d", $order_id));
    
        if ($order) {
            ob_start();
            ?>
            <table id="csm-order-items-table">
                <thead>
                    <tr>
                        <th>Food Name</th>
                        <th>Quantity</th>
                        <th>Food Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ( $order_items as $item ) : ?>
                        
                        <tr>
                            <td>
                                <span class="food_name_text"><?php echo esc_html($item->food_name); ?></span>
                                <select name="food_name" class="food_select food_name" id="select-state" style="display:none;">
                                    <option value="">Select Food Item</option>
                                    <?php foreach ($menu_records as $record): ?>
                                        <option value="<?php echo $record->food_name; ?>" data-price="<?php echo $record->food_price; ?>" <?php echo ($item->food_name == $record->food_name) ? 'selected' : ''; ?> >
                                            <?php echo $record->food_name; ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <span class="quantity_text"><?php echo esc_html($item->quantity); ?></span>
                                <input class="quantity" type="number" value="<?php echo esc_attr($item->quantity); ?>" style="display:none;">
                            </td>
                            <td>
                            <span class="food_price_text">
                                <?php
                                $food_price = '';
                                foreach ($menu_records as $record) {
                                    if ($record->food_name === $item->food_name) {
                                        $food_price = $record->food_price;
                                        break;
                                    }
                                }
                                echo esc_html($food_price);
                                ?>
                            </span>
                            <input type="number" class="order_food_price" name="order_food_price" readonly style="display:none;" value="<?php echo esc_attr($food_price); ?>">
                        </td>
                            <td>
                                <span class="subtotal_text"><?php echo esc_html($item->subtotal); ?></span>
                                <input class="subtotal" type="text" value="<?php echo esc_attr($item->subtotal); ?>" style="display:none;">
                            </td>
                        </tr>
                    <?php 
                endforeach; ?>
                </tbody>
            </table>
            <?php
            $table_html = ob_get_clean();
    
            wp_send_json_success([
                'order' => $order,
                'order_items' => $table_html
            ]);
        } else {
            wp_send_json_error(['message' => 'Order not found.']);
        }
    }
    
    
    
}

Cafe_Sultan_Fetch_Order::instance();