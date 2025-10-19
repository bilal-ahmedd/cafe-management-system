<?php


defined( 'ABSPATH' ) || exit;

/**
 * Daily Expense Data table
 */
class CSM_Create_Inventory_Management extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_inventory_management';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            outlet_id INT(20) NOT NULL,
            item_name VARCHAR(255) NOT NULL,
            previous_stock int(55),
            previous_stock_unit VARCHAR(255),
            current_stock int(55),
            current_stock_unit VARCHAR(255),
            remaining_stock VARCHAR(255),
            date VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
