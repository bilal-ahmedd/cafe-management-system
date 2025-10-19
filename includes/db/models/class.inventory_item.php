<?php


defined( 'ABSPATH' ) || exit;

/**
 * Daily Expense Data table
 */
class CSM_Create_Inventory_Item extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_inventory_item';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            inventory_id INT(20) NOT NULL,
            item_name VARCHAR(255) NOT NULL,
            item_qty VARCHAR(255) NOT NULL,
            item_unit VARCHAR(255) NOT NULL,
            price_per_unit FLOAT NOT NULL,
            total_item_price FLOAT NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
