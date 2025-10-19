(function ($) {
  "use strict";

  $(document).ready(function () {
    let CSM_Employee = {
      init: function () {
        this.disabledInput();
        this.showModalBox();
        this.hideModalBox();
        this.displayEmployeeDetails();
        this.createTable();
        this.insertEmployee();
        this.fieldsValidation();
        this.removeEmployee();
        this.updateEmployee();
        this.filterEmployee();
        this.searchEmployee();
        this.paginationButtons();
        this.salaryCount();
        this.paySalary();
        this.salaryFilter();
      },

        /**
         * Reset the values in the modalbox
         */
        resetData: function() {

            $( '#full_name' ).val( '' );
            $( '#phone_number' ).val( '' );
            $( '#cnic' ).val( '' );
            $( '#designation' ).val( '' );
            $( '#email_address' ).val( '' );
            $( '#marital_status' ).val( 'select_marital_status' );
            $( '#children_count' ).val( '' );
            $( '#temporary_address' ).val( '' );
            $( '#permanent_address' ).val( '' );
            $( '#start_time' ).val( '' );
            $( '#off_time' ).val( '' );
            $( '#joining_date' ).val( '' );
            $( '#exit_date' ).val( '' );
            $( '#salary_type' ).val( 'select_salary_type' );
            $( '#salary' ).val( '' );
            $( '#employee_status' ).val( 'select_employee_status' );
        },

        /**
         * Compile all the employee details and populate it in this function
         */
        compileEmployeeRecords: function( self ) {
                    
            let parentRow = self.closest( 'tr' );
            let employeeData = {
                full_name: parentRow.find( 'td:nth-child(1) strong' ).text().trim(),
                phone_number: parentRow.find( 'td:nth-child(2) .display-value' ).text().trim(),
                cnic: parentRow.find( 'td:nth-child(3) .display-value' ).text().trim(),
                designation: parentRow.find( 'td:nth-child(4) .display-value' ).text().trim(),
                email_address: parentRow.find( 'td:nth-child(5) .display-value' ).text().trim(),
                marital_status: parentRow.find( 'td:nth-child(6) .display-value' ).text().trim(),
                permanent_address: parentRow.find( 'td:nth-child(7) .display-value' ).text().trim(),
                employee: parentRow.data( 'employee' ),
                id: self.data( 'employee-id' )
            };
            
            $( '#full_name' ).val( employeeData.full_name ).change();
            $( '#phone_number' ).val( employeeData.phone_number ).change();
            $( '#cnic' ).val( employeeData.cnic ).change();
            $( '#designation' ).val( employeeData.designation ).change();
            $( '#email_address' ).val( employeeData.email_address ).change();
            $( '#marital_status' ).val( employeeData.marital_status ).change();
            $( '#permanent_address' ).val( employeeData.employee.permanent_address ).change();
            $( '#children_count' ).val( employeeData.employee.children_count ).change();
            $( '#temporary_address' ).val( employeeData.employee.temporary_address ).change();
            $( '#start_time' ).val( employeeData.employee.start_time ).change();
            $( '#off_time' ).val( employeeData.employee.off_time ).change();
            $( '#joining_date' ).val( employeeData.employee.joining_date ).change();
            $( '#exit_date' ).val( employeeData.employee.exit_date ).change();
            $( '#salary_type' ).val( employeeData.employee.salary_type ).change();
            $( '#salary' ).val( employeeData.employee.salary ).change();
            $( '#employee_status' ).val( employeeData.employee.employee_status ).change();
            
            $( '#csm-employee-modal-form' ).data( 'employee-id', employeeData.id );
            $( '#csm-employee-modal-form input, #csm-employee-modal-form select' ).change();
        }, 

        /**
         * Render Employee details to view only in modal box
         */
        renderEmployee: function( employeeData ) {
                    
            let employeeDetailsFirst = $( '#csm-view-employee-modal .employee-details:first-child tbody' );
            let employeeDetailsLast = $( '#csm-view-employee-modal .employee-details:last-child tbody' );
        
            employeeDetailsFirst.find( 'td' ).empty();
            employeeDetailsLast.find( 'td' ).empty();
        
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 0 ).text( employeeData.name );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 1 ).text( employeeData.phone_number );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 2 ).text( employeeData.cnic );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 3 ).text( employeeData.designation );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 4 ).text( employeeData.email );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 5 ).text( employeeData.marital_status );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 6 ).text( employeeData.children_count );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 7 ).text( employeeData.temporary_address );
            $( '#csm-view-employee-modal .employee-details:first-child td' ).eq( 8 ).text( employeeData.permanent_address );

            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 0 ).text( employeeData.start_time );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 1 ).text( employeeData.off_time );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 2 ).text( employeeData.joining_date );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 3 ).text( employeeData.exit_date );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 4 ).text( employeeData.salary_type );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 5 ).text( employeeData.salary );
            $( '#csm-view-employee-modal .employee-details:last-child td' ).eq( 6 ).text( employeeData.employee_status );
        },
        
        renderSalary: function( self = "" ) {
            let parentRow = self.closest( 'tr' );
            let employeeName = parentRow.find( 'td:nth-child(1) .display-value' ).text().trim();
            $( "#csm-salary-employee-modal h2" ).text( CSM_EMPLOYEE.salary_detail_text + " " + employeeName ); 
        },

        /**
         * Disabled filter input fields
         */
        disabledInput: function() {
            $( document ).on( 'change', '#csm-period-filter', function( e ) {
                e.preventDefault();

                let period = $( "#csm-period-filter" ).val();
                if( period === "custom_date" ) {

                    let startDate = $( "#start_date" ).prop( 'disabled' , false ).change();
                    let endDate = $( "#end_date" ).prop( 'disabled' , false ).change();
                } else {
                    let startDate = $( "#start_date" ).prop( 'disabled' , true ).change();
                    let endDate = $( "#end_date" ).prop( 'disabled' , true ).change();
                }
            });
        },

        /**
         * Show Modal box
         */
        showModalBox: function () {
            
            $( document ).on( 'click', '.csm-add-employee-button, .csm-edit-employee', function( e ) {
            e.preventDefault();
        
            let self = $( this );
            
            $( '#csm-view-employee-modal' ).hide().change();
            $( '#csm-salary-employee-modal' ).hide().change();
            $( '.csm-error-message,.csm-success-message' ).hide().change();
        
            let noOfChildren = $( "#children_count" ).prop( 'disabled' , true ).change();
            $( "#marital_status" ).on( "change", function() {
                let maritalStatus = $( this ).val();

                if( maritalStatus === "married" ) {
                
                noOfChildren = $( "#children_count" ).prop( 'disabled' , false ).change();
                } else if ( maritalStatus === "unmarried" ) {

                noOfChildren = $( "#children_count" ).prop( 'disabled' , true ).change();
                }
            });
        
            if ( self.hasClass( 'csm-add-employee-button' ) ) {
                
                CSM_Employee.resetData();
                $( '#add_employee' ).show().change();
                $( '#csm-employee-modal-form h1' ).text( CSM_EMPLOYEE.add_employee ).change();
                $( '#insert_employee' ).text( CSM_EMPLOYEE.publish ).change();
                $( '#csm-employee-modal-form' ).data( 'mode', 'add' );
            } else {
                $( '#add_employee' ).hide().change();
                CSM_Employee.compileEmployeeRecords(self);
                $( '#csm-employee-modal-form h1' ).text( CSM_EMPLOYEE.update_employee ).change();
                $( '#insert_employee' ).text( CSM_EMPLOYEE.update ).change();
                $( '#csm-employee-modal-form' ).data( 'mode', 'update' );
            }
        
            $( '#csm-employee-modal' ).show().change();
            });

            $( document ).on( 'click', '.csm-view-employee', function( e ) {
                
                e.preventDefault();

                let self = $( this );
                $( '#csm-employee-modal' ).hide().change();
                $( '#csm-salary-employee-modal' ).hide().change();
                $( '#csm-view-employee-modal' ).show().change();
            });
            
            $( document ).on( 'click', '.csm-salary-employee', function( e ) {
                
                e.preventDefault();

                let self = $( this );
                $( '#csm-employee-modal' ).hide().change();
                $( '#csm-view-employee-modal' ).hide().change();
                $( '#csm-salary-employee-modal' ).show().change();
            });

            $( document ).on( 'click', '#csm-message-close', function( e ) {
                
                e.preventDefault();

                let self = $( this );
                $( '#csm-message' ).hide().change();
            });

            $(":input").inputmask();
        }, 

        /**
         * Hide Modal Box
         */
        hideModalBox: function () {

            $( document ).on( "click", "#csm-employee-close-btn", function () {

            $( "#csm-employee-modal" ).hide().change();
            } );

            $( document ).on( "click", "#csm-view-employee-close-btn", function () {

                $( "#csm-view-employee-modal" ).hide().change();
            } );
            
            $( document ).on( "click", "#csm-salary-employee-close-btn", function () {

                $( "#csm-salary-employee-modal" ).hide().change();
            } );

        },

        /**
         * Display employee details in view modal box
         */
        displayEmployeeDetails: function() {

            $( '.csm-view-employee' ).on( 'click', function() {
    
            let employeeData = $( this ).closest( 'tr' ).data( 'employee' );
            $( '#csm-view-employee-modal' ).show().change();
            CSM_Employee.renderEmployee( employeeData );
            });
        },

        /**
         * Create table if not exist
         */
        createTable: function() {
                    
            $( '.create-tables-link' ).on( 'click', function( e ) {
                e.preventDefault();
        
                if ( !confirm( CSM_EMPLOYEE.confirmation_text ) ) {
                    return; 
                }
                
                let $this = $( this );
                $this.prop( 'disabled', true ).text( CSM_EMPLOYEE.processing );

                let action = $( this ).data( 'action' );
                let tables = $( this ).data( 'tables' );
        
                $.ajax({
                    url: CSM_EMPLOYEE.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: action,
                        tables: JSON.stringify(tables),
                        nonce: CSM_EMPLOYEE.create_table_nonce
                    },
                    success: function( response ) {
                        if ( response.success ) {
                            $( '.csm-para-content' ).html( response.data ).show().change();
                            $( '.csm-para' ).hide().change();
                        } else {
                            alert( CSM_EMPLOYEE.error_text + ': ' + response.data.message );
                            $this.prop( 'disabled', false ).text( CSM_EMPLOYEE.create_table ).change();
                        }
                    }
                });
            });
        },

        /**
         * Insert record in vendor table
         */
        insertEmployee: function() {

            $( document ).on( "click", "#insert_employee", function () {

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                let form = $( '#csm-employee-modal-form' );
                let mode = form.data( 'mode' );

                if ( mode === 'add') {

                    $( "#insert_employee" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    let name = $( "#full_name" ).val();
                    let phone_number = $( "#phone_number" ).val();
                    let cnic = $( "#cnic" ).val();
                    let email = $( "#email_address" ).val();
                    let designation = $( "#designation" ).val();
                    let marital_status = $( "#marital_status" ).val();
                    let children_count = $( "#children_count" ).val();
                    let temporary_address = $( "#temporary_address" ).val();
                    let permanent_address = $( "#permanent_address" ).val();
                    let start_time = $( "#start_time" ).val();
                    let off_time = $( "#off_time" ).val();
                    let joining_date = $( "#joining_date" ).val();
                    let exit_date = $( "#exit_date" ).val();
                    let salary_type = $( "#salary_type" ).val();
                    let salary = $( "#salary" ).val();
                    let employee_status = $( "#employee_status" ).val();

                    if ( !name ) {
                    
                    $( "#insert_employee" ).prop( "disabled", false ).addClass( "csm-disabled" );
                    console.error( CSM_EMPLOYEE.fields_missing_message );
                    $( ".csm-error-message" )
                        .html( CSM_EMPLOYEE.fields_missing_message )
                        .slideDown();
                    return;
                    }

                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_EMPLOYEE.recording_message}</div>`
                    ).show().change();

                    $.ajax({
                        url: CSM_EMPLOYEE.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "insert_employee_details",
                            name: name,
                            phone_number: phone_number,
                            cnic: cnic,
                            email: email,
                            designation: designation,
                            marital_status: marital_status,
                            children_count: children_count,
                            temporary_address: temporary_address,
                            permanent_address: permanent_address,
                            start_time: start_time,
                            off_time: off_time,
                            joining_date: joining_date,
                            exit_date: exit_date,
                            salary_type: salary_type,
                            salary: salary,
                            employee_status: employee_status,
                            outlet_id: outletId,
                            nonce: CSM_EMPLOYEE.insert_employee_nonce
                        },
                        success: function ( response ) {

                            $( ".loader-message" ).hide().change();
            
                            if ( response.success ) {
                            $( ".csm-success-message" ).html( response.data.message ).slideDown();
                            let employee_data = response.data.employee_data;

                            if( $( ".csm-employee-table table tbody tr.no-record-tr" ).length > 0 ) {

                                $( ".csm-employee-table table tbody tr.no-record-tr" ).hide().change();
                            }

                            let html = '<tr data-employee=\'' + JSON.stringify(employee_data) + '\'>' +
                            '<td><span class="display-value"><strong>' + employee_data.name + '</strong></span></td>' +
                            '<td><span class="display-value">' + employee_data.phone_number + '</span></td>' +
                            '<td><span class="display-value">' + employee_data.cnic + '</span></td>' +
                            '<td><span class="display-value">' + employee_data.designation + '</span></td>' +
                            '<td><span class="display-value">' + employee_data.email + '</span></td>' +
                            '<td><span class="display-value">' + employee_data.marital_status + '</span></td>' +
                            '<td>';

                            if ( CSM_EMPLOYEE.is_outlet_manager ) {
                                html += '<button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>' +
                                        '</button>' +
                                        '<button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-money-alt"></span>' +
                                            CSM_EMPLOYEE.salary_text +
                                        '</button>';
                            } else {
                                html += '<button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>' +
                                        '</button>' +
                                        '<button type="button" class="csm-edit-employee  csm-button csm-edit-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-edit" aria-hidden="true"></span>' +
                                        '</button>' +
                                        '<button type="button" class="csm-remove-employee csm-button csm-remove-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-trash" aria-hidden="true"></span>' +
                                        '</button>'
                                        '<button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="' + employee_data.id + '">' +
                                            '<span class="dashicons dashicons-money-alt"></span>' +
                                            CSM_EMPLOYEE.salary_text +
                                        '</button>';
                            }

                            html += '</td></tr>';
                            $( ".csm-employee-table table tbody" ).prepend( html );
                            
                            $( ".csm-view-employee" ).on( "click", function () {
                                let self = $( this );
                                let employeesData = self.closest( "tr" ).data( "employee" );
                                CSM_Employee.renderEmployee( employeesData );
                            });

                            $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            } else {
                                
                                $( ".csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                                
                                $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            }
                        },
                        error: function ( xhr, status, error ) {
                        $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                        
                            $( ".loader-message" ).hide().change();
                            console.error( CSM_EMPLOYEE.ajax_request_failed , status, error );
                            $( ".csm-error-message" )
                                .html( CSM_EMPLOYEE.failed_insert_message )
                                .slideDown();
                        },
                    });
                }
            });

            /**
             * Clear Input Fields 
             */
            $( document ).on( "click", "#add_employee", function () {
                $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                CSM_Employee.resetData();
            });
        },

        /**
         * Validation on fields for start and off time in update/add modalbox
         */
        fieldsValidation: function () {
            
            $( '#start_time, #off_time' ).on( 'input', function() {

            let start_time = $( "#start_time" ).val();
            let off_time = $( "#off_time" ).val();
    
            let open = new Date('1970-01-01T' + start_time + ':00');
            let close = new Date('1970-01-01T' + off_time + ':00');
    
            if ( start_time === off_time ) {
                $( '.csm-error-message' ).html( CSM_EMPLOYEE.error_time_same_message ).slideDown().change();
                return;
            }
    
            if ( close <= open ) {
                $( '.csm-error-message' ).html( CSM_EMPLOYEE.off_time_error_message ).slideDown().change();
                return;
            }
    
            let timeDifference = ( close - open ) / ( 1000 * 60 * 60 );
    
            if ( timeDifference < 1 ) {
                $( '.csm-error-message' ).html( CSM_EMPLOYEE.off_time_ahead_error_message ).slideDown().change();
                return;
            }
    
            $('.csm-error-message').hide().change();
            });
        },

        /**
         * Remove record from employee table
         */
        removeEmployee: function() {

            $( document ).on( "click", ".csm-remove-employee", function () {
                let removeButton = $( this );
            
                let confirmDelete = confirm( CSM_EMPLOYEE.delete_record_message );
                if ( !confirmDelete ) {
                    return;
                }
            
                let employeeId = removeButton.data( "employee-id" );
            
                $( "#loader-message" ).html(
                    `<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> ${CSM_EMPLOYEE.loader_delete_message}</div>`
                ).show().change();
            
                $.ajax({
                    url: CSM_EMPLOYEE.ajaxUrl,
                    type: "POST",
                    data: {
                        action: "delete_employee_record",
                        employee_id: employeeId,
                        nonce: CSM_EMPLOYEE.delete_employee_nonce,
                    },
                    success: function ( response ) {
                        $( "#loader-message" ).hide().change();
            
                        if ( response.success ) {

                        if( $( ".csm-employee-table table tbody tr.no-record-tr" ).length > 0 ) {

                            $( ".csm-employee-table table tbody tr.no-record-tr" ).show().change();
                        }

                            let row = removeButton.closest( "tr" );
                            row.remove();
            
                            $( "#csm-message-text" ).html( CSM_EMPLOYEE.success_delete_message );
                            $( "#csm-message" ).slideDown();
                        } else {
                            console.error( response.data.message );
                            $( "#csm-error-message" )
                                .html( response.data.message )
                                .slideDown();
                        }
                    },
                    error: function ( xhr, status, error ) {
                        $( "#loader-message" ).hide().change();
            
                        console.error( status + ": " + error );
                        $( "#csm-error-message" )
                            .html( CSM_EMPLOYEE.error_delete_message )
                            .slideDown();
            
                        setTimeout( function () {
                            $( "#csm-error-message" ).slideUp();
                        }, 9000 );
                    },
                });
            });
        },

        /**
         * Update record from employee table
         */
        updateEmployee: function() {
            
            $( '#insert_employee' ).on( 'click', function() {
                
                let form = $( '#csm-employee-modal-form' );
                let mode = form.data( 'mode' );
                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                if ( mode === 'update') {
                    $( "#insert_employee" ).prop( "disabled", true ).addClass( "csm-disabled" );
                
                    let employeeId = mode === 'update' ? form.data('employee-id') : null;
                    let name = $( "#full_name" ).val();
                    let phone_number = $( "#phone_number" ).val();
                    let cnic = $( "#cnic" ).val();
                    let email = $( "#email_address" ).val();
                    let designation = $( "#designation" ).val();
                    let marital_status = $( "#marital_status" ).val();
                    let children_count = $( "#children_count" ).val();
                    let temporary_address = $( "#temporary_address" ).val();
                    let permanent_address = $( "#permanent_address" ).val();
                    let start_time = $( "#start_time" ).val();
                    let off_time = $( "#off_time" ).val();
                    let joining_date = $( "#joining_date" ).val();
                    let exit_date = $( "#exit_date" ).val();
                    let salary_type = $( "#salary_type" ).val();
                    let salary = $( "#salary" ).val();
                    let employee_status = $( "#employee_status" ).val();

                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_EMPLOYEE.update_message}</div>`
                    ).show().change();

                    $.ajax({
                        url: CSM_EMPLOYEE.ajaxUrl,
                        type: 'POST',
                        data: {
                            action:'update_employee_record',
                            employee_id: employeeId,
                            name: name,
                            phone_number: phone_number,
                            cnic: cnic,
                            email: email,
                            designation: designation,
                            marital_status: marital_status,
                            children_count: children_count,
                            temporary_address: temporary_address,
                            permanent_address: permanent_address,
                            start_time: start_time,
                            off_time: off_time,
                            joining_date: joining_date,
                            exit_date: exit_date,
                            salary_type: salary_type,
                            salary: salary,
                            employee_status: employee_status,
                            outlet_id: outletId,
                            nonce: CSM_EMPLOYEE.update_employee_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.loader-message' ).hide();
                                $( '.csm-success-message' ).html( response.data.message ).slideDown();
                                let employee_data = response.data.employee_data;
                                console.log(employee_data)
                                
                                $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                let updatedRow = $( `button[data-employee-id='${employeeId}']` ).closest( 'tr' );

                                updatedRow.find( 'td:nth-child(1) strong' ).text( employee_data.name );
                                updatedRow.find( 'td:nth-child(2) .display-value' ).text( employee_data.phone_number ); 
                                updatedRow.find( 'td:nth-child(3) .display-value' ).text( employee_data.cnic );
                                updatedRow.find( 'td:nth-child(4) .display-value' ).text( employee_data.designation );
                                updatedRow.find( 'td:nth-child(5) .display-value' ).text( employee_data.salary_type );
                                updatedRow.find( 'td:nth-child(6) .display-value' ).text( employee_data.salary );

                                updatedRow.attr( 'data-employee', JSON.stringify( employee_data) );
                                updatedRow.data( 'employee', employee_data );

                                $( ".csm-view-employee" ).on( "click", function () {
                                    let self = $( this );
                                    let employeesData = self.closest( "tr" ).data( "employee" );
                                    CSM_Employee.renderEmployee( employeesData );
                                });
                                
                            } else {
                                $( '.loader-message' ).hide();
                                $( '.csm-error-message' ).html( response.data ).slideDown();
                                $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            }
                        },
                        error: function( xhr, status, error ) {
                        $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                        console.error( CSM_EMPLOYEE.error_update_message , status, error );
                        }
                    });
                }
            });
        },

        /**
         * Fetching records on filter & pagination working
         */
        filterEmployee: function() {

            let isPagination = false;

            $( document ).on( "click", ".csm-employee-filter-btn", function ( e ) {
                e.preventDefault();
        
                if ( !isPagination ) {
                    $( this ).find( '.search-icon' ).hide().change();
                    $( this ).find( '.csm-loader-icon' ).show().change();
                }

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let statusFilter = $( '#csm-status-filter' ).val();
                let salaryTypeFilter = $( '#csm-salary-type-filter' ).val();

                let currentPage = $( this ).data( 'page' ) || 1;
        
                let requestData = {
                    action: 'get_employee_filtered_data',
                    status_filter: statusFilter,
                    salary_type_filter: salaryTypeFilter,
                    outlet_id: outletId,
                    nonce: CSM_EMPLOYEE.filter_nonce,
                    current_page: currentPage 
                };

                $( ".csm-employee-filter-btn" ).prop( "disabled", true ).change();
                $( ".csm-employee-search-btn" ).prop( "disabled", true ).change();
                $( "#load_more_btn" ).prop( "disabled", true ).change();
        
                $.ajax({
                    url: CSM_EMPLOYEE.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {

                        $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                        $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                        $( "#load_more_btn" ).prop( "disabled", false ).change();

                        if ( !isPagination ) {
                            $( '.csm-employee-filter-btn' ).find( '.csm-loader-icon' ).hide();
                            $( '.csm-employee-filter-btn' ).find( '.search-icon' ).show();
                        }

                        if ( response.success && response.data.records.length > 0 ) {

                            $( ".csm-employee-table tbody" ).empty();
                            $.each( response.data.records, function ( index, records ) {
                                let buttons = `
                                    <button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="${records.id}">
                                        <span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>
                                    </button>
                                `;
                            
                                if ( CSM_EMPLOYEE.is_outlet_manager ) {
                                    buttons += `
                                        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                        </button>
                                    `;
                                } else {
                                    buttons += `
                                        <button type="button" class="csm-edit-employee csm-button csm-edit-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                        </button>
                                        <button type="button" class="csm-remove-employee csm-button csm-remove-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                        </button>
                                        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                        </button>
                                    `;
                                }
                            
                                let filterRecords = `
                                    <tr data-employee='${JSON.stringify( records )}'>
                                        <td>
                                            <span class="display-value">
                                                <strong>
                                                    ${records.name}
                                                </strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.phone_number}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.cnic}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                            ${records.designation}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.email}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.marital_status}</span>
                                        </td>
                                        <td>
                                            ${buttons}
                                        </td>
                                    </tr>
                                `;
                                $( ".csm-employee-table tbody" ).append( filterRecords );
                            });

                            $( ".csm-view-employee" ).on( "click", function () {
                                let self = $( this );
                                let employeesData = self.closest( "tr" ).data( "employee" );
                                CSM_Employee.renderEmployee( employeesData );
                            });

                            $( "#load_more_btn" ).attr( "data-page", 2 ).html(  `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false );

                        } else {
                            $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                            $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( ".csm-employee-table tbody" ).html( '<tr><td colspan="7">' + CSM_EMPLOYEE.no_record_message + '</td></tr>' );
                        }
                    },
                    error: function() {
                        $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                        $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( '.csm-employee-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                        $( '.csm-employee-filter-btn' ).find( '.search-icon' ).show().change();
                        console.error( CSM_EMPLOYEE.ajax_error_message );
                    }
                });
            });

            $( document ).on( "click", "#csm-clear-filters-btn", function ( e ) {
                let statusFilter = $( '#csm-status-filter' ).val( "all_status" );
                let salaryTypeFilter = $( '#csm-salary-type-filter' ).val( "all_salary_type" );

                $( ".csm-employee-filter-btn" ).click();
            });
        },

        /**
         * Fetching records on search
         */
        searchEmployee: function() {

            let isPagination = false;

            $( document ).on( "click", ".csm-employee-search-btn", function ( e ) {
                
                e.preventDefault();
        
                if ( !isPagination ) {
                    $( this ).find( '.search-icon' ).hide();
                    $( this ).find( '.csm-loader-icon' ).show();
                }

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let searchValue = $( '#csm-employee-search-input' ).val().trim();

                let currentPage = $( this ).data( 'page' ) || 1;
        
                let requestData = {
                    action: 'get_employee_filtered_data',
                    search_value: searchValue,
                    outlet_id: outletId,
                    nonce: CSM_EMPLOYEE.search_employee_nonce,
                    current_page: currentPage 
                };

                $( ".csm-employee-search-btn" ).prop( "disabled", true ).change();
                $( ".csm-employee-filter-btn" ).prop( "disabled", true ).change();
                $( "#load_more_btn" ).prop( "disabled", true ).change();
        
                $.ajax({
                    url: CSM_EMPLOYEE.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {

                        $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                        $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                        $( "#load_more_btn" ).prop( "disabled", false ).change();

                        if ( !isPagination ) {
                            $( '.csm-employee-search-btn' ).find( '.csm-loader-icon' ).hide();
                            $( '.csm-employee-search-btn' ).find( '.search-icon' ).show();
                        }

                        if ( response.success && response.data.records.length > 0 ) {

                            $( ".csm-employee-table tbody" ).empty();
                            $.each( response.data.records, function ( index, records ) {
                                let buttons = `
                                    <button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="${records.id}">
                                        <span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>
                                    </button>
                                `;
                            
                                if ( CSM_EMPLOYEE.is_outlet_manager ) {
                                    buttons += `
                                        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                        </button>
                                    `;
                                } else {
                                    buttons += `
                                        <button type="button" class="csm-edit-employee csm-button csm-edit-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                        </button>
                                        <button type="button" class="csm-remove-employee csm-button csm-remove-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                        </button>
                                        <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${records.id}">
                                            <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                        </button>
                                    `;
                                }
                            
                                let filterRecords = `
                                    <tr data-employee='${JSON.stringify( records )}'>
                                        <td>
                                            <span class="display-value">
                                                <strong>
                                                    ${records.name}
                                                </strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.phone_number}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.cnic}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                            ${records.designation}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.email}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.marital_status}</span>
                                        </td>
                                        <td>
                                            ${buttons}
                                        </td>
                                    </tr>
                                `;
                                $( ".csm-employee-table tbody" ).append( filterRecords );
                            });
                    
                            $( ".csm-view-employee" ).on( "click", function () {
                                let self = $( this );
                                let employeesData = self.closest( "tr" ).data( "employee" );
                                CSM_Employee.renderEmployee( employeesData );
                            });

                            $( "#load_more_btn" ).attr( "data-page", 2 ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false );

                        } else {
                            $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( ".csm-employee-table tbody" ).html( '<tr><td colspan="7">' + CSM_EMPLOYEE.no_record_message + '</td></tr>' );
                        }
                    },
                    error: function() {
                        $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                        $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( '.csm-employee-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                        $( '.csm-employee-search-btn' ).find( '.search-icon' ).show().change();
                        $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_EMPLOYEE.ajax_request_failed );
                    }
                });
            });
        }, 

        /**
         * Pagination Buttons
         */
        paginationButtons: function() {

            $( document ).on( "click", "#load_more_btn", function() {
                $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).show().change();
                let page = $( this ).attr( "data-page" );
                if ( !page || page < 1 ) return;
        
                CSM_Employee.pagination( page );
            } );
        },

        /**
         * Pagination work after click event
         */
        pagination: function( page ) {

            page = Math.max( page, 1 );

            let urlParams = new URLSearchParams( window.location.search );
            let outletId = urlParams.get( 'outlet' );
            
            let statusFilter = $( '#csm-status-filter' ).val();
            let salaryTypeFilter = $( '#csm-salary-type-filter' ).val();
            let searchValue = $( '#csm-employee-search-input' ).val().trim();

            if ( page == 1 && statusFilter === "all_status" && salaryTypeFilter === "all_salary_type" && !searchValue ) {

                page = page + 1;
            }

            let requestData = {
                action: 'load_paginated_employee_records',
                outlet_id: outletId,
                nonce: CSM_EMPLOYEE.employee_data_nonce,
                current_page: page,
            };

            $.ajax({
                url: CSM_EMPLOYEE.ajaxUrl,
                method: 'POST',
                data: requestData,
                success: function( response ) {
                    $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();

                    if ( response.success && response.data.records.length > 0 ) {

                        let allEmployees = response.data.records;
                        $( ".csm-employee-table tbody" ).empty();
                        $.each( response.data.records, function( index, record ) {

                            let buttons = `
                                <button type="button" class="csm-view-employee csm-button csm-view-button" data-employee-id="${record.id}">
                                    <span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>
                                </button>
                            `;
                            
                            if ( CSM_EMPLOYEE.is_outlet_manager ) {
                                buttons += `
                                    <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${record.id}">
                                        <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                    </button>
                                `;
                            } else {
                                buttons += `
                                    <button type="button" class="csm-edit-employee csm-button csm-edit-button" data-employee-id="${record.id}">
                                        <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                    </button>
                                    <button type="button" class="csm-remove-employee csm-button csm-remove-button" data-employee-id="${record.id}">
                                        <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                    </button>
                                    <button type="button" class="csm-salary-employee csm-button csm-salary-button" data-employee-id="${record.id}">
                                        <span class="dashicons dashicons-money-alt"></span> ${CSM_EMPLOYEE.salary_text}
                                    </button>
                                `;
                            }
                        
                            let filterRecords = `
                                <tr data-employee='${JSON.stringify(record)}'>
                                    <td>
                                        <span class="display-value">
                                            <strong>${record.name}</strong>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.phone_number}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.cnic}</span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.designation}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.email}</span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.marital_status}</span>
                                    </td>
                                    <td>
                                        ${buttons}
                                    </td>
                                </tr>
                            `;
                            
                            $( ".csm-employee-table tbody" ).append( filterRecords );
                        });                    

                        $( document ).on( 'click', '.csm-view-employee', function() {
                        let employeeId = $( this ).data( 'employee-id' );
                
                        let employeeData = allEmployees.find( emp => emp.id == employeeId );
                
                        if ( employeeData ) {
                            
                            CSM_Employee.renderEmployee( employeeData ); 
                        }
                        });

                        let nextPage = response.data.current_page + 1;
                            $( "#load_more_btn" ).attr( "data-page", nextPage ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_EMPLOYEE.load_more_text );

                        } else {
                            
                            $( "#load_more_btn" ).text( CSM_EMPLOYEE.no_more_record_text ).prop( 'disabled', true ).addClass( "csm-disabled" );
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        }
                },
                error: function() {
                    $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                    $( ".csm-employee-filter-btn" ).prop( "disabled", false ).change();
                    $( ".csm-employee-search-btn" ).prop( "disabled", false ).change();
                    console.error( CSM_EMPLOYEE.ajax_error_message );
                }
            });
        }, 

        /**
         * Salary count when click on salary button
         */
        salaryCount: function() {

            $( document ).on( "click", ".csm-salary-employee", function () {
                
                let self = $( this );
                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                let employeeId = self.data( 'employee-id' );
                CSM_Employee.salaryFilter( employeeId, self );

                $( '.csm-employee-salary-table-content-fetching' ).show().html( CSM_EMPLOYEE.retrieving_text );
                $( '.csm-employee-salary-table-content' ).hide().change();
        
                if ( !employeeId || !outletId ) {
                    console.error( "Invalid employee ID or outlet ID." );
                    return;
                }
        
                CSM_Employee.renderSalary( self );
        
                $( '#salary-list' ).html( `
                    <tr>
                        <td colspan="100%">${CSM_EMPLOYEE.fetching_records_text}</td>
                    </tr>
                ` );
        
                $.ajax( {
                    url: CSM_EMPLOYEE.ajaxUrl,
                    type: "POST",
                    data: {
                        action: "get_salary_record",
                        employee_id: employeeId,
                        outlet_id: outletId,
                        nonce: CSM_EMPLOYEE.salary_nonce
                    },
                    success: function ( response ) {
                        if ( response.success ) {

                            $( '.csm-employee-salary-table-content-fetching' ).hide().html( '' );
                            $( '.csm-employee-salary-table-content' ).show().change();
                            let records = response.data.records;
                            let lastMonthRecords = response.data.last_month_records;
                            let totalPaid = response.data.total_paid;
                            let monthString = response.data.month.toLowerCase();
                            const monthNames = [ "january", "february", "march", "april", "may", "june", "july", "august", "september", "october", "november", "december" ];
                            let month = monthNames.indexOf( monthString ) + 1;
                            let parentRow = self.closest( 'tr' );
                            let employeeData = parentRow.data( 'employee' );
                    
                            let totalAbsent = 0, totalPresent = 0, totalLeave = 0, totalAdvance = 0;
                            let lastTotalAbsent = 0, lastTotalPresent = 0, lastTotalLeave = 0, lastTotalAdvance = 0;
                    
                            const salaryType = employeeData.salary_type || "monthly";
                            let totalSalaryForMonth = 0, lastTotalSalaryForMonth = 0;
                            let dailySalary = 0, lastDailySalary = 0;

                            const daysInMonth = new Date( new Date().getFullYear(), month, 0 ).getDate();
                            const lastMonth = month === 1 ? 12 : month - 1;
                            const daysInLastMonth = new Date( new Date().getFullYear(), lastMonth, 0 ).getDate();
                            let spendDays = new Date().getDate();

                            switch ( salaryType ) {
                                case "daily":
                                    dailySalary = parseInt( employeeData.salary || 0 );
                                    totalSalaryForMonth = dailySalary * daysInMonth;
                                    lastDailySalary = dailySalary;
                                    lastTotalSalaryForMonth = lastDailySalary * daysInLastMonth;
                                    break;
                                case "weekly":
                                    const weeklySalary = parseInt( employeeData.salary || 0 );
                                    totalSalaryForMonth = weeklySalary * 4;
                                    dailySalary = Math.floor( totalSalaryForMonth / daysInMonth );
                                    lastTotalSalaryForMonth = weeklySalary * 4;
                                    lastDailySalary = Math.floor( lastTotalSalaryForMonth / daysInLastMonth );
                                    break;
                                case "monthly":
                                default:
                                    totalSalaryForMonth = parseInt( employeeData.salary || 0 );
                                    dailySalary = Math.floor( totalSalaryForMonth / daysInMonth );
                                    lastTotalSalaryForMonth = totalSalaryForMonth;
                                    lastDailySalary = Math.floor( lastTotalSalaryForMonth / daysInLastMonth );
                                    break;
                            }
                    
                            let rows = records.map( record => {
                                if (record.attendance === "absent") totalAbsent++;
                                if (record.attendance === "present") totalPresent++;
                                if (record.attendance === "leave") totalLeave++;
                    
                                totalAdvance += parseInt( record.advance || 0 );
                    
                                return `
                                    <tr>
                                        <td>${record.date}</td>
                                        <td>${record.attendance}</td>
                                        <td>${record.advance !== null ? record.advance : 0}</td>
                                        <td>${record.advance_pay_reason}</td>
                                    </tr>
                                `;
                            } ).join( '' );

                            let recordedDays = totalPresent + totalAbsent + totalLeave;
                            let missingDays = spendDays - recordedDays;

                            if ( missingDays > 0 ) {
                                totalAbsent += missingDays;
                            }

                            let lastRows = lastMonthRecords.map( record => {
                                if ( record.attendance === "absent" ) lastTotalAbsent++;
                                if ( record.attendance === "present" ) lastTotalPresent++;
                                if ( record.attendance === "leave" ) lastTotalLeave++;
                                lastTotalAdvance += parseInt( record.advance || 0 );
                            }).join( '' );
                    
                            
                            let calEarnedSalary = Math.floor( dailySalary * totalPresent );
                            let calFinalSalary = Math.floor( calEarnedSalary - totalAdvance );
                            let finalSalary = calFinalSalary.toFixed(2);
                            let lastEarnedSalary = Math.floor( lastDailySalary * lastTotalPresent ) - lastTotalAdvance;
                    
                            $( '#salary-list' ).html( rows );
                            $( '.csm-details-row .month' ).text( monthString.charAt( 0 ).toUpperCase() + monthString.slice( 1 ).toLowerCase() );
                            $( '.csm-details-row .last-salary' ).html( "<strong>Last Salary:</strong> " + lastEarnedSalary );
                            let totalPaidElem = $('.csm-details-row .total-paid');
                            totalPaidElem.html( `<strong> ${CSM_EMPLOYEE.total_paid_text} </strong> <span> ${totalPaid !== 0 ? totalPaid : 0}</span> <input type="number" placeholder="Enter paid amount" style="display:none" class="salary-paid" id="salary-paid"> <button class="amount-paid" id="amount-paid" style="display:none;" > ${CSM_EMPLOYEE.submit_text} </button>` );
                            $( '.csm-details-row .total-day' ).html( "<strong>" + CSM_EMPLOYEE.total_days_text + "</strong> " + spendDays + "/" + daysInMonth );
                            $( '.csm-details-row .absent' ).html( "<strong>" + CSM_EMPLOYEE.absent_text + "</strong> " + totalAbsent );
                            $( '.csm-details-row .present' ).html( "<strong>" + CSM_EMPLOYEE.present_text + "</strong> " + totalPresent );
                            $( '.csm-details-row .leave' ).html( "<strong>" + CSM_EMPLOYEE.leave_text + "</strong> " + totalLeave );
                            $( '.csm-details-row .total-advance' ).html( "<strong>" + CSM_EMPLOYEE.total_advance_text + "</strong> " + totalAdvance );
                            $( '.csm-details-row .earned-salary' ).html( "<strong>" + CSM_EMPLOYEE.earned_salary_text + "</strong> " + finalSalary );
                            $( '.csm-details-row .total-salary' ).html( "<strong>" + CSM_EMPLOYEE.month_salary_text + "</strong> " + totalSalaryForMonth );
                        } else {
                            $( '#salary-list' ).html( `<tr><td colspan="4">`+ CSM_EMPLOYEE.no_record_message +`</td></tr>` );
                            $( '.csm-employee-salary-table-content-fetching' ).hide().html( '' );
                            $( '.csm-employee-salary-table-content' ).show().change();
                            $( '.csm-details-row .month' ).text( response.data.month || CSM_EMPLOYEE.no_date_or_month_text );
                            $( '.csm-details-row .last-salary' ).html( "<strong>Last Salary:</strong> " + 0 );
                            let totalPaidElem = $('.csm-details-row .total-paid');
                            totalPaidElem.html( `<strong> ${CSM_EMPLOYEE.total_paid_text} </strong> <span>0</span>` );
                            $( '.csm-details-row .total-day' ).html( "<strong>" +  CSM_EMPLOYEE.total_days_text + "</strong> " + 0 );
                            $( '.csm-details-row .absent' ).html( "<strong>" +  CSM_EMPLOYEE.absent_text + "</strong> " + 0 );
                            $( '.csm-details-row .present' ).html( "<strong>" +  CSM_EMPLOYEE.present_text + "</strong> " + 0 );
                            $( '.csm-details-row .leave' ).html( "<strong>" +  CSM_EMPLOYEE.leave_text + "</strong> " + 0 );
                            $( '.csm-details-row .total-advance' ).html( "<strong>" +  CSM_EMPLOYEE.total_advance_text + "</strong> " + 0 );
                            $( '.csm-details-row .earned-salary' ).html( "<strong>" +  CSM_EMPLOYEE.earned_salary_text + "</strong> " + 0 );
                            $( '.csm-details-row .total-salary' ).html( "<strong>" +  CSM_EMPLOYEE.month_salary_text + "</strong>" + 0 );
                        }
                    },                                                       
                    error: function () {
                        $( '#salary-list' ).html( `
                            <tr>
                                <td colspan="100%">${CSM_EMPLOYEE.ajax_error_message}</td>
                            </tr>
                        ` );
                    }
                });
            });
        },

        /**
         * Paid salary to employee
         * @param {*} employeeId 
         */
        paySalary: function( employeeId ) {

            $( document ).off( "click", ".update-paid" ).on( "click", ".update-paid", function () {

                let self = $( this );
                let amountPaidVal = self.closest( '.csm-details-row' ).find( '.total-paid span' ).text().trim();
                self.closest( '.csm-details-row' ).find( '.total-paid input' ).val( amountPaidVal ).show().change();
                self.closest( '.csm-details-row' ).find( '.total-paid button' ).show().change();
                self.closest( '.csm-details-row' ).find( '.total-paid span' ).hide().change()
                self.prop( "disabled", true ).addClass( "csm-disabled" );
            } );
            
            $( document ).off( "click", ".amount-paid" ).on( "click", ".amount-paid", function () {

                let self = $( this );
                self.prop( "disabled", true ).addClass( "csm-disabled" );
                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                let salaryPaid = self.closest( '.csm-details-row' ).find( '.total-paid input.salary-paid' ).val().trim();
            
                if ( !employeeId && !outletId ) {
                    $( ".csm-error-message" ).html( "Employee & Outlet id is not valid" ).slideDown();
                    return;
                }

                $.ajax( {
                    url: CSM_EMPLOYEE.ajaxUrl,
                    type: "POST",
                    data: {
                        action: "pay_employee_salary",
                        employee_id: employeeId,
                        outlet_id: outletId,
                        salary_paid: salaryPaid,
                        nonce: CSM_EMPLOYEE.salary_paid_nonce
                    },
                    success: function ( response ) {
                        if ( response.success ) {

                            self.prop( "disabled", false ).addClass( "csm-disabled" );
                            $( ".update-paid" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            let totalPaidElement = self.closest( '.csm-details-row' ).find( '.total-paid input' ).hide().change();
                            let totalPaidButton = self.closest( '.csm-details-row' ).find( '.total-paid button' ).hide().change();
                            let totalPaidSpan = self.closest( '.csm-details-row' ).find( '.total-paid span' ).show().change();
                            let records = response.data.records;
                            totalPaidSpan.html( records.month_paid );
                        } else {
                            self.prop( "disabled", false ).addClass( "csm-disabled" );
                        }
                    },                                                        
                    error: function () {
                        $( '#salary-list' ).html( `
                            <tr>
                                <td colspan="100%">${CSM_EMPLOYEE.ajax_error_message}</td>
                            </tr>
                        ` );
                    }
                });

            });
        },

        /**
         * Fetching salary popup records on filter
         */
        salaryFilter: function(employeeId, self) {

            let isPagination = false;

            $( document ).off( "click", ".csm-employee-salary-filter-btn" ).on( "click", ".csm-employee-salary-filter-btn", function ( e ) {
                
                e.preventDefault();
                $( ".csm-employee-salary-filter-btn" ).prop( "disabled", true ).change();
        
                if ( !isPagination ) {
                    $( this ).find( '.search-icon' ).hide().change();
                    $( this ).find( '.csm-loader-icon' ).show().change();
                }

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let periodFilter = $( '#csm-period-filter' ).val();
                let startDate = $( '#start_date' ).val();
                let endDate = $( '#end_date' ).val();
        
                let requestData = {
                    action: 'get_salary_filter_records',
                    period_filter: periodFilter,
                    start_date: startDate,
                    end_date: endDate,
                    employee_id: employeeId,
                    outlet_id: outletId,
                    nonce: CSM_EMPLOYEE.salary_filter_nonce,
                };

                $( "#csm-salary-clear-filters-btn" ).prop( "disabled", true ).change();
        
                $.ajax( {
                    url: CSM_EMPLOYEE.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function ( response ) {
                        $( "#csm-salary-clear-filters-btn" ).prop( "disabled", false ).change();
                        $( ".csm-employee-salary-filter-btn" ).prop( "disabled", false ).change();
                        
                        $( ".update-paid" ).hide().change();
                        $( ".total-paid" ).hide().change();
                        $( ".last-salary" ).hide().change();

                        if ( !isPagination ) {
                            $( '.csm-employee-salary-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-employee-salary-filter-btn' ).find( '.search-icon' ).show().change();
                        }
                    
                        if ( response.success && response.data.records.length > 0 ) {
                            
                            let totalAbsent = 0;
                            let totalPresent = 0;
                            let totalLeave = 0;
                            let totalAdvance = 0;
                            let totalSalary = 0;
                        
                            let parentRow = self.closest( 'tr' );
                            let employeeData = parentRow.data( 'employee' );
                            const salaryType = employeeData.salary_type || "monthly";
                        
                            let totalSalaryForMonth = parseInt( employeeData.salary || 0 );
                            let dailySalary = totalSalaryForMonth / 30;
                            let monthsArray = response.data.month.map( month => month.toLowerCase() );
                            let date = response.data.dates;
                            const monthNames = [ "january", "february", "march", "april", "may", "june", "july", "august", "september", "october", "november", "december" ];
                        
                            let uniqueMonths = [...new Set(monthsArray)];
                            let spendDaysDetails = [];
                            uniqueMonths.forEach( monthString => {
                                let month = monthNames.indexOf( monthString ) + 1;
                        
                                if ( month === 0 ) {
                                    console.warn( "Invalid month provided, skipping." );
                                    return;
                                }
                        
                                const daysInMonth = new Date( new Date().getFullYear(), month, 0 ).getDate();
                                let currentDate = new Date();
                                let spendDays = ( month === currentDate.getMonth() + 1 ) 
                                ? currentDate.getDate() 
                                : daysInMonth;
                                spendDaysDetails.push( { month: monthString, spendDays } );
                        
                                switch ( salaryType ) {
                                    case "daily":
                                        dailySalary = parseInt( employeeData.salary || 0 );
                                        totalSalaryForMonth = dailySalary * daysInMonth;
                                        break;
                                    case "weekly":
                                        const weeklySalary = parseInt( employeeData.salary || 0 );
                                        totalSalaryForMonth = weeklySalary * 4;
                                        dailySalary = Math.floor( totalSalaryForMonth / daysInMonth );
                                        break;
                                    case "monthly":
                                    default:
                                        totalSalaryForMonth = parseInt( employeeData.salary || 0 );
                                        dailySalary = Math.floor( totalSalaryForMonth / daysInMonth );
                                        break;
                                }
                        
                                totalSalary += totalSalaryForMonth;
                            } );
                        
                            response.data.records.forEach( record => {
                                if (record.attendance === "absent") totalAbsent++;
                                if (record.attendance === "present") totalPresent++;
                                if (record.attendance === "leave") totalLeave++;
                                totalAdvance += parseInt( record.advance || 0 );
                            });
                        
                            $( ".csm-salary-employee-table table tbody" ).empty(); 
                            response.data.records.forEach( record => {
                                const row = `
                                    <tr>
                                        <td>${record.date}</td>
                                        <td>${record.attendance}</td>
                                        <td>${record.advance}</td>
                                        <td>${record.advance_pay_reason}</td>
                                    </tr>
                                `;
                                $( ".csm-salary-employee-table table tbody" ).append( row ).change();
                            } );
                        
                            let earnedSalary = dailySalary * totalPresent;
                            let finalSalary = Math.max( 0, earnedSalary - totalAdvance );
                        
                            if ( date && date.start_date && date.end_date ) {
                                let startDate = date.start_date;
                                let endDate = date.end_date;
                                $( ".csm-details-row .month" ).html( `<strong>${CSM_EMPLOYEE.from_text}</strong><br>${startDate}<br><strong>${CSM_EMPLOYEE.to_text}</strong><br>${endDate}` );
                            } else {
                                $( ".csm-details-row .month" ).text( 
                                    uniqueMonths.map( month => month.charAt( 0 ).toUpperCase() + month.slice( 1 ) ).join( ', ' )
                                );
                            } 
                            let spendDaysMessage = spendDaysDetails.map( detail => {
                                return `${detail.month.charAt(0).toUpperCase() + detail.month.slice(1)}: ${detail.spendDays} days`;
                            } )
                            .join( ', <br>' );

                            $( ".csm-details-row .total-day" ).html(  "<strong>" + CSM_EMPLOYEE.total_days_text + "</strong> <br> " + spendDaysMessage );                        
                            $( ".csm-details-row .absent" ).html( "<strong>" + CSM_EMPLOYEE.absent_text + "</strong> " + totalAbsent );
                            $( ".csm-details-row .present" ).html( "<strong>" + CSM_EMPLOYEE.present_text + "</strong> " + totalPresent );
                            $( ".csm-details-row .leave" ).html( "<strong>" + CSM_EMPLOYEE.leave_text + "</strong> " + totalLeave );
                            $( ".csm-details-row .total-advance" ).html( "<strong>" + CSM_EMPLOYEE.total_advance_filter_text + "</strong> " + totalAdvance );
                            $( ".csm-details-row .earned-salary" ).html( "<strong>" + CSM_EMPLOYEE.earned_salary_filter_text + "</strong> " + finalSalary );
                            $( ".csm-details-row .total-salary" ).html( "<strong>" + CSM_EMPLOYEE.month_salary_text + "</strong> " + totalSalary );
                        } else {
                            $( ".csm-salary-employee-table tbody" ).html( `
                                <tr>
                                    <td colspan="4">${CSM_EMPLOYEE.no_record_message}</td>
                                </tr>
                            ` );
                    
                            if ( response.data.dates && response.data.dates.start_date && response.data.dates.end_date ) {
                                let startDate = response.data.dates.start_date;
                                let endDate = response.data.dates.end_date;
                                $( ".csm-details-row .month" ).html( 
                                    `<strong>${CSM_EMPLOYEE.from_text}</strong><br>${startDate}<br><strong>${CSM_EMPLOYEE. to_text}</strong><br>${endDate}` 
                                );
                            } else if ( response.data.month && response.data.month.length > 0 ) {
                                let uniqueMonths = [...new Set( response.data.month.map( month => month.toLowerCase() ) )];
                                const formattedMonths = uniqueMonths
                                    .map( month => month.charAt( 0 ).toUpperCase() + month.slice( 1 ) )
                                    .join( ', ' );
                                $( ".csm-details-row .month" ).text( formattedMonths );
                            } else {
                                $( ".csm-details-row .month" ).text( CSM_EMPLOYEE.no_date_or_month_text );
                            } 
                            $( ".csm-details-row .total-day" ).html( "<strong>" + CSM_EMPLOYEE.total_days_text + "</strong> 0" );
                            $( ".csm-details-row .absent" ).html( "<strong>" + CSM_EMPLOYEE.absent_text + "</strong> 0" );
                            $( ".csm-details-row .present" ).html( "<strong>" + CSM_EMPLOYEE.present_text + "</strong> 0" );
                            $( ".csm-details-row .leave" ).html( "<strong>" + CSM_EMPLOYEE.leave_text + "</strong> 0" );
                            $( ".csm-details-row .total-advance" ).html( "<strong>" + CSM_EMPLOYEE.total_advance_filter_text + "</strong> 0" );
                            $( ".csm-details-row .earned-salary" ).html( "<strong>" + CSM_EMPLOYEE.earned_salary_filter_text + "</strong> 0" );
                            $( ".csm-details-row .total-salary" ).html( "<strong>" + CSM_EMPLOYEE.month_salary_text + "</strong> 0" );
                        }
                    },                   
                    error: function() {
                        $( "#csm-salary-clear-filters-btn" ).prop( "disabled", false ).change();
                        $( ".csm-employee-salary-filter-btn" ).prop( "disabled", false ).change();
                        $( '.csm-employee-salary-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                        $( '.csm-employee-salary-filter-btn' ).find( '.search-icon' ).show().change();
                        console.error( CSM_EMPLOYEE.ajax_error_message );
                    }
                });
            });

            $( document ).on( "click", "#csm-salary-clear-filters-btn", function ( e ) {
                let periodFilter = $( '#csm-period-filter' ).val( "all_period" );
                let startDate = $( '#start_date' ).val( "" );
                let endDate = $( '#end_date' ).val( "" );

                $( ".csm-employee-salary-filter-btn" ).click();
            });
        },
    }
    CSM_Employee.init();
  });
})(jQuery);
