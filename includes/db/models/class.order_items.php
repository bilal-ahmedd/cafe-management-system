<?php

defined( 'ABSPATH' ) || exit;

/**
 * Order Items table
 */
class CSM_Create_Order_Items extends  CSM_Table_Query {
    
    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_order_items';

    /**
     * SQL script to create the table.
     */
    private $table_script;

    public function __construct() {

        global $wpdb;

        $this->table_script = 'id INT AUTO_INCREMENT,
            order_id INT NOT NULL, 
            food_name TEXT,
            quantity INT,
            subtotal DECIMAL(10,2), 
            FOREIGN KEY (order_id) REFERENCES ' . $wpdb->prefix . 'csm_order(id),
            PRIMARY KEY (id)';

        $this->csm_create_db_table( $this->table, $this->table_script );
    }
}