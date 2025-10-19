<?php


defined( 'ABSPATH' ) || exit;

/**
 * Expense Category table
 */
class CSM_Create_Inventory_Category extends CSM_Table_Query {

    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_inventory_category';

    /**
     * SQL script to create the table.
     */
    private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
        outlet_id INT(55) NOT NULL,
        item_category VARCHAR(255) NOT NULL,
        PRIMARY KEY (id)';

    public function __construct() {
    }

    public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
