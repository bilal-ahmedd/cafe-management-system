<?php


defined( 'ABSPATH' ) || exit;

/**
 * Daily Expense Data table
 */
class CSM_Create_Inventory_Payments extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_inventory_payments';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            inventory_id INT(55) NOT NULL,
            vendor_id INT(55) NOT NULL,
            inventory_date VARCHAR(255) NOT NULL,
            total_price INT(55) NOT NULL,
            amount_paid INT(55),
            remaining_amount INT(55),
            payment_status VARCHAR(255) NOT NULL,
            payment_details VARCHAR(255),
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
