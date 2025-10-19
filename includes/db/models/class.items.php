<?php


defined( 'ABSPATH' ) || exit;

/**
 * Menu Ingredient table
 */
class CSM_Create_Item extends CSM_Table_Query {

    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_item';

    /**
	 * Initiate new background process.
	 */
    private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
    outlet_id INT(20) NOT NULL,
    item_name VARCHAR(255) NOT NULL,
    category INT(55) NOT NULL,
    PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
}

}
