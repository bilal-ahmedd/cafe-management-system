<?php


defined( 'ABSPATH' ) || exit;

/**
 * Menu table
 */
class CSM_Create_Menu extends  CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_menu';

	/**
     * SQL script to create the table.
     */
	private $table_script = 'id INT NOT NULL,
	outlet_id INT(20) NOT NULL,
	food_price INT NOT NULL,
	tags varchar(255),
	status varchar(255) NOT NULL,
	PRIMARY KEY (id)';

	public function __construct() {
		
	}

	public function create_table() {
		$this->csm_create_db_table( $this->table, $this->table_script );
}
}
