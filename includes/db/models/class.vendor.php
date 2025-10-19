<?php


defined( 'ABSPATH' ) || exit;

/**
 * Vendor table
 */
class CSM_Create_Vendor extends  CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_vendor';

	/**
	 * Initiate new background process.
	 */
		private $table_script = 'id INT AUTO_INCREMENT,
				outlet_id INT(20) NOT NULL,
				vendor_name VARCHAR(255) NOT NULL,
				category INT(25) NOT NULL,
				vendor_phone VARCHAR(255) NOT NULL,
				vendor_cnic VARCHAR(255) NOT NULL,
				vendor_address VARCHAR(255) NOT NULL,
				PRIMARY KEY (id)';

	public function __construct() {
	}

	public function create_table() {
		
		$this->csm_create_db_table( $this->table, $this->table_script );
	}
}