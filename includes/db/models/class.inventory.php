<?php


defined( 'ABSPATH' ) || exit;

/**
 * Daily Expense Data table
 */
class CSM_Create_Inventory extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_inventory';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            outlet_id INT(20) NOT NULL,
            category int(20) NOT NULL,
            total_price FLOAT NOT NULL,
            vendor_type VARCHAR(255) NOT NULL,
            vendor VARCHAR(255) NOT NULL,
            delivery_charges int(20),
            date VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
