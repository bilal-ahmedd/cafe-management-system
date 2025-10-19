<?php


defined( 'ABSPATH' ) || exit;

/**
 * Employee Data table
 */
class CSM_Create_Employee extends CSM_Table_Query {
    
    /**
	 * Database table name.
	 *
	 * @var integer
	 */
	protected $table = 'csm_employee_data';

	/**
	 * Initiate new background process.
	 */
	private $table_script = 'id INT NOT NULL AUTO_INCREMENT,
            outlet_id INT(20) NOT NULL,
            name varchar(255) NOT NULL,
            phone_number varchar(255) NOT NULL,
            cnic varchar(15) NOT NULL,
            designation varchar(255) NOT NULL,
            email varchar(255) NOT NULL,
            marital_status varchar(20) NOT NULL,
            children_count int(20),
            temporary_address text NOT NULL,
            permanent_address text NOT NULL,
            start_time varchar(20),
            off_time varchar(20),
            joining_date varchar(20),
            exit_date varchar(20),
            salary_type varchar(20) NOT NULL,
            employee_status varchar(255) NOT NULL,
            salary INT(55) NOT NULL,
            PRIMARY KEY (id)';

	public function __construct() {
	}

        public function create_table() {
                $this->csm_create_db_table( $this->table, $this->table_script );
        }
}
