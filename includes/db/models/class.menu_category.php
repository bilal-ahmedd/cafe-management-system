<?php


defined( 'ABSPATH' ) || exit;

/**
 * Menu Ingredient table
 */
class CSM_Create_Menu_Category extends CSM_Table_Query {

    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_menu_category';

    /**
	 * Initiate new background process.
	 */
    private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
    outlet_id INT(20) NOT NULL,
    menu_food_category VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
}

}
