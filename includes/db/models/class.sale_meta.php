<?php

defined( 'ABSPATH' ) || exit;

/**
 * Sales table
 */
class CSM_Create_Sale_Meta extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_sale_meta';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT AUTO_INCREMENT,
            sale_id INT(20) NOT NULL,
            food_item VARCHAR(255) NOT NULL,
            food_item_price INT(55) NOT NULL,
            item_sale INT(55) NOT NULL,
            item_total_price FLOAT NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}
	
	public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
    }
}