(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CSM_Admin = {
            init: function() {
                this.showModalBox();
                this.hideModalBox();
                this.createTable();
                this.insertVendor();
                this.removeVendor();
                this.updateVendor();
                this.searchVendor();
                this.paginationButtons();
            },

            /**
         * Show Modal box
         */
        showModalBox: function () {
            
            $( document ).on( 'click', '.csm-add-admin-button, .csm-edit-admin', function( e ) {
            e.preventDefault();
        
            let self = $( this );
            
            $( '.csm-error-message,.csm-success-message' ).hide().change();
        
            if ( self.hasClass( 'csm-add-admin-button' ) ) {
                
                CSM_Admin.resetData();
                $( '#add_admin' ).show().change();
                $( '#csm-admin-modal-form h1' ).text( CSM_ADMIN.add_admin ).change();
                $( '#insert_admin' ).text( CSM_ADMIN.publish ).change();
                $( '#csm-admin-modal-form' ).data( 'mode', 'add' );
            } else {
                $( '#add_admin' ).hide().change();
                CSM_Admin.compileEmployeeRecords(self);
                $( '#csm-admin-modal-form h1' ).text( CSM_ADMIN.update_admin ).change();
                $( '#insert_admin' ).text( CSM_ADMIN.update ).change();
                $( '#csm-admin-modal-form' ).data( 'mode', 'update' );
            }
        
            $( '#csm-admin-modal' ).show().change();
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

            $( document ).on( "click", "#csm-admin-close-btn", function () {

            $( "#csm-admin-modal" ).hide().change();
            } );
        },

        /**
         * Create table if not exist
         */
        createTable: function() {
                    
            $( '.create-tables-link' ).on( 'click', function( e ) {
                e.preventDefault();
        
                if ( !confirm( CSM_ADMIN.confirmation_text ) ) {
                    return; 
                }
                
                let $this = $( this );
                $this.prop( 'disabled', true ).text( CSM_ADMIN.processing );

                let action = $( this ).data( 'action' );
                let tables = $( this ).data( 'tables' );
        
                $.ajax({
                    url: CSM_ADMIN.ajaxUrl,
                    type: 'POST',
                    data: {
                        action: action,
                        tables: JSON.stringify(tables),
                        nonce: CSM_ADMIN.create_table_nonce
                    },
                    success: function( response ) {
                        if ( response.success ) {
                            $( '.csm-para-content' ).html( response.data ).show().change();
                            $( '.csm-para' ).hide().change();
                        } else {
                            alert( CSM_ADMIN.error_text + ': ' + response.data.message );
                            $this.prop( 'disabled', false ).text( CSM_ADMIN.create_table ).change();
                        }
                    }
                });
            });
        },

        /**
         * Insert record in admin table
         */
        insertVendor: function() {

            $( document ).on( "click", "#insert_admin", function () {

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                let form = $( '#csm-admin-modal-form' );
                let mode = form.data( 'mode' );

                if ( mode === 'add') {

                    $( "#insert_admin" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    let name = $( "#full_name" ).val();
                    let phone_number = $( "#phone_number" ).val();
                    let cnic = $( "#cnic" ).val();
                    let address = $( "#address" ).val();

                    if ( !name ) {
                    
                    $( "#insert_admin" ).prop( "disabled", false ).addClass( "csm-disabled" );
                    console.error( CSM_ADMIN.fields_missing_message );
                    $( ".csm-error-message" )
                        .html( CSM_ADMIN.fields_missing_message )
                        .slideDown();
                    return;
                    }

                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_ADMIN.recording_message}</div>`
                    ).show().change();

                    $.ajax({
                        url: CSM_ADMIN.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "insert_admin_records",
                            name: name,
                            phone_number: phone_number,
                            cnic: cnic,
                            address: address,
                            outlet_id: outletId,
                            nonce: CSM_ADMIN.insert_admin_nonce
                        },
                        success: function ( response ) {

                            $( ".loader-message" ).hide().change();
            
                            if ( response.success ) {
                                $( ".csm-success-message" ).html( response.data.message ).slideDown();
                                let admin_data = response.data.admin_data;
                                let sNO = parseInt( $( ".csm-admin-table table tbody tr:last td:first" ).text() ) + 1 || 1;

                                if( $( ".csm-admin-table table tbody tr.no-record-tr" ).length > 0 ) {

                                    $( ".csm-admin-table table tbody tr.no-record-tr" ).hide().change();
                                }

                                let html = '<tr>'+ 
                                                '<td>'+ sNO +'</td>'+
                                                '<td><span class="display-value"> <strong>'+ admin_data.admin_name +'</strong> </span></td>'+
                                                '<td><span class="display-value">'+ admin_data.admin_phone +'</span></td>'+
                                                '<td><span class="display-value">'+admin_data.admin_cnic+'</span></td>'+
                                                '<td><span class="display-value">'+admin_data.admin_address+'</span></td>'+
                                                '<td data-admin=\'' + JSON.stringify(admin_data) + '\'>'+
                                                    '<button type="button" class="csm-edit-admin csm-button csm-edit-button" data-admin-id="'+admin_data.id+'">'+
                                                        '<span class="dashicons dashicons-edit" aria-hidden="true"></span>'+
                                                    '</button>'+
                                                    '<button type="button" class="csm-remove-admin csm-button csm-remove-button" data-admin-id="'+admin_data.id+'">'+
                                                        '<span class="dashicons dashicons-trash" aria-hidden="true"></span>'+
                                                    '</button>'+
                                                '</td>'+
                                            '</tr>';
                                $( ".csm-admin-table table tbody" ).append( html ).change();

                                $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            } else {
                                
                                $( ".csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                                
                                $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            }
                        },
                        error: function ( xhr, status, error ) {
                        $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                        
                            $( ".loader-message" ).hide().change();
                            console.error( CSM_ADMIN.ajax_request_failed , status, error );
                            $( ".csm-error-message" )
                                .html( CSM_ADMIN.ajax_request_failed )
                                .slideDown();
                        },
                    });
                }
            });

            /**
             * Clear Input Fields 
             */
            $( document ).on( "click", "#add_admin", function () {
                $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                CSM_Admin.resetData();
            });
        },

            /**
             * Remove record from admin table
             */
            removeVendor: function() {
                $( document ).on( "click", ".csm-remove-admin", function () {
                    let removeButton = $( this );
                
                    let confirmDelete = confirm( CSM_ADMIN.delete_record_message );
                    if ( !confirmDelete ) {
                        return;
                    }
                
                    let adminId = removeButton.data( "admin-id" );
                
                    $( "#loader-message" ).html(
                        `<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> ${CSM_ADMIN.loader_delete_message}</div>`
                    ).show().change();
                
                    $.ajax({
                        url: CSM_ADMIN.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "delete_admin_record",
                            admin_id: adminId,
                            nonce: CSM_ADMIN.delete_admin_nonce,
                        },
                        success: function ( response ) {
                            $( "#loader-message" ).hide().change();
                
                            if ( response.success ) {
                                
                                let row = removeButton.closest( "tr" );
                                row.remove();
                                
                                if ( $( ".csm-admin-table table tbody tr" ).length === 0 ) { 
                                    
                                    $( ".csm-admin-table table tbody tr.no-record-tr" ).show().change();
                                }
                
                                $( "#csm-message-text" ).html( CSM_ADMIN.success_delete_message );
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
                                .html( CSM_ADMIN.error_delete_message )
                                .slideDown();
                        },
                    });
                });
            },

            /**
             * Update record from admin table
             */
            updateVendor: function() {

                $( '#insert_admin' ).on( 'click', function() {
                
                    let form = $( '#csm-admin-modal-form' );
                    let mode = form.data( 'mode' );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
    
                    if ( mode === 'update' ) {
                        $( "#insert_admin" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    
                        let adminId = mode === 'update' ? form.data('admin-id') : null;
                        let name = $( "#full_name" ).val();
                        let phone_number = $( "#phone_number" ).val();
                        let cnic = $( "#cnic" ).val();
                        let address = $( "#address" ).val();
    
                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_ADMIN.update_message}</div>`
                        ).show().change();
    
                        $.ajax({
                            url: CSM_ADMIN.ajaxUrl,
                            type: 'POST',
                            data: {
                                action:'update_admin_record',
                                admin_id: adminId,
                                full_name: name,
                                phone_number: phone_number,
                                cnic: cnic,
                                address: address,
                                outlet_id: outletId,
                                nonce: CSM_ADMIN.update_admin_nonce
                            },
                            success: function( response ) {
                                if ( response.success ) {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-success-message' ).html( response.data.message ).slideDown();
                                    let admin_data = response.data.admin_data;
                                    
                                    $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                    let updatedRow = $( `button[data-admin-id='${adminId}']` ).closest( 'tr' );
    
                                    updatedRow.find( 'td:nth-child(2) strong' ).text( admin_data.admin_name );
                                    updatedRow.find( 'td:nth-child(3) .display-value' ).text( admin_data.admin_phone ); 
                                    updatedRow.find( 'td:nth-child(4) .display-value' ).text( admin_data.admin_cnic );
                                    updatedRow.find( 'td:nth-child(5) .display-value' ).text( admin_data.admin_address );
    
                                    updatedRow.attr( 'data-admin', JSON.stringify( admin_data ) );
                                    updatedRow.data( 'admin', admin_data );
                                    
                                } else {
                                    $( '.loader-message' ).hide();
                                    $( '.csm-error-message' ).html( response.data ).slideDown();
                                    $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function( xhr, status, error ) {
                                $( "#insert_admin" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                console.error( CSM_ADMIN.error_update_message , status, error );
                            }
                        });
                    }
                });
            },

            /**
         * Fetching records on search
         */
        searchVendor: function() {

            let isPagination = false;

            $( document ).on( "click", ".csm-admin-search-btn", function ( e ) {
                
                e.preventDefault();
        
                if ( !isPagination ) {
                    $( this ).find( '.search-icon' ).hide();
                    $( this ).find( '.csm-loader-icon' ).show();
                }

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let searchValue = $( '#csm-admin-search-input' ).val().trim();

                let currentPage = $( this ).data( 'page' ) || 1;
        
                let requestData = {
                    action: 'get_admin_filtered_data',
                    search_value: searchValue,
                    outlet_id: outletId,
                    nonce: CSM_ADMIN.search_admin_nonce,
                    current_page: currentPage 
                };

                $( ".csm-admin-search-btn" ).prop( "disabled", true ).change();
                $( ".pagination-btn" ).prop( "disabled", true ).change();
        
                $.ajax({
                    url: CSM_ADMIN.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {

                        $( ".csm-admin-search-btn" ).prop( "disabled", false ).change();
                        $( ".pagination-btn" ).prop( "disabled", false ).change();

                        if ( !isPagination ) {
                            $( '.csm-admin-search-btn' ).find( '.csm-loader-icon' ).hide();
                            $( '.csm-admin-search-btn' ).find( '.search-icon' ).show();
                        }

                        if ( response.success && response.data.records.length > 0 ) {

                            $( ".csm-admin-table tbody" ).empty();
                            $.each( response.data.records, function( index, records ) {
                                
                                let filterRecords = `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>
                                            <span class="display-value">
                                                <strong>
                                                    ${records.admin_name}
                                                </strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.admin_phone}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.admin_cnic}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                            ${(records.admin_address)}
                                            </span>
                                        </td>
                                        <td data-admin='${JSON.stringify(records)}'>
                                            <button type="button" class="csm-edit-admin csm-button csm-edit-button" data-admin-id="${records.id}">
                                                <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                            </button>
                                            <button type="button" class="csm-remove-admin csm-button csm-remove-button" data-admin-id="${records.id}">
                                                <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                                $( ".csm-admin-table tbody" ).append( filterRecords );
                            });
                        } else {
                            $( ".csm-admin-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();
                            $( ".csm-admin-table tbody" ).html( '<tr><td colspan="7">' + CSM_ADMIN.no_record_message + '</td></tr>' );
                        }
                    },
                    error: function() {
                        $( ".csm-admin-search-btn" ).prop( "disabled", false ).change();
                        $( ".pagination-btn" ).prop( "disabled", false ).change();
                        $( '.csm-admin-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                        $( '.csm-admin-search-btn' ).find( '.search-icon' ).show().change();
                        console.error( CSM_ADMIN.ajax_request_failed );
                    }
                });
            });
        },
        
        /**
         * Pagination Buttons
         */
        paginationButtons: function() {

            $( document ).on( "click", ".pagination-btn, #go-to-page", function() {
                $( '.pagination' ).find( '.dashicons-image-rotate' ).show().change();
                let page = $( this ).attr( "id" ) === "first" ? 1 : $( this ).attr( "data-page" ) || parseInt($( "#page-input" ).val() );
                
                if ( !page || page < 1 ) return;
                
                CSM_Admin.pagination( page );
            });
            },
    
            /**
             * Pagination work after click event
             */
            pagination: function( page ) {
    
                page = Math.max( page, 1 );
    
                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let requestData = {
                    action: 'load_paginated_admin_records',
                    outlet_id: outletId,
                    nonce: CSM_ADMIN.admin_data_nonce,
                    current_page: page,
                };
    
                $.ajax({
                    url: CSM_ADMIN.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( '.pagination' ).find( '.dashicons-image-rotate' ).hide().change();
    
                        if ( response.success && response.data.records.length > 0 ) {
    
                            let allEmployees = response.data.records;
                            $( ".csm-admin-table tbody" ).empty();
                            $.each(response.data.records, function( index, record ) {
                                let filterRecords = `
                                    <tr data-admin='${JSON.stringify(record)}'>
                                        <td>${(response.data.current_page - 1) * response.data.limit + index + 1}</td>
                                        <td>
                                            <span class="display-value">
                                                <strong>${record.admin_name}</strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${record.admin_phone}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${record.admin_cnic}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${record.admin_address}
                                            </span>
                                        </td>
                                        <td data-admin="${record}">
                                            <button type="button" class="csm-edit-admin csm-button csm-edit-button" data-admin-id="${record.id}">
                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                            </button>
                                            <button type="button" class="csm-remove-admin csm-button csm-remove-button" data-admin-id="${record.id}">
                                                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                                
                                $( ".csm-admin-table tbody" ).append( filterRecords );
                            });

                            let currentPage = response.data.current_page;
                        
                            $( ".pagination" ).find( "#prev" ).attr( 'data-page', currentPage - 1 ).change();
                            $( ".pagination" ).find( "#prev" ).prop( "disabled", currentPage === 1 ).change();
                            $( ".pagination" ).find( "#first" ).attr( 'data-page', currentPage !== 1 ).removeClass( "active" ).change();
                            
                            if( currentPage === 1 ) {
                                $( ".pagination" ).find( "#first" ).attr( 'data-page', currentPage === 1 ).addClass( "active" ).change();
                            }
                            
                            if( currentPage > 1 ) {
                                $( ".pagination" ).find( "#prev" ).prop( "disabled", false ).change();
                            }
    
                            $( ".pagination" ).find( "#next" ).attr( 'data-page', currentPage + 1 ).change();
                            $( "#page-input" ).val( currentPage ).attr( 'value', currentPage ).change();
    
                        } else {
                            $( ".csm-admin-table tbody" ).html( '<tr><td colspan="6">' + CSM_ADMIN.no_record_message + '</td></tr>' );
                        }
                    },
                    error: function() {
                        $( '.pagination' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-admin-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-admin-search-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_ADMIN.ajax_error_message );
                    }
                });
            }, 

        /**
         * Reset the values in the modalbox
         */
        resetData: function() {

            $( '#full_name' ).val( '' );
            $( '#phone_number' ).val( '' );
            $( '#cnic' ).val( '' );
            $( '#address' ).val( '' );
        },

        /**
         * Compile all the admin details and populate it in this function
         */
        compileEmployeeRecords: function( self ) {
                    
            let parentRow = self.closest( 'tr' );
            let adminData = {
                full_name: parentRow.find( 'td:nth-child(2) strong' ).text().trim(),
                phone_number: parentRow.find( 'td:nth-child(3) .display-value' ).text().trim(),
                cnic: parentRow.find( 'td:nth-child(4) .display-value' ).text().trim(),
                address: parentRow.find( 'td:nth-child(5) .display-value' ).text().trim(),
                permanent_address: parentRow.find( 'td:nth-child(6) .display-value' ).text().trim(),
                admin: parentRow.data( 'admin' ),
                id: self.data( 'admin-id' )
            };
            
            $( '#full_name' ).val( adminData.full_name ).change();
            $( '#phone_number' ).val( adminData.phone_number ).change();
            $( '#cnic' ).val( adminData.cnic ).change();
            $( '#address' ).val( adminData.address ).change();
            
            $( '#csm-admin-modal-form' ).data( 'admin-id', adminData.id );
            $( '#csm-admin-modal-form input, #csm-admin-modal-form select' ).change();
        },
            
        };
        CSM_Admin.init();
    });
})( jQuery );







