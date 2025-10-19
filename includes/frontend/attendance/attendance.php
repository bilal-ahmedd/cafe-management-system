<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_Frontend_Attendance
 */
class Cafe_Sultan_Frontend_Attendance extends CSM_Table_Query {
    
    private static $instance = null;
    private $outlet_id = 0;
    private $employee_id = 0;
    private $table_check = false;
    private $attendance_records = [];
    private $employee_records = [];
    private $user;
    private $is_outlet_manager = true;
    private $is_outlet_admin = true;
    private $attendance_page = false;

    /**
     * Instance function
     */
    public static function instance() {
        
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Frontend_Attendance ) ) {
            
            self::$instance = new self;
            self::$instance->hooks();
        }
        return self::$instance;
    }

    /**
     * Adding hook to enqueue js files in the function
     */
    private function hooks() {
        
        add_action( 'template_redirect', [ $this, 'check_attendance_page' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'csm_attendance_enqueue' ] );
        add_action( 'wp_ajax_create_csm_attendance_table', [ $this , 'create_csm_attendance_table' ] );
        add_action( 'wp_ajax_insert_attendance_details', [ $this , 'insert_attendance_details'] );
        add_action( 'wp_ajax_update_attendance_record', [ $this, 'update_attendance_record' ] );
        add_action( 'wp_ajax_get_attendance_filtered_data', [ $this, 'get_attendance_filtered_data' ] );
        add_action( 'wp_ajax_load_paginated_attendance_records', [ $this, 'load_paginated_attendance_records' ] );
        add_shortcode( 'manage_attendance' , [ $this, 'display_table' ] );
    }

    /**
     * Checking page is attendance or not
     */
    public function check_attendance_page() {
        
        if ( is_page( 'attendance' ) ) {
            $this->attendance_page = true;
        }
    }


    /**
     * Attendance Functionality Files added and nonce creation
     */
    public function csm_attendance_enqueue() {
        
        if( !$this->attendance_page ) {
            return false;
        }

        $this->user = wp_get_current_user();
        $this->is_outlet_manager = in_array( 'outlet_manager', (array) $this->user->roles ) && !in_array( 'administrator', (array) $this->user->roles );
    
        $outlet_manager = false;
        if ( $this->is_outlet_manager ) {
            $outlet_manager = true;
        }

        wp_enqueue_style( 'csm-frontend-attendance-style', CSM_ASSETS_URL . 'frontend/css/attendance/csm-attendance.css', [], rand( 999, 99999), 'all' );
        wp_enqueue_script( 'csm-attendance-script', CSM_ASSETS_URL . 'frontend/js/attendance/csm-attendance.js', ['jquery'], rand( 999, 99999), true );
        wp_localize_script( 'csm-attendance-script', 'CSM_ATTENDANCE', [
            'ajaxUrl'                            => admin_url( 'admin-ajax.php' ),
            'outlet_manager'                     => $outlet_manager,
            'confirmation_text'                  => __( 'Make sure to take db back first before doing the process.', 'cafe-sultan-management' ),
            'processing'                         => __( 'processing...', 'cafe-sultan-management' ),
            'create_table'                       => __( 'Create tables', 'cafe-sultan-management' ),
            'error_text'                         => __( 'Error', 'cafe-sultan-management' ),
            'insert_attendance'                  => __( 'Add Attendance', 'cafe-sultan-management' ),
            'update_attendance'                  => __( 'Update Attendance', 'cafe-sultan-management' ),
            'update'                             => __( 'Update', 'cafe-sultan-management' ),
            'publish'                            => __( 'Publish', 'cafe-sultan-management' ),
            'fields_missing_message'             => __( 'Attendance fields are missing', 'cafe-sultan-management' ),
            'recording_message'                  => __( 'Recording attendance...', 'cafe-sultan-management' ),
            'update_message'                     => __( 'Updating attendance...', 'cafe-sultan-management' ),
            'ajax_request_failed'                => __( 'AJAX request failed:', 'cafe-sultan-management' ),
            'failed_insert_message'              => __( 'Failed to insert attendance record.', 'cafe-sultan-management' ),
            'error_update_message'               => __( 'Failed to update attendance record:', 'cafe-sultan-management' ),
            'error_time_same_message'            => __( 'Checkin & Checkout time cannot be same', 'cafe-sultan-management' ),
            'check_out_time_error_message'       => __( 'Checkout time must be greater than check in time', 'cafe-sultan-management' ),
            'check_out_time_ahead_error_message' => __( 'Checkout time must be 1 hour ahead of check in time', 'cafe-sultan-management' ),
            'no_record_message'                  => __( 'No records found.', 'cafe-sultan-management' ),
            'load_more_text'                     => __( 'Load More', 'cafe-sultan-management' ),
            'no_more_record_text'                => __( 'No More Record', 'cafe-sultan-management' ),
            'create_table_nonce'                 => wp_create_nonce( 'create_attendance_tables_nonce' ),
            'insert_attendance_nonce'            => wp_create_nonce( 'insert_attendance_detail_nonce' ),
            'update_attendance_nonce'            => wp_create_nonce( 'update_attendance_record_nonce' ),
            'filter_nonce'                       => wp_create_nonce( 'filter_attendance_record_nonce' ),
            'search_nonce'                       => wp_create_nonce( 'search_attendance_record_nonce' ),
            'attendance_data_nonce'              => wp_create_nonce( 'attendance_data_record_nonce' ),
            
        ] );
    }

    /**
     * Create attendance tables
     */
    public function create_csm_attendance_table() {

        check_ajax_referer( 'create_attendance_tables_nonce', 'nonce' );

        if ( isset( $_POST['tables'] ) && !empty( $_POST['tables'] ) ) {
            
            $table_names = json_decode( stripslashes( $_POST['tables'] ), true );
    
            if ( is_array( $table_names ) ) {
                foreach ( $table_names as $table_name ) {
                    switch ( $table_name ) {

                        case 'csm_employee_data':
                            if ( !class_exists( 'CSM_Create_Employee' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.emp.php';     
                            }
                            $employee = new CSM_Create_Employee();
                            $employee->create_table();
                            break;

                        case 'csm_employee_attendance':
                            if ( !class_exists( 'CSM_Create_Employee_Attendance' ) ) {
                                require_once CSM_INCLUDES_DIR . 'db/models/class.emp_attend.php';
                            }
                            $employee_attendance = new CSM_Create_Employee_Attendance();
                            $employee_attendance->create_table();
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
     * Insert Options for attendance
     */
    public function insert_attendance_details() {
        
        global $wpdb;

        check_ajax_referer( 'insert_attendance_detail_nonce', 'nonce' );

        if ( !isset( $_POST['employee_id'] ) || 
             !isset( $_POST['attendance'] ) ||
             !isset( $_POST['leave_reason'] ) ||
             !isset( $_POST['advance'] ) ||
             !isset( $_POST['reason'] ) ||
             !isset( $_POST['outlet_id'] ) ) {
                wp_send_json_error( [ 'message' => __( 'Failed to add attendance record as required fields are empty', 'cafe-sultan-management' ) ] );
        }

        $employee_id = sanitize_text_field( $_POST['employee_id'] );
        $check_in = sanitize_text_field( $_POST['check_in'] );
        $check_out = sanitize_text_field( $_POST['check_out'] );
        $attendance = sanitize_text_field( $_POST['attendance'] );
        $leave_reason = sanitize_text_field( $_POST['leave_reason'] );
        $advance = sanitize_text_field( $_POST['advance'] );
        $reason = sanitize_text_field( $_POST['reason'] );
        $date = sanitize_text_field( $_POST['date'] );
        $outlet_id = intval( $_POST['outlet_id'] );
        $current_time = new DateTime( 'now', new DateTimeZone('UTC') );
        $date = $current_time->format( 'l j F Y' );

        $attendance_params = [
            [
                'field' => 'date',
                'value' => $date,
                'operator' => '=',
                'type' => '%s'
            ],
            [
                'field' => 'employee_id',
                'value' => $employee_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        if( $employee_id ) {

            $employee_params = [
                [
                    'field' => 'outlet_id',
                    'value' => $outlet_id,
                    'operator' => '=',
                    'type' => '%s'
                ],
                [
                    'field' => 'id',
                    'value' => $employee_id,
                    'operator' => '=',
                    'type' => '%s'
                ]
            ];
    
            $columns = [ 'name' ];
            $get_category = $this->csm_db_query( 'select', 'csm_employee_data', $employee_params, $columns );
           
            $employee_name = $get_category[0]->name;

        }

        $attendance_columns = [ 'id' ];

        $get_attendance = $this->csm_db_query( 'select', 'csm_employee_attendance', $attendance_params , $attendance_columns );

        $employee_salary_params = [
            [
                'field' => 'date',
                'value' => $date,
                'operator' => '=',
                'type' => '%s'
            ],
            [
                'field' => 'employee_id',
                'value' => $employee_id,
                'operator' => '=',
                'type' => '%d'
            ],
            [
                'field' => 'pay_type',
                'value' => "advance",
                'operator' => '=',
                'type' => '%s'
            ]
        ];

        $columns = [ 'amount_paid' ];

        $get_salary = $this->csm_db_query( 'select', 'csm_employee_salary', $employee_salary_params, $columns );

        if ( !empty( $get_attendance ) && !empty( $get_salary ) ) {

            wp_send_json_error( [ 'message' => __( "Attendance is already marked today.", 'cafe-sultan-management' ) ] );
            return;
        }

        $employee_salary_data = [
            'employee_id' => $employee_id, 
            'outlet_id' => $outlet_id, 
            'amount_paid' => $advance, 
            'pay_type' => "advance",
            'month_paid' => "",
            'date' => $date
        ];

        $salary_result = $this->csm_db_insert( 'csm_employee_salary', $employee_salary_data );
        $salary_id = $wpdb->insert_id;

        $attendance_data = [
            'employee_id' => $employee_id, 
            'outlet_id' => $outlet_id, 
            'check_in' => $check_in, 
            'check_out' => $check_out, 
            'attendance' => $attendance,
            'leave_reason' => $leave_reason,
            'advance_pay' => $salary_id,
            'advance_pay_reason' => $reason,
            'date' => $date
        ];
        

        $result = $this->csm_db_insert( 'csm_employee_attendance', $attendance_data );
        $new_id = $wpdb->insert_id;

        wp_send_json_success( 
            [ 
                'message'       => __( 'Employee attendance has been added successfully.', 'cafe-sultan-management' ), 
                'attendance_data'  => array_merge( $attendance_data, [ 'id' => $new_id, 'employee_name' => $employee_name, 'advance' => $advance ] )
            ]
        );  
    }

    /**
     * Update employee records in the modalbox
     * @return void
     */
    public function update_attendance_record() {
        
        global $wpdb;

        check_ajax_referer( 'update_attendance_record_nonce', 'nonce' );
        
        $attendance_id = isset( $_POST['attendance_id'] ) ? intval( $_POST['attendance_id'] ) : 0;
        
        if ( !$attendance_id ) {
            wp_send_json_error(__( "Invalid employee ID." , 'cafe-sultan-management' ) );
        }

        $employee_id = sanitize_text_field( $_POST['employee_id'] );
        $check_in = sanitize_text_field( $_POST['check_in'] );
        $check_out = sanitize_text_field( $_POST['check_out'] );
        $attendance = sanitize_text_field( $_POST['attendance'] );
        $leave_reason = sanitize_text_field( $_POST['leave_reason'] );
        $advance = intval( $_POST['advance'] );
        $reason = sanitize_text_field( $_POST['reason'] );
        $outlet_id = intval( $_POST['outlet_id'] );
    
        if ( !$attendance && !$employee_id ) {
            wp_send_json_error( __( "Invalid input data.", 'cafe-sultan-management' ) );
        }

        $employee_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';

        $employee_attendance_params = [
            [
                'field' => 'id',
                'value' => $attendance_id,
                'operator' => '=',
                'type' => '%d'
            ],
            [
                'field' => 'employee_id',
                'value' => $employee_id,
                'operator' => '=',
                'type' => '%d'
            ]
        ];

        $columns = [ 'advance_pay' ];

        $get_attendance = $this->csm_db_query( 'select', 'csm_employee_attendance', $employee_attendance_params, $columns );
        $advance_id = !empty( $get_attendance ) ? intval( $get_attendance[0]->advance_pay ) : 0;

        if ( $advance_id > 0 ) {

            $employee_salary_data = [
                'amount_paid' => $advance,
                'pay_type' => 'advance',
                'month_paid' => ''
            ];
    
            $salary_where = [ 'id' => $advance_id ];
            $salary_format = [ '%f', '%s', '%s' ];
            $salary_where_format = [ '%d' ];
    
            $salary_updated = $wpdb->update( $employee_salary_table, $employee_salary_data, $salary_where, $salary_format, $salary_where_format );
        }

        $data = [
            'employee_id' => $employee_id, 
            'outlet_id' => $outlet_id, 
            'check_in' => $check_in, 
            'check_out' => $check_out, 
            'attendance' => $attendance,
            'leave_reason' => $leave_reason,
            'advance_pay' => $advance,
            'advance_pay_reason' => $reason,
        ];

        $where = ['id' => $attendance_id];
        $format = [ '%d','%d','%s','%s','%s','%s','%d', '%s' ];
        $where_format = ['%d'];

        $updated = $wpdb->update( $employee_table, $data, $where, $format, $where_format );

        if ( $updated === false ) {
            wp_send_json_error( __( "Failed to update attendance record.", 'cafe-sultan-management' ) );
        }

        wp_send_json_success( [ 
            'message'    => __( 'attendance record updated successfully.', 'cafe-sultan-management' ), 
            'attendance_data'  => array_merge( $data ),
            'advance_pay' => $advance
        ] );
    }
    
    /**
     * Applying conditions and showing the table for the employee attendance
     */
    public function display_table() {

        if( !$this->attendance_page ) {
            return false;
        }

        $selected_outlet = 0;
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

        $this->get_attendance_records( $outlet_id );

        if( !$this->table_check ) {
            $ajax_action = 'create_csm_attendance_table';
            require_once CSM_TEMPLATES_DIR . 'table-exist.php';
        }

        ob_start();
        
        if ( ! current_user_can( 'administrator' ) && ! current_user_can( 'supervisor' ) && ! current_user_can( 'outlet_manager' ) && ! current_user_can( 'outlet_admin' ) ) {
            return '<div class="dpm-no-access-message">
                    <strong>' . __( 'Error:', 'cafe-sultan-management' ) . '</strong> ' . __( 'You do not have permission to access this page.', 'cafe-sultan-management' ) . '
                </div>';
        }
        
        require_once CSM_TEMPLATES_DIR . 'outlet-select-template.php';
        require_once CSM_TEMPLATES_DIR . 'attendance/attendance-table-template.php';
        require_once CSM_TEMPLATES_DIR . 'attendance/attendance-add-update-template.php';
        require_once CSM_TEMPLATES_DIR . 'attendance/view-attendance-template.php';

        $content = ob_get_contents();

        ob_get_clean();
        return $content;

    }

    /**
     * If table not exist will pass in the array
     */
    public function csm_validate_table() {
        
        global $wpdb;
        
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $employee_attendance_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
    
        $not_exist_tables = [];

        if ( !$this->csm_table_exists( $employee_table ) ) {
            $not_exist_tables[] = 'csm_employee_data';
        }
        if ( !$this->csm_table_exists( $employee_attendance_table ) ) {
            $not_exist_tables[] = 'csm_employee_attendance';
        }
        if ( !$this->csm_table_exists( $employee_salary_table ) ) {
            $not_exist_tables[] = 'csm_employee_salary';
        }
    
        return $not_exist_tables;
    }
        
    public function get_attendance_records( $outlet_id ) {

        global $wpdb;

        if ( !$this->table_check ) {
            return false;
        }
        
        $attendance_params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%s'
            ]
        ];

        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "employee_attendance.outlet_id = %d", $outlet_id );
        $where_conditions[] = $wpdb->prepare( "employee.employee_status != %s", "ex" );
    
        $where_sql = implode( ' AND ', $where_conditions );
    
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $attendance_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
    
        $attendance_records = $wpdb->get_results( "
            SELECT
            employee_attendance.id,
            employee_attendance.employee_id,
            employee_attendance.outlet_id,
            employee_attendance.check_in,
            employee_attendance.check_out,
            employee_attendance.attendance,
            employee_attendance.leave_reason,
            employee_attendance.advance_pay,
            employee_attendance.advance_pay_reason,
            employee_attendance.date,
            employee.id AS employee_id,
            employee.name,
            employee_salary.amount_paid AS advance
        FROM $attendance_table AS employee_attendance
        RIGHT JOIN $employee_table AS employee ON employee_attendance.employee_id = employee.id
        LEFT JOIN $employee_salary_table AS employee_salary ON employee_attendance.advance_pay = employee_salary.id
        WHERE $where_sql
        GROUP BY employee_attendance.id, employee.id, employee_attendance.employee_id, employee_attendance.outlet_id, employee_attendance.check_in, employee_attendance.check_out, employee_attendance.attendance, employee_attendance.leave_reason, employee_attendance.date, employee.name
        ORDER BY employee_attendance.id DESC
        LIMIT 30 OFFSET 0;
        " );

        $employee_params = [
            [
                'field' => 'outlet_id',
                'value' => $outlet_id,
                'operator' => '=',
                'type' => '%s'
            ],
            [
                'field' => 'employee_status',
                'value' => 'ex',
                'operator' => '!=',
                'type' => '%s'
            ]
        ];

        $columns = [ 'id', 'outlet_id', 'name' ];

        $this->employee_records = $this->csm_db_query( 'select', 'csm_employee_data',  $employee_params, $columns );
        foreach ( $attendance_records as $record ) {

            $record->attendance_data_json = wp_json_encode( [
                'id'           => $record->id,
                'employee_id'  => $record->employee_id,
                'outlet_id'    => $record->outlet_id,
                'check_in'     => $record->check_in,
                'check_out'    => $record->check_out,
                'attendance'   => $record->attendance,
                'leave_reason' => $record->leave_reason,
                'advance_pay'  => $record->advance_pay,
                'advance_pay_reason' => $record->advance_pay_reason,
                'date'         => $record->date,
                'name'         => $record->name,
                'advance'         => $record->advance
            ] );
            
            $this->attendance_records = $attendance_records;
        } 
        
    }

    /**
     * Filtering records
     * @return void
     */
    public function get_attendance_filtered_data() {
    
        global $wpdb;
    
        if ( isset( $_POST['search_value'] ) ) { 

            check_ajax_referer( 'search_attendance_record_nonce', 'nonce' );
        } else {

            check_ajax_referer( 'filter_attendance_record_nonce', 'nonce' );
        }
    
        $employee_filter = isset( $_POST['employee_filter'] ) && $_POST['employee_filter'] !== '' ? intval( $_POST['employee_filter'] ) : '';
        $attendance_filter = isset( $_POST['attendance_filter'] ) && $_POST['attendance_filter'] !== 'all_attendance' ? sanitize_text_field( $_POST['attendance_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';
    
        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 30; 
        $offset = ( $current_page - 1 ) * $limit;
    
        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }
    
        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "employee_attendance.outlet_id = %d", $outlet_id );
    
        if ( !empty( $employee_filter ) ) {
            $where_conditions[] = $wpdb->prepare( "employee_attendance.employee_id = %d", $employee_filter );
        }
    
        if ( !empty( $attendance_filter ) ) {
            $where_conditions[] = $wpdb->prepare( "employee_attendance.attendance = %s", $attendance_filter );
        }
    
        if ( !empty( $period_filter ) ) {

            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }
            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }
            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 WEEK) AND WEEK(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = WEEK(CURDATE() - INTERVAL 1 WEEK)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            } 
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(employee_attendance.date LIKE %s OR employee_attendance.attendance LIKE %s)", $like_search, $like_search );
        }
    
        $order_by = "";
        if ( empty( $employee_filter ) && empty( $attendance_filter ) && empty( $period_filter ) && empty( $search_value ) ) {

           $order_by = "ORDER BY employee_attendance.id DESC"; 
        }

        $where_sql = implode( ' AND ', $where_conditions );
    
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $attendance_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';
    
        $attendance_records = $wpdb->get_results( "
            SELECT
                employee_attendance.id,
                employee_attendance.employee_id,
                employee_attendance.outlet_id,
                employee_attendance.check_in,
                employee_attendance.check_out,
                employee_attendance.attendance,
                employee_attendance.leave_reason,
                employee_attendance.advance_pay,
                employee_attendance.advance_pay_reason,
                employee_attendance.date,
                employee.id AS employee_id,
                employee.name,
                employee_salary.amount_paid AS advance
            FROM $attendance_table AS employee_attendance
            RIGHT JOIN $employee_table AS employee ON employee_attendance.employee_id = employee.id
            LEFT JOIN $employee_salary_table AS employee_salary ON employee_attendance.advance_pay = employee_salary.id
            WHERE $where_sql
            GROUP BY employee_attendance.id, employee.id, employee_attendance.employee_id, employee_attendance.outlet_id, employee_attendance.check_in, employee_attendance.check_out, employee_attendance.attendance, employee_attendance.leave_reason, employee_attendance.date, employee.name
            $order_by
            LIMIT $limit OFFSET $offset;
        " );
        
        if ( $attendance_records ) {
            wp_send_json_success( 
                [ 
                    'records' => $attendance_records,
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
    public function load_paginated_attendance_records() {
        
        global $wpdb;
    
        if ( isset( $_POST['attendance_data_records'] ) ) {
            check_ajax_referer( 'attendance_data_record_nonce', 'nonce' );  
        }

        $outlet_id = isset( $_POST['outlet_id'] ) ? intval( $_POST['outlet_id'] ) : 0;
        $employee_filter = isset( $_POST['employee_filter'] ) && $_POST['employee_filter'] !== '' ? intval( $_POST['employee_filter'] ) : '';
        $attendance_filter = isset( $_POST['attendance_filter'] ) && $_POST['attendance_filter'] !== 'all_attendance' ? sanitize_text_field( $_POST['attendance_filter'] ) : '';
        $period_filter = isset( $_POST['period_filter'] ) && $_POST['period_filter'] !== 'all_period' ? sanitize_text_field( $_POST['period_filter'] ) : '';
        $start_date = isset( $_POST['start_date'] ) && $_POST['start_date'] !== '' ? sanitize_text_field( $_POST['start_date'] ) : '';
        $end_date = isset( $_POST['end_date'] ) && $_POST['end_date'] !== '' ? sanitize_text_field( $_POST['end_date'] ) : '';
        $search_value = isset( $_POST['search_value'] ) ? sanitize_text_field( $_POST['search_value'] ) : '';

        $current_page = isset( $_POST['current_page'] ) ? intval( $_POST['current_page'] ) : 1;
        $limit = 30; 
        $offset = ($current_page - 1)* $limit;

        if ( empty( $outlet_id ) ) {
            wp_send_json_error( 'Invalid outlet ID.' );
            return;
        }

        $where_conditions = [];
        $where_conditions[] = $wpdb->prepare( "employee_attendance.outlet_id = %d", $outlet_id );

        if ( !empty( $employee_filter ) ) {
            $where_conditions[] = $wpdb->prepare( "employee_attendance.employee_id = %d", $employee_filter );
        }
    
        if ( !empty( $attendance_filter ) ) {
            $where_conditions[] = $wpdb->prepare( "employee_attendance.attendance = %s", $attendance_filter );
        }
    
        if ( !empty( $period_filter ) ) {

            if ( 'yesterday' === $period_filter ) {

                $where_conditions[] = "DATE(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = CURDATE() - INTERVAL 1 DAY";
            }
            if ( 'this_week' === $period_filter ) {

                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE())
                AND WEEK(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = WEEK(CURDATE())";
            }
            if ( 'last_week' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 WEEK) AND WEEK(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = WEEK(CURDATE() - INTERVAL 1 WEEK)";
            }
            if ( 'this_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE(), '%Y-%m')";
            }
            if ( 'last_month' === $period_filter ) {
                $where_conditions[] = "DATE_FORMAT(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y'), '%Y-%m') = DATE_FORMAT(CURDATE() - INTERVAL 1 MONTH, '%Y-%m')";
            }
            if ( 'this_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE())";
            }
            if ( 'last_year' === $period_filter ) {
                $where_conditions[] = "YEAR(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) = YEAR(CURDATE() - INTERVAL 1 YEAR)";
            }
            if ( 'custom_date' === $period_filter && !empty( $start_date ) && !empty( $end_date ) ) {
                $where_conditions[] = "DATE(STR_TO_DATE(employee_attendance.date, '%W %d %M %Y')) BETWEEN '$start_date' AND '$end_date'";
            } 
        }
    
        if ( !empty( $search_value ) ) {
            $like_search = '%' . $wpdb->esc_like( $search_value ) . '%';
            $where_conditions[] = $wpdb->prepare( "(employee_attendance.date LIKE %s OR employee_attendance.attendance LIKE %s)", $like_search, $like_search );
        }

        $order_by = "";
        if ( empty( $employee_filter ) && empty( $attendance_filter ) && empty( $period_filter ) && empty( $search_value ) ) {

           $order_by = "ORDER BY employee_attendance.id DESC"; 
        }
        
        $where_sql = implode( ' AND ', $where_conditions );
        
        $employee_table = $wpdb->prefix . 'csm_employee_data';
        $attendance_table = $wpdb->prefix . 'csm_employee_attendance';
        $employee_salary_table = $wpdb->prefix . 'csm_employee_salary';

        $attendance_records = $wpdb->get_results( "
            SELECT
                employee_attendance.id,
                employee_attendance.employee_id,
                employee_attendance.outlet_id,
                employee_attendance.check_in,
                employee_attendance.check_out,
                employee_attendance.attendance,
                employee_attendance.leave_reason,
                employee_attendance.advance_pay,
                employee_attendance.advance_pay_reason,
                employee_attendance.date,
                employee.id AS employee_id,
                employee.name,
                employee_salary.amount_paid AS advance
            FROM $attendance_table AS employee_attendance
            RIGHT JOIN $employee_table AS employee ON employee_attendance.employee_id = employee.id
            LEFT JOIN $employee_salary_table AS employee_salary ON employee_attendance.advance_pay = employee_salary.id
            WHERE $where_sql
            GROUP BY employee_attendance.id, employee.id, employee_attendance.employee_id, employee_attendance.outlet_id, employee_attendance.check_in, employee_attendance.check_out, employee_attendance.attendance, employee_attendance.leave_reason, employee_attendance.date, employee.name
            $order_by
            LIMIT $limit OFFSET $offset;
        " );

        if ( $attendance_records ) {

            wp_send_json_success( 
        [ 
                'records' => $attendance_records,
                'limit' => $limit,
                'current_page' => $current_page,
                ] 
            );
        } else {

            wp_send_json_error( 'No records found.' );
        }
    }
}

Cafe_Sultan_Frontend_Attendance::instance();