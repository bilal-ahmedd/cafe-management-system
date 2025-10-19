<?php


defined( 'ABSPATH' ) || exit;

/**
 * Employee attendance table
 */
class CSM_Create_Employee_Attendance extends CSM_Table_Query {

    /**
     * Database table name.
     *
     * @var string
     */
    protected $table = 'csm_employee_attendance';

    /**
     * SQL script to create the table.
     */
    private $table_script;

    public function __construct() {

        global $wpdb;

        $this->table_script = 'id INT NOT NULL AUTO_INCREMENT,
            employee_id INT NOT NULL,
            outlet_id INT(20) NOT NULL,
            check_in VARCHAR(50) NOT NULL,
            check_out VARCHAR(50) NOT NULL,
            date VARCHAR(50) NOT NULL,
            attendance VARCHAR(20) NOT NULL,
            leave_reason TEXT,
            advance_pay INT(55),
            advance_pay_reason TEXT,
            PRIMARY KEY (id),
            FOREIGN KEY (employee_id) REFERENCES ' . $wpdb->prefix . 'csm_employee_data(id)';
    }

    public function create_table() {
        $this->csm_create_db_table( $this->table, $this->table_script );
}
}