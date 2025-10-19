<?php


defined( 'ABSPATH' ) || exit;

/**
 * Employee Data table
 */
class CSM_Create_Salary extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_employee_salary';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            employee_id INT(20) NOT NULL,
            outlet_id INT(20) NOT NULL,
            amount_paid FlOAT,
            pay_type varchar(255) NOT NULL,
			month_paid INT(55),
            date varchar(255) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

    public function create_table() {
            $this->csm_create_db_table( $this->table, $this->table_script );
    }
}
