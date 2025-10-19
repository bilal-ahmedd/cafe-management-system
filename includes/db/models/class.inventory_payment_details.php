<?php


defined( 'ABSPATH' ) || exit;

/**
 * Daily Expense Data table
 */
class CSM_Create_Inventory_Payment_Details extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_inventory_payment_details';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            payment_id INT(55) NOT NULL,
            amount_paid INT(55) NOT NULL,
            date VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
