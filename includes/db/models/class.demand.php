<?php

defined( 'ABSPATH' ) || exit;

/**
 * Demand table
 */
class CSM_Create_Demand extends  CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_demand';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT AUTO_INCREMENT,
            food_item VARCHAR(255) NOT NULL, 
            today_sell_out INT NOT NULL,
            chicken_per_piece INT NOT NULL,
            chicken_per_piece_unit VARCHAR(255) NOT NULL,
            ketchup_per_piece INT,
            ketchup_per_piece_unit VARCHAR(255),
            mayo_per_piece INT,
            mayo_per_piece_unit VARCHAR(255),
            iceberg_per_piece INT,
            iceberg_per_piece_unit VARCHAR(255),
            total_chicken DECIMAL(10,2),
            total_ketchup DECIMAL(10,2),
            total_mayo DECIMAL(10,2),
            total_iceberg DECIMAL(10,2),
            date VARCHAR(255) NOT NULL,  
            PRIMARY KEY (id)';

	public function __construct() {
		
        $this->csm_create_db_table( $this->table, $this->table_script );
	}
}


