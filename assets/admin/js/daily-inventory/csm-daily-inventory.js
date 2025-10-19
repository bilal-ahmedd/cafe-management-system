( function ( $ ) {
    "use strict";
  
    $( document ).ready( function () {
        let CSM_Inventory = {

            init: function () {
                this.disabledInput();
                this.toggleView();
                this.totalCalculation();
                this.addItemFields();
                this.disabledInputField();
                this.fetchVendorRecords();
                this.showModalBox();
                this.hideModalBox();
                this.displayExpenseDetails();
                this.createTable();
                this.insertExpense();
                this.removeExpense();
                this.updateExpense();
                this.filterExpense();
                this.searchExpense();
                this.paginationButtons();
                this.appendingItemRows();
                this.insertInventoryItems();
                this.removeInventoryItems();
                this.updateInventoryItems();
                this.searchInventoryItems();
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
             * Toggle records view on click by default show the grid view
             */
            toggleView: function() {

                $( '.dashicons-grid-view' ).click( function() {
                    CSM_Inventory.toggleViewFunction( 'grid' );
                });
            
                $( '.dashicons-list-view' ).click( function() {
                    CSM_Inventory.toggleViewFunction( 'table' );
                });
            },

            toggleViewFunction: function( view ) {

                if ( view === 'grid' ) {

                    $( '#expenseTable' ).hide().change();
                    $( '#expenseGrid' ).show().change();
                    $( '.dashicons-grid-view' ).attr( 'active', true ).change();
                    $( '.dashicons-list-view' ).removeAttr( 'active' ).change();
                } else {

                    $( '#expenseTable' ).show().change();
                    $( '#expenseGrid' ).hide().change();
                    $( '.dashicons-list-view' ).attr( 'active', true ).change();
                    $( '.dashicons-grid-view' ).removeAttr( 'active' ).change();
                }
            },

            /**
             * Calculate total price automatically according to unit, quantity & price per quantity
             */
            totalCalculation: function() {

                $( document ).on( "input", "#item_qty, #total_item_price", function() {
                    let itemContainer = $( this ).closest( ".item-fields" );
                    CSM_Inventory.calculateTotalItemPrice( itemContainer );
                });
                
                $( document ).on( "change", "#item_unit", function() {
                    let itemContainer = $( this ).closest( ".item-fields" );
                    CSM_Inventory.calculateTotalItemPrice( itemContainer );
                });
            },

            /**
             * Calling this function in totalCalculation function
             */
            calculateTotalItemPrice: function( itemContainer ) {

                let quantity = parseFloat( itemContainer.find( ".item_qty" ).val() ) || 0;
                let totalItemPrice = parseInt( itemContainer.find( ".total_item_price" ).val() ) || 0;
                let item_unit = itemContainer.find( ".item-unit" ).val();
                let pricePerUnit = 0;
                
            
                if ( !quantity && !totalItemPrice ) {
                    console.error( CSM_INVENTORY.fields_missing_message );
                    $( ".csm-error-message" )
                        .html( CSM_INVENTORY.fields_missing_message )
                        .slideDown();
                    return;
                } else {
                    $( ".csm-error-message" ).slideUp();
                }
            
                if ( item_unit === 'kg' || item_unit === 'item' || item_unit === 'liter' ) {

                    pricePerUnit = totalItemPrice / quantity;
                } else if ( item_unit === 'gm' ) {

                    pricePerUnit = ( totalItemPrice * 1000 ) / quantity;
                } else if ( item_unit === 'dozen' ) {

                    pricePerUnit = totalItemPrice / ( quantity * 12 );
                }

                pricePerUnit = parseFloat( pricePerUnit.toFixed( 2 ) );
            
                itemContainer.find( ".price_per_unit" ).val( pricePerUnit ).change();

                let totalPrice = 0;

                $( ".total_item_price" ).each( function() {
                    totalPrice += parseFloat( $( this ).val() ) || 0;
                });

                $( ".total_price" ).val( totalPrice ).change();
            },

            /**
             * Add expense item fields in the modalbox
             */
            addItemFields: function() {

                $( '#csm_add_item_fields' ).click( function() {

                    let itemRecords = $( '.csm-add-expense-button' ).data( 'item-field' );
                    let itemRecordsOptions = itemRecords.map( item => `<option value="${item.item_name}">${item.item_name}</option>` ).join( "" );
                    let counter = $( '#csm-item-container .item-fields' ).length + 1;
                    $( '#csm-item-container' ).append(`
                        <div class="item-fields" data-meta-id="0">
                            <div class="csm-form-div">
                                <div class="csm-form-control">
                                    <label for="item_name"> ${CSM_INVENTORY.item_name} </label>
                                    <select name="item_name[]" class="item-name select-${counter}" id="item_name-${counter}">
                                        <option value=""> ${CSM_INVENTORY.select_item_text} </option>
                                        ${itemRecordsOptions}
                                    </select>
                                </div>
                                <div class="csm-form-control">
                                    <label for="quantity">${CSM_INVENTORY.quantity} </label>
                                    <div class="csm-input-group">
                                        <input type="number" name="item_qty[]" data-unit-selector="item-unit" class="item_qty" id="item_qty">
                                        <select name="item_unit[]" class="item-unit" id="item_unit">
                                            <option value="gm"> ${CSM_INVENTORY.gm_unit}</option>
                                            <option value="kg"> ${CSM_INVENTORY.kg_unit}</option>
                                            <option value="dozen"> ${CSM_INVENTORY.dozen_unit}</option>
                                            <option value="liter"> ${CSM_INVENTORY.liter_unit}</option>
                                            <option value="item"> ${CSM_INVENTORY.item_unit}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="csm-form-control">
                                    <label for="price_per_unit"> ${CSM_INVENTORY.price_per_unit} </label>
                                    <input type="number" id="price_per_unit" name="price_per_unit[]" class="price_per_unit" readonly>
                                </div>
                                <div class="csm-form-control">
                                    <label for="total_item_price"> ${CSM_INVENTORY.total_price} </label>
                                    <input type="number" id="total_item_price" name="total_item_price[]" class="total_item_price">
                                </div>
                                <button class="remove_item_fields" type="button"> 
                                    <span class="dashicons dashicons-trash"></span>
                                </button>
                            </div>
                        </div>
                    `);

                    $( `.select-${counter}` ).select2();

                    let Items = $( '#csm-item-container .item-fields' );
                    Items.find( '.remove_item_fields' ).attr( 'disabled', false ).removeClass( 'csm-disabled' );

                    if ( Items.length === 1 ) {
                        Items.find( '.remove_item_fields' ).first().attr( 'disabled', true ).addClass( 'csm-disabled' );
                    }
                });
                
                $( document ).on( 'click', '.remove_item_fields', function() {

                    if ( confirm( CSM_INVENTORY.item_remove_message ) ) {
                        $( this ).closest( '.item-fields' ).remove();
                        let Items = $( '#csm-item-container .item-fields' );
                        if ( Items.length === 1 ) {
                            Items.find( '.remove_item_fields' ).first().attr( 'disabled', true ).addClass( 'csm-disabled' );
                        } else {
                            Items.find( '.remove_item_fields').attr( 'disabled', false ).removeClass( 'csm-disabled' );
                        }
                    }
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
                
                $( document ).on( 'change', '#item_category', function( e ) {
                    e.preventDefault();

                    let categoryType = $( "#item_category" ).val();
                    if( categoryType === "other" ) {

                        let customCategory = $( "#custom_item_category_name" ).prop( 'disabled' , false ).change();
                    } else {
                        let customCategory = $( "#custom_item_category_name" ).prop( 'disabled' , true ).change();
                    }
                });
            },

            /**
             * Fetching Vendors record only once and storing as a varaible in modalbox
             */
            fetchVendorRecords: function( selectedVendorId = null ) {

                $( document ).on( 'change', '.vendor_type', function( e ) {

                    e.preventDefault();

                    let self = $( this );
                    let vendorType = self.val();
                    
                    let dataJson = $( '#csm-expense-filters' ).data( 'json' );
                    let records = [];

                    if ( vendorType === 'vendor' && dataJson.combined.vendors ) {

                        records = dataJson.combined.vendors;
                    } else if ( vendorType === 'employee' && dataJson.combined.employees ) {

                        records = dataJson.combined.employees;
                    } else if ( vendorType === 'admin' && dataJson.combined.admins ) {

                        records = dataJson.combined.admins;
                    }
            
                    if ( records.length > 0 ) {

                        CSM_Inventory.populateVendorDropdown( records, selectedVendorId );
                    } else {
                        console.log( CSM_INVENTORY.no_record_message , vendorType );
                    }
                });
            },
            
            /**
             * Calling function in fetchVendorRecords function
             */
            populateVendorDropdown: function( records, selectedVendorId = null ) {
                let vendorDropdown = $( '.vendor' );
                vendorDropdown.empty().append( '<option value="select_vendor" selected>' + CSM_INVENTORY.select_vendor + '</option>' );
            
                $.each( records, function( index, record ) {
                    vendorDropdown.append( '<option value="' + record.id + '">' + record.name + '</option>' );
                });

                if ( selectedVendorId ) {
                    $( '#vendor' ).val( selectedVendorId );
                }
            },                      
    
            /**
             * Show Modal box
             */
            showModalBox: function () {
                
                $( document ).on( 'click', '.csm-add-expense-button, .csm-edit-expense', function( e ) {
                    e.preventDefault();
                
                    let self = $( this );
                    
                    $( '#csm-view-expense-modal' ).hide().change();
                    $( '.csm-error-message,.csm-success-message' ).hide().change();
                    $( "#custom_category_name" ).prop( 'disabled' , true ).change();
                
                    if ( self.hasClass( 'csm-add-expense-button' ) ) {
                        
                        CSM_Inventory.resetData();
                        $( '#add_expense' ).show().change();
                        $( '#csm_add_item_fields' ).show().change();
                        $( '#csm-expense-modal-form h1' ).text( CSM_INVENTORY.add_expense ).change();
                        $( '#insert_expense' ).text( CSM_INVENTORY.publish ).change();
                        $( '#csm-expense-modal-form' ).data( 'mode', 'add' );
                    } else {
                        $( '#add_expense' ).hide().change();
                        $( '#csm_add_item_fields' ).show().change();
                        CSM_Inventory.compileExpenseRecords(self);
                        $( '#csm-expense-modal-form h1' ).text( CSM_INVENTORY.update_expense ).change();
                        $( '#insert_expense' ).text( CSM_INVENTORY.update ).change();
                        $( '#csm-expense-modal-form' ).data( 'mode', 'update' );
                    }
                
                    $( '#csm-expense-modal' ).show().change();
                });

                $( document ).on( 'click', '.csm-inventory-item-button', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );
                    $( '#csm-expense-modal' ).hide().change();
                    $( '#csm-view-expense-modal' ).hide().change();
                    $( '#csm-item-expense-modal' ).show().change();
                    $( '.csm-error-message,.csm-success-message' ).hide().change();
                });

                $( document ).on( 'click', '.csm-view-expense', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );
                    $( '#csm-expense-modal' ).hide().change();
                    $( '#csm-item-expense-modal' ).hide().change();
                    $( '#csm-view-expense-modal' ).show().change();
                });

                $( document ).on( 'click', '#csm-message-close, .csm-item-expense-modal .csm-message-close', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );

                    if ( self.hasClass( 'csm-message-close' ) ) {

                        $( '#csm-item-expense-modal #csm-message' ).hide().change();
                    } else {

                        $( '#csm-message' ).hide().change();
                    }

                });
            }, 
    
            /**
             * Hide Modal Box
             */
            hideModalBox: function () {

                $( document ).on( "click", "#csm-expense-close-btn", function () {

                $( "#csm-expense-modal" ).hide().change();
                } );

                $( document ).on( "click", "#csm-view-expense-close-btn", function () {

                    $( "#csm-view-expense-modal" ).hide().change();
                } );
                
                $( document ).on( "click", "#csm-item-expense-close-btn", function () {

                    $( "#csm-item-expense-modal" ).hide().change();

                    $( ".csm-item-table tbody tr[data-new-row='true']" ).remove();

                    $( "#csm_save_items" ).prop( "disabled", true ).addClass( "csm-disabled" );

                    $( ".csm-item-table tbody tr" ).each( function () {

                        if ( $( this ).find( "td input, td select" ).length > 0 ) {

                            let row = $( this );
                            
                            row.find( ".csm-update-items" ).click();
                        } 
                    } );
                } );
            },
    
            /**
             * Display expense details in view modal box
             */
            displayExpenseDetails: function() {

                $( '.csm-view-expense' ).on( 'click', function() {
        
                    let expenseData = $( this ).closest( 'td' ).data( 'expense' );
                    let self = $( this );
                    $( '#csm-view-expense-modal' ).show().change();
                    CSM_Inventory.renderExpense( expenseData, self );
                });
            },

            createTable: function() {
                        
                $( '.create-tables-link' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    if ( !confirm( CSM_INVENTORY.confirmation_text ) ) {
                        return; 
                    }
                    
                    let $this = $( this );
                    $this.prop( 'disabled', true ).text( CSM_INVENTORY.processing );

                    let action = $( this ).data( 'action' );
                    let tables = $( this ).data( 'tables' );
            
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: action,
                            tables: JSON.stringify(tables),
                            nonce: CSM_INVENTORY.create_table_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.csm-para-content' ).html( response.data ).show().change();
                                $( '.csm-para' ).hide().change();
                            } else {
                                alert( CSM_INVENTORY.error_text + ': ' + response.data.message );
                                $this.prop( 'disabled', false ).text( CSM_INVENTORY.create_table ).change();
                            }
                        }
                    });
                });
            },
    
            /**
             * Insert record in expense table
             */
            insertExpense: function() {

                $( document ).on( "click", "#insert_expense", function () {

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    let form = $( '#csm-expense-modal-form' );
                    let mode = form.data( 'mode' );

                    if ( mode === 'add') {

                        $( "#insert_expense" ).prop( "disabled", true ).addClass( "csm-disabled" );
                        
                        let category = $( "#category" ).val();
                        let customCategory = $( "#custom_category_name" ).val();
                        let total_price = $( "#total_price" ).val();
                        let vendor_type = $( "#vendor_type" ).val();
                        let vendor = $( "#vendor" ).val();
                        let deliveryCharges = $( "#delivery_charges" ).val();
                        let itemFields = [];
                        $( "#csm-item-container .item-fields" ).each( function () {
                            let item_name = $( this ).find( 'select[name="item_name[]"]' ).val();
                            let item_qty = $( this ).find( "#item_qty" ).val();
                            let item_unit = $( this ).find( "#item_unit" ).val();
                            let price_per_unit = $( this ).find( "#price_per_unit" ).val();
                            let total_item_price = $( this ).find( "#total_item_price" ).val();

                            itemFields.push({
                                item_name: item_name,
                                item_qty: item_qty,
                                item_unit: item_unit,
                                price_per_unit: price_per_unit,
                                total_item_price: total_item_price
                            });
                        });

                        if ( !itemFields || !total_price || !vendor_type || !vendor ) {
                            
                            $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            console.error( CSM_INVENTORY.fields_missing_message );
                            $( ".csm-error-message" )
                                .html( CSM_INVENTORY.fields_missing_message )
                                .slideDown();

                            return;
                        }

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_INVENTORY.recording_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_INVENTORY.ajaxUrl,
                            type: "POST",
                            data: {
                                action: "insert_expense",
                                category: category,
                                customCategory: customCategory,
                                total_price: total_price,
                                vendor_type: vendor_type,
                                vendor: vendor,
                                delivery_charges: deliveryCharges,
                                item_fields: itemFields,
                                outlet_id: outletId,
                                nonce: CSM_INVENTORY.insert_expense_nonce
                            },
                            success: function ( response ) {
                                $( ".loader-message" ).hide().change();
                
                                if ( response.success ) {
                                    $( ".csm-success-message" ).html( response.data.message ).slideDown();
                                    let expense_data = response.data.expense_data;
                                    let item_field = response.data.item_field;
                                    let expense_id = response.data.expense_id;
                                    let totalExpensePrice = response.data.total_expense_price;
                                    $( ".total-expense-count p" ).html( `<strong> ${CSM_INVENTORY.total_expense_count_text + " " + CSM_INVENTORY.rs_text}</strong>${totalExpensePrice}` );
                                    
                                    let formattedItems = item_field.map( ( item, index ) => {
                                        return `id:${index + 1}&item_name:${item.item_name}&item_qty:${item.item_qty}&item_unit:${item.item_unit}&price_per_unit:${item.price_per_unit}&total_item_price:${item.total_item_price}&;`;
                                    }).join( "" );

                                    if ( $( ".csm-expense-table table tbody tr.no-record-tr" ).is( ":visible" ) ) {
                                        $( ".csm-expense-table table tbody tr.no-record-tr" ).hide().change();
                                    }
                                
                                    if ( $( ".csm-expense-grid .no-grid-record" ).is( ":visible" ) ) {
                                        $( ".expense-grid-item.no-grid-record" ).hide().change();
                                    }

                                    let sNO = parseInt( $( ".csm-expense-table table tbody tr:last td:first" ).text() ) + 1 || 1;
                                    let categoryName = expense_data.category_name || $('#category option:selected').data('category-name');
                                    let html = '<tr>'+ 
                                                    '<td>'+ sNO +'</td>'+
                                                    '<td><span class="display-value" data-vendor-id="' + expense_data.vendor + '">'+ expense_data.vendor_name +'</span></td>'+
                                                    '<td><span class="display-value">'+ expense_data.vendor_type +'</span></td>'+
                                                    '<td><span class="display-value" data-category-id="'+ expense_data.category +'">'+ categoryName +'</span></td>'+
                                                    '<td><span class="display-value">'+ expense_data.total_price +'</span></td>'+
                                                    '<td><span class="display-value">'+ expense_data.delivery_charges +'</span></td>'+
                                                    '<td><span class="display-value">'+ expense_data.date +'</span></td>'+
                                                    '<td data-expense="' + formattedItems + '">'+
                                                        '<button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="'+expense_id+'">'+
                                                            '<span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>'+
                                                        '</button>'+
                                                        '<button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="\'+expense_id+\'">'+
                                                            '<span class="dashicons dashicons-edit" aria-hidden="true"></span>'+
                                                        '</button>'+
                                                        '<button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="'+expense_id+'">'+
                                                            '<span class="dashicons dashicons-trash" aria-hidden="true"></span>'+
                                                        '</button>'+
                                                    '</td>'+
                                                '</tr>';
                                    $( ".csm-expense-table table tbody" ).prepend( html ).change();

                                    let gridHtml = `<div class="expense-grid-item">
                                        <h3 data-vendor-id="${expense_data.vendor}"> Vendor: ${expense_data.vendor_name} </h3>
                                        <p> Date: ${expense_data.date} </p>
                                        <div class="list-style-div">
                                            <div class="item-list-left">
                                                <div class="csm-table">
                                                    <table cellpadding="10px" width="100%" id="table-data">
                                                        <thead>
                                                            <tr>
                                                                <th>${CSM_INVENTORY.sno_text}</th>
                                                                <th>${CSM_INVENTORY.item_name}</th>
                                                                <th>${CSM_INVENTORY.quantity_text}</th>
                                                                <th>${CSM_INVENTORY.price_per_unit_text}</th>
                                                                <th>${CSM_INVENTORY.total_item_price_text}</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            ${item_field.map( ( item, idx ) => `
                                                                <tr>
                                                                    <td>${idx + 1}</td>
                                                                    <td>${item.item_name}</td>
                                                                    <td>${item.item_qty} ${item.item_unit}</td>
                                                                    <td>${item.price_per_unit}</td>
                                                                    <td>${item.total_item_price}</td>
                                                                </tr>
                                                            `).join('')}
                                                        </tbody>
                                                    </table>
                                                </div>
                                                <ul>
                                                    <li data-expense="${formattedItems}">
                                                        <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${expense_id}">
                                                            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                        </button>
                                                        <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${expense_id}">
                                                            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                        </button>
                                                    </li>
                                                </ul>
                                            </div>
                                            <div class="item-list-right">
                                                <ul class="item-list">
                                                    <li> <strong> ${CSM_INVENTORY.type_text} </strong> ${expense_data.vendor_type} </li>
                                                    <li data-category-id="${expense_data.category}"> <strong> ${CSM_INVENTORY.category_text} </strong> ${categoryName} </li>
                                                    <li> <strong> ${CSM_INVENTORY.inventory_price_text} </strong> ${expense_data.total_price} </li>
                                                    <li> <strong> ${CSM_INVENTORY.delivery_charges_text} </strong> ${expense_data.delivery_charges} </li>
                                                    <li> <strong> ${CSM_INVENTORY.total_price_text} </strong> ${expense_data.total_price + expense_data.delivery_charges} </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>`;
                                    $( ".csm-expense-grid" ).prepend( gridHtml ).change();
                                    
                                    $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                
                                    $( ".csm-view-expense" ).off( "click" ).on( "click", function () {
                                        let expenseData = $( this ).closest( "td" ).data( "expense" );
                                        let self = $( this );
                                        CSM_Inventory.renderExpense( expenseData, self );
                                    });
                                    
                                } else {
                                    
                                    $( ".csm-error-message" )
                                        .html( response.data.message )
                                        .slideDown();
                                    
                                    $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function ( xhr, status, error ) {
                                $( ".loader-message" ).hide().change();
                                $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                console.error( CSM_INVENTORY.ajax_request_failed , status, error );
                                $( ".csm-error-message" )
                                    .html( CSM_INVENTORY.ajax_request_failed )
                                    .slideDown();
                            },
                        });
                    }
                });

                /**
                 * Clear Input Fields 
                 */
                $( document ).on( "click", "#add_expense", function () {
                    $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                    $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                    CSM_Inventory.resetData();
                });
            },
    
            /**
             * Remove record from expense table
             */
            removeExpense: function() {

                $( document ).on( "click", ".csm-remove-expense", function () {
                    let removeButton = $( this );
                
                    let confirmDelete = confirm( CSM_INVENTORY.delete_record_message );
                    if ( !confirmDelete ) {
                        return;
                    }
                
                    let expenseId = removeButton.data( "expense-id" );
                
                    $( "#loader-message" ).html(
                        `<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> ${CSM_INVENTORY.loader_delete_message}</div>`
                    ).show().change();
                
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "delete_expense_record",
                            expense_id: expenseId,
                            nonce: CSM_INVENTORY.delete_expense_nonce,
                        },
                        success: function ( response ) {
                            $( "#loader-message" ).hide().change();
                
                            if ( response.success ) {

                                let row = removeButton.closest( "tr" );
                                let gridItem = removeButton.closest( ".expense-grid-item" );

                                if ( $( ".csm-expense-table" ).is( ":visible" ) ) {
                                    row.remove();
                                }
                                
                                if ( $( ".csm-expense-table table tbody tr" ).not( ".no-record-tr" ).length === 0 ) {
                                    
                                    $( ".csm-expense-table table tbody tr.no-record-tr" ).show().change();
                                } else {

                                    $( ".csm-expense-table table tbody tr.no-record-tr" ).hide().change();
                                }

                                if ( $( "#expenseGrid" ).is( ":visible" ) ) {
                                    gridItem.remove();
                                }
                        
                                row.remove();
                                gridItem.remove();


                                $( "#csm-message-text" ).html( CSM_INVENTORY.success_delete_message );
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
                                .html( CSM_INVENTORY.error_delete_message )
                                .slideDown();
                
                            setTimeout( function () {
                                $( "#csm-error-message" ).slideUp();
                            }, 9000 );
                        },
                    });
                });
            },
    
            /**
             * Update record from expense table
             */
            updateExpense: function() {
                
                $( document ).on( 'click', '.update_remove_item_fields', function() {
                    let self = $( this ); 
                    let row = self.closest( '.item-fields' ); 

                    if ( confirm( CSM_INVENTORY.delete_item_record_message ) ) {
                        row.remove(); 
                    }
                });

                $( '#insert_expense' ).on( 'click', function() {

                    let form = $( '#csm-expense-modal-form' );
                    let mode = form.data( 'mode' );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    if ( mode === 'update') {
                        $( "#insert_expense" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    
                        let expenseId = mode === 'update' ? form.data('expense-id') : null;
                        let category = $( "#category" ).val();
                        let customCategory = $( "#custom_category_name" ).val();
                        let total_price = $( "#total_price" ).val();
                        let vendor_type = $( "#vendor_type" ).val();
                        let vendor = $( "#vendor" ).val();
                        let deliveryCharges = $( "#delivery_charges" ).val();
                        let itemFields = [];

                        $( '.item-fields' ).each( function() {
                            var items = {
                                item_name: $( this ).find( 'select[name="item_name[]"]' ).val(),
                                item_qty: $( this ).find( 'input[name="item_qty[]"]' ).val(),
                                item_unit: $( this ).find( 'select[name="item_unit[]"]' ).val(),
                                price_per_unit: $( this ).find( 'input[name="price_per_unit[]"]' ).val(),
                                total_item_price: $( this ).find( 'input[name="total_item_price[]"]' ).val(),
                            };
                            itemFields.push( items );
                        });

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_INVENTORY.update_message}</div>`
                        ).show().change();

                        $.ajax({
                            url: CSM_INVENTORY.ajaxUrl,
                            type: 'POST',
                            data: {
                                action:'update_expense_record',
                                expense_id: expenseId,
                                category: category,
                                customCategory: customCategory,
                                total_price: total_price,
                                vendor_type: vendor_type,
                                vendor: vendor,
                                delivery_charges: deliveryCharges,
                                item_fields: itemFields,
                                outlet_id: outletId,
                                nonce: CSM_INVENTORY.update_expense_nonce
                            },
                            success: function( response ) {
                                if ( response.success ) {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-success-message' ).html( response.data.message ).slideDown();
                                    let expense_data = response.data.expense_data;
                                    let categoryName = expense_data.category_name || $( '#category option:selected' ).data( 'category-name' )
                                    
                                    $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                    let updatedRow = $( `button[data-expense-id='${expenseId}']` ).closest( 'tr' );
                                    let gridRow = $( `button[data-expense-id='${expenseId}']` ).closest( '.expense-grid-item' );

                                    updatedRow.find( 'td:nth-child(2) .display-value' ).text( expense_data.vendor_name );
                                    updatedRow.find( 'td:nth-child(3) .display-value' ).text( expense_data.vendor_type );
                                    updatedRow.find( 'td:nth-child(4) .display-value' ).text(  categoryName  ).data('category-id', expense_data.category).attr( 'data-category-id', expense_data.category ); 
                                    updatedRow.find( 'td:nth-child(5) .display-value' ).text( expense_data.total_price );
                                    updatedRow.find( 'td:nth-child(6) .display-value' ).text( expense_data.delivery_charges );
                                    updatedRow.find( 'td:nth-child(7) .display-value' ).text( expense_data.date );

                                    let item_data = itemFields.map( function( item, index ) {
                                        return 'id:' + ( index + 1 ) + 
                                            '&item_name:' + item.item_name + 
                                            '&item_qty:' + item.item_qty + 
                                            '&item_unit:' + item.item_unit + 
                                            '&price_per_unit:' + item.price_per_unit + 
                                            '&total_item_price:' + item.total_item_price;
                                    } ).join( ';' );
                                    
                                    updatedRow.find( 'td[data-expense]' ).data( 'expense', item_data );
                                    updatedRow.find( 'td[data-expense]' ).attr( 'data-expense', item_data );
                                    gridRow.find( 'li[data-expense]' ).data( 'expense', item_data ).attr( 'data-expense', item_data ); 
                                    
                                    gridRow.find( 'h3[data-vendor-id]' ).text( `${CSM_INVENTORY.vendor_text} ${expense_data.vendor_name}` );
                                    gridRow.find( 'p' ).text( `${CSM_INVENTORY.date_text} ${expense_data.date}` );
                                    gridRow.find( '.item-list-right li:nth-child(1)').html( `<strong>${CSM_INVENTORY.type_text} </strong> ${expense_data.vendor_type}` );
                                    gridRow.find( '.item-list-right li[data-category-id]').html(`<strong>${CSM_INVENTORY.category_text} </strong> ${categoryName}` ).data('category-id', expense_data.category).attr('data-category-id', expense_data.category);
                                    gridRow.find( '.item-list-right li:nth-child(3)' ).html( `<strong>${CSM_INVENTORY.inventory_price_text} </strong> ${expense_data.total_price}` );
                                    gridRow.find( '.item-list-right li:nth-child(4)' ).html( `<strong>${CSM_INVENTORY.delivery_charges_text} </strong> ${expense_data.delivery_charges}` );
                                    gridRow.find( '.item-list-right li:nth-child(5)' ).html( `<strong>${CSM_INVENTORY.total_price_text} </strong> ${expense_data.total_price + expense_data.delivery_charges}` );

                                    let tableBody = gridRow.find( "table#table-data tbody" );
                                    tableBody.empty();
                                    itemFields.forEach( ( item, index ) => {
                                        let newRow = `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${item.item_name}</td>
                                                <td>${item.item_qty} ${item.item_unit}</td>
                                                <td>${item.price_per_unit}</td>
                                                <td>${item.total_item_price}</td>
                                            </tr>
                                        `;
                                        tableBody.append( newRow );
                                    });

                                    if ( itemFields.length === 0 ) {
                                        tableBody.append( `<tr><td colspan="5">`+ CSM_INVENTORY.no_record_message +`</td></tr>` );
                                    }
                                    
                                    $( ".csm-view-expense" ).off( "click" ).on( "click", function () {
                                        let self = $( this );
                                        CSM_Inventory.renderExpense( item_data, self );
                                    });
                                    
                                } else {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-error-message' ).html( response.data ).slideDown();
                                    $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function( xhr, status, error ) {
                            $( "#insert_expense" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            console.error( CSM_INVENTORY.error_update_message , status, error );
                            }
                        });
                    }
                });
            },

            /**
             * Fetching records on filter & pagination working
             */
            filterExpense: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-expense-filter-btn", function ( e ) {
                    $( ".csm-expense-filter-btn" ).prop( "disabled", true );
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide().change();
                        $( this ).find( '.csm-loader-icon' ).show().change();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let categoryFilter = $( '#csm-category-filter' ).val();
                    let vendorTypeFilter = $( '#csm-vendor-type-filter' ).val();
                    let vendorFilter = $( '#csm-vendor-filter' ).val();
                    let periodFilter = $( '#csm-period-filter' ).val();
                    let startDate = $( '#start_date' ).val();
                    let endDate = $( '#end_date' ).val();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_filter_data',
                        category_filter: categoryFilter,
                        vendor_type_filter: vendorTypeFilter,
                        vendor_filter: vendorFilter,
                        period_filter: periodFilter,
                        start_date: startDate,
                        end_date: endDate,
                        outlet_id: outletId,
                        nonce: CSM_INVENTORY.filter_nonce,
                        current_page: currentPage 
                    };

                    $( ".csm-expense-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-expense-search-btn" ).prop( "disabled", true ).change();
                    $( "#load_more_btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-expense-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( '.csm-expense-filter-btn' ).find( '.search-icon' ).show().change();
                            }

                            if ( response.success && response.data.records.length > 0 ) {
                                
                                let totalExpensePrice = response.data.total_expense_price || 0;
                                $( ".total-expense-count p" ).html( `<strong> ${CSM_INVENTORY.total_expense_count_text + " " + CSM_INVENTORY.rs_text}</strong>${totalExpensePrice}` );

                                $( ".csm-expense-table tbody" ).empty();
                                $( ".csm-expense-grid" ).empty();
                                $.each( response.data.records, function( index, records ) {

                                    let filterRecords = `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>
                                                <span class="display-value" data-vendor-id="${records.vendor}">${records.vendor_type === "vendor" 
                                                    ? records.vendor_name 
                                                    : records.vendor_type === "employee" 
                                                      ? records.name 
                                                      : records.vendor_type === "admin" 
                                                        ? records.admin_name 
                                                        : "-"}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                    ${records.vendor_type}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value" data-category-id="${records.category}">
                                                    ${records.item_category}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.total_price}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.delivery_charges}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.date}</span>
                                            </td>
                                            <td data-expense='${records.inventory_item}'>
                                                <button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                                </button>
                                                <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                </button>
                                                <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-expense-table tbody" ).append( filterRecords ).change();

                                    let inventoryItems = records.inventory_item.split( ';' ).map( itemString => {
                                        let itemData = {};
                                        itemString.split( '&' ).forEach( property => {
                                            let [key, value] = property.split( ':' );
                                            if ( key && value ) {
                                                itemData[key.trim()] = value.trim();
                                            }
                                        });
                                        return itemData;
                                    });
            
                                    let total_price = parseInt( records.total_price );
                                    let delivery_charges = parseInt( records.delivery_charges );
                                    let totalAmount = total_price + delivery_charges;
                                    let gridHtml = `
                                        <div class="expense-grid-item">
                                            <h3 data-vendor-id="${records.vendor}">Vendor:  ${records.vendor_type === "vendor" 
                                                ? records.vendor_name 
                                                : records.vendor_type === "employee" 
                                                  ? records.name 
                                                  : records.vendor_type === "admin" 
                                                    ? records.admin_name 
                                                    : "-"}</h3>
                                            <p>Date: ${records.date}</p>
                                            <div class="list-style-div">
                                                <div class="item-list-left">
                                                    <div class="csm-table">
                                                        <table cellpadding="10px" width="100%" id="table-data">
                                                            <thead>
                                                                <tr>
                                                                    <th>${CSM_INVENTORY.sno_text}</th>
                                                                    <th>${CSM_INVENTORY.item_name}</th>
                                                                    <th>${CSM_INVENTORY.quantity_text}</th>
                                                                    <th>${CSM_INVENTORY.price_per_unit_text}</th>
                                                                    <th>${CSM_INVENTORY.total_item_price_text}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                ${inventoryItems.map( ( item, idx ) => `
                                                                    <tr>
                                                                        <td>${idx + 1}</td>
                                                                        <td>${item.item_name}</td>
                                                                        <td>${item.item_qty} ${item.item_unit}</td>
                                                                        <td>${item.price_per_unit}</td>
                                                                        <td>${item.total_item_price}</td>
                                                                    </tr>
                                                                ` ).join( '' )}
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <ul>
                                                        <li data-expense="${records.inventory_item}">
                                                            <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${records.id}">
                                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                            </button>
                                                            <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${records.id}">
                                                                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="item-list-right">
                                                    <ul class="item-list">
                                                        <li><strong>${CSM_INVENTORY.type_text}</strong> ${records.vendor_type}</li>
                                                        <li data-category-id="${records.category}"><strong>${CSM_INVENTORY.category_text}</strong> ${records.item_category || '--'}</li>
                                                        <li><strong>${CSM_INVENTORY.inventory_price_text}</strong> ${records.total_price}</li>
                                                        <li><strong>${CSM_INVENTORY.delivery_charges_text}</strong> ${records.delivery_charges}</li>
                                                        <li><strong>${CSM_INVENTORY.total_price_text}</strong> ${totalAmount}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                    $( ".csm-expense-grid" ).append( gridHtml ).change();
                                    
                                    $( ".csm-view-expense" ).off( "click" ).on( "click", function () {
                                        let self = $( this );
                                    CSM_Inventory.renderExpense( records.inventory_item, self );
                                    });

                                    $( "#load_more_btn" ).attr( "data-page", 2 ).html(  `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false );
                                });

                            } else {
                                $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                                $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                                $( ".csm-expense-table tbody" ).empty().html( '<tr><td colspan="8">' + CSM_INVENTORY.no_record_message +'</td></tr>' );
                                $( ".csm-expense-grid" ).empty().html( '<div class="expense-grid-item"><p>' + CSM_INVENTORY.no_record_message + '</p></div>' );
                                $( ".total-expense-count p" ).html( `<strong> ${CSM_INVENTORY.total_expense_count_text + " " + CSM_INVENTORY.rs_text}</strong>0` );
                            }
                        },
                        error: function() {
                            $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                            $( '.csm-expense-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-expense-filter-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_INVENTORY.ajax_error_message );
                        }
                    });
                });

                $( document ).on( "click", "#csm-clear-filters-btn", function ( e ) {
                    let categoryFilter = $( '#csm-category-filter' ).val( "all_category" );
                    let vendorTypeFilter = $( '#csm-vendor-type-filter' ).val( "all_vendor_type" );
                    let vendorFilter = $( '#csm-vendor-filter' ).val( [ "all_vendor", "select_vendor" ] );
                    let periodFilter = $( '#csm-period-filter' ).val( "all_period" );
                    let startDate = $( '#start_date' ).val( "" );
                    let endDate = $( '#end_date' ).val( "" );

                    $( ".csm-expense-filter-btn" ).click();
                });
            },
            
            /**
             * Search value filter
             */
            searchExpense: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-expense-search-btn", function ( e ) {
                    $( ".csm-expense-search-btn" ).prop( "disabled", true );
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide().change();
                        $( this ).find( '.csm-loader-icon' ).show().change();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let searchValue = $( '#csm-expense-search-input' ).val().trim();
                    let periodFilter = $( '#csm-period-filter' ).val();
                    let startDate = $( '#start_date' ).val();
                    let endDate = $( '#end_date' ).val();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_filter_data',
                        outlet_id: outletId,
                        current_page: currentPage,
                        nonce: CSM_INVENTORY.search_nonce,
                        search_value: searchValue,
                        period_filter: periodFilter,
                        start_date: startDate,
                        end_date: endDate,
                    };

                    $( ".csm-expense-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-expense-search-btn" ).prop( "disabled", true ).change();
                    $( "#load_more_btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-expense-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( '.csm-expense-search-btn' ).find( '.search-icon' ).show().change();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-expense-table tbody" ).empty();
                                $( ".csm-expense-grid" ).empty();

                                let totalExpensePrice = response.data.total_expense_price || 0;
                                $( ".total-expense-count p" ).html( `<strong> ${CSM_INVENTORY.total_expense_count_text + " " + CSM_INVENTORY.rs_text}</strong>${totalExpensePrice}` );
                                $.each( response.data.records, function( index, records ) {

                                    let filterRecords = `
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>
                                                <span class="display-value" data-vendor-id="${records.vendor}">${records.vendor_type === "vendor" 
                                                    ? records.vendor_name 
                                                    : records.vendor_type === "employee" 
                                                      ? records.name 
                                                      : records.vendor_type === "admin" 
                                                        ? records.admin_name 
                                                        : "-"}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                    ${records.vendor_type}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">
                                                    ${records.item_category}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.total_price}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.delivery_charges}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${records.date}</span>
                                            </td>
                                            <td data-expense='${records.inventory_item}'>
                                                <button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                                </button>
                                                <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                </button>
                                                <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${records.id}">
                                                    <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-expense-table tbody" ).append( filterRecords ).change();

                                    let inventoryItems = records.inventory_item.split( ';' ).map( itemString => {
                                        let itemData = {};
                                        itemString.split( '&' ).forEach( property => {
                                            let [key, value] = property.split( ':' );
                                            if ( key && value ) {
                                                itemData[key.trim()] = value.trim();
                                            }
                                        });
                                        return itemData;
                                    });

                                    let total_price = parseInt( records.total_price );
                                    let delivery_charges = parseInt( records.delivery_charges );
                                    let totalAmount = total_price + delivery_charges;
                                    let gridHtml = `
                                        <div class="expense-grid-item">
                                            <h3 data-vendor-id="${records.vendor}">Vendor:  ${records.vendor_type === "vendor" 
                                                ? records.vendor_name 
                                                : records.vendor_type === "employee" 
                                                  ? records.name 
                                                  : records.vendor_type === "admin" 
                                                    ? records.admin_name 
                                                    : "-"}</h3>
                                            <p>Date: ${records.date}</p>
                                            <div class="list-style-div">
                                                <div class="item-list-left">
                                                    <div class="csm-table">
                                                        <table cellpadding="10px" width="100%" id="table-data">
                                                            <thead>
                                                                <tr>
                                                                    <th>${CSM_INVENTORY.sno_text}</th>
                                                                    <th>${CSM_INVENTORY.item_name}</th>
                                                                    <th>${CSM_INVENTORY.quantity_text}</th>
                                                                    <th>${CSM_INVENTORY.price_per_unit_text}</th>
                                                                    <th>${CSM_INVENTORY.total_item_price_text}</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                ${inventoryItems.map( ( item, idx ) => `
                                                                    <tr>
                                                                        <td>${idx + 1}</td>
                                                                        <td>${item.item_name}</td>
                                                                        <td>${item.item_qty} ${item.item_unit}</td>
                                                                        <td>${item.price_per_unit}</td>
                                                                        <td>${item.total_item_price}</td>
                                                                    </tr>
                                                                ` ).join( '' )}
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <ul>
                                                        <li data-expense="${records.inventory_item}">
                                                            <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${records.id}">
                                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                            </button>
                                                            <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${records.id}">
                                                                <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                            </button>
                                                        </li>
                                                    </ul>
                                                </div>
                                                <div class="item-list-right">
                                                    <ul class="item-list">
                                                        <li><strong>${CSM_INVENTORY.type_text}</strong> ${records.vendor_type}</li>
                                                        <li data-category-id="${records.category}"><strong>${CSM_INVENTORY.category_text}</strong> ${records.item_category || '--'}</li>
                                                        <li><strong>${CSM_INVENTORY.inventory_price_text}</strong> ${records.total_price}</li>
                                                        <li><strong>${CSM_INVENTORY.delivery_charges_text}</strong> ${records.delivery_charges}</li>
                                                        <li><strong>${CSM_INVENTORY.total_price_text}</strong> ${totalAmount}</li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    `;
                                    $( ".csm-expense-grid" ).append( gridHtml ).change();
                                    
                                    $( ".csm-view-expense" ).off( "click" ).on( "click", function () {
                                        let self = $( this );
                                        CSM_Inventory.renderExpense( records.inventory_item, self );
                                    });
                                    
                                    $( "#load_more_btn" ).attr( "data-page", 2 ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false );
                                });

                            } else {
                                $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                                $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                                $( ".csm-expense-table tbody" ).empty().html( '<tr><td colspan="8">' + CSM_INVENTORY.no_record_message +'</td></tr>' );
                                $( ".csm-expense-grid" ).empty().html( '<div class="expense-grid-item"><p>' + CSM_INVENTORY.no_record_message + '</p></div>' );
                                $( ".total-expense-count p" ).html( `<strong> ${CSM_INVENTORY.total_expense_count_text + " " + CSM_INVENTORY.rs_text}</strong>0` );
                            }
                        },
                        error: function() {
                            $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                            $( "#load_more_btn" ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text ).prop( "disabled", false ).removeClass( "csm-disabled" ).change();
                            $( '.csm-expense-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-expense-search-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_INVENTORY.ajax_error_message );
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
                    if (!page || page < 1) return;
            
                    CSM_Inventory.pagination( page );
                } );
            },

            /**
             * Pagination work after click event
             */
            pagination: function( page ) {

                page = Math.max( page, 1 );

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                let categoryFilter = $( '#csm-category-filter' ).val();
                let vendorTypeFilter = $( '#csm-vendor-type-filter' ).val();
                let vendorFilter = $( '#csm-vendor-filter' ).val();
                let periodFilter = $( '#csm-period-filter' ).val();
                let startDate = $( '#start_date' ).val();
                let endDate = $( '#end_date' ).val();
                let searchValue = $( '#csm-expense-search-input' ).val().trim();

                
                if ( page == 1 && categoryFilter === "all_category" && vendorTypeFilter === "all_vendor_type" && vendorFilter === "all_vendor" && periodFilter === "all_period" && !startDate && !endDate && !searchValue ) {

                    page = page + 1;
                }
                
                let requestData = {
                    action: 'load_paginated_expense_records',
                    outlet_id: outletId,
                    nonce: CSM_INVENTORY.expense_data_nonce,
                    current_page: page,
                    category_filter: categoryFilter,
                    vendor_type_filter: vendorTypeFilter,
                    vendor_filter: vendorFilter,
                    period_filter: periodFilter,
                    start_date: startDate,
                    end_date: endDate,
                    search_value: searchValue,
                };

                $.ajax({
                    url: CSM_INVENTORY.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();

                        if ( response.success && response.data.records.length > 0 ) {

                        let allExpense = response.data.records;
                    
                        $.each( response.data.records, function( index, record ) {
                            
                            let filterRecords = `
                                <tr>
                                    <td>${(response.data.current_page - 1) * response.data.limit + index + 1}</td>
                                    <td>
                                        <span class="display-value" data-vendor-id="${record.vendor}">
                                        ${record.vendor_type === "vendor" 
                                            ? record.vendor_name 
                                            : record.vendor_type === "employee" 
                                              ? record.name 
                                              : record.vendor_type === "admin" 
                                                ? record.admin_name 
                                                : "-"}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.vendor_type}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value" data-category-id="${record.category_id}">
                                            ${record.item_category}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.total_price}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">
                                            ${record.delivery_charges}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="display-value">${record.date}</span>
                                    </td>
                                    <td data-expense='${record.inventory_item}'>
                                        <button type="button" class="csm-view-expense csm-button csm-view-button" data-expense-id="${record.id}">
                                            <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                        </button>
                                        <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${record.id}">
                                            <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                        </button>
                                        <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${record.id}">
                                            <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                        </button>
                                    </td>
                                </tr>
                            `;
                            $( ".csm-expense-table tbody" ).append( filterRecords );

                            let inventoryItems = record.inventory_item.split( ';' ).map( itemString => {
                                let itemData = {};
                                itemString.split( '&' ).forEach( property => {
                                    let [key, value] = property.split( ':' );
                                    if ( key && value ) {
                                        itemData[key.trim()] = value.trim();
                                    }
                                });
                                return itemData;
                            });

                            let total_price = parseInt( record.total_price );
                            let delivery_charges = parseInt( record.delivery_charges );
                            let totalAmount = total_price + delivery_charges;
                            let gridHtml = `
                                <div class="expense-grid-item">
                                    <h3 data-vendor-id="${record.vendor}">Vendor:  ${record.vendor_type === "vendor" 
                                        ? record.vendor_name 
                                        : record.vendor_type === "employee" 
                                          ? record.name 
                                          : record.vendor_type === "admin" 
                                            ? record.admin_name 
                                            : "-"}</h3>
                                    <p>Date: ${record.date}</p>
                                    <div class="list-style-div">
                                        <div class="item-list-left">
                                            <div class="csm-table">
                                                <table cellpadding="10px" width="100%" id="table-data">
                                                    <thead>
                                                        <tr>
                                                            <th>${CSM_INVENTORY.sno_text}</th>
                                                            <th>${CSM_INVENTORY.item_name}</th>
                                                            <th>${CSM_INVENTORY.quantity_text}</th>
                                                            <th>${CSM_INVENTORY.price_per_unit_text}</th>
                                                            <th>${CSM_INVENTORY.total_item_price_text}</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${inventoryItems.map( ( item, idx ) => `
                                                            <tr>
                                                                <td>${idx + 1}</td>
                                                                <td>${item.item_name}</td>
                                                                <td>${item.item_qty} ${item.item_unit}</td>
                                                                <td>${item.price_per_unit}</td>
                                                                <td>${item.total_item_price}</td>
                                                            </tr>
                                                        ` ).join( '' )}
                                                    </tbody>
                                                </table>
                                            </div>
                                            <ul>
                                                <li data-expense="${record.inventory_item}">
                                                    <button type="button" class="csm-edit-expense csm-button csm-edit-button" data-expense-id="${record.id}">
                                                        <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                                    </button>
                                                    <button type="button" class="csm-remove-expense csm-button csm-remove-button" data-expense-id="${record.id}">
                                                        <span class='dashicons dashicons-trash' aria-hidden='true'></span>
                                                    </button>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="item-list-right">
                                            <ul class="item-list">
                                                <li><strong>${CSM_INVENTORY.type_text}</strong> ${record.vendor_type}</li>
                                                <li data-category-id="${record.category}"><strong>${CSM_INVENTORY.category_text}</strong> ${record.item_category || '--'}</li>
                                                <li><strong>${CSM_INVENTORY.inventory_price_text}</strong> ${record.total_price}</li>
                                                <li><strong>${CSM_INVENTORY.delivery_charges_text}</strong> ${record.delivery_charges}</li>
                                                <li><strong>${CSM_INVENTORY.total_price_text}</strong> ${totalAmount}</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            `;
                            $( ".csm-expense-grid" ).append( gridHtml ).change();
                        });

                        let nextPage = response.data.current_page + 1;
                        $( "#load_more_btn" ).attr( "data-page", nextPage ).html( `<span class="dashicons dashicons-image-rotate" style="display:none"></span> ` + CSM_INVENTORY.load_more_text );
                        
                        } else {
                            $( "#load_more_btn" ).text( CSM_INVENTORY.no_more_record_text ).prop( 'disabled', true ).addClass( "csm-disabled" );
                            $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        }

                        $( ".csm-view-expense" ).off( "click" ).on( "click", function () {
                            let expenseData = $( this ).closest( "td" ).data( "expense" );
                            let self = $( this );
                            CSM_Inventory.renderExpense( expenseData, self );
                        });
                    },
                    error: function() {
                        $( '#load_more_btn' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-expense-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-expense-search-btn" ).prop( "disabled", false ).change();
                        console.error( CSM_INVENTORY.ajax_error_message );
                    }
                });
            },

            /**
             * Reset the values in the modalbox
             */
            resetData: function() {

                $( '#category' ).val( 'select_category' );
                $( '#custom_category_name' ).val( '' );
                $( '#item_name' ).val( '' );
                $( '#item_qty' ).val( '' );
                $( '#item_unit' ).val( 'gm' );
                $( '#price_per_unit' ).val( '' );
                $( '#total_price' ).val( '' );
                $( '#vendor_type' ).val( 'select_vendor_type' );
                $( '#vendor' ).val( 'select_vendor' );
                $( '#delivery_vendor' ).val( 'select_vendor' );
                $( '#delivery_charges' ).val( '' );
                $( '#csm-item-container' ).empty();
                $( '#csm_add_item_fields' ).click();
            },
    
            /**
             * Compile all the expense details and populate it in this function
             */
            compileExpenseRecords: function( self ) {

                let parentRow = self.closest( 'tr' );
                let isTableRow = parentRow.length > 0;
                let gridRow = isTableRow ? null : self.closest( '.expense-grid-item' );
                
                let expenseData = {
                    vendor: isTableRow
                        ? parentRow.find( 'td:nth-child(2) .display-value' ).data( 'vendor-id' ) 
                        : gridRow.find( 'h3' ).data( 'vendor-id' ),
                    vendorName: isTableRow 
                        ? parentRow.find( 'td:nth-child(2) .display-value' ).text().trim() 
                        : gridRow.find( 'h3' ).text().trim().replace( "Vendor: ", "" ),
                    vendorType: isTableRow 
                        ? parentRow.find( 'td:nth-child(3) .display-value' ).text().trim() 
                        : gridRow.find( '.item-list li:contains("Type:")' ).text().replace( "Type: ", "" ).trim(),
                    category: isTableRow 
                        ? parentRow.find( 'td:nth-child(4) .display-value' ).data( 'category-id' ) 
                        : gridRow.find( '.item-list li[data-category-id]' ).data( 'category-id' ),
                    category_name: isTableRow 
                        ? parentRow.find( 'td:nth-child(4) .display-value' ).text().trim() 
                        : gridRow.find( '.item-list li:contains("Category:")' ).text().replace( "Category: ", "" ).trim(),
                    price: isTableRow 
                        ? parentRow.find( 'td:nth-child(5) .display-value' ).text().trim() 
                        : gridRow.find( '.item-list li:contains("Inventory Price:")' ).text().replace( "Inventory Price: ", "" ).trim(),
                    date: isTableRow 
                        ? parentRow.find( 'td:nth-child(7) .display-value' ).text().trim() 
                        : gridRow.find( 'p' ).text().trim().replace( 'Date: ', '' ),
                    deliveryCharges: isTableRow 
                        ? parentRow.find( 'td:nth-child(6) .display-value' ).text().trim() 
                        : gridRow.find( '.item-list li:contains("Delivery Charges:")' ).text().replace( "Delivery Charges: ", "" ).trim(),
                    expense: isTableRow 
                        ? parentRow.find( 'td:nth-child(8)' ).data( 'expense' ) 
                        : gridRow.find( 'li[data-expense]' ).data( 'expense' ),
                    id: self.data( 'expense-id' )
                };

                $( '#category' ).val( expenseData.category ).change();
                $( '#total_price' ).val( expenseData.price ).change();
                $( '#vendor_type' ).val( expenseData.vendorType ).change();
                $( '#total_price' ).val( expenseData.price ).change();
                $( '#delivery_charges' ).val( expenseData.deliveryCharges ).change();
                CSM_Inventory.fetchVendorRecords( expenseData.vendor );

                let categoryDropdown = $( '#category' );
                let categoryExists = categoryDropdown.find( `option[value="${expenseData.category}"]` ).length > 0;

                if( categoryExists && expenseData.category !== "other"  ) {
                    let get = categoryDropdown.val( expenseData.category )
                    let customCategory = $( "#custom_category_name" ).val( "" );
                } else {
                    categoryDropdown.val( "other" )
                    let customCategory = $( "#custom_category_name" ).val( expenseData.category_name );
                }
            
                let itemData = expenseData.expense ? expenseData.expense.split(';') : [];
            
                $( '#csm-item-container' ).empty();
                
                let itemNamesArray = [];
                if ( itemData.length > 0 ) {
                    itemData.forEach(function( itemString ) {
                        if ( itemString.trim() === '' ) return;
                        
                        let counter = $( '#csm-item-container .item-fields' ).length + 1;
                        
                        let itemDetails = itemString.split( '&' ).reduce( ( acc, pair ) => {
                            let [key, value] = pair.split( ':' );
                            acc[key.trim()] = value ? value.trim() : '';
                            return acc;
                        }, {});
                        
                        let itemRecords = $( '.csm-add-expense-button' ).data( 'item-field' );
                        let itemRecordsOptions = itemRecords.map(item => 
                            `<option value="${item.item_name}" ${item.item_name === itemDetails['item_name'] ? 'selected' : ''}>
                                ${item.item_name}
                            </option>`
                        ).join("");
            
                        let newIngredientRow = `
                        <div class="item-fields" data-meta-id="${itemDetails['id'] || 0}">
                            <div class="csm-form-div">
                                <div class="csm-form-control">
                                    <label for="item_name"> ${CSM_INVENTORY.item_name} </label>
                                    <select name="item_name[]" class="item-name select-${counter}" id="item_name-${counter}">
                                        <option value=""> ${CSM_INVENTORY.select_item_text} </option>
                                        ${itemRecordsOptions}
                                    </select>
                                </div>
                                <div class="csm-form-control">
                                    <label for="quantity">${CSM_INVENTORY.quantity} </label>
                                    <div class="csm-input-group">
                                        <input type="number" name="item_qty[]" data-unit-selector="item-unit" class="item_qty" id="item_qty" value="${itemDetails['item_qty'] || ''}">
                                        <select name="item_unit[]" class="item-unit" id="item_unit">
                                            <option value="gm" ${itemDetails['item_unit'] === 'gm' ? 'selected' : ''}> ${CSM_INVENTORY.gm_unit}</option>
                                            <option value="kg" ${itemDetails['item_unit'] === 'kg' ? 'selected' : ''}> ${CSM_INVENTORY.kg_unit}</option>
                                            <option value="dozen" ${itemDetails['item_unit'] === 'dozen' ? 'selected' : ''}> ${CSM_INVENTORY.dozen_unit}</option>
                                            <option value="liter" ${itemDetails['item_unit'] === 'liter' ? 'selected' : ''}> ${CSM_INVENTORY.liter_unit}</option>
                                            <option value="item" ${itemDetails['item_unit'] === 'item' ? 'selected' : ''}> ${CSM_INVENTORY.item_unit}</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="csm-form-control">
                                    <label for="price_per_unit"> ${CSM_INVENTORY.price_per_unit} </label>
                                    <input type="number" id="price_per_unit" name="price_per_unit[]" class="price_per_unit" value="${itemDetails['price_per_unit'] || ''}" readonly>
                                </div>
                                <div class="csm-form-control">
                                    <label for="total_item_price"> ${CSM_INVENTORY.total_price} </label>
                                    <input type="number" id="total_item_price" name="total_item_price[]" class="total_item_price" value="${itemDetails['total_item_price'] || ''}">
                                </div>
                                <button class="update_remove_item_fields" type="button" data-expense-id="${itemDetails['id'] || ''}"> 
                                    <span class="dashicons dashicons-trash"></span>
                                </button>
                            </div>
                        </div>
                        `;
            
                        $( '#csm-item-container' ).append( newIngredientRow ).change();
                        $( `.select-${counter}` ).select2();
                    });
                }
                
                $( '#csm-expense-modal-form' ).data( 'expense-id', expenseData.id );
                $( '#csm-expense-modal-form input, #csm-expense-modal-form select' ).change();
            },
            

            /**
             * Render Expense details to view only in modal box
             */
            renderExpense: function( itemData, self = "",  ) {

                let parentRow = self.closest( 'tr' );
                let vendorId = parentRow.find( 'td:nth-child(2) .display-value' ).data( 'vendor-id' );
                let vendorName = parentRow.find( 'td:nth-child(2) .display-value' ).text().trim();
                let date = parentRow.find( 'td:nth-child(7) .display-value' ).text().trim();

                $( "#csm-view-expense-modal .header h2" ).text( "View Details - " + vendorName ); 
                $( "#csm-view-expense-modal .header p" ).text( date ); 
                let itemList = $( '#item-list' );
                itemList.empty();
                
                if ( itemData ) {
                    let itemArray = itemData.split( ';' ).filter( item => item.trim() !== '' );
                    let counter = 1;
                    itemArray.forEach( function( item ) {
                        let details = item.split( '&' );
                        
                        let itemName = details.find( item => item.includes( 'item_name' ) ).split(':')[1];
                        let itemQty = details.find( item => item.includes( 'item_qty' ) ).split(':')[1];
                        let itemUnit = details.find( item => item.includes( 'item_unit' ) ).split(':')[1];
                        let pricePerUnit = details.find( item => item.includes( 'price_per_unit' ) ).split(':')[1];
                        let totalItemPrice = details.find( item => item.includes( 'total_item_price' ) ).split(':')[1];
            
                        let row = '<tr>' +
                            '<td>' + counter++ + '</td>' +
                            '<td>' + itemName.trim() + '</td>' +
                            '<td>' + itemQty.trim() + ' ' + itemUnit.trim() + '</td>' +
                            '<td>' + pricePerUnit.trim() + '</td>' +
                            '<td>' + totalItemPrice.trim() + '</td>' +
                            '</tr>';
                        itemList.append( row );
                    });
                } else {
                    itemList.append( `<tr><td colspan='4'>${CSM_INVENTORY.no_record_message}</td></tr>` );
                }
            },

            /**
             * appending row in item modal box
             * Insert record in item table
             * Remove record in item table
             * update records in item table
             */

            /**
             * appending row in item modal box
             */
            appendingItemRows: function() {

                $( document ).on( "click", "#insert_items", function () {

                    $( "#csm_save_items" ).prop( "disabled", false ).removeClass( "csm-disabled" );

                    let categories = $( "#csm-item-expense-modal-form" ).data( "categories" );
                    if ( typeof categories === "string" ) {

                        categories = JSON.parse( categories.replace( /&quot;/g, '"' ) );
                    }
                    let categoryOptions = categories.map( cat => `<option value="${cat.id}">${cat.item_category}</option>` ).join( "" );

                    $( '.csm-item-table tbody' ).prepend( `
                        <tr data-new-row="true">
                            <td>
                                <div class="csm-form-control">
                                    <input type="text" placeholder="" id="items_name" class="items_name" name="items_name[]">
                                </div>
                            </td>
                            <td>
                                <div class="csm-form-control">
                                    <select id="item_category" class="item_category" name="item_category[]">
                                        <option value="" selected disabled> ${CSM_INVENTORY.select_category_text} </option>
                                        ${categoryOptions}
                                        <option value="other"> ${CSM_INVENTORY.other_text} </option>
                                    </select>
                                    <input type="text" id="custom_item_category_name" name="custom_item_category_name" class="custom_item_category_name" placeholder="Add New Category" disabled >
                                </div>
                            </td>
                            <td>
                                <button type="button" class="csm-edit-items csm-button csm-edit-button csm-disabled" disabled>
                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                </button>
                                <button type="button" class="csm-remove-items-field csm-button csm-remove-button">
                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                </button>
                            </td>
                        </tr>
                    ` );
                }); 

                $( document ).on( "click", ".csm-remove-items-field", function () {
                    let confirmDelete = confirm( CSM_INVENTORY.delete_record_message );
                    if ( !confirmDelete ) {
                        return;
                    }
                    $( this ).closest( 'tr' ).remove();
                
                    if ( $( '.csm-item-table tbody tr[data-new-row="true"]' ).length === 0 ) {

                        $( "#csm_save_items" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    }
                });
            },

            /**
             * Insert record in item table
             */
            insertInventoryItems: function() {     
                $( document ).on( "click", "#csm_save_items", function () {

                    $( this ).html( `<span class="dashicons dashicons-cloud-upload"></span>${CSM_INVENTORY.saving_text}` );
                    $( "#csm_save_items" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    $( ".csm-update-items" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    let itemFields = [];

                    $( ".csm-item-table tbody tr" ).each( function () {
                        let itemName = $( this ).find( ".items_name" ).val();
                        let category = $( this ).find( ".item_category" ).val();
                        let customCategory = $( this ).find( ".custom_item_category_name" ).val();

                        itemFields.push({
                            item_name: itemName,
                            category: category,
                            custom_category: customCategory,
                        });
                    });

                    if ( itemFields.length === 0 ) {
                        return;
                    }
                    
                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_INVENTORY.recording_item_message}</div>`
                    ).show().change();

                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "insert_item_records",
                            item_fields: itemFields,
                            outlet_id: outletId,
                            nonce: CSM_INVENTORY.insert_item_nonce
                        },
                        success: function ( response ) {
                            $( ".loader-message" ).hide().change();
                            $( '#csm_save_items' ).html( `<span class="dashicons dashicons-cloud-upload"></span>${CSM_INVENTORY.save_text}`);
            
                            if ( response.success ) {
                                $( ".csm-update-items" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                $( "#csm-item-expense-modal-form #csm-message-text" ).html( response.data.message );
                                $( "#csm-item-expense-modal-form #csm-message" ).slideDown();
                                $( ".csm-error-message" ).hide().change();
                                
                                let item_fields = response.data.item_field;
                                item_fields.forEach( ( item_field ) => {
                                    let item_id = item_field.item_id;
                                    let categoryName = item_field.category_name;

                                    $( '.items_name' ).closest( 'tr' ).remove(); 
                                
                                    let html = `
                                        <tr>
                                            <td><span class="display-value">${item_field.item_name}</span></td>
                                            <td><span class="display-value" data-category-id="${item_field.category}">${categoryName}</span></td>
                                            <td>
                                                <button type="button" class="csm-edit-item csm-button csm-edit-button" data-item-id="${item_field.item_id}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="csm-remove-item csm-button csm-remove-button" data-item-id="${item_field.item_id}">
                                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                </button>
                                            </td>
                                        </tr>`;
                                    
                                    $( ".csm-item-table table tbody" ).prepend( html ).change();

                                    let categories = $( "#csm-item-expense-modal-form" ).data( "categories" );

                                    if ( typeof categories === "string" ) {

                                        categories = JSON.parse( categories.replace( /&quot;/g, '"' ) );
                                    }
                                    let categoryExists = categories.some( category => category.id == item_field.category );

                                    if ( !categoryExists ) {
                                        categories.push( {
                                            id: item_field.category,
                                            item_category: item_field.category_name
                                        } );

                                        $( "#csm-item-expense-modal-form" ).data( "categories", JSON.stringify( categories ) ).attr( "data-categories", JSON.stringify( categories ) );
                                    }
                                } );
                            } else {
                                $( ".csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                                $( ".csm-update-items" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            }
                        },
                        error: function ( xhr, status, error ) {
                            $( ".loader-message" ).hide().change();
                            $( ".csm-update-items" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            $( '#csm_save_items' ).html( `<span class="dashicons dashicons-cloud-upload"></span>${CSM_INVENTORY_save_text}` );
                            console.error( CSM_INVENTORY.ajax_request_failed , status, error );
                            $( ".csm-error-message" )
                                .html( CSM_INVENTORY.ajax_request_failed )
                                .slideDown();
                        },
                    }); 
                } ); 
            },

            /**
             * Remove record from item table
             */
            removeInventoryItems: function() {

                $( document ).on( "click", ".csm-remove-items", function () {
                    let removeButton = $( this );
                
                    let confirmDelete = confirm( CSM_INVENTORY.delete_record_message );
                    if ( !confirmDelete ) {
                        return;
                    }
                
                    let itemId = removeButton.data( "item-id" );
                
                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> ${CSM_INVENTORY.loader_delete_message}</div>`
                    ).show().change();
                
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        type: "POST",
                        data: {
                            action: "delete_item_record",
                            item_id: itemId,
                            nonce: CSM_INVENTORY.delete_item_nonce,
                        },
                        success: function ( response ) {
                            $( ".loader-message" ).hide().change();
                
                            if ( response.success ) {

                                let row = removeButton.closest( "tr" );

                                if ( $( ".csm-item-table" ).is( ":visible" ) ) {
                                    row.remove();
                                }
                                
                                if ( $( ".csm-item-table table tbody tr" ).not( ".no-record-tr" ).length === 0 ) {
                                    
                                    $( ".csm-item-table table tbody tr.no-record-tr" ).show().change();
                                } else {

                                    $( ".csm-item-table table tbody tr.no-record-tr" ).hide().change();
                                }
                        
                                row.remove();

                                $( "#csm-item-expense-modal-form #csm-message-text" ).html( CSM_INVENTORY.success_delete_message );
                                $( "#csm-item-expense-modal-form #csm-message" ).slideDown();
                                $( ".csm-error-message" ).hide().change();
                            } else {
                                console.error( response.data.message );
                                $( ".csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                            }
                        },
                        error: function ( xhr, status, error ) {
                            $( ".loader-message" ).hide().change();
                            console.error( status + ": " + error );
                            $( ".csm-error-message" )
                                .html( CSM_INVENTORY.error_delete_message )
                                .slideDown();
                
                            setTimeout( function () {
                                $( ".csm-error-message" ).slideUp();
                            }, 9000 );
                        },
                    });
                });
            },

            /**
             * Update record from item table
             */
            updateInventoryItems: function() {

                $( document ).on( "click", ".csm-edit-item", function () {
                    let row = $( this ).closest( "tr" );
            
                    let itemId = $( this ).data( "item-id" );
                    let itemName = row.find( ".display-value:eq(0)" ).text().trim();
                    let categoryId = row.find( ".display-value:eq(1)" ).data( "category-id" );
                    let categories = $( "#csm-item-expense-modal-form" ).data( "categories" );
                    if ( typeof categories === "string" ) {

                        categories = JSON.parse( categories.replace( /&quot;/g, '"' ) );
                    }

                    let categoryOptions = categories.map( cat => {
                        let selected = cat.id == categoryId ? "selected" : "";
                        return `<option value="${cat.id}" ${selected}>${cat.item_category}</option>`;
                    } ).join( "" );

                    row.html( `
                        <td>
                            <div class="csm-form-control">
                                <input type="text" class="items_name" id="items_name" name="items_name" value="${itemName}">
                            </div>
                        </td>
                        <td>
                            <div class="csm-form-control">
                                <select class="item_category" id="item_category" name="item_category">
                                    <option value="" disabled> ${CSM_INVENTORY.select_category_text} </option>
                                    ${categoryOptions}
                                    <option value="other"> ${CSM_INVENTORY.other_text} </option>
                                </select>
                                <input type="text" id="custom_item_category_name" name="custom_item_category_name" class="custom_item_category_name" placeholder="Add New Category" disabled >
                            </div>
                        </td>
                        <td>
                            <button type="button" class="csm-update-items csm-button csm-save-button" data-item-id="${itemId}">
                                <span class="dashicons dashicons-cloud-upload" aria-hidden="true"></span>
                            </button>
                            <button type="button" class="csm-remove-items csm-button csm-remove-button" data-item-id="${itemId}">
                                <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                            </button>
                        </td>
                    ` );
                } );

                $( document ).on( 'click', '.csm-update-items', function() {

                    $( ".csm-update-items" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    $( "#csm_save_items" ).prop( "disabled", true ).addClass( "csm-disabled" );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    let row = $( this ).closest( "tr" );
                    
                    let itemId = $( this ).data( "item-id" );
                    let itemName = row.find( "#items_name" ).val();
                    let category = row.find( "#item_category" ).val();
                    let customCategory = row.find( "#custom_item_category_name" ).val();

                    $( ".loader-message" ).html(
                        `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_INVENTORY.update_message}</div>`
                    ).show().change();

                    $.ajax( {
                        url: CSM_INVENTORY.ajaxUrl,
                        type: 'POST',
                        data: {
                            action:'update_item_record',
                            item_id: itemId,
                            item_name: itemName,
                            category: category,
                            custom_category: customCategory,
                            outlet_id: outletId,
                            nonce: CSM_INVENTORY.update_item_nonce
                        },
                        success: function ( response ) {
                            if ( response.success ) {
                                $( ".loader-message" ).hide().change();
                                let itemData = response.data.item_data;
                
                                row.html( `
                                    <td class="display-value">${itemData.item_name}</td>
                                    <td class="display-value" data-category-id="${itemData.category}">${itemData.category_name}</td>
                                    <td>
                                        <button type="button" class="csm-edit-item csm-button csm-edit-button" data-item-id="${itemId}">
                                            <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                        </button>
                                        <button type="button" class="csm-remove-items csm-button csm-remove-button" data-item-id="${itemId}">
                                            <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                        </button>
                                    </td>
                                ` );

                                let categories = $( "#csm-item-expense-modal-form" ).data( "categories" );

                                if ( typeof categories === "string" ) {

                                    categories = JSON.parse( categories.replace( /&quot;/g, '"' ) );
                                }
                                let categoryExists = categories.some( category => category.id == itemData.category );

                                if ( !categoryExists ) {
                                    categories.push( {
                                        id: itemData.category,
                                        item_category: itemData.category_name
                                    } );

                                    $( "#csm-item-expense-modal-form" ).data( "categories", JSON.stringify( categories ) ).attr( "data-categories", JSON.stringify( categories ) );
                                }
                
                                $( "#csm-item-expense-modal-form #csm-message-text" ).html( response.data.message );
                                $( "#csm-item-expense-modal-form #csm-message" ).slideDown();
                                $( ".csm-error-message" ).hide().change();
                            } else {
                                $( ".csm-update-items" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                $( ".loader-message" ).hide();  
                                $( ".csm-error-message" ).html( response.data ).slideDown();
                            }
                        },
                        error: function( xhr, status, error ) {
                            $( ".csm-update-items" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            console.error( CSM_INVENTORY.error_update_message , status, error );
                        }
                    });
                });
            },

            /**
             * Search item names in the item popup
             */
            searchInventoryItems: function() {
                $( document ).on( "click", ".csm-item-expense-search-btn", function ( e ) {

                    e.preventDefault();
                    $( ".csm-item-expense-search-btn" ).prop( "disabled", true );
                    $( this ).find( '.search-icon' ).hide().change();
                    $( this ).find( '.csm-loader-icon' ).show().change();

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let searchValue = $( '#csm-item-expense-search-input' ).val().trim();
            
                    let requestData = {
                        action: 'get_search_item_data',
                        outlet_id: outletId,
                        nonce: CSM_INVENTORY.item_search_nonce,
                        search_value: searchValue,
                    };

                    $( ".csm-item-expense-search-btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_INVENTORY.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-item-expense-search-btn" ).prop( "disabled", false ).change();
                            $( ".csm-item-expense-search-btn" ).find( '.csm-loader-icon' ).hide().change();
                            $( ".csm-item-expense-search-btn" ).find( '.search-icon' ).show().change();

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-item-table table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {

                                    let filterRecords = `
                                        <tr>
                                            <td><span class="display-value">${records.item_name}</span></td>
                                            <td><span class="display-value" data-category-id="${records.category}">${records.item_category}</span></td>
                                            <td>
                                                <button type="button" class="csm-edit-item csm-button csm-edit-button" data-item-id="${records.id}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="csm-remove-item csm-button csm-remove-button" data-item-id="${records.id}">
                                                    <span class="dashicons dashicons-trash" aria-hidden="true"></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                                    $( ".csm-item-table table tbody" ).append( filterRecords ).change();
                                });

                            } else {
                                $( ".csm-item-expense-search-btn" ).prop( "disabled", false ).change();
                                $( '.csm-item-expense-search-btn' ).find( '.search-icon' ).show().change();
                                $( '.csm-item-expense-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( ".csm-item-table table tbody" ).empty().html( '<tr><td colspan="8">' + CSM_INVENTORY.no_record_message +'</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-item-expense-search-btn" ).prop( "disabled", false ).change();
                            $( '.csm-item-expense-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-item-expense-search-btn' ).find( '.search-icon' ).show().change();
                            console.error( CSM_INVENTORY.ajax_error_message );
                        }
                    });
                });
            },
        }
      CSM_Inventory.init();
    });
})( jQuery );
  