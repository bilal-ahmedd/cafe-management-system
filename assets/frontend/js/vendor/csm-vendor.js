(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CSM_Vendor = {
            init: function() {
                this.calculations();
                this.disabledInputField();
                this.showModalBox();
                this.hideModalBox();
                this.createTable();
                this.insertVendor();
                this.removeVendor();
                this.updateVendor();
                this.searchVendor();
                this.paginationButtons();
                this.disabledFilterInput();
                this.paymentCount();
                this.updatePayment();
                this.paymentFilter();
                this.paymentPaginationButtons();
            },
            
            calculations: function() {
                $(document).on('input', '#amount_paid', function () {
                    const row = $(this).closest('tr');
                    const totalPrice = parseFloat(row.find('#total_price').val()) || 0;
                    const amountPaid = parseFloat($(this).val()) || 0;
                    
                    const remainingAmount = totalPrice - amountPaid;
                    
                    row.find('#remaining_amount').val(remainingAmount >= 0 ? remainingAmount : 0);
                });
            },
            /**
             * Show select box option changes for category
             */
            disabledInputField: function() {

                $( document ).on( 'change', '#category', function( e ) {
                    e.preventDefault();

                    let categoryType = $( "#category" ).val();
                    if( categoryType === "other" ) {

                        let customCategory = $( "#custom_category_name" ).prop( 'disabled' , false ).change();
                    } else {
                        let customCategory = $( "#custom_category_name" ).prop( 'disabled' , true ).change();
                    }
                });
            },

            /**
             * Show Modal box
             */
            showModalBox: function () {
                
                $( document ).on( 'click', '.csm-add-vendor-button, .csm-edit-vendor', function( e ) {
                    e.preventDefault();
                
                    let self = $( this );
                    
                    $( '#csm-payment-vendor-modal' ).hide().change();
                    $( '.csm-error-message,.csm-success-message' ).hide().change();
                    $( "#custom_category_name" ).prop( 'disabled' , true ).change();
                
                    if ( self.hasClass( 'csm-add-vendor-button' ) ) {
                        
                        CSM_Vendor.resetData();
                        $( '#add_vendor' ).show().change();
                        $( '#csm-vendor-modal-form h1' ).text( CSM_VENDOR.add_vendor ).change();
                        $( '#insert_vendor' ).text( CSM_VENDOR.publish ).change();
                        $( '#csm-vendor-modal-form' ).data( 'mode', 'add' );
                    } else {
                        $( '#add_vendor' ).hide().change();
                        CSM_Vendor.compileEmployeeRecords(self);
                        $( '#csm-vendor-modal-form h1' ).text( CSM_VENDOR.update_vendor ).change();
                        $( '#insert_vendor' ).text( CSM_VENDOR.update ).change();
                        $( '#csm-vendor-modal-form' ).data( 'mode', 'update' );
                    }
                
                    $( '#csm-vendor-modal' ).show().change();
                } );

                $( document ).on( 'click', '.csm-payment-vendor', function( e ) {
                
                    e.preventDefault();

                    let self = $( this );
                    $( '#csm-vendor-modal' ).hide().change();
                    $( '#csm-payment-vendor-modal' ).show().change();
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

                $( document ).on( "click", "#csm-vendor-close-btn", function () {

                $( "#csm-vendor-modal" ).hide().change();
                } );

                $( document ).on( "click", "#csm-payment-vendor-close-btn", function () {

                    $( "#csm-payment-vendor-modal" ).hide().change();
                    let statusFilter = $( '#csm-period-filter' ).val( "all_period" );
                    let paymentStatusFilter = $( '#csm-payment-status-filter' ).val( "all_payment_status" );
                    let startDate = $( '#start_date' ).val( "" );
                    let endDate = $( '#end_date' ).val( "" );

                    $( ".loader-message" ).hide().change();
                    $( ".csm-success-message" ).hide().change();
                    $( ".csm-error-message" ).hide().change();
                } );
            },

            /**
             * Create table if not exist
             */
            createTable: function() {
                        
                $( '.create-tables-link' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    if ( !confirm( CSM_VENDOR.confirmation_text ) ) {
                        return; 
                    }
                    
                    let $this = $( this );
                    $this.prop( 'disabled', true ).text( CSM_VENDOR.processing );

                    let action = $( this ).data( 'action' );
                    let tables = $( this ).data( 'tables' );
            
                    $.ajax({
                        url: CSM_VENDOR.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: action,
                            tables: JSON.stringify(tables),
                            nonce: CSM_VENDOR.create_table_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.csm-para-content' ).html( response.data ).show().change();
                                $( '.csm-para' ).hide().change();
                            } else {
                                alert( CSM_VENDOR.error_text + ': ' + response.data.message );
                                $this.prop( 'disabled', false ).text( CSM_VENDOR.create_table ).change();
                            }
                        }
                    });
                });
            },

            /**
             * Insert record in vendor table
             */
            insertVendor: function() {

                $( document ).on( "click", "#insert_vendor", function () {

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    let form = $( '#csm-vendor-modal-form' );
                    let mode = form.data( 'mode' );

                    if ( mode === 'add') {

                        $( "#insert_vendor" ).prop( "disabled", true ).addClass( "csm-disabled" );
                        let name = $( "#full_name" ).val();
                        let category = $( "#category" ).val();
                        let customCategory = $( "#custom_category_name" ).val();
                        let phone_number = $( "#phone_number" ).val();
                        let cnic = $( "#cnic" ).val();
                        let address = $( "#address" ).val();

                        if ( !name ) {
                        
                            $( "#insert_vendor" ).prop( "disabled", false ).addClass( "csm-disabled" );
                            console.error( CSM_VENDOR.fields_missing_message );
                            $( ".csm-error-message" )
                                .html( CSM_VENDOR.fields_missing_message )
                                .slideDown();
                            return;
                        }

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_VENDOR.recording_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_VENDOR.ajaxUrl,
                            type: "POST",
                            data: {
                                action: "insert_vendor_records",
                                name: name,
                                category: category,
                                customCategory: customCategory,
                                phone_number: phone_number,
                                cnic: cnic,
                                address: address,
                                outlet_id: outletId,
                                nonce: CSM_VENDOR.insert_vendor_nonce
                            },
                            success: function ( response ) {

                                $( ".loader-message" ).hide().change();
                
                                if ( response.success ) {
                                    $( ".csm-success-message" ).html( response.data.message ).slideDown();
                                    let vendor_data = response.data.vendor_data;
                                    let categoryName = vendor_data.category_name || $('#category option:selected').data('category-name');
                                    let sNO = parseInt( $( ".csm-vendor-table table tbody tr:last td:first" ).text() ) + 1 || 1;

                                    if( $( ".csm-vendor-table table tbody tr.no-record-tr" ).length > 0 ) {

                                        $( ".csm-vendor-table table tbody tr.no-record-tr" ).hide().change();
                                    }

                                    let html = '<tr>'+ 
                                                    '<td><span class="display-value"> <strong>'+ vendor_data.vendor_name +'</strong> </span></td>'+
                                                    '<td><span class="display-value" data-category-id="'+ vendor_data.category +'">'+ categoryName +'</span></td>'+
                                                    '<td><span class="display-value">'+ vendor_data.vendor_phone +'</span></td>'+
                                                    '<td><span class="display-value">'+vendor_data.vendor_cnic+'</span></td>'+
                                                    '<td><span class="display-value">'+vendor_data.vendor_address+'</span></td>'+
                                                    '<td data-vendor=\'' + JSON.stringify(vendor_data) + '\'>'+
                                                        '<button type="button" class="csm-edit-vendor csm-button csm-edit-button" data-vendor-id="'+vendor_data.id+'">'+
                                                            '<span class="dashicons dashicons-edit" aria-hidden="true"></span>'+
                                                        '</button>'+
                                                        '<button type="button" class="csm-remove-vendor csm-button csm-remove-button" data-vendor-id="'+vendor_data.id+'">'+
                                                            '<span class="dashicons dashicons-trash" aria-hidden="true"></span>'+
                                                        '</button>'+
                                                    '</td>'+
                                                '</tr>';
                                    $( ".csm-vendor-table table tbody" ).prepend( html ).change();

                                    $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                } else {
                                    
                                    $( ".csm-error-message" )
                                        .html( response.data.message )
                                        .slideDown();
                                    
                                    $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function ( xhr, status, error ) {
                                $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            
                                $( ".loader-message" ).hide().change();
                                console.error( CSM_VENDOR.ajax_request_failed , status, error );
                                $( ".csm-error-message" )
                                    .html( CSM_VENDOR.ajax_request_failed )
                                    .slideDown();
                            },
                        });
                    }
                });

                /**
                 * Clear Input Fields 
                 */
                $( document ).on( "click", "#add_vendor", function () {
                    $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                    $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                    CSM_Vendor.resetData();
                });
            },

            /**
             * Remove record from vendor table
             */
            removeVendor: function() {
                $( document ).on( "click", ".csm-remove-vendor", function () {
                    let removeButton = $( this );
                
                    let confirmDelete = confirm( CSM_VENDOR.delete_record_message );
                    if ( !confirmDelete ) {
                        return;
                    }
                
                    let vendorId = removeButton.data( "vendor-id" );
                
                    $( "#loader-message" ).html(
                        `<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> ${CSM_VENDOR.loader_delete_message}</div>`
                    ).show().change();
                
                    $.ajax({
                        url: CSM_VENDOR.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "delete_vendor_record",
                            vendor_id: vendorId,
                            nonce: CSM_VENDOR.delete_vendor_nonce,
                        },
                        success: function ( response ) {
                            $( "#loader-message" ).hide().change();
                
                            if ( response.success ) {
                                
                                let row = removeButton.closest( "tr" );
                                row.remove();
                                
                                if ( $( ".csm-vendor-table table tbody tr" ).length === 0 ) { 
                                    
                                    $( ".csm-vendor-table table tbody tr.no-record-tr" ).show().change();
                                }
                
                                $( "#csm-message-text" ).html( CSM_VENDOR.success_delete_message );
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
                                .html( CSM_VENDOR.error_delete_message )
                                .slideDown();
                        },
                    });
                });
            },

            /**
             * Update record from vendor table
             */
            updateVendor: function() {

                $( '#insert_vendor' ).on( 'click', function() {
                
                    let form = $( '#csm-vendor-modal-form' );
                    let mode = form.data( 'mode' );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    if ( mode === 'update' ) {
                        $( "#insert_vendor" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    
                        let vendorId = mode === 'update' ? form.data('vendor-id') : null;
                        let name = $( "#full_name" ).val();
                        let category = $( "#category" ).val();
                        let customCategory = $( "#custom_category_name" ).val();
                        let phone_number = $( "#phone_number" ).val();
                        let cnic = $( "#cnic" ).val();
                        let address = $( "#address" ).val();

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_VENDOR.update_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_VENDOR.ajaxUrl,
                            type: 'POST',
                            data: {
                                action:'update_vendor_record',
                                vendor_id: vendorId,
                                full_name: name,
                                category: category,
                                customCategory: customCategory,
                                phone_number: phone_number,
                                cnic: cnic,
                                address: address,
                                outlet_id: outletId,
                                nonce: CSM_VENDOR.update_vendor_nonce
                            },
                            success: function( response ) {
                                if ( response.success ) {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-success-message' ).html( response.data.message ).slideDown();
                                    let vendor_data = response.data.vendor_data;
                                    let categoryName = vendor_data.category_name || $( '#category option:selected' ).data( 'category-name' )
                                    let categoryId = vendor_data.category_id || $('#category option:selected').val();
                                    
                                    $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                    let updatedRow = $( `button[data-vendor-id='${vendorId}']` ).closest( 'tr' );

                                    updatedRow.find( 'td:nth-child(2) strong' ).text( vendor_data.vendor_name );
                                    updatedRow.find( 'td:nth-child(3) .display-value' ).text( categoryName ).attr( 'data-category-id', categoryId ).data( 'category-id', categoryId );
                                    updatedRow.find( 'td:nth-child(4) .display-value' ).text( vendor_data.vendor_phone ); 
                                    updatedRow.find( 'td:nth-child(5) .display-value' ).text( vendor_data.vendor_cnic );
                                    updatedRow.find( 'td:nth-child(6) .display-value' ).text( vendor_data.vendor_address );

                                    updatedRow.attr( 'data-vendor', JSON.stringify( vendor_data ) );
                                    updatedRow.data( 'vendor', vendor_data );
                                    
                                } else {
                                    $( '.loader-message' ).hide();
                                    $( '.csm-error-message' ).html( response.data ).slideDown();
                                    $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function( xhr, status, error ) {
                                $( "#insert_vendor" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                console.error( CSM_VENDOR.error_update_message , status, error );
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

                $( document ).on( "click", ".csm-vendor-search-btn", function ( e ) {
                    
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide();
                        $( this ).find( '.csm-loader-icon' ).show();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let searchValue = $( '#csm-vendor-search-input' ).val().trim();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_vendor_filtered_data',
                        search_value: searchValue,
                        outlet_id: outletId,
                        nonce: CSM_VENDOR.search_vendor_nonce,
                        current_page: currentPage 
                    };

                    $( ".csm-vendor-search-btn" ).prop( "disabled", true ).change();
                    $( "#load_more_btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_VENDOR.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-vendor-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-vendor-search-btn' ).find( '.csm-loader-icon' ).hide();
                                $( '.csm-vendor-search-btn' ).find( '.search-icon' ).show();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-vendor-table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {
                                    
                                    let filterRecords = `
                                        <tr>
                                            <td>
                                                <span class="display-value">
                                                    <strong>
                                                        ${records.vendor_name}
                                                    </strong>
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value" data-category-id="${records.category}">
                                                    ${records.item_category || "--"}
                                                </span>
                                            </td>
                                            ${!CSM_VENDOR.outlet_manager ? `
                                            <td>
                                                <span class="display-value">${records.vendor_phone}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.vendor_cnic}</span>
                                            </td>
                                            <td>
                                            <span class="display-value">
                                            ${(records.vendor_address)}
                                            </span>
                                            </td>`: ""}
                                            <td>
                                                <span class="display-value">${records.remaining_amount}</span>
                                            </td>
                                            <td data-vendor='${JSON.stringify(records)}'>
                                            ${!CSM_VENDOR.outlet_manager ? `
                                                <button type="button" class="csm-edit-vendor csm-button csm-edit-button" data-vendor-id="${records.id}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="csm-remove-vendor csm-button csm-remove-button" data-vendor-id="${records.id}">
                                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                </button>`: ""}
                                                <button type="button" class="csm-payment-vendor csm-button csm-payment-button" data-vendor-id="${records.id}">
                                                    <span class="dashicons dashicons-money-alt"></span> ${CSM_VENDOR.payment_text}
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-vendor-table tbody" ).append( filterRecords );
                                });
                                $( "#load_more_btn" ).attr( "data-page", 2 ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_VENDOR.load_more_text ).prop( "disabled", false );
                            } else {
                                $( ".csm-vendor-search-btn" ).prop( "disabled", false ).change();
                                $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_VENDOR.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                                $( ".csm-vendor-table tbody" ).html( '<tr><td colspan="7">' + CSM_VENDOR.no_record_message + '</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-vendor-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_VENDOR.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                            $( '.csm-vendor-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-vendor-search-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_VENDOR.ajax_request_failed );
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
            
                    CSM_Vendor.pagination( page );
                } );
            },
        
            /**
             * Pagination work after click event
             */
            pagination: function( page ) {

                page = Math.max( page, 1 );

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                let searchValue = $( '#csm-vendor-search-input' ).val().trim();
                
                if ( page == 1 && !searchValue ) {

                    page = page + 1;
                }

                let requestData = {
                    action: 'load_paginated_vendor_records',
                    outlet_id: outletId,
                    nonce: CSM_VENDOR.vendor_data_nonce,
                    current_page: page,
                    search_value: searchValue,
                };

                $.ajax({
                    url: CSM_VENDOR.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( '.pagination' ).find( '.dashicons-image-rotate' ).hide().change();

                        if ( response.success && response.data.records.length > 0 ) {

                            let allVendor = response.data.records;
                            $.each(response.data.records, function( index, record ) {
                                let filterRecords = `
                                    <tr>
                                        <td>
                                            <span class="display-value">
                                                <strong>${record.vendor_name}</strong>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value" data-category-id="${record.category}">
                                                ${record.item_category  || "--"}
                                            </span>
                                        </td>
                                        ${!CSM_VENDOR.outlet_manager ? `
                                        <td>
                                            <span class="display-value">
                                                ${record.vendor_phone}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${record.vendor_cnic}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${record.vendor_address}
                                            </span>
                                        </td>
                                        `: ""}
                                        <td>
                                            <span class="display-value">${records.remaining_amount}</span>
                                        </td>
                                        <td data-vendor='${JSON.stringify(record)}'>
                                        ${!CSM_VENDOR.outlet_manager ? `
                                            <button type="button" class="csm-edit-vendor csm-button csm-edit-button" data-vendor-id="${record.id}">
                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                            </button>
                                            <button type="button" class="csm-remove-vendor csm-button csm-remove-button" data-vendor-id="${record.id}">
                                                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                            </button>`: ""}
                                            <button type="button" class="csm-payment-vendor csm-button csm-payment-button" data-vendor-id="${record.id}">
                                                <span class="dashicons dashicons-money-alt"></span> ${CSM_VENDOR.payment_text}
                                            </button>
                                        </td>
                                    </tr>
                                `;
                                
                                $( ".csm-vendor-table tbody" ).append( filterRecords );
                            });

                            let nextPage = response.data.current_page + 1;
                            $( "#load_more_btn" ).attr( "data-page", nextPage ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_VENDOR.load_more_text );
                        } else {
                            $( "#load_more_btn" ).text( CSM_VENDOR.no_more_record_text ).prop( 'disabled', true ).addClass( "csm-disabled" );
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        }
                    },
                    error: function() {
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-vendor-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-vendor-search-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_VENDOR.ajax_error_message );
                    }
                });
            }, 

            /**
             * { Work on the payment modal box of the specific vendor includes filter, pagination, fetching records }
             * Disabled filter input fields in payment modalbox
             */
            disabledFilterInput: function() {
                $( document ).on( 'change', '#csm-period-filter', function( e ) {
                    e.preventDefault();

                    let period = $( "#csm-period-filter" ).val();
                    if ( period === "custom_date" ) {

                        let startDate = $( "#start_date" ).prop( 'disabled' , false ).change();
                        let endDate = $( "#end_date" ).prop( 'disabled' , false ).change();
                    } else {
                        let startDate = $( "#start_date" ).prop( 'disabled' , true ).change();
                        let endDate = $( "#end_date" ).prop( 'disabled' , true ).change();
                    }
                } );
            },

            /**
             * Payment count when click on payment button
             */
            paymentCount: function() {

                $( document ).on( "click", ".csm-payment-vendor", function () {
                    
                    let self = $( this );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    let vendorId = self.data( 'vendor-id' );
                    
                    if ( !vendorId || !outletId ) {
                        console.error( "Invalid Vendor ID or outlet ID." );
                        return;
                    }

                    CSM_Vendor.paymentFilter( vendorId, self );
                    $( "#csm-payment-vendor-modal .vendor-id" ).attr( "data-vendor-id", vendorId ).data( "vendor-id", vendorId ).val( vendorId );  
                    
                    CSM_Vendor.renderPayments( self );
                    
                    $( '.csm-vendor-payment-table-content-fetching' ).show().html( CSM_VENDOR.retrieving_text );
                    $( '.csm-vendor-payment-table-content' ).hide().change();
                    $( '#payment-list' ).html( `
                        <tr>
                            <td colspan="100%">${CSM_VENDOR.fetching_records_text}</td>
                        </tr>
                    ` );
            
                    $.ajax( {
                        url: CSM_VENDOR.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "get_payment_record",
                            vendor_id: vendorId,
                            outlet_id: outletId,
                            nonce: CSM_VENDOR.payment_nonce
                        },
                        success: function ( response ) {
                            if ( response.success ) {

                                $( '.csm-vendor-payment-table-content-fetching' ).hide().html( '' );
                                $( '.csm-vendor-payment-table-content' ).show().change();
                                let records = response.data.records;
                                
                                let totalRemainingAmount = 0;
                                let totalPaid = 0;
                                let totalUnpaid = 0;
                                let totalPartial = 0;
                                let rows = records.map( ( record, index ) => {

                                    let formattedPaymentDetails = ''; 
                                    if ( record.payment_details && typeof record.payment_details === 'string' ) {
                                        let paymentDetailsArray = record.payment_details.split( ";" );
                                
                                        paymentDetailsArray.forEach( detail => {
                                            let trimmedDetail = detail.trim();
                                            if ( !trimmedDetail ) return;
                                
                                            let detailsArray = trimmedDetail.split( "&" );
                            
                                            let amountPaid = detailsArray.find( item => item.includes( "amount_paid" ) )?.split( ":" )[1]?.trim();
                                            let date = detailsArray.find( item => item.includes( "date" ) )?.split( ":" )[1]?.trim();
                                
                                            if ( amountPaid && date ) {

                                                formattedPaymentDetails += `${date}: Rs.${amountPaid}<br>`;
                                            }
                                        } );
                                    }

                                    let remainingAmount = parseInt( record.remaining_amount ) || 0;
                                    let paymentStatusText = record.payment_status?.toLowerCase() || "";
                                    let paymentStatusClass = "";

                                    if ( paymentStatusText === "unpaid" ) {

                                        totalUnpaid++;
                                        totalRemainingAmount += remainingAmount;
                                        paymentStatusClass = "status-red";
                                    } else if ( paymentStatusText === "partial" ) {

                                        totalPartial++;
                                        totalRemainingAmount += remainingAmount;
                                        paymentStatusClass = "status-grey";
                                    } else if ( 
                                        paymentStatusText === "paid" ) {
                                        totalPaid++;
                                        paymentStatusClass = "status-green";
                                    }

                                    return `
                                        <tr data-payment-details="${record.payment_details}">
                                            <td>${record.inventory_date}</td>
                                            <td>${CSM_VENDOR.rs_text + record.total_price}</td>
                                            <td>${CSM_VENDOR.rs_text + record.amount_paid}</td>
                                            <td>${CSM_VENDOR.rs_text + record.remaining_amount}</td>
                                            <td> <span class="${paymentStatusClass}"> ${record.payment_status} </span> </td>
                                            <td>${formattedPaymentDetails}</td>
                                            <td>
                                                <button type="button" class="csm-edit-payment csm-button csm-edit-button" data-payment-id="${record.id}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                } ).join( '' );
                                
                        
                                $( '#payment-list' ).html( rows );
                                $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: ${totalPaid}` );
                                $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: ${totalUnpaid}` );
                                $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: ${totalPartial}` );
                                $( '.csm-details-row .total-payment' ).text( `${CSM_VENDOR.total_unpaid_amount_text}: ${CSM_VENDOR.rs_text + totalRemainingAmount}` );
                            } else {
                                $( '#payment-list' ).html( `<tr><td colspan="7">`+ CSM_VENDOR.no_record_message +`</td></tr>` );
                                $( '.csm-vendor-payment-table-content-fetching' ).hide().html( '' );
                                $( '.csm-vendor-payment-table-content' ).show().change();
                                $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: 0` );
                                $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: 0` );
                                $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: 0` );
                                $( '.csm-details-row .total-payment' ).text( `${CSM_VENDOR.total_unpaid_amount_text}: 0` );
                            }
                        },                                                        
                        error: function () {
                            $( '#payment-list' ).html( `
                                <tr>
                                    <td colspan="100%">${CSM_VENDOR.ajax_error_message}</td>
                                </tr>
                            ` );
                        }
                    });
                } );
            },

            /**
             * Updating payment records
             */
            updatePayment: function() {
            
                $( document ).on( "click", ".csm-edit-payment", function() {

                    let self = $( this );
                    let paymentId = self.data( 'payment-id' );
                    let row = self.closest( 'tr' );
                    let totalPrice = row.find( "td:nth-child(2)" ).text().replace( CSM_VENDOR.rs_text, "" ) || 0;
                    let amountPaid = row.find( "td:nth-child(3)" ).text().replace( CSM_VENDOR.rs_text, "" ) || 0;
                    let remainingAmount = row.find( "td:nth-child(4)" ).text().replace( CSM_VENDOR.rs_text, "" ) || 0;
                    let paymentStatus = row.find( "td:nth-child(5)" ).text().trim() || 0;
                    row.data( "previous-status", paymentStatus );
                    
                    self.replaceWith( `
                        <button type="button" class="csm-update-payment csm-button csm-save-button" data-payment-id="${paymentId}">
                            <span class="dashicons dashicons-cloud-upload" aria-hidden="true"></span>
                        </button>
                    ` );
            
                    row.find( 'td:nth-child(2)' ).html( `
                        <input type="number" name="total_price" class="total-price" id="total_price" value="${totalPrice}" readonly>
                    ` );

                    row.find( 'td:nth-child(3)' ).html( `
                        <input type="number" name="amount_paid" class="amount-paid" id="amount_paid" value="${amountPaid}" data-amount-paid="${amountPaid}">
                    ` );

                    row.find( 'td:nth-child(4)' ).html( `
                        <input type="number" name="remaining_amount" class="remaining-amount" id="remaining_amount" value="${remainingAmount}" readonly>
                    ` );
                    row.find( 'td:nth-child(5)' ).html( `
                        <select name="payment_status" id="payment_status">
                            <option value="paid" ${paymentStatus === "paid" ? "selected" : ""}> Paid</option>
                            <option value="partial" ${paymentStatus === "partial" ? "selected" : "" }> Partial</option>
                            <option value="unpaid" ${paymentStatus === "unpaid" ? "selected" : "" }> Unpaid</option>
                        </select>
                    ` );
                } );

                $( document ).on( "click", ".csm-update-payment", function () {

                    let self = $( this );
                    let paymentId = self.data( "payment-id" );
                    let row = self.closest( "tr" );
                    let totalPrice = parseInt( row.find( "#total_price" ).val() ) || 0;
                    let totalAmountPaid = parseInt( row.find( "#amount_paid" ).val() ) || 0;
                    let previousAmountPaid = parseInt( row.find( "#amount_paid" ).data("amount-paid") ) || 0;
                    let remainingAmount = parseInt( row.find( "#remaining_amount" ).val() ) || 0;
                    let paymentStatus = row.find( "#payment_status" ).val();
                    let specificAmountPaid = totalAmountPaid - previousAmountPaid;
                
                    let paymentDetails = row.data( "payment-details" ) || "";
                    let currentDate = new Date().toLocaleDateString( "en-GB", {
                        weekday: "long",
                        year: "numeric",
                        month: "long",
                        day: "numeric",
                    } );
                
                    let updatedDetails = "";
                    let detailsExist = false;
                
                    if ( paymentDetails ) {

                        let detailsArray = paymentDetails.split( ";" ).map( ( entry ) => entry.trim() );
                        updatedDetails = detailsArray.map( ( detail ) => {
                                if ( detail.includes( `date:${currentDate}` ) ) {
                                    detailsExist = true;
                                    let existingAmountPaid = parseInt( detail.split( "&" ).find( ( item ) => item.includes( "amount_paid" ) ).split(":")[1].trim() ) || 0;

                                    let newAmountPaid = Math.min( existingAmountPaid + specificAmountPaid, totalAmountPaid );
                                    specificAmountPaid = newAmountPaid;
                                    return `id:${paymentId}&payment_id:${paymentId}&amount_paid:${newAmountPaid}&date:${currentDate}`;
                                }
                                return detail;
                            }).filter( ( detail ) => detail ).join( "; " );
                    }
                
                    if ( !detailsExist ) {

                        updatedDetails += `; id:${paymentId}&payment_id:${paymentId}&amount_paid:${specificAmountPaid}&date:${currentDate}`;
                    }
                
                    $( ".csm-error-message" ).hide().change();
                    $( ".csm-success-message" ).hide().change();
                    $( ".loader-message" ).html( `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_VENDOR.update_message}</div>` ).show().change();
                
                    $.ajax({
                        url: CSM_VENDOR.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "update_payment_status",
                            payment_id: paymentId,
                            amount_paid: totalAmountPaid,
                            specific_amount_paid: specificAmountPaid,
                            remaining_amount: remainingAmount,
                            payment_status: paymentStatus,
                            updated_details: updatedDetails,
                            nonce: CSM_VENDOR.payment_status_nonce,
                        },
                        success: function ( response ) {
                            if ( response.success ) {

                                $( ".loader-message" ).hide().change();
                                $( ".csm-error-message" ).hide().change();
                                $( ".csm-success-message" ).html( response.data.message ).slideDown();

                                let paymentRecords = response.data.records;
                                let remainingAmount = parseInt( paymentRecords.remaining_amount ) || 0;

                                self.replaceWith( 
                                    `<button type="button" class="csm-edit-payment csm-button csm-edit-button" data-payment-id="${paymentId}">
                                        <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                    </button>`
                                );
                                
                                row.data( "payment-details", updatedDetails ).attr( "data-payment-details", updatedDetails );
                                let paymentDetails = row.attr( "data-payment-details" );
                                let UpdatedPaymentDet = "";
                                if ( paymentDetails ) {

                                    let UpdatedPaymentDet = paymentDetails.split( ";" ).map( ( record ) => {
                                
                                        let formattedPaymentDetails = '';
                                        if ( typeof record === "string" && record.trim() ) {

                                            let detailsArray = record.trim().split( "&" );
                                            let amountPaid = detailsArray.find( item => item.includes( "amount_paid" ) )?.split(":")[1]?.trim();
                                            let date = detailsArray.find(item => item.includes( "date" ) )?.split( ":" )[1]?.trim();
                                
                                            if ( amountPaid && date ) {
                                                formattedPaymentDetails += `${date}: Rs.${amountPaid}<br>`;
                                            }
                                        } else {
                                            console.warn( "Skipping invalid or empty record:", record );
                                        }
                                        return formattedPaymentDetails;
                                    }).join("");
                                
                                    row.find( "td:nth-child(6)" ).html( UpdatedPaymentDet );
                                } else {
                                    console.error( "No valid data-payment-details attribute found." );
                                }

                                let totalPaid = parseInt($(".csm-details-row .paid").text().replace(CSM_VENDOR.paid_text + ": ", "")) || 0;
                                let totalUnpaid = parseInt($(".csm-details-row .unpaid").text().replace(CSM_VENDOR.unpaid_text + ": ", "")) || 0;
                                let totalPartial = parseInt($(".csm-details-row .partial").text().replace(CSM_VENDOR.unpaid_text + ": ", "")) || 0;
                                let totalRemainingAmount = parseInt($(".csm-details-row .total-payment").text().replace(CSM_VENDOR.total_unpaid_amount_text + ": " + CSM_VENDOR.rs_text, "")) || 0;
                                let paymentStatusClass = "";
                                let paymentStatus = response.data.records.payment_status;
                                let previousStatus = row.data( "previous-status" ) || "";
                                
                                if ( previousStatus === "unpaid" ) {

                                    totalUnpaid--;
                                    totalRemainingAmount -= remainingAmount;
                                } else if ( previousStatus === "partial" ) {

                                    totalPartial--;
                                    totalRemainingAmount -= remainingAmount;
                                } else if ( previousStatus === "paid" ) {

                                    totalPaid--;
                                }
                                
                                if ( paymentStatus === "unpaid" ) {

                                    totalUnpaid++;
                                    totalRemainingAmount += remainingAmount;
                                    paymentStatusClass = "status-red";
                                } else if ( paymentStatus === "partial" ) {

                                    totalPartial++;
                                    totalRemainingAmount += remainingAmount;
                                    paymentStatusClass = "status-grey";
                                } else if ( paymentStatus === "paid" ) {

                                    totalPaid++;
                                    paymentStatusClass = "status-green";
                                }
                                row.find( "td:nth-child(2)" ).text( CSM_VENDOR.rs_text + totalPrice );
                                row.find( "td:nth-child(3)" ).text( CSM_VENDOR.rs_text + response.data.records.amount_paid );
                                row.find( "td:nth-child(4)" ).text( CSM_VENDOR.rs_text + response.data.records.remaining_amount );
                                row.find( "td:nth-child(5)" ).html( '<span class="' + ( paymentStatus === "paid" ? "status-green" : paymentStatus === "unpaid" ? "status-red" : paymentStatus === "partial" ? "status-grey" : "" ) + '">' + paymentStatus + '</span>' );
                                
                                $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: ${totalPaid}` );
                                $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: ${totalUnpaid}` );
                                $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: ${totalPartial}` );
                                $( '.csm-details-row .total-payment' ).text( `${CSM_VENDOR.total_unpaid_amount_text}: ${CSM_VENDOR.rs_text + totalRemainingAmount}` );
                                console.log(totalRemainingAmount)
                                $( ".csm-vendor-table tbody tr td:nth-child(3) .display-value" ).text( totalRemainingAmount );
                                
                            } else {
                                $( ".loader-message" ).hide().change();
                                $( ".csm-success-message" ).hide().change();
                                $( ".csm-error-message" ).html( response.data ).slideDown();
                            }
                        },
                        error: function () {
                            console.error( CSM_VENDOR.ajax_error_message );
                        },
                    } );
                } );
            },

            /**
             * Fetching salary popup records on filter
             */
            paymentFilter: function( vendorId, self ) {

                let isPagination = false;

                $( document ).off( "click", ".csm-vendor-payment-filter-btn" ).on( "click", ".csm-vendor-payment-filter-btn", function ( e ) {
                    
                    e.preventDefault();
                    $( ".csm-vendor-payment-filter-btn" ).prop( "disabled", true ).change();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide().change();
                        $( this ).find( '.csm-loader-icon' ).show().change();
                    }
                    
                    let periodFilter = $( '#csm-period-filter' ).val();
                    let paymentStatusFilter = $( '#csm-payment-status-filter' ).val();
                    let startDate = $( '#start_date' ).val();
                    let endDate = $( '#end_date' ).val();
            
                    let requestData = {
                        action: 'get_payment_filter_records',
                        period_filter: periodFilter,
                        payment_status_filter: paymentStatusFilter,
                        start_date: startDate,
                        end_date: endDate,
                        vendor_id: vendorId,
                        nonce: CSM_VENDOR.payment_filter_nonce,
                    };

                    $( "#csm-payment-clear-filters-btn" ).prop( "disabled", true ).change();
            
                    $.ajax( {
                        url: CSM_VENDOR.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function ( response ) {
                            $( "#csm-payment-clear-filters-btn" ).prop( "disabled", false ).change();
                            $( ".csm-vendor-payment-filter-btn" ).prop( "disabled", false ).change();
                            
                            if ( !isPagination ) {
                                $( '.csm-vendor-payment-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( '.csm-vendor-payment-filter-btn' ).find( '.search-icon' ).show().change();
                            }

                            let allRecords = response.data.records;
                        
                            if ( response.success && response.data.records.length > 0 ) {

                                    
                                let totalRemainingAmount = 0;
                                let totalPaid = 0;
                                let totalUnpaid = 0;
                                let totalPartial = 0;

                                let rows = allRecords.map( ( record, index ) => {

                                    let formattedPaymentDetails = ''; 
                                    if ( record.payment_details && typeof record.payment_details === 'string' ) {
                                        let paymentDetailsArray = record.payment_details.split( ";" );
                                
                                        paymentDetailsArray.forEach( detail => {
                                            let trimmedDetail = detail.trim();
                                            if ( !trimmedDetail ) return;
                                
                                            let detailsArray = trimmedDetail.split( "&" );
                            
                                            let amountPaid = detailsArray.find( item => item.includes( "amount_paid" ) )?.split( ":" )[1]?.trim();
                                            let date = detailsArray.find( item => item.includes( "date" ) )?.split( ":" )[1]?.trim();
                                
                                            if ( amountPaid && date ) {

                                                formattedPaymentDetails += `${date}: Rs.${amountPaid}<br>`;
                                            }
                                        } );
                                    }

                                    let remainingAmount = parseInt( record.remaining_amount ) || 0;

                                    let statusClass = 'green';
                                    if ( record.payment_status === 'unpaid' ) {

                                        totalUnpaid++;
                                        totalRemainingAmount += remainingAmount;
                                        statusClass = 'red';
                                    } else if ( record.payment_status === "partial" ) {

                                        totalPartial++;
                                        totalRemainingAmount += remainingAmount;
                                        statusClass = 'grey';
                                    } else {

                                        totalPaid++;
                                    }
                                
                                    return `
                                        <tr data-payment-details="${record.payment_details}">
                                            <td>${record.inventory_date}</td>
                                            <td>${CSM_VENDOR.rs_text + record.total_price}</td>
                                            <td>${CSM_VENDOR.rs_text + record.amount_paid}</td>
                                            <td>${CSM_VENDOR.rs_text + record.remaining_amount}</td>
                                            <td><span class="status-${statusClass}">${record.payment_status || "--"}</span></td>
                                            <td>${formattedPaymentDetails}</td>
                                            <td>
                                                <button type="button" class="csm-edit-payment csm-button csm-edit-button" data-payment-id="${record.id}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                } ).join( '' );
                        
                                $( '#payment-list' ).html( rows );
                                $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: ${totalPaid}` );
                                $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: ${totalUnpaid}` );
                                $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: ${totalPartial}` );
                                $( '.csm-details-row .total-payment').text( `${CSM_VENDOR.total_unpaid_amount_text}: ${CSM_VENDOR.rs_text + totalRemainingAmount}` );
                            } else {
                                $( '#payment-list' ).html( `<tr><td colspan="7">`+ CSM_VENDOR.no_record_message +`</td></tr>` );
                                $( '.csm-vendor-payment-table-content-fetching' ).hide().html( '' );
                                $( '.csm-vendor-payment-table-content' ).show().change();
                                $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: 0` );
                                $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: 0` );
                                $( '.csm-details-row .total-payment').text( `${CSM_VENDOR.total_unpaid_amount_text}: 0` );
                            }
                            
                        },                
                        error: function() {
                            $( "#csm-payment-clear-filters-btn" ).prop( "disabled", false ).change();
                            $( ".csm-vendor-payment-filter-btn" ).prop( "disabled", false ).change();
                            $( '.csm-vendor-payment-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-vendor-payment-filter-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_VENDOR.ajax_error_message );
                        }
                    });
                });

                $( document ).on( "click", "#csm-payment-clear-filters-btn", function ( e ) {
                    let periodFilter = $( '#csm-period-filter' ).val( "all_period" );
                    let startDate = $( '#start_date' ).val( "" );
                    let endDate = $( '#end_date' ).val( "" );

                    $( ".csm-vendor-payment-filter-btn" ).click();
                });
            },

            paymentPaginationButtons: function() {

                $( document ).on( "click", ".modalbox-pagination-btn, #modalbox-go-to-page", function() {

                    $( '.modalbox-pagination' ).find( '.dashicons-image-rotate' ).show().change();
                    let page = $( this ).attr( "id" ) === "modalbox-first" ? 1 : $( this ).attr( "data-page" ) || parseInt( $( "#modalbox-page-input" ).val() );
                    
                    if ( !page || page < 1 ) return;
                    
                    CSM_Vendor.paymentPagination( page );
                } );
            },
        
            /**
             * Payment Modal box Pagination work after click event
             */
            paymentPagination: function( page ) {

                page = Math.max( page, 1 );
                
                let vendorId = $( "#csm-payment-vendor-modal .vendor-id" ).data( "vendor-id" );
                let periodFilter = $( '#csm-period-filter' ).val();
                let paymentStatusFilter = $( '#csm-payment-status-filter' ).val();
                let startDate = $( '#start_date' ).val();
                let endDate = $( '#end_date' ).val();

                let requestData = {
                    action: 'load_paginated_payment_records',
                    period_filter: periodFilter,
                    payment_status_filter: paymentStatusFilter,
                    start_date: startDate,
                    end_date: endDate,
                    vendor_id: vendorId,
                    nonce: CSM_VENDOR.payment_pagination_nonce,
                    current_page: page,
                };

                $.ajax({
                    url: CSM_VENDOR.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( '.modalbox-pagination' ).find( '.dashicons-image-rotate' ).hide().change();

                        if ( response.success && response.data.records.length > 0 ) {
                                    
                            let totalRemainingAmount = 0;
                            let totalPaid = 0;
                            let totalUnpaid = 0;
                            let totalPartial = 0;
                            
                            let allRecords = response.data.records;
                            let rows = allRecords.map( ( record, index ) => {

                                let formattedPaymentDetails = ''; 
                                if ( record.payment_details && typeof record.payment_details === 'string' ) {
                                    let paymentDetailsArray = record.payment_details.split( ";" );
                            
                                    paymentDetailsArray.forEach( detail => {
                                        let trimmedDetail = detail.trim();
                                        if ( !trimmedDetail ) return;
                            
                                        let detailsArray = trimmedDetail.split( "&" );
                        
                                        let amountPaid = detailsArray.find( item => item.includes( "amount_paid" ) )?.split( ":" )[1]?.trim();
                                        let date = detailsArray.find( item => item.includes( "date" ) )?.split( ":" )[1]?.trim();
                            
                                        if ( amountPaid && date ) {

                                            formattedPaymentDetails += `${date}: Rs.${amountPaid}<br>`;
                                        }
                                    } );
                                }

                                let remainingAmount = parseInt( record.remaining_amount ) || 0;

                                let statusClass = 'green';
                                if ( record.payment_status === 'unpaid' ) {

                                    totalUnpaid++;
                                    totalRemainingAmount += remainingAmount;
                                    statusClass = 'red';
                                } else if ( record.payment_status === "partial" ) {

                                    totalPartial++;
                                    totalRemainingAmount += remainingAmount;
                                    statusClass = 'grey';
                                } else {

                                    totalPaid++;
                                }
                            
                                return `
                                    <tr data-payment-details="${record.payment_details}">
                                        <td>${record.inventory_date}</td>
                                        <td>${CSM_VENDOR.rs_text + record.total_price}</td>
                                        <td>${CSM_VENDOR.rs_text + record.amount_paid}</td>
                                        <td>${CSM_VENDOR.rs_text + record.remaining_amount}</td>
                                        <td><span class="status-${statusClass}">${record.payment_status || "--"}</span></td>
                                        <td>${formattedPaymentDetails}</td>
                                        <td>
                                            <button type="button" class="csm-edit-payment csm-button csm-edit-button" data-payment-id="${record.id}">
                                                <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            } ).join( '' );
                    
                            $( '#payment-list' ).html( rows );
                            $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: ${totalPaid}` );
                            $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: ${totalUnpaid}` );
                            $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: ${totalPartial}` );
                            $( '.csm-details-row .total-payment').text( `${CSM_VENDOR.total_unpaid_amount_text}: ${CSM_VENDOR.rs_text + totalRemainingAmount}` );

                            let currentPage = response.data.current_page;
                        
                            $( ".modalbox-pagination" ).find( "#modalbox-prev" ).attr( 'data-page', currentPage - 1 ).change();
                            $( ".modalbox-pagination" ).find( "#modalbox-prev" ).prop( "disabled", currentPage === 1 ).change();
                            $( ".modalbox-pagination" ).find( "#modalbox-first" ).attr( 'data-page', currentPage !== 1 ).removeClass( "active" ).change();
                            
                            if( currentPage === 1 ) {
                                $( ".modalbox-pagination" ).find( "#modalbox-first" ).attr( 'data-page', currentPage === 1 ).addClass( "active" ).change();
                            }
                            
                            if( currentPage > 1 ) {
                                $( ".modalbox-pagination" ).find( "#modalbox-prev" ).prop( "disabled", false ).change();
                            }

                            $( ".modalbox-pagination" ).find( "#modalbox-next" ).attr( 'data-page', currentPage + 1 ).change();
                            $( "#modalbox-page-input" ).val( currentPage ).attr( 'value', currentPage ).change();

                        } else {
                            $( '#payment-list' ).html( `<tr><td colspan="7">`+ CSM_VENDOR.no_record_message +`</td></tr>` );
                            $( '.csm-vendor-payment-table-content-fetching' ).hide().html( '' );
                            $( '.csm-vendor-payment-table-content' ).show().change();
                            $( '.csm-details-row .paid' ).text( `${CSM_VENDOR.paid_text}: 0` );
                            $( '.csm-details-row .unpaid' ).text( `${CSM_VENDOR.unpaid_text}: 0` );
                            $( '.csm-details-row .partial' ).text( `${CSM_VENDOR.partial_text}: 0` );
                            $( '.csm-details-row .total-payment').text( `${CSM_VENDOR.total_unpaid_amount_text}: 0` );
                        }
                    },
                    error: function() {
                        $( '.modalbox-pagination' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-vendor-payment-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-payment-clear-filters-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_VENDOR.ajax_error_message );
                    }
                });
            }, 

            /**
             * { Calling these functions in the specific functions to work accordingly }
             * Reset the values in the modalbox
             */
            resetData: function() {

                $( '#full_name' ).val( '' );
                $( '#category' ).val( 'select_category' );
                $( "#custom_category_name" ).val( '' );
                $( '#phone_number' ).val( '' );
                $( '#cnic' ).val( '' );
                $( '#address' ).val( '' );
            },

            /**
             * Compile all the vendor details and populate it in this function
             */
            compileEmployeeRecords: function( self ) {
                        
                let parentRow = self.closest( 'tr' );
                let vendorData = {
                    full_name: parentRow.find( 'td:nth-child(1) strong' ).text().trim(),
                    category: parentRow.find( 'td:nth-child(2) .display-value' ).data( 'category-id' ),
                    category_name: parentRow.find( 'td:nth-child(2) .display-value' ).text().trim(),
                    phone_number: parentRow.find( 'td:nth-child(3) .display-value' ).text().trim(),
                    cnic: parentRow.find( 'td:nth-child(4) .display-value' ).text().trim(),
                    address: parentRow.find( 'td:nth-child(5) .display-value' ).text().trim(),
                    vendor: parentRow.find( 'td:nth-child(6)' ).data( 'vendor' ),
                    id: self.data( 'vendor-id' )
                };

                $( '#category' ).val( vendorData.category ).change();
                $( '#full_name' ).val( vendorData.full_name ).change();
                $( '#phone_number' ).val( vendorData.phone_number ).change();
                $( '#cnic' ).val( vendorData.cnic ).change();
                $( '#address' ).val( vendorData.address ).change();

                let categoryDropdown = $( '#category' );
                let categoryExists = categoryDropdown.find( `option[value="${vendorData.category}"]` ).length > 0;

                if( categoryExists && vendorData.category !== "other"  ) {
                    let get = categoryDropdown.val( vendorData.category )
                    let customCategory = $( "#custom_category_name" ).val( "" );
                } else {
                    categoryDropdown.val( "other" )
                    let customCategory = $( "#custom_category_name" ).val( vendorData.category_name || vendorData.vendor.category_name  );
                }
                
                $( '#csm-vendor-modal-form' ).data( 'vendor-id', vendorData.id );
                $( '#csm-vendor-modal-form input, #csm-vendor-modal-form select' ).change();
            },

            /**
             * Display name in the payment modalbox
             */
            renderPayments: function( self = "" ) {
                let parentRow = self.closest( 'tr' );
                let vendorName = parentRow.find( 'td:nth-child(1) .display-value' ).text().trim();
                $( "#csm-payment-vendor-modal h2" ).text( CSM_VENDOR.payment_detail_text + " " + vendorName ); 
            }, 
        };
        CSM_Vendor.init();
    });
})( jQuery );







