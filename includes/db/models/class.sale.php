<?php

defined( 'ABSPATH' ) || exit;

/**
 * Sales table
 */
class CSM_Create_Sale extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_sale';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT AUTO_INCREMENT,
            outlet_id INT(20) NOT NULL,
            total_sale INT(55) NOT NULL,
            total_price FLOAT NOT NULL,
            total_expense FLOAT NOT NULL,
            date VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}
	
	public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
    }
}