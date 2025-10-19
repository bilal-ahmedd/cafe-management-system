<?php


defined( 'ABSPATH' ) || exit;

/**
 * Menu Ingredient table
 */
class CSM_Create_Menu_Ingredient extends CSM_Table_Query {

    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_menu_ingredient';

    /**
     * SQL script to create the table.
     */
    private $table_script;

    public function __construct() {

        global $wpdb;

        $this->table_script = 'id INT NOT NULL AUTO_INCREMENT,
            menu_food_id INT NOT NULL,
            ingredient_name VARCHAR(255) NOT NULL,
            ingredient_qty VARCHAR(255) NOT NULL,
            ingredient_unit VARCHAR(255) NOT NULL,
            FOREIGN KEY (menu_food_id) REFERENCES ' . $wpdb->prefix . 'csm_menu(id),
            PRIMARY KEY (id)';
    }

    public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
