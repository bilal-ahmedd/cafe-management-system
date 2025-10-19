<?php

defined( 'ABSPATH' ) || exit;

/**
 * Admin -> As a vendor - Table
 */
class CSM_Create_Admin extends  CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_admin_data';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT AUTO_INCREMENT,
			outlet_id INT(20) NOT NULL,
            admin_name VARCHAR(255) NOT NULL,
            admin_phone VARCHAR(255) NOT NULL,
            admin_cnic VARCHAR(255) NOT NULL,
            admin_address VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

	public function create_table() {
		$this->csm_create_db_table( $this->table, $this->table_script );
	}
}