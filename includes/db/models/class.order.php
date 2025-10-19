<?php

defined( 'ABSPATH' ) || exit;

/**
 * Order table
 */
class CSM_Create_Order extends  CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_order';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT AUTO_INCREMENT,
            order_id VARCHAR(20) UNIQUE,
            post_id INT(20) NOT NULL,
            order_name VARCHAR(25), 
            total_amount DECIMAL(10,2),
            status VARCHAR(50), 
            payment_type VARCHAR(50),  
            amount_given DECIMAL(10,2),
            change_left DECIMAL(10,2),
            date VARCHAR(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
		
		$this->csm_create_db_table( $this->table, $this->table_script );
	}
}