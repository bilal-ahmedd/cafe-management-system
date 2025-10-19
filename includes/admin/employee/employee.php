<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Employee
 */
class Cafe_Sultan_Employee extends CSM_Table_Query {
    
    private static $instance = null;
    private $employee_page = false;
    private $table_check = false;
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $employee_records = [];

    /**
     * Instance function
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Employee ) ) {
            self::$instance = new self;

            if( isset( $_GET['page'] ) && $_GET['page'] === 'csm_employee' ) {
                self::$instance->employee_page = true;
            }

            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Hooks
     */
    private function hooks() {

        add_action( 'admin_enqueue_scripts' , [ $this,'csm_employee_enqueue' ] );
        add_action( 'wp_ajax_create_csm_employee_table', [ $this , 'create_csm_employee_table' ] );
        add_action( 'wp_ajax_insert_employee_details', [ $this , 'insert_employee_details'] );
        add_action( 'wp_ajax_delete_employee_record', [ $this, 'delete_employee_record' ] );
        add_action( 'wp_ajax_update_employee_record', [ $this, 'update_employee_record' ] );
        add_action( 'wp_ajax_get_employee_filtered_data', [ $this, 'get_employee_filtered_data' ] );
        add_action( 'wp_ajax_load_paginated_employee_records', [ $this, 'load_paginated_employee_records' ] );
        add_action( 'wp_ajax_get_salary_record', [ $this, 'get_salary_record' ] );
        add_action( 'wp_ajax_pay_employee_salary', [ $this, 'pay_employee_salary' ] );
        add_action( 'wp_ajax_get_salary_filter_records', [ $this, 'get_salary_filter_records' ] );
    }
    
    /**
     * Enqueue JS and CSS files 
     */
    public function csm_employee_enqueue() {
        
        if( !$this->employee_page ) {
            return false;
        }

        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles ) && !in_array( 'administrator', (array) $this->user->roles );
        
        $outlet_manager = false;
        if ( $this->is_outlet_manager ) {
            $outlet_manager = true;
        }

