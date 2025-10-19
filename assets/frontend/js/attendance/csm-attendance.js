(function ($) {
    "use strict";

    $(document).ready(function () {
        let CSM_Attendance = {
            init: function () {
                this.disabledInput();
                this.attendanceModalBox();
                this.hideModalBox();
                this.fieldsValidation();
                this.createTable();
                this.insertAttendance();
                this.updateAttendance();
                this.filterAttendance();
                this.searchAttendance();
                this.paginationButtons();
            },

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
             * Modal Box
             */
            attendanceModalBox: function() {
                $( document ).on( 'click', '.csm-add-attendance-button, .csm-edit-attendance', function( e ) {

                    e.preventDefault();

                    let self = $( this );

                    $( '.csm-error-message,.csm-success-message' ).hide().change();

                    if( self.hasClass( 'csm-add-attendance-button' ) ) {
                        CSM_Attendance.resetData();
                        $( '#add_attendance' ).show().change();
                        $( "#csm_employee" ).prop( 'disabled' , false ).change();
                        $( '#csm-attendance-modal-form h1' ).text( CSM_ATTENDANCE.insert_attendance ).change();
                        $( '#insert_attendance' ).text( CSM_ATTENDANCE.publish ).change();
                        $( '#csm-attendance-modal-form' ).data( 'mode', 'add' );

                    } else {
                        $( '#add_attendance' ).hide().change();
                        $( "#csm_employee" ).prop( 'disabled' , true ).change();
                        CSM_Attendance.compileAttendanceRecords( self );
                        $( '#csm-attendance-modal-form h1' ).text( CSM_ATTENDANCE.update_attendance ).change();
                        $( '#insert_attendance' ).text( CSM_ATTENDANCE.update ).change();
                        $( '#csm-attendance-modal-form' ).data( 'mode', 'update' );
                    }
                    $( '#csm-attendance-modal' ).show().change();
                    
                });
            
                $( document ).on( 'click', '.csm-add-attendance-button', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );
                    CSM_Attendance.resetData();
                    $( '#csm-attendance-modal' ).show().change();

                    let currentTime = new Date();
                    let hours = currentTime.getHours().toString().padStart(2, '0');
                    let minutes = currentTime.getMinutes().toString().padStart(2, '0');
                    let formattedTime = hours + ':' + minutes;
                    
                    $( '#check_in' ).val( formattedTime ); 
                });
            },
            
            /**
             * Hide Modal Box
             */
            hideModalBox: function () {

                $( document ).on( "click", "#csm-attendance-close-btn", function () {

                    $( "#csm-attendance-modal" ).hide().change();
                } );

            },

            /**
             * Validation on fields for checkin and checkout time in add modalbox
             */
            fieldsValidation: function () {
            
                $( '#check_in, #check_out' ).on( 'input', function() {
                    let check_in = $( "#check_in" ).val();
                    let check_out = $( "#check_out" ).val();
                
                    let open = new Date( '1970-01-01T' + check_in + ':00' );
                    let close = new Date( '1970-01-01T' + check_out + ':00' );
                
                    if ( check_in === check_out ) {
                        $( '.csm-error-message' ).html( CSM_ATTENDANCE.error_time_same_message ).slideDown().change();
                        return;
                    }
                
                    if ( close <= open ) { 

                        let check_in_date = new Date( '1970-01-01T' + check_in + ':00' );
                        let check_out_date = new Date( '1970-01-01T' + check_out + ':00' );
                        
                        if ( check_out_date.getHours() < check_in_date.getHours() ) {

                            close.setHours( close.getHours() + 24 );
                        } else {
                            $( '.csm-error-message' ).html( CSM_ATTENDANCE.check_out_time_error_message ).slideDown().change();
                            return;
                        }
                    }
                
                    let timeDifference = ( close - open ) / ( 1000 * 60 * 60 );
                
                    if ( timeDifference < 1 ) {
                        $( '.csm-error-message' ).html( CSM_ATTENDANCE.check_out_time_ahead_error_message ).slideDown().change();
                        return;
                    }
                
                    $( '.csm-error-message' ).hide().change();
                });

                $( document ).on( "change", "#attendance", function () {
                    let leaveReasonField = $( ".leave_reason" );
                    if ( $( this ).val() === "leave" ) {
                        leaveReasonField.show();
                    } else {
                        leaveReasonField.hide();
                    }
                });
            },

            /**
             * Create table if not exist
             */
            createTable: function() {
                
                $( '.create-tables-link' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    if ( !confirm( CSM_ATTENDANCE.confirmation_text ) ) {
                        return; 
                    }
                    
                    let $this = $( this );
                    $this.prop( 'disabled', true ).text( CSM_ATTENDANCE.processing );
        
                    let action = $( this ).data( 'action' );
                    let tables = $( this ).data( 'tables' );
            
                    $.ajax({
                        url: CSM_ATTENDANCE.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: action,
                            tables: JSON.stringify(tables),
                            nonce: CSM_ATTENDANCE.create_table_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.csm-para-content' ).html( response.data ).show().change();
                                $( '.csm-para' ).hide().change();
                            } else {
                                alert( CSM_ATTENDANCE.error_text + ': ' + response.data.message );
                                $this.prop( 'disabled', false ).text( CSM_ATTENDANCE.create_table ).change();
                            }
                        }
                    });
                });
            },

            /**
             * Insert record in attendance table
             */
            insertAttendance: function() {

                $( document ).on( "click", "#insert_attendance", function () {

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    let form = $( '#csm-attendance-modal-form' );
                    let mode = form.data( 'mode' );

                    if ( mode === 'add') {

                        $( "#insert_attendance" ).prop( "disabled", true ).addClass( "csm-disabled" );
                        let employeeId = $( "#csm_employee" ).val();
                        let check_in = $( "#check_in" ).val();
                        let check_out = $( "#check_out" ).val();
                        let attendance = $( "#attendance" ).val();
                        let leave_reason = $( "#leave_reason" ).val();
                        let advance = $( "#advance" ).val();
                        let reason = $( "#reason" ).val();

                        if ( !employeeId || !attendance ) {
                        
                            $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            console.error( CSM_ATTENDANCE.fields_missing_message );
                            $( ".csm-error-message" )
                                .html( CSM_ATTENDANCE.fields_missing_message )
                                .slideDown();
                            return;
                        }

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_ATTENDANCE.recording_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_ATTENDANCE.ajaxUrl,
                            type: "POST",
                            data: {
                                action: "insert_attendance_details",
                                employee_id: employeeId,
                                check_in: check_in,
                                check_out: check_out,
                                attendance: attendance,
                                leave_reason: leave_reason,
                                advance: advance,
                                reason: reason,
                                outlet_id: outletId,
                                nonce: CSM_ATTENDANCE.insert_attendance_nonce
                            },
                            success: function ( response ) {

                                $( ".loader-message" ).hide().change();
                
                                if ( response.success ) {
                                $( ".csm-success-message" ).html( response.data.message ).slideDown();
                                let attendance_data = response.data.attendance_data;
                                let employeeName = response.data.attendance_data.employee_name;
                                let sNO = parseInt( $( ".csm-attendance-table table tbody tr:last td:first" ).text() ) + 1 || 1;

                                if( $( ".csm-attendance-table table tbody tr.no-record-tr" ).length > 0 ) {

                                    $( ".csm-attendance-table table tbody tr.no-record-tr" ).hide().change();
                                }

                                let html = '<tr>'+ 
                                                '<td><span class="display-value">'+ attendance_data.employee_name +'</span></td>'+
                                                '<td><span class="display-value">'+ attendance_data.check_in +'</span></td>'+
                                                '<td><span class="display-value">'+ attendance_data.check_out +'</span></td>'+
                                                '<td><span class="display-value">'+ attendance_data.attendance +'</span></td>'+
                                                '<td><span class="display-value">' + ( attendance_data.leave_reason ? attendance_data.leave_reason : "--" ) + '</span></td>'+
                                                '<td><span class="display-value">'+ ( attendance_data.advance_pay ? attendance_data.advance_pay : "--" ) +'</span></td>'+
                                                '<td><span class="display-value">'+ ( attendance_data.advance_pay_reason ? attendance_data.advance_pay_reason : "--" ) +'</span></td>'+
                                                '<td><span class="display-value">'+ attendance_data.date +'</span></td>'+
                                                '<td data-attendance=\'' + JSON.stringify(attendance_data) + '\'>'+
                                                    '<button type="button" class="csm-edit-attendance csm-button csm-edit-button" data-attendance-id="'+attendance_data.id+'">'+
                                                        '<span class="dashicons dashicons-edit" aria-hidden="true"></span>'+
                                                    '</button>'+
                                                    
                                                '</td>'+
                                            '</tr>';
                                $( ".csm-attendance-table table tbody" ).prepend( html );
                                $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );

                                } else {
                                    
                                    $( ".csm-error-message" )
                                        .html( response.data.message )
                                        .slideDown();
                                    
                                    $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function ( xhr, status, error ) {
                            $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            
                                $( ".loader-message" ).hide().change();
                                console.error( CSM_ATTENDANCE.ajax_request_failed , status, error );
                                $( ".csm-error-message" )
                                    .html( CSM_ATTENDANCE.failed_insert_message )
                                    .slideDown();
                            },
                        });
                    }
                });

                /**
                 * Clear Input Fields 
                 */
                $( document ).on( "click", "#add_attendance", function () {
                    $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                    $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                    CSM_Attendance.resetData();
                });
            },

            /**
             * Update record from employee table
             */
            updateAttendance: function() {
                
                $( '#insert_attendance' ).on( 'click', function() {
                    
                    let form = $( '#csm-attendance-modal-form' );
                    let mode = form.data( 'mode' );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    if ( mode === 'update') {
                        $( "#insert_attendance" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    
                        let attendanceId = mode === 'update' ? form.data('attendance-id') : null;
                        let employeeId = $( "#csm_employee" ).val();
                        let check_in = $( "#check_in" ).val();
                        let check_out = $( "#check_out" ).val();
                        let attendance = $( "#attendance" ).val();
                        let leave_reason = $( "#leave_reason" ).val();
                        let advance = $( "#advance" ).val();
                        let reason = $( "#reason" ).val();

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_ATTENDANCE.update_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_ATTENDANCE.ajaxUrl,
                            type: 'POST',
                            data: {
                                action:'update_attendance_record',
                                attendance_id: attendanceId,
                                employee_id: employeeId,
                                check_in: check_in,
                                check_out: check_out,
                                attendance: attendance,
                                leave_reason: leave_reason,
                                advance: advance,
                                reason: reason,
                                outlet_id: outletId,
                                nonce: CSM_ATTENDANCE.update_attendance_nonce
                            },
                            success: function( response ) {
                                if ( response.success ) {
                                    $( '.loader-message' ).hide();
                                    $( '.csm-success-message' ).html( response.data.message ).slideDown();
                                    let attendance_data = response.data.attendance_data;
                                    
                                    $( "#insert_attendance" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                    let updatedRow = $( `button[data-attendance-id='${attendanceId}']` ).closest( 'tr' );

                                    updatedRow.find( 'td:nth-child(2) .display-value' ).text( attendance_data.check_in );
                                    updatedRow.find( 'td:nth-child(3) .display-value' ).text( attendance_data.check_out ); 
                                    updatedRow.find( 'td:nth-child(4) .display-value' ).text( attendance_data.attendance );
                                    updatedRow.find( 'td:nth-child(5) .display-value' ).text( attendance_data.leave_reason );
                                    updatedRow.find( 'td:nth-child(6) .display-value' ).text( attendance_data.advance_pay );
                                    updatedRow.find( 'td:nth-child(7) .display-value' ).text( attendance_data.advance_pay_reason );
                                    updatedRow.find( 'td:nth-child(8) .display-value' ).text( attendance_data.date );

                                    updatedRow.find( 'td[data-attendance]' ).attr( 'data-attendance', JSON.stringify( attendance_data ) ).data( 'attendance', attendance_data ); 
                                    
                                } else {
                                    $( '.loader-message' ).hide();
                                    $( '.csm-error-message' ).html( response.data ).slideDown();
                                    $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function( xhr, status, error ) {
                            $( "#insert_employee" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            console.error( CSM_ATTENDANCE.error_update_message , status, error );
                            }
                        });
                    }
                });
            },

            /**
             * Fetching records on filters
             */
            filterAttendance: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-attendance-filter-btn", function ( e ) {
                    
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide();
                        $( this ).find( '.csm-loader-icon' ).show();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let employeeFilter = $( '#csm-employee-filter' ).val();
                    let attendanceFilter = $( '#csm-attendance-filter' ).val();
                    let periodFilter = $( '#csm-period-filter' ).val();
                    let startDate = $( '#start_date' ).val();
                    let endDate = $( '#end_date' ).val();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_attendance_filtered_data',
                        employee_filter: employeeFilter,
                        attendance_filter: attendanceFilter,
                        period_filter: periodFilter,
                        start_date: startDate,
                        end_date: endDate,
                        outlet_id: outletId,
                        nonce: CSM_ATTENDANCE.filter_nonce,
                        current_page: currentPage 
                    };

                    $( ".csm-attendance-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-attendance-search-btn" ).prop( "disabled", true ).change();
                    $( "#load_more_btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_ATTENDANCE.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-attendance-filter-btn' ).find( '.csm-loader-icon' ).hide();
                                $( '.csm-attendance-filter-btn' ).find( '.search-icon' ).show();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-attendance-table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {
                                    let recordData = JSON.stringify(records);

                                    let isEditable = true;
                                    let currentDate = new Date();
                                    let options = { 
                                        weekday: 'long',  
                                        day: 'numeric',   
                                        month: 'long', 
                                        year: 'numeric'
                                    };

                                    let formattedDate = new Intl.DateTimeFormat('en-GB', options).format(currentDate);

                                    if ( CSM_ATTENDANCE.outlet_manager ) {

                                        if ( record.date !== formattedDate ) {
                                            isEditable = false;
                                        }
                                    }

                                    let filterRecords = `
                                        <tr>
                                            <td>
                                                <span class="display-value">
                                                    ${records.name}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                    ${records.check_in}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.check_out}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.attendance}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                ${(records.leave_reason ? records.leave_reason : "--")}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.advance_pay ? records.advance_pay : "--"}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.advance_pay_reason ? records.advance_pay_reason : "--" }</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.date}</span>
                                            </td>
                                            <td data-attendance='${recordData}'>
                                                <button type="button" class="csm-edit-attendance csm-button csm-edit-button ${!isEditable ? "csm-disabled" : ""}" data-attendance-id="${records.id}" ${!isEditable ? "disabled" : ""}>
                                                    <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-attendance-table tbody" ).append( filterRecords );
                                });
                                
                                $( "#load_more_btn" ).attr( "data-page", 2 ).html(  `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false );
                                
                            } else {
                                $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                                $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                                $( ".csm-attendance-table tbody" ).html( '<tr><td colspan="7">' + CSM_ATTENDANCE.no_record_message + '</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                            ( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                            $( '.csm-attendance-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-attendance-filter-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_ATTENDANCE.ajax_request_failed );
                        }
                    });
                });

                $( document ).on( "click", "#csm-clear-filters-btn", function ( e ) {

                    let firstEmployeeId = $( '#csm-employee-filter option:first' ).val(); 
                    $( '#csm-employee-filter' ).val( firstEmployeeId ).change();
                    let statusFilter = $( '#csm-attendance-filter' ).val( "all_attendance" );
                    let tagFilter = $( '#csm-period-filter' ).val( "all_period" );
                    $( ".csm-attendance-filter-btn" ).click();
                });
            },

            /**
             * Fetching records on search
             */
            searchAttendance: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-attendance-search-btn", function ( e ) {
                    
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide();
                        $( this ).find( '.csm-loader-icon' ).show();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let searchValue = $( '#csm-attendance-search-input' ).val().trim();
                    let employeeFilter = $( '#csm-employee-filter' ).val();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_attendance_filtered_data',
                        search_value: searchValue,
                        outlet_id: outletId,
                        employee_filter: employeeFilter,
                        nonce: CSM_ATTENDANCE.search_nonce,
                        current_page: currentPage 
                    };

                    $( ".csm-attendance-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-attendance-search-btn" ).prop( "disabled", true ).change();
                    $( "#load_more_btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_ATTENDANCE.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-attendance-search-btn' ).find( '.csm-loader-icon' ).hide();
                                $( '.csm-attendance-search-btn' ).find( '.search-icon' ).show();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-attendance-table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {
                                    
                                    let recordData = JSON.stringify(records);
                                    let isEditable = true;
                                    let currentDate = new Date();
                                    let options = { 
                                        weekday: 'long',  
                                        day: 'numeric',   
                                        month: 'long', 
                                        year: 'numeric'
                                    };

                                    let formattedDate = new Intl.DateTimeFormat('en-GB', options).format(currentDate);

                                    if ( CSM_ATTENDANCE.outlet_manager ) {

                                        if ( record.date !== formattedDate ) {
                                            isEditable = false;
                                        }
                                    }

                                    let filterRecords = `
                                        <tr>
                                            <td>
                                                <span class="display-value">
                                                    ${records.name}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                    ${records.check_in}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.check_out}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.attendance}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                ${(records.leave_reason ? records.leave_reason : "--")}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.advance_pay ? records.advance_pay : "--"}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.advance_pay_reason ? records.advance_pay_reason : "--" }</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.date}</span>
                                            </td>
                                            <td data-attendance='${recordData}'>
                                                <button type="button" class="csm-edit-attendance csm-button csm-edit-button ${!isEditable ? "csm-disabled" : ""}" data-attendance-id="${records.id}" ${!isEditable ? "disabled" : ""}>
                                                    <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-attendance-table tbody" ).append( filterRecords );
                                });

                                $( "#load_more_btn" ).attr( "data-page", 2 ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false );
                                
                            } else {
                                $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                                $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                                $( ".csm-attendance-table tbody" ).html( '<tr><td colspan="7">' + CSM_ATTENDANCE.no_record_message + '</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( '.csm-attendance-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-attendance-search-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_ATTENDANCE.ajax_request_failed );
                        }
                    });
                });

                $( document ).on( "click", "#csm-clear-filters-btn", function ( e ) {

                    let firstEmployeeId = $( '#csm-employee-filter option:first' ).val(); 
                    $( '#csm-employee-filter' ).val( firstEmployeeId ).change();
                    let statusFilter = $( '#csm-attendance-filter' ).val( "all_attendance" );
                    let tagFilter = $( '#csm-period-filter' ).val( "all_period" );
                    $( ".csm-attendance-filter-btn" ).click();
                });
            }, 

            /**
             * Pagination Buttons
             */
            paginationButtons: function() {

                $( document ).on( "click", "#load_more_btn", function() {
                    $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).show().change();
                    let page = $( this ).attr( "data-page" );
                    if (!page || page < 1) return;
            
                    CSM_Attendance.pagination( page );
                } );
            },

            /**
             * Pagination work after click event
             */
            pagination: function( page ) {

                page = Math.max( page, 1 );

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                let employeeFilter = $( '#csm-employee-filter' ).val();
                let attendanceFilter = $( '#csm-attendance-filter' ).val();
                let periodFilter = $( '#csm-period-filter' ).val();
                let searchValue = $( '#csm-attendance-search-input' ).val().trim();
                let startDate = $( '#start_date' ).val();
                let endDate = $( '#end_date' ).val();

                if ( page == 1 && employeeFilter === "select employee" && attendanceFilter === "all_attendance" && periodFilter === "all_period" && !startDate && !endDate && !searchValue ) {

                    page = page + 1;
                }
                
                let requestData = {
                    action: 'load_paginated_attendance_records',
                    outlet_id: outletId,
                    employee_filter: employeeFilter,
                    nonce: CSM_ATTENDANCE.attendance_data_nonce,
                    current_page: page,
                    employee_filter :employeeFilter,
                    attendance_filter :attendanceFilter,
                    period_filter :periodFilter,
                    start_date: startDate,
                    end_date: endDate,
                    search_value :searchValue,
                };

                $.ajax({
                    url: CSM_ATTENDANCE.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();

                        if ( response.success && response.data.records.length > 0 ) {

                        let allAttendance = response.data.records;
                        $.each(response.data.records, function( index, record ) {
                            let isEditable = true;
                            let currentDate = new Date();
                            let options = { 
                                weekday: 'long',  
                                day: 'numeric',   
                                month: 'long', 
                                year: 'numeric'
                            };

                            let formattedDate = new Intl.DateTimeFormat('en-GB', options).format(currentDate);

                            if ( CSM_ATTENDANCE.outlet_manager ) {

                                if ( record.date !== formattedDate ) {
                                    isEditable = false;
                                }
                            }

                            let filterRecords = `
                                <tr>
                                    <td>
                                        <span class="display-value">
                                            ${record.name}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.check_in}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.check_out}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.attendance}</span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.leave_reason ? record.leave_reason : "--" }
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.advance_pay ? record.advance_pay : "--"}</span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.advance_pay_reason ? record.advance_pay_reason : "--" }</span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.date}</span>
                                    </td>
                                    <td data-attendance='${JSON.stringify(record)}'>
                                        <button type="button" class="csm-edit-attendance csm-button csm-edit-button ${!isEditable ? "csm-disabled" : ""}" data-attendance-id="${record.id}" ${!isEditable ? "disabled" : ""}>
                                            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            
                            $( ".csm-attendance-table tbody" ).append( filterRecords );
                        });

                        let nextPage = response.data.current_page + 1;
                        $( "#load_more_btn" ).attr( "data-page", nextPage ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_ATTENDANCE.load_more_text );

                        } else {
                            $( "#load_more_btn" ).text( CSM_ATTENDANCE.no_more_record_text ).prop( 'disabled', true ).addClass( "csm-disabled" );
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        }
                    },
                    error: function() {
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-attendance-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-attendance-search-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_ATTENDANCE.ajax_error_message );
                    }
                });
            },

            /**
             * Compile all the employee details and populate it in this function
             */
            compileAttendanceRecords: function( self ) {
    
                let parentRow = self.closest( 'tr' );
                let attendanceData = {
                    employee_id: parentRow.find( 'td:nth-child(1)' ).data( 'employee-id' ),
                    employee_name: parentRow.find( 'td:nth-child(1)' ).text().trim(),
                    check_in: parentRow.find( 'td:nth-child(2)' ).text().trim(),
                    check_out: parentRow.find( 'td:nth-child(3) .display-value' ).text().trim(),
                    attendance: parentRow.find( 'td:nth-child(4) .display-value' ).text().trim(),
                    leave: parentRow.find( 'td:nth-child(5) .display-value' ).text().trim(),
                    advance: parentRow.find( 'td:nth-child(6) .display-value' ).text().trim(),
                    reason: parentRow.find( 'td:nth-child(7) .display-value' ).text().trim(),
                    attendance_records: parentRow.find( 'td:nth-child(9)' ).data( 'attendance' ),
                    id: self.data( 'attendance-id' )
                };

                $( '#csm_employee' ).val( attendanceData.attendance_records.employee_id ).change();
                $( '#check_in' ).val( attendanceData.check_in ).change();
                $( '#check_out' ).val( attendanceData.check_out ).change();
                $( '#attendance' ).val( attendanceData.attendance ).change();
                $( '#leave_reason' ).val( attendanceData.leave ).change();
                $( '#advance' ).val( attendanceData.advance ).change();
                $( '#reason' ).val( attendanceData.reason ).change();
                
                $( '#csm-attendance-modal-form' ).data( 'attendance-id', attendanceData.id );
                $( '#csm-attendance-modal-form input, #csm-attendance-modal-form select' ).change();
            }, 

            /**
             * Reset the values in the modalbox
             */
            resetData: function() {
                $( '#check_in' ).val( '' );
                $( '#check_out' ).val( '' );
                $( '#attendance' ).val( 'select_attendance' );
                $( '.leave_reason' ).val( '' ).hide().change();
                $( '.advance' ).val( '' );
                $( '.reason' ).val( '' );
            },

            /**
             * Time format to also send PM and AM in table
             */
            formatTime: function(time) {
                let [hours, minutes] = time.split(':');
                hours = parseInt(hours, 10);
                let period = hours >= 12 ? 'PM' : 'AM';
                hours = (hours % 24).toString().padStart(2, '0'); 
                return `${hours}:${minutes} ${period}`;
            }
             
        };
        CSM_Attendance.init();
    });
})(jQuery);