        wp_enqueue_style( 'csm-employee-style', CSM_ASSETS_URL . 'admin/css/employee/csm-employee.css', [], rand(999, 99999), 'all' );
        wp_enqueue_script( 'csm-employee-script', CSM_ASSETS_URL . 'admin/js/employee/csm-employee.js', ['jquery'], rand(999, 99999), true );
        wp_enqueue_script( 'input-mask-js', 'https://s3-us-west-2.amazonaws.com/s.cdpn.io/3/jquery.inputmask.bundle.js', [], null, true );
        wp_localize_script( 'csm-employee-script', 'CSM_EMPLOYEE', [
            'ajaxUrl'                               => admin_url( 'admin-ajax.php' ),
            'outlet_manager'                        => $outlet_manager,
            'create_table_nonce'                    => wp_create_nonce( 'create_employee_tables_nonce' ),
            'confirmation_text'                     => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'                            => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'                          => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'                            => __( 'Error', 'cafe-sultan-management' ),
            'fetching_records_text'                 => __( 'Fetching Records...', 'cafe-sultan-management' ),
            'add_employee'                          => __( 'Add Employee Details', 'cafe-sultan-management' ),
            'update_employee'                       => __( 'Update Employee Details', 'cafe-sultan-management' ),
            'publish'                               => __( 'Publish', 'cafe-sultan-management' ),
            'update'                                => __( 'Update', 'cafe-sultan-management' ),
            'fields_missing_message'                => __( 'Employee Details fields are missing', 'cafe-sultan-management' ),
            'children_count_field_missing_message'  => __( 'Children count field is not valid', 'cafe-sultan-management' ),
            'recording_message'                     => __( 'Recording Employee...', 'cafe-sultan-management' ),
            'ajax_request_failed'                   => __( 'Ajax request failed', 'cafe-sultan-management' ),
            'insert_employee_nonce'                 => wp_create_nonce( 'insert_employee_detail_nonce' ),
            'delete_record_message'                 => __( 'This user might have attendance record, by removing this employee, attendance record will also be remove. Are you sure you want to remove this record?', 'cafe-sultan-management' ),
            'loader_delete_message'                 => __( 'Deleting Record...', 'cafe-sultan-management' ),
            'delete_employee_nonce'                 => wp_create_nonce( 'delete_employee_record_nonce' ),
            'update_employee_nonce'                 => wp_create_nonce( 'update_employee_record_nonce' ),
            'employee_data_nonce'                   => wp_create_nonce( 'employee_data_records_nonce' ),
            'search_employee_nonce'                 => wp_create_nonce( 'search_employee_record_nonce' ),
            'filter_nonce'                          => wp_create_nonce( 'employee_filter_record_nonce' ),
            'salary_filter_nonce'                   => wp_create_nonce( 'salary_filter_record_nonce' ),
            'salary_nonce'                          => wp_create_nonce( 'salary_record_nonce' ),
            'salary_paid_nonce'                     => wp_create_nonce( 'salary_paid_record_nonce' ),
            'success_delete_message'                => __( 'Record remove successfully', 'cafe-sultan-management' ),
            'error_delete_message'                  => __( 'Error removing record', 'cafe-sultan-management' ),
            'error_time_same_message'               => __( 'Start time and off time cannot be the same', 'cafe-sultan-management' ),
            'off_time_error_message'                => __( 'Off time must be greater than open time', 'cafe-sultan-management' ),
            'off_time_ahead_error_message'          => __( 'Off time must be at least one hour ahead of start time', 'cafe-sultan-management' ),
            'update_message'                        => __( 'Updating Record...', 'cafe-sultan-management' ),
            'error_update_message'                  => __( 'Ajax failed in updating record', 'cafe-sultan-management' ),
            'no_record_message'                     => __( 'No records found.', 'cafe-sultan-management' ),
            'ajax_error_message'                    => __( 'An error occurred while fetching the filtered data.', 'cafe-sultan-management' ),
            'absent_text'                           => __( 'Absent:', 'cafe-sultan-management' ),
            'present_text'                          => __( 'Present:', 'cafe-sultan-management' ),
            'leave_text'                            => __( 'Leave:', 'cafe-sultan-management' ),
            'total_advance_text'                    => __( 'Total Advance - this month:', 'cafe-sultan-management' ),
            'earned_salary_text'                    => __( 'Earned Salary - till today:', 'cafe-sultan-management' ),
            'total_advance_filter_text'             => __( 'Total Advance:', 'cafe-sultan-management' ),
            'earned_salary_filter_text'             => __( 'Earned Salary:', 'cafe-sultan-management' ),
            'month_salary_text'                     => __( 'Month Salary:', 'cafe-sultan-management' ),
            'retrieving_text'                       => __( 'Retrieving Data...', 'cafe-sultan-management' ),
            'salary_detail_text'                    => __( 'Salary Details -', 'cafe-sultan-management' ),
            'salary_text'                           => __( 'Salary', 'cafe-sultan-management' ),
            'from_text'                             => __( 'From:', 'cafe-sultan-management' ),
            'to_text'                               => __( 'To:', 'cafe-sultan-management' ),
            'no_date_or_month_text'                 => __( 'No date/month found.', 'cafe-sultan-management' ),
            'total_days_text'                       => __( 'Total Days: ', 'cafe-sultan-management' ),
            'load_more_text'                        => __( 'Load More', 'cafe-sultan-management' ),
            'no_more_record_text'                   => __( 'No More Record', 'cafe-sultan-management' ),
            'total_paid_text'                       => __( 'Total Paid:', 'cafe-sultan-management' ),
            'submit_text'                           => __( 'Submit', 'cafe-sultan-management' ),
        ] );
    }


     /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
    
        $not_exist_tables = [];
    
        if ( !$this->csm_table_exists( $employee_table ) ) {
            $not_exist_tables[] = 'csm_employee_data';
        }
        if ( !$this->csm_table_exists( $employee_salary_table ) ) {
            $not_exist_tables[] = 'csm_employee_salary';
        }
    
        return $not_exist_tables;
    }

    /**
     * Create Employee tables
     */
    public function create_csm_employee_table() {

        check_ajax_referer( 'create_employee_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_employee_data':
                            if ( !class_exists( 'CSM_Create_Employee' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.emp.php';     
                            }
                            $employee_table = new CSM_Create_Employee();
                            $employee_table->create_table();
                            break;
                        
                        case 'csm_employee_salary':
                            if ( !class_exists( 'CSM_Create_Salary' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.employee_salary.php';     
                            }
                            $employee_salary_table = new CSM_Create_Salary();
                            $employee_salary_table->create_table();
                            break;
    
                        default:
                            wp_send_json_error( [ 'message' => sprintf(__( 'Unknown table: %s', 'cafe-sultan-management' ), esc_html( $table_name ) ) ] );
                            return;
                    }
                }
                
                wp_send_json_success(__( 'Tables created successfully.', 'cafe-sultan-management' ) );
            } else {
                wp_send_json_error( [ 'message' => __( 'Invalid table names format.', 'cafe-sultan-management' ) ] );
            }
        } else {
            wp_send_json_error( [ 'message' => __( 'No table names provided.', 'cafe-sultan-management') ] );
        }
    
        wp_die();
    }

    /**
     * Insert Options for employee
     */
    public function insert_employee_details() {
        
        global $wpdb;

        check_ajax_referer( 'insert_employee_detail_nonce', 'nonce' );

        if ( !isset( $_POST['name'] ) || !isset( $_POST['outlet_id'] ) ) {
            wp_send_json_error( [ 'message' => __( 'Failed to add employee record as required fields are empty', 'cafe-sultan-management' ) ] );
        }

        $name = sanitize_text_field( $_POST['name'] );
        $phone_number = sanitize_text_field( $_POST['phone_number'] );
        $cnic = sanitize_text_field( $_POST['cnic'] );
        $email = sanitize_email( $_POST['email'] );
        $designation = sanitize_text_field( $_POST['designation'] );
        $marital_status = sanitize_text_field( $_POST['marital_status'] );
        $children_count = intval( $_POST['children_count'] );
        $temporary_address = sanitize_text_field( $_POST['temporary_address'] );
        $permanent_address = sanitize_text_field( $_POST['permanent_address'] );
        $start_time = sanitize_text_field( $_POST['start_time'] );
        $off_time = sanitize_text_field( $_POST['off_time'] );
        $joining_date = sanitize_text_field( $_POST['joining_date'] );
        $exit_date = sanitize_text_field( $_POST['exit_date'] );
        $salary_type = sanitize_text_field( $_POST['salary_type'] );
        $salary = intval( $_POST['salary'] );
        $employee_status = sanitize_text_field( $_POST['employee_status'] );
        $outlet_id = intval( $_POST['outlet_id'] );

        $employee_data = [
            'outlet_id' => $outlet_id, 
            'name' => $name, 
            'phone_number' => $phone_number, 
            'cnic' => $cnic,
            'email' => $email,
            'designation' => $designation,
            'marital_status' => $marital_status,
            'children_count' => $children_count,
            'temporary_address' => $temporary_address,
            'permanent_address' => $permanent_address,
            'start_time' => $start_time,
            'off_time' => $off_time,
            'joining_date' => $joining_date,
            'exit_date' => $exit_date,
            'salary_type' => $salary_type,
            'salary' => $salary,
            'employee_status' => $employee_status
        ];

        $result = $this->csm_db_insert( 'csm_employee_data', $employee_data );
        $new_id = $wpdb->insert_id;

        wp_send_json_success( 
            [ 
                'message'       => __( 'Employee has been added successfully.', 'cafe-sultan-management' ), 
                'employee_data'  => array_merge( $employee_data, [ 'id' => $new_id ] )
            ]
        );  
    }

    /**
     * Delete Option for employee
     */
    public function delete_employee_record() {
        
        global $wpdb;
        
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'delete_employee_record_nonce' ) ) {
            wp_send_json_error( [ 'message' => 'Invalid nonce' ] );
        }

        if ( ! isset( $_POST['employee_id'] ) ) {
            wp_send_json_error( [ 'message' => 'Missing employee ID' ] );
        }

        $employee_id = intval( $_POST['employee_id'] );

        $employee_params = [
            [
                'field' => 'id',
                'value' => $employee_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];
        $attendance_params = [
            [
                'field' => 'employee_id',
                'value' => $employee_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $deleted_attendance = $this->csm_db_query( 'delete', 'csm_employee_attendance', $attendance_params );
        $deleted_employee = $this->csm_db_query( 'delete', 'csm_employee_data', $employee_params );

        if ( $deleted_employee || $deleted_attendance ) {
            wp_send_json_success();
        } else {
            wp_send_json_error( [ 'message' => __( 'Failed to delete employee record', 'cafe-sultan-management' ) ] );
        }
    }

    /**
     * Update employee records in the modalbox
     * @return void
     */
    public function update_employee_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_employee_record_nonce', 'nonce' );
        
        $employee_id = isset( $_POST['employee_id'] ) ? intval( $_POST['employee_id'] ) : 0;
        
        if ( !$employee_id ) {
            wp_send_json_error(__( "Invalid employee ID." , 'cafe-sultan-management' ) );
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : '';
        $name = isset( $_POST['name'] ) ? sanitize_text_field( $_POST['name'] ) : '';
        $phone_number = isset( $_POST['phone_number'] ) ? sanitize_text_field( $_POST['phone_number'] ) : '';
        $cnic = isset( $_POST['cnic'] ) ? sanitize_text_field( $_POST['cnic'] ) : '';
        $email = isset( $_POST['email'] ) ? sanitize_email( $_POST['email'] ) : '';
        $designation = isset( $_POST['designation'] ) ? sanitize_text_field( $_POST['designation'] ) : '';
        $marital_status = isset( $_POST['marital_status'] ) ? sanitize_text_field( $_POST['marital_status'] ) : '';
        $children_count = isset( $_POST['children_count'] ) ? intval( $_POST['children_count'] ) : '';
        $temporary_address = isset( $_POST['temporary_address'] ) ? sanitize_text_field( $_POST['temporary_address'] ) : '';
        $permanent_address = isset( $_POST['permanent_address'] ) ? sanitize_text_field( $_POST['permanent_address'] ) : '';
        $start_time = isset( $_POST['start_time'] ) ? sanitize_text_field( $_POST['start_time'] ) : '';
        $off_time = isset( $_POST['off_time'] ) ? sanitize_text_field( $_POST['off_time'] ) : '';
        $joining_date = isset( $_POST['joining_date'] ) ? sanitize_text_field( $_POST['joining_date'] ) : '';
        $exit_date = isset( $_POST['exit_date'] ) ? sanitize_text_field( $_POST['exit_date'] ) : '';
        $salary_type = isset( $_POST['salary_type'] ) ? sanitize_text_field( $_POST['salary_type'] ) : '';
        $salary = isset( $_POST['salary'] ) ? intval( $_POST['salary'] ) : '';
        $employee_status = isset( $_POST['employee_status'] ) ? sanitize_text_field( $_POST['employee_status'] ) : '';
    
        if ( !$name ) {
            wp_send_json_error( __( "Invalid input data.", 'cafe-sultan-management' ) );
        }

        $employee_table = $wpdb->prefix . 'csm_employee_data';

        $data = [
            'outlet_id' => $outlet_id, 
            'name' => $name, 
            'phone_number' => $phone_number, 
            'cnic' => $cnic,
            'email' => $email,
            'designation' => $designation,
            'marital_status' => $marital_status,
            'children_count' => $children_count,
            'temporary_address' => $temporary_address,
            'permanent_address' => $permanent_address,
            'start_time' => $start_time,
            'off_time' => $off_time,
            'joining_date' => $joining_date,
            'exit_date' => $exit_date,
            'salary_type' => $salary_type,
            'salary' => $salary,
            'employee_status' => $employee_status
        ];

        $where = ['id' => $employee_id];
        $format = [ '%d','%s','%s','%s','%s','%s', '%s','%d','%s','%s','%s','%s','%s','%s','%s', '%f','%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $employee_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update employee record.", 'cafe-sultan-management' ) );
        }

        wp_send_json_success( [ 
            'message'    => __( 'employee record updated successfully.', 'cafe-sultan-management' ), 
            'employee_data'  => array_merge( $data ),
        ] );
    }

    /**
     * Filtering records
     * @return void
     */
    public function get_employee_filtered_data() {
    
        global $wpdb;
    
        if ( isset( $_POST['search_value'] ) ) {
            check_ajax_referer( 'search_employee_record_nonce', 'nonce' );  
        } else {
            check_ajax_referer( 'employee_filter_record_nonce', 'nonce' );
        }
        
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $status_filter = isset( $_POST['status_filter'] ) && $_POST['status_filter'] !== 'all_status' ? sanitize_text_field( $_POST['status_filter'] ) : '';
        $salary_type_filter = isset( $_POST['salary_type_filter'] ) && $_POST['salary_type_filter'] !== 'all_salary_type' ? sanitize_text_field( $_POST['salary_type_filter'] ) : '';
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';
    
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 20; 
        $offset = ( $current_page - 1 ) * $limit;
    
        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "outlet_id = %d", $outlet_id );

        if ( !empty( $status_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "employee_status = %s", $status_filter );
        }
        
        if ( !empty( $salary_type_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "salary_type = %s", $salary_type_filter );
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(name LIKE %s OR marital_status LIKE %s OR email LIKE %s OR designation LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }

        if ( empty( $status_filter ) && empty( $salary_type_filter ) && empty( $search_value ) ) {

            $where_conditions[] = $wpdb->prepare( "employee_status != %s", 'ex' );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $employee_table = $wpdb->prefix . 'csm_employee_data';
    
        $employee_records = $wpdb->get_results( "
            SELECT
                id, outlet_id, name, phone_number, cnic, designation, email, marital_status, children_count, temporary_address, permanent_address , start_time, off_time, joining_date, exit_date, salary_type, employee_status, salary
            FROM $employee_table
            WHERE $where_sql
            LIMIT $limit OFFSET $offset;
        " );
    
        if ( $employee_records ) {
            wp_send_json_success( 
                [ 
                    'records' => $employee_records,
                    'limit' => $limit,
                    'current_page' => $current_page,
                ] 
            );
        } else {
            wp_send_json_error( 'No records found.' );
        }
    }
    
    /**
     * Pagination work on page load
     */
    public function load_paginated_employee_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['menu_data_records'] ) ) {
            check_ajax_referer( 'menu_data_records_nonce', 'nonce' );  
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $status_filter = isset( $_POST['status_filter'] ) && $_POST['status_filter'] !== 'all_status' ? sanitize_text_field( $_POST['status_filter'] ) : '';
        $salary_type_filter = isset( $_POST['salary_type_filter'] ) && $_POST['salary_type_filter'] !== 'all_salary_type' ? sanitize_text_field( $_POST['salary_type_filter'] ) : '';
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';

        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 20; 
        $offset = ($current_page - 1)* $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }

        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "outlet_id = %d", $outlet_id );

        if ( !empty( $status_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "employee_status = %s", $status_filter );
        }
        
        if ( !empty( $salary_type_filter ) ) {

            $where_conditions[] = $wpdb->prepare( "salary_type = %s", $salary_type_filter );
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(name LIKE %s OR marital_status LIKE %s OR email LIKE %s OR designation LIKE %s)", $like_search, $like_search, $like_search, $like_search );
        }

        if ( empty( $status_filter ) && empty( $salary_type_filter ) && empty( $search_value ) ) {

            $where_conditions[] = $wpdb->prepare( "employee_status != %s", 'ex' );
        }
    
        $where_sql = implode( ' AND ', $where_conditions );
        
        $employee_table = $wpdb->prefix . 'csm_employee_data';
    
        $employee_records = $wpdb->get_results( "
            SELECT
                id, outlet_id, name, phone_number, cnic, designation, email, marital_status, children_count, temporary_address, permanent_address , start_time, off_time, joining_date, exit_date, salary_type, employee_status, salary
            FROM $employee_table
            WHERE $where_sql
            LIMIT $limit OFFSET $offset;
        " );
        
        if ( $employee_records ) {

            wp_send_json_success( 
        [ 
                'records' => $employee_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }

    /**
     * Callback function of the employee class
     */
    public function display_table() {

        if( !$this->employee_page ) {
            return false;
        }

        $selected_outlet = 0;
        $table_exists = $this->csm_validate_table();
        if( empty( $table_exists ) ) {
            $this->table_check = true;
        }
        
        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles );
        $this->is_outlet_admin = in_array( 'outlet_admin', (array) $this->user->roles );
        $is_outlet_manager = $this->is_outlet_manager;
        $is_outlet_admin = $this->is_outlet_admin;
        if ( $this->is_outlet_manager || $this->is_outlet_admin ) {
            $outlet_id = get_user_meta( $this->user->ID, 'outlet', true );
        } else {
            $outlet_id = ( isset( $_GET['outlet'] ) && !empty( $_GET['outlet'] ) ) ? intval( $_GET['outlet'] ) : 0;
        }

        $this->get_employee_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_employee_table';
            $table_names = $table_exists;
            require_once CSM_TEMPLATES_DIR . 'table-exist.php';
        }

        require_once CSM_TEMPLATES_DIR . 'outlet-select-template.php';
        require_once CSM_TEMPLATES_DIR . 'employee/employee-table-template.php';
        require_once CSM_TEMPLATES_DIR . 'employee/employee-add-update-template.php';
        require_once CSM_TEMPLATES_DIR . 'employee/view-employee-template.php';
        require_once CSM_TEMPLATES_DIR . 'employee/salary-employee-template.php';
    }

    /**
     * Get employee records
     * @param $outlet_id
     */
    public function get_employee_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        } 

        $limit = 20; 
        $offset = 0;
        
        $columns = [ 'id', 'outlet_id', 'name', 'phone_number', 'cnic', 'designation', 'email', 'marital_status', 'children_count', 'temporary_address', 'permanent_address' , 'start_time', 'off_time', 'joining_date', 'exit_date', 'salary_type', 'employee_status', 'salary' ];

        $params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%d'
            ],
            [
                'field' => 'employee_status',
                'value' => 'ex',
                'operator' => '!=',
                'type' => '%s'
            ]
        ];

        $order = "id DESC";

        $employee_records = $this->csm_db_query( 'select', 'csm_employee_data', $params , $columns, $order, $limit, $offset );

        foreach ( $employee_records as $record ) {
    
            $record->employee_data_json = wp_json_encode( [
                'id' => $record->id,
                'outlet_id' => $record->outlet_id,
                'name' => $record->name,
                'phone_number' => $record->phone_number,
                'cnic' => $record->cnic,
                'designation' => $record->designation,
                'email' => $record->email,
                'marital_status' => $record->marital_status,
                'children_count' => $record->children_count,
                'temporary_address' => $record->temporary_address,
                'permanent_address' => $record->permanent_address,
                'start_time' => $record->start_time,
                'off_time' => $record->off_time,
                'joining_date' => $record->joining_date,
                'exit_date' => $record->exit_date,
                'salary_type' => $record->salary_type,
                'employee_status' => $record->employee_status,
                'salary' => $record->salary,
            ] );
        }
    
        $this->employee_records = $employee_records;
    }

    /**
     * Get salary records for the salary popup box
     * @return void
     */
    public function get_salary_record() {
        
        global $wpdb;
    
        if ( ! check_ajax_referer( 'salary_record_nonce', 'nonce', false ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid nonce.', 'cafe-sultan-management' ),
            ] );
        }
        
        $employee_id = intval( $_POST['employee_id'] );
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $month = date('F');
        $last_month = date('F', strtotime('first day of last month'));
    
        if ( !$employee_id || !$outlet_id ) {
            wp_send_json_error( [
                'message' => __( 'Outlet or Employee ID is invalid.', 'cafe-sultan-management' )
            ] );
        }
    
        $last_salary_records = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT employee_attendance.attendance, 
                        employee_attendance.advance_pay, 
                        employee_attendance.date, 
                        employee_salary.amount_paid AS advance 
                 FROM `wp_csm_employee_attendance` AS employee_attendance
                 LEFT JOIN `wp_csm_employee_salary` AS employee_salary 
                 ON employee_attendance.advance_pay = employee_salary.id
                 WHERE employee_attendance.outlet_id = %d 
                 AND employee_attendance.employee_id = %d 
                 AND DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%%W %%e %%M %%Y'), '%%M') = %s 
                 ORDER BY employee_attendance.id DESC",
                $outlet_id,
                $employee_id,
                $last_month
            )
        );      

        $salary_records = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT employee_attendance.attendance, 
                        employee_attendance.advance_pay, 
                        employee_attendance.advance_pay_reason, 
                        employee_attendance.date, 
                        employee_salary.amount_paid AS advance 
                 FROM `wp_csm_employee_attendance` AS employee_attendance
                 LEFT JOIN `wp_csm_employee_salary` AS employee_salary 
                 ON employee_attendance.advance_pay = employee_salary.id
                 WHERE employee_attendance.outlet_id = %d 
                 AND employee_attendance.employee_id = %d 
                 AND DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%%W %%e %%M %%Y'), '%%M') = %s 
                 ORDER BY employee_attendance.id DESC",
                $outlet_id,
                $employee_id,
                $month
            )
        );   
        
        $pay_type = "salary";
        $get_total_paid = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT month_paid
                 FROM `wp_csm_employee_salary`
                 WHERE outlet_id = %d 
                 AND employee_id = %d 
                 AND DATE_FORMAT(STR_TO_DATE(date, '%%W %%e %%M %%Y'), '%%M') = %s
                 AND pay_type = %s",
                $outlet_id,
                $employee_id,
                $month,
                $pay_type
            )
        );  
        
        $total_paid = !empty( $get_total_paid ) ? $get_total_paid[0]->month_paid : 0;
    
        if ( !empty( $salary_records ) ) {

            wp_send_json_success( [
                'records' => $salary_records,
                'last_month_records' => $last_salary_records,
                'total_paid' => $total_paid,
                'month' => $month,
            ] );
        } else {
            wp_send_json_error( [
                'message' => __( 'No records found.', 'cafe-sultan-management' ),
                'month' => $month,
            ]);
        }
    }
    
    /**
     * Pay Employee salary records for the salary popup box
     * @return void
     */
    public function pay_employee_salary() {
        
        global $wpdb;
    
        if ( ! check_ajax_referer( 'salary_paid_record_nonce', 'nonce', false ) ) {
            wp_send_json_error( [
                'message' => __( 'Invalid nonce.', 'cafe-sultan-management' ),
            ] );
        }
        
        $employee_id = intval( $_POST['employee_id'] );
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $salary_paid = isset( $_POST['salary_paid'] ) ? intval( $_POST['salary_paid'] ) : 0;
        $month = date( 'F' );
        $pay_type = "salary";
    
        if ( !$employee_id || !$outlet_id ) {
            wp_send_json_error( [
                'message' => __( 'Outlet or Employee ID is invalid.', 'cafe-sultan-management' )
            ] );
        }     

        $salary_paid_records = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT id, month_paid
                FROM `wp_csm_employee_salary`
                 WHERE outlet_id = %d 
                 AND employee_id = %d 
                 AND DATE_FORMAT(STR_TO_DATE(date, '%W %e %M %Y'), '%M') = %s
                 AND pay_type = %s",
                $outlet_id,
                $employee_id,
                $month,
                $pay_type
            )
        );   

        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
        if ( !empty( $salary_paid_records ) ) {

            $salary_id = $salary_paid_records[0]->id;
            $where = ['id' => $salary_id];
            $format = [ '%d' ];
            $where_format = ['%d'];

            $data = [
                'employee_id' => $employee_id, 
                'outlet_id' => $outlet_id,
                'month_paid' => $salary_paid,
            ];

            $result = $wpdb->update( $employee_salary_table, $data, $where, $format, $where_format );

        } else {
            $data = [
                'employee_id' => $employee_id, 
                'outlet_id' => $outlet_id,
                'pay_type' => "salary",
                'month_paid' => $salary_paid,
                'date' => date( 'l j F Y' )
            ];
    
            $result = $this->csm_db_insert( 'csm_employee_salary', $data );
        }
    
        if ( !empty( $result ) ) {

            wp_send_json_success( [
                'records' => $data,
            ] );
        }
    }

    /**
     * Filtering records for salary popup box
     * @return void
     */
    public function get_salary_filter_records() {
    
        global $wpdb;
    
        check_ajax_referer( 'salary_filter_record_nonce', 'nonce' );
    
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $employee_id = isset( $_POST['employee_id'] ) ? intval( $_POST['employee_id'] ) : 0;
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
    
        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "employee_attendance.outlet_id = %d", $outlet_id );
        $where_conditions[] = $wpdb->prepare( "employee_attendance.employee_id = %d", $employee_id );

        $all_months = [];
        $month = date( 'F' ); 
        if ( !empty( $period_filter ) ) {

            if ( 'current_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
                $all_months[] = date( 'F' );
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
                $all_months[] = date( 'F', strtotime( 'last month' ) );
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";

                $start_date_obj = new DateTime( $start_date );
                $end_date_obj = new DateTime( $end_date );

                $current_date = $start_date_obj;
                while ( $current_date <= $end_date_obj ) {
                    $all_months[] = $current_date->format( 'F' );
                    $current_date->modify( 'first day of next month' ); 
                }
            }
        } else {
            $where_conditions[] = $wpdb->prepare(
                "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%%W %%e %%M %%Y'), '%%M') = %s",
                $month
            );
            $all_months[] = $month;
        }
        

        $where_sql = implode( ' AND ', $where_conditions );
    
        $attendance_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
    
        $attendance_records = $wpdb->get_results( "
            SELECT employee_attendance.attendance, 
                employee_attendance.advance_pay, 
                employee_attendance.advance_pay_reason, 
                employee_attendance.date, 
                employee_salary.amount_paid AS advance 
            FROM $attendance_table AS employee_attendance
            LEFT JOIN $employee_salary_table AS employee_salary 
            ON employee_attendance.advance_pay = employee_salary.id
            WHERE $where_sql
            ORDER BY employee_attendance.id DESC
        " );
    
        $response_data = [];
        if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
            $response_data = [ 
                'start_date' => $start_date,
                'end_date' => $end_date 
            ];
        }

        if ( $attendance_records ) {
    
            wp_send_json_success( 
                [ 
                    'records' => $attendance_records,
                    'month' => $all_months,
                    'dates' => $response_data,
                ] 
            );
        } else {
            wp_send_json_error( [ 
                'message' => 'No records found.',
                'month' => $all_months,
                'dates' => $response_data
            ] );
        }
    }
}

Cafe_Sultan_Employee::instance();

