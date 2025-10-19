(function( $ ) { 'use strict';
    $( document ).ready( function() {
        
        let CSM_Sale = {
            init: function() {
                this.disabledInput();
                this.calculation();
                this.saleModalBox();
                this.saleHideModalBox();
                this.createTable();
                this.displaySales();
                this.displayInventory();
                this.insertSale();
                this.updateSale();
                this.paginationButtons();
                this.searchSale();
                this.filterSale();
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

            calculation: function() {

                $( document ).on( 'input', '.no_of_sale', function() {   
                    
                    let noOfSale = $( this ).val();
                    
                    let itemPrice = $( this ).closest( '.csm-sale-inputs' ).find( '.item_price' ).val() || $(this ).closest( '.sale-item' ).find( '.item_price' ).val();
                    
                    if ( itemPrice && noOfSale ) {
                        let totalPrice = ( noOfSale * parseFloat( itemPrice ) ).toFixed( 2 );
                        $( this ).closest( '.csm-sale-inputs' ).find( '.item_total_price' ).val( totalPrice );
                        $( this ).closest( '.sale-item' ).find( '.item_total_price' ).val( totalPrice );
                    }
                });
                
                
            },

            /**
             * Modal Box
             */
            saleModalBox: function() {
                
                $( document ).on( 'click', '.csm-edit-sale', function( e ) {

                    e.preventDefault();

                    let self = $( this );

                    $( '.csm-error-message,.csm-success-message' ).hide().change();

                    if( self.hasClass( 'csm-edit-sale' ) ) {

                        CSM_Sale.compileSaleRecords( self );
                        $( '#csm-sale-modal-form h1' ).text( CSM_SALE.update_heading ).change();
                        $( '#update_sale' ).text( CSM_SALE.update ).change();
                        $( '#csm-sale-modal-form' ).data( 'mode', 'update' );
                    }
                    $( '#csm-sale-modal' ).show().change();
                    
                });
            
                $( document ).on( 'click', '.csm-view-sale', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );
                    $( '#csm-sale-modal' ).hide().change();
                    $( '#csm-sale-inventory-modal' ).hide().change();
                    $( '#csm-view-sale-modal' ).show().change();
                });

                $( document ).on( 'click', '.csm-inventory-sale', function( e ) {
                    
                    e.preventDefault();

                    let self = $( this );
                    $( '#csm-sale-modal' ).hide().change();
                    $( '#csm-view-sale-modal' ).hide().change();
                    $( '#csm-sale-inventory-modal' ).show().change();
                });
            },  
            
            /**
             * Hide modal box
             */
            saleHideModalBox: function () {

                $( document ).on( "click", "#csm-sale-close-btn", function () {
                    $( "#csm-sale-modal" ).hide().change();
                } );

                $( document ).on( "click", "#csm-sale-inventory-close-btn", function () {
                    $( '#csm-sale-inventory-modal' ).hide().change();
                } );

                $( document ).on( "click", "#csm-view-sale-close-btn", function () {
                    $( "#csm-view-sale-modal" ).hide().change();
                } );

                $( document ).on( 'click', '#csm-message-close', function() {
                    $( '#csm-message' ).slideUp();
                    $( '#csm-error-message' ).slideUp();
                });

                /**
                 * Applying select2-js
                 */
                $( '#csm-menu-filter' ).select2();
            },

            /**
             * Creating Table if not exist
             */
            createTable: function() {
                
                $( '.create-tables-link' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    if ( !confirm( CSM_SALE.confirmation_text ) ) {
                        return; 
                    }
                    
                    let $this = $( this );
                    $this.prop( 'disabled', true ).text( CSM_SALE.processing );

                    let action = $( this ).data( 'action' );
                    let tables = $( this ).data( 'tables' );
            
                    $.ajax({
                        url: CSM_SALE.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: action,
                            tables: JSON.stringify(tables),
                            nonce: CSM_SALE.create_table_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.csm-para-content' ).html( response.data ).show().change();
                                $( '.csm-para' ).hide().change();
                            } else {
                                alert( CSM_SALE.error_text + ': ' + response.data.message );
                                $this.prop( 'disabled', false ).text( CSM_SALE.create_table ).change();
                            }
                        }
                    });
                });
            },

            /**
             * Displaying sales records for the menu items with profit
             */
            renderSales: function( salesData, self ) {

                let parentRow = self.closest( 'tr' );
                let saleData = {
                    date: parentRow.find( 'td:nth-child(1) .display-value' ).text().trim(),
                    totalSale: parseInt( parentRow.find( 'td:nth-child(2) .display-value' ).text().trim(), 10 ),
                    totalPrice: parseFloat( parentRow.find( 'td:nth-child(3) .display-value' ).text().trim() ),
                    totalExpense: parseFloat( parentRow.find( 'td:nth-child(4) .display-value' ).text().trim() )
                };
                
                saleData.totalProfit = ( saleData.totalPrice - saleData.totalExpense ).toFixed( 2 );
            
                let saleList = $( '#sale-list' );
                saleList.empty();
            
                $( '#csm-view-sale-modal h2' ).html( saleData.date );
                if ( salesData ) {
                    let saleArray = salesData.split( ';' ).filter( item => item.trim() !== '' );
            
                    saleArray.forEach( function( data ) {
                        let details = data.split( '&' );
            
                        let foodName = details.find( item => item.includes( 'food_item' ) ).split( ':' )[1];
                        let foodItemPrice = parseFloat( details.find( item => item.includes( 'food_item_price' ) ).split( ':' )[1] );
                        let itemSale = parseInt( details.find( item => item.includes( 'item_sale') ).split( ':' )[1], 10 );
                        let itemPrice = parseFloat( details.find( item => item.includes( 'item_total_price' ) ).split( ':' )[1] );
            
                        let row = `
                            <tr>
                                <td>${foodName.trim()}</td>
                                <td>${itemSale}</td>
                                <td>${itemPrice.toFixed(2)}</td>
                                <td> -- </td>
                            </tr>`;
                        saleList.append( row );
                    });
            
                    let calculateRow = `
                        <tr>
                            <td><strong>${CSM_SALE.total_text}</strong></td>
                            <td><strong>${saleData.totalSale}</strong></td>
                            <td><strong>${CSM_SALE.rs_text}${saleData.totalPrice.toFixed(2)}</strong></td>
                            <td><strong>${CSM_SALE.rs_text}${saleData.totalProfit}</strong></td>
                        </tr>`;
                    saleList.append( calculateRow );
                } else {
                    saleList.append( `<tr><td colspan='4'>${CSM_SALE.no_record_message}</td></tr>` );
                }
            },            

            /**
             * Fetching sales records in the view modal box
             */
            displaySales: function() {
                
                $( '.csm-view-sale' ).on( 'click', function() {
                    let salesData = $( this ).closest( 'td' ).data( 'sale-meta' );
                    let self = $( this );
                    $( '#csm-view-sale-modal' ).show().change();
                    CSM_Sale.renderSales( salesData, self );
                   
                });
            }, 

            renderInventory: function( self ) {

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );

                let parentRow = self.closest( 'tr' );
                let inventoryData = {
                    date: parentRow.find( 'td:nth-child(1)' ).text().trim(),
                };

                $( '.ingredient-section .ingredient-table tbody, .summary-table tbody' ).html( `
                    <tr>
                        <td colspan="100%">${CSM_SALE.fetching_records_text}</td>
                    </tr>
                ` );
                
                $.ajax({
                    url: CSM_SALE.ajaxUrl,
                    method: 'POST',
                    data: {
                        action: 'get_inventory_details',
                        outlet_id: outletId,
                        date: inventoryData.date,
                        nonce: CSM_SALE.inventory_nonce,
                    },
                    success: function (response) {
                        if (response.success) {
                            let data = response.data;
                    
                            let todayDate = data.today_date;
                            let todayInventory = data.today_inventory;
                            let todayInventoryManagement = data.today_inventory_management;
                            let yesterdayInventory = data.yesterday_inventory;
                            let yesterdayInventoryManagement = data.yesterday_inventory_management;
                            
                            $( '.inventory-section' ).first().find( '.inventory-details' ).html(`
                                <p><strong>Date:</strong> ${yesterdayInventoryManagement[0] ? yesterdayInventoryManagement[0].date : 'N/A'} </p>
                                <p><strong>Total Inventory Cost:</strong> Rs.${yesterdayInventory[0] ? yesterdayInventory[0].total_price : 0 }</p>
                            `);

                            if (yesterdayInventoryManagement && yesterdayInventoryManagement.length > 0) {
                                
                                let yesterdayIngredientDetailsHtml = '';
                                yesterdayInventoryManagement.forEach(item => {
                                    yesterdayIngredientDetailsHtml += `
                                        <tr>
                                            <td>${item.item_name}</td>
                                            <td>${item.current_stock} ${item.current_stock_unit}</td>
                                            <td>${item.remaining_stock}</td>
                                        </tr>
                                    `;
                                });
                    
                                $( '.ingredient-section:first .ingredient-table tbody' ).html(yesterdayIngredientDetailsHtml);
                            } else {
                    
                                $( '.ingredient-section:first .ingredient-table tbody' ).html(`
                                    <tr>
                                        <td colspan="3">${CSM_SALE.no_record_message}</td>
                                    </tr>
                                `);
                            }
                    
                            $( '.inventory-section' ).last().find( '.inventory-details' ).html(`
                                <p><strong>Date:</strong> ${todayDate}</p>
                                <p><strong>Total Inventory Cost:</strong> Rs.${todayInventory[0] ? todayInventory[0].total_price : 0}</p>
                            `);

                            if (todayInventoryManagement && todayInventoryManagement.length > 0) {
                    
                                let todayIngredientDetailsHtml = '';
                                todayInventoryManagement.forEach(item => {
                                    todayIngredientDetailsHtml += `
                                        <tr>
                                            <td>${item.item_name}</td>
                                            <td>${item.previous_stock > 0 ? item.previous_stock + " " + item.previous_stock_unit : 0}</td>
                                            <td>${item.current_stock} ${item.current_stock_unit}</td>
                                            <td>${item.remaining_stock}</td>
                                        </tr>
                                    `;
                                });
                    
                                $( '.ingredient-section:last .ingredient-table tbody' ).html(todayIngredientDetailsHtml);
                            } else {
                    
                                $( '.ingredient-section:last .ingredient-table tbody' ).html(`
                                    <tr>
                                        <td colspan="4">${CSM_SALE.no_record_message}</td>
                                    </tr>
                                `);
                            }
                    
                            if (todayInventoryManagement && todayInventoryManagement.length > 0) {
                                let summaryHtml = '';
                                todayInventoryManagement.forEach(item => {
                                    summaryHtml += `
                                        <tr>
                                            <td>${item.item_name}</td>
                                            <td>${item.remaining_stock}</td>
                                        </tr>
                                    `;
                                });
                    
                                $( '.summary-table tbody' ).html(summaryHtml);
                            } else {
                                $( '.summary-table tbody' ).html(`
                                    <tr>
                                        <td colspan="2">${CSM_SALE.no_record_message}</td>
                                    </tr>
                                `);
                            }

                        } else {
                            $( '.ingredient-section .ingredient-table tbody, .summary-table tbody' ).html( `
                                <tr>
                                    <td colspan="100%">${CSM_SALE.no_record_message}</td>
                                </tr>
                            ` );
                        }
                    },                                                            
                    error: function() {
                        console.error( CSM_SALE.ajax_request_failed );
                        $( ".csm-error-message" )
                            .html( CSM_SALE.ajax_request_failed )
                            .slideDown();
                    },
                });
            },
            
            /**
             * Fetching sales records in the view modal box
             */
            displayInventory: function() {
                
                $( '.csm-inventory-sale' ).on( 'click', function() {
                    let self = $( this );
                    $( '#csm-sale-inventory-modal' ).show().change();
                    CSM_Sale.renderInventory( self );
                   
                });
            }, 

            /**
             * Insert record in vendor table
             */
            insertSale: function() {

                $( document ).on( "click", "#insert_sale", function () {

                    $( this ).find( '.button-text' ).hide().change();
                    $( this ).find( '.csm-loader-icon' ).show().change();

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    let form = $( '#csm-add-sale-container' );
                    let mode = form.data( 'mode' );

                    if ( mode === 'add' ) {

                        $( "#insert_sale" ).prop( "disabled", true ).addClass( "csm-disabled" );
                        let menuItems = [];
                        let totalNoOfSales = 0;
                        let totalPrice = 0;

                        $( ".csm-sale-inputs" ).each( function () {

                            let menuItem = $( this ).find( ".menu_item" ).val();
                            let itemPrice = $( this ).find( ".item_price" ).val();
                            let noOfSale = $( this ).find( ".no_of_sale" ).val();
                            let itemTotalPrice = $( this ).find( ".item_total_price" ).val();

                            if ( menuItem && noOfSale && itemTotalPrice ) {
                                menuItems.push( {
                                    menu_item: menuItem,
                                    item_price: itemPrice,
                                    no_of_sale: noOfSale,
                                    item_total_price: itemTotalPrice,
                                } );

                                totalNoOfSales += parseInt( noOfSale );
                                totalPrice += parseFloat( itemTotalPrice );
                            }
                        });

                        $.ajax({
                            url: CSM_SALE.ajaxUrl,
                            type: "POST",
                            data: {
                                action: "insert_sale",
                                total_sale: totalNoOfSales,
                                total_price: totalPrice,
                                sales: menuItems,
                                outlet_id: outletId,
                                nonce: CSM_SALE.insert_sale_nonce
                            },
                            success: function ( response ) {

                                $( "#insert_sale" ).find( '.button-text' ).show().change();
                                $( "#insert_sale" ).find( '.csm-loader-icon' ).hide().change();
                            
                                if ( response.success ) {

                                    $( "#csm-message-text" ).html( response.data.message );
                                    $( "#csm-message" ).slideDown();

                                    if ( $( ".csm-sale-table table tbody tr.no-record-tr" ).is( ":visible" ) ) {
                                        $( ".csm-sale-table table tbody tr.no-record-tr" ).hide().change();
                                    }
                            
                                    let saleData = response.data.sale_data; 
                                    let saleMetaData = response.data.sale_meta_data;
                                    let metaIds = response.data.meta_ids;
                                    let saleId = response.data.sale_id;

                                    let formattedItems = saleMetaData.map( ( item, index ) => {
                                        return `id:${metaIds[index]}&sale_id:${saleId}&food_item:${item.menu_item}&food_item_price:${item.item_price}&item_sale:${item.no_of_sale}&item_total_price:${item.item_total_price}&;`;
                                    }).join( "" );

                                    let rowHTML = `
                                        <tr>
                                            <td>
                                                <span class="display-value">
                                                   ${saleData.date}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="display-value">${saleData.total_sale}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${saleData.total_price}</span>
                                            </td>
                                            <td>
                                                <span class="display-value">${saleData.total_expense}</span>
                                            </td>
                                            <td data-sale-meta='${formattedItems}'>
                                                <button type="button" class="csm-inventory-sale csm-button csm-view-button" data-sale-id="${saleId}">
                                                    <span class="dashicons dashicons-store" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="csm-view-sale csm-button csm-view-button" data-sale-id="${saleId}">
                                                    <span class="dashicons dashicons-welcome-view-site" aria-hidden="true"></span>
                                                </button>
                                                <button type="button" class="csm-edit-sale csm-button csm-edit-button" data-sale-id="${saleId}">
                                                    <span class="dashicons dashicons-edit" aria-hidden="true"></span>
                                                </button>
                                            </td>
                                        </tr>
                                    `;
                    
                                    $( ".csm-sale-table table tbody" ).append( rowHTML ).change();
                                        
                                    $( '.csm-view-sale' ).on( 'click', function() {
                                        let salesData = $( this ).closest( 'td' ).data( 'sale-meta' );
                                        let self = $( this );
                                        CSM_Sale.renderSales( salesData, self );
                                    });

                                    $( '.csm-inventory-sale' ).on( 'click', function() {
                                        let self = $( this );
                                        CSM_Sale.renderInventory( self );
                                    });
                            
                                    $( "#insert_sale" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            
                                } else {

                                    $( "#csm-error-text" ).html( response.data.message );
                                    $( "#csm-error-message" ).slideDown();
                                    $( "#insert_sale" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                    $( "#insert_sale" ).find( '.button-text' ).show().change();
                                    $( "#insert_sale" ).find( '.csm-loader-icon' ).hide().change();
                                }
                            },                                                      
                            error: function ( xhr, status, error ) {
                                $( "#insert_sale" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                                $( "#insert_sale" ).find( '.button-text' ).show().change();
                                $( "#insert_sale" ).find( '.csm-loader-icon' ).hide().change();
                                console.error( CSM_SALE.ajax_request_failed , status, error );
                                $( ".csm-error-message" )
                                    .html( CSM_SALE.ajax_request_failed )
                                    .slideDown();
                            },
                        });
                    }
                });

                /**
                 * Clear Input Fields 
                 */
                $( document ).on( "click", "#add_sale", function () {
                    $( "#insert_sale" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                    $( ".csm-success-message, .csm-error-message" ).html( " " ).hide().change();
                    CSM_Sale.resetData();
                });
            },

            /**
             * Update record from sale table
             */
            updateSale: function() {
                
                $( '#update_sale' ).on( 'click', function() {
                    
                    let form = $( '#csm-sale-modal-form' );
                    let mode = form.data( 'mode' );
                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );

                    
                    if ( mode === 'update' ) {
                        $( "#update_sale" ).prop( "disabled", true ).addClass( "csm-disabled" );
                        
                        let saleIds = form.data( 'sale-id' );
                        let updatedRow = $( `button[data-sale-id='${saleIds}']` ).closest( 'tr' );
                        let date = updatedRow.find( 'td:nth-child(1)' ).text().trim();
                        let menuItems = [];
                        let totalNoOfSales = 0;
                        let totalPrice = 0;

                        $( "#csm-sale-modal-form .csm-sale-inputs" ).each( function ( index ) {

                            let menuItem = $( this ).find( ".menu_item" ).val();
                            let meta_id = $( this ).data( 'meta-id' );
                            let itemPrice = parseInt( $( this ).find( ".item_price" ).val() );
                            let noOfSale = parseInt( $( this ).find( ".no_of_sale" ).val() );
                            const itemTotalPrice = parseFloat ( $( this ).find( ".item_total_price" ).val() ) || 0;
                            
                            
                            if ( menuItem && noOfSale > 0 && itemTotalPrice > 0 ) {
                                menuItems.push( {
                                    meta_id: meta_id,
                                    menu_item: menuItem,
                                    item_price: itemPrice,
                                    no_of_sale: noOfSale,
                                    item_total_price: itemTotalPrice.toFixed(2),
                                } );
                                
                                totalNoOfSales += noOfSale;
                                totalPrice += itemTotalPrice;
                            }
                        });

                        $( ".loader-message" ).html(
                            `<div class="csm-error-log"><span class="dashicons dashicons-image-rotate"></span> ${CSM_SALE.update_message}</div>`
                        ).change();
                    
                        $.ajax({
                            url: CSM_SALE.ajaxUrl,
                            type: 'POST',
                            data: {
                                action:'update_sale_record',
                                sale_id: saleIds,
                                total_sale: totalNoOfSales,
                                total_price: totalPrice,
                                total_expense: 10,
                                sales: menuItems,
                                date: date,
                                outlet_id: outletId,
                                nonce: CSM_SALE.update_sale_nonce
                            },
                            success: function( response ) {
                                if ( response.success ) {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-success-message' ).html( response.data.message ).slideDown();
                            
                                    let sale_data = response.data.sale_data;
                                    let saleMetaData = response.data.sale_meta_data;
                                    let metaIds = response.data.meta_ids;

                                    if (metaIds === undefined || metaIds === 0 || metaIds.length === 0) {
                                        metaIds = 0;
                                    }

                                    let updatedRow = $( `button[data-sale-id='${saleIds}']` ).closest( 'tr' );
                                    updatedRow.find( 'td:nth-child(2) .display-value' ).text( sale_data.total_sale );
                                    updatedRow.find( 'td:nth-child(3) .display-value' ).text( sale_data.total_price );
                                    updatedRow.find( 'td:nth-child(4) .display-value' ).text( sale_data.total_expense );

                                    let formattedItems = saleMetaData.map( ( item, index ) => {
                                        return `id:${metaIds[index] || item.meta_id }&sale_id:${saleIds}&food_item:${item.menu_item}&food_item_price:${item.item_price}&item_sale:${item.no_of_sale}&item_total_price:${item.item_total_price}&;`;
                                    }).join( "" );

                                    updatedRow.find( 'td[data-sale-meta]' ).attr( 'data-sale-meta', formattedItems ).data( 'sale-meta', formattedItems );
                                    
                                    $( "#update_sale" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                            
                                } else {
                                    $( '.loader-message' ).hide().change();
                                    $( '.csm-error-message' ).html( response.data ).slideDown();
                                    $( "#update_sale" ).prop( "disabled", false  ).removeClass( "csm-disabled" );
                                }
                            },
                            error: function( xhr, status, error ) {
                                console.error( CSM_SALE.error_update_message , status, error );
                            }
                        });
                    }
                });
            },

            /**
             * Compiling all the menu records from the parent tr and populate in the edit popup according to menu id
             */
            compileSaleRecords: function ( self ) {

                let parentRow = self.closest( 'tr' );
                let salesData = {
                    sale: parentRow.find( 'td:nth-child(5)' ).data( 'sale-meta' ),
                    id: self.data( 'sale-id' ),
                };
            
                let saleArray = salesData.sale.split( ';' ).filter( item => item.trim() !== '' );
                let salesMap = {};
            
                saleArray.forEach( ( saleItem ) => {

                    let details = saleItem.split( '&' ).reduce( ( acc, pair ) => {
                        let [key, value] = pair.split( ':' );
                        if ( key && value ) acc[key.trim()] = value.trim();
                        return acc;
                    }, {} );

                    if ( details.food_item ) {
                        salesMap[details.food_item] = details;
                    }
                });
                
                
                $( '#csm-sale-modal-form .csm-sale-inputs' ).each( function () {
                    
                    let foodName = $( this ).find( '.menu_item' ).val();
                    let itemData = salesMap[foodName] || {
                        food_item_price: $( this ).find( '.item_price' ).val(),
                        item_sale: 0,
                        item_total_price: 0,
                    };
                    
                    $( this ).data( 'meta-id' , itemData.id );
                    $( this ).attr( 'data-meta-id' , itemData.id );
            
                    $( this ).find( '.item_price' ).val( itemData.food_item_price );
                    $( this ).find( '.no_of_sale' ).val( itemData.item_sale );
                    $( this ).find( '.item_total_price' ).val( itemData.item_total_price );
                } );
            
                $( '#csm-sale-modal-form' ).data( 'sale-id', salesData.id );
                $( '#csm-sale-modal-form input, #csm-sale-modal-form select' ).change();
            },

            /**
             * Pagination Buttons
             */
            paginationButtons: function() {

                $( document ).on( "click", ".pagination-btn, #go-to-page", function() {
                    $( '.pagination' ).find( '.dashicons-image-rotate' ).show().change();
                    let page = $( this ).attr( "id" ) === "first" ? 1 : $( this ).attr( "data-page" ) || parseInt($( "#page-input" ).val() );
                    
                    if ( !page || page < 1 ) return;
                    
                    CSM_Sale.pagination( page );
                });
            },

            /**
             * Pagination work after click event
             */
            pagination: function( page ) {
    
                page = Math.max( page, 1 );

                let urlParams = new URLSearchParams( window.location.search );
                let outletId = urlParams.get( 'outlet' );
                
                let searchValue = $( '#csm-sale-search-input' ).val().trim();

                let requestData = {
                    action: 'load_paginated_sale_records',
                    outlet_id: outletId,
                    nonce: CSM_SALE.sale_data_records,
                    current_page: page,
                    search_value: searchValue,
                };

                $( ".csm-sale-filter-btn" ).prop( "disabled", true ).change();
                $( ".csm-sale-search-btn" ).prop( "disabled", true ).change();
        
                $.ajax({
                    url: CSM_SALE.ajaxUrl,
                    method: 'POST',
                    data: requestData,
                    success: function( response ) {
                        $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                        $( '.pagination' ).find( '.dashicons-image-rotate' ).hide().change();
        
                        if ( response.success && response.data.records.length > 0 ) {
                            $( ".csm-sale-table tbody" ).empty();
                            $.each( response.data.records, function( index, record ) {
                                let filterRecords = `
                                    <tr>
                                        <td>
                                            <span class="display-value">
                                                ${record.date}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${record.total_sale}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${record.total_price}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${record.total_expense}
                                            </span>
                                        </td>
                                        <td data-sale-meta="${record.sale_meta}">
                                            <button type="button" class="csm-inventory-sale csm-button csm-view-button" data-sale-id="${record.id}">
                                                <span class="dashicons dashicons-store"></span>
                                            </button>
                                            <button type="button" class="csm-view-sale csm-button csm-view-button" data-sale-id="${record.id}">
                                                <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                            </button>
                                            <button type="button" class="csm-edit-sale csm-button csm-edit-button" data-sale-id="${record.id}">
                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                            </button>
                                        </td>
                                    </tr>
                                `;
                                
                                $( ".csm-sale-table tbody" ).append( filterRecords );
                            });

                            $( '.csm-view-sale' ).on( 'click', function() {
                                let salesData = $( this ).closest( 'td' ).data( 'sale-meta' );
                                let self = $( this );
                                CSM_Sale.renderSales( salesData, self );
                            });

                                $( '.csm-inventory-sale' ).on( 'click', function() {
                                let self = $( this );
                                CSM_Sale.renderInventory( self );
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
                            $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-table tbody" ).html( '<tr><td colspan="7">No records found.</td></tr>' );
                        }
                    },
                    error: function() {
                        $( '.pagination' ).find( '.dashicons-image-rotate' ).hide().change();
                        $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                        $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                        console.error( 'An error occurred while fetching the filtered data.' );
                    }
                });
            },            
              
            /**
             * Search value filter
             */
            searchSale: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-sale-search-btn", function ( e ) {
                    $( ".csm-sale-search-btn" ).prop( "disabled", true );
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide().change();
                        $( this ).find( '.csm-loader-icon' ).show().change();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let searchValue = $( '#csm-sale-search-input' ).val().trim();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_sale_filtered_data',
                        outlet_id: outletId,
                        current_page: currentPage,
                        nonce: CSM_SALE.search_nonce,
                        search_value: searchValue,
                    };

                    $( ".csm-sale-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-sale-search-btn" ).prop( "disabled", true ).change();
                    $( ".pagination-btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_SALE.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-sale-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( '.csm-sale-search-btn' ).find( '.search-icon' ).show().change();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-sale-table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {

                                    let filterRecords = `
                                        <tr>
                                        <td>
                                            <span class="display-value">
                                                ${records.date}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.total_sale}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.total_price}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${records.total_expense}
                                            </span>
                                        </td>
                                        <td data-sale-meta="${records.sale_meta}">
                                            <button type="button" class="csm-inventory-sale csm-button csm-view-button" data-sale-id="${records.id}">
                                                <span class="dashicons dashicons-store"></span>
                                            </button>
                                            <button type="button" class="csm-view-sale csm-button csm-view-button" data-sale-id="${records.id}">
                                                <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                            </button>
                                            <button type="button" class="csm-edit-sale csm-button csm-edit-button" data-sale-id="${records.id}">
                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                            </button>
                                        </td>
                                    </tr>
                                    `;
                                    $( ".csm-sale-table tbody" ).append( filterRecords );
                                });

                                $( '.csm-view-sale' ).on( 'click', function() {
                                    let salesData = $( this ).closest( 'td' ).data( 'sale-meta' );
                                    let self = $( this );
                                    CSM_Sale.renderSales( salesData, self );
                                });

                                $( '.csm-inventory-sale' ).on( 'click', function() {
                                    let self = $( this );
                                    CSM_Sale.renderInventory( self );
                                });
                                
                            } else {
                                $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                                $( ".pagination-btn" ).prop( "disabled", false ).change();
                                $( ".csm-sale-table tbody" ).html( '<tr><td colspan="7">No records found.</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();
                            $( '.csm-sale-search-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-sale-search-btn' ).find( '.search-icon' ).show().change();
                            console.error( 'An error occurred while fetching the filtered data.' );
                        }
                    });
                });
            },
            
            /**
             * Fetching records on filter & pagination working
             */
            filterSale: function() {

                let isPagination = false;

                $( document ).on( "click", ".csm-sale-filter-btn", function ( e ) {
                    $( ".csm-sale-filter-btn" ).prop( "disabled", true );
                    e.preventDefault();
            
                    if ( !isPagination ) {
                        $( this ).find( '.search-icon' ).hide().change();
                        $( this ).find( '.csm-loader-icon' ).show().change();
                    }

                    let urlParams = new URLSearchParams( window.location.search );
                    let outletId = urlParams.get( 'outlet' );
                    
                    let periodFilter = $( '#csm-period-filter' ).val();
                    let startDate = $( '#start_date' ).val();
                    let endDate = $( '#end_date' ).val();

                    let currentPage = $( this ).data( 'page' ) || 1;
            
                    let requestData = {
                        action: 'get_sale_filtered_data',
                        period_filter: periodFilter,
                        start_date: startDate,
                        end_date: endDate,
                        outlet_id: outletId,
                        nonce: CSM_SALE.filter_nonce,
                        current_page: currentPage 
                    };

                    $( ".csm-sale-filter-btn" ).prop( "disabled", true ).change();
                    $( ".csm-sale-search-btn" ).prop( "disabled", true ).change();
                    $( ".pagination-btn" ).prop( "disabled", true ).change();
            
                    $.ajax({
                        url: CSM_SALE.ajaxUrl,
                        method: 'POST',
                        data: requestData,
                        success: function( response ) {

                            $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();

                            if ( !isPagination ) {
                                $( '.csm-sale-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                                $( '.csm-sale-filter-btn' ).find( '.search-icon' ).show().change();
                            }

                            if ( response.success && response.data.records.length > 0 ) {

                                $( ".csm-sale-table tbody" ).empty();
                                $.each( response.data.records, function( index, records ) {

                                    let filterRecords = `
                                        <tr>
                                        <td>
                                            <span class="display-value">
                                                ${records.date}
                                            </span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.total_sale}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">${records.total_price}</span>
                                        </td>
                                        <td>
                                            <span class="display-value">
                                                ${records.total_expense}
                                            </span>
                                        </td>
                                        <td data-sale-meta="${records.sale_meta}">
                                            <button type="button" class="csm-inventory-sale csm-button csm-view-button" data-sale-id="${records.id}">
                                                <span class="dashicons dashicons-store"></span>
                                            </button>
                                            <button type="button" class="csm-view-sale csm-button csm-view-button" data-sale-id="${records.id}">
                                                <span class='dashicons dashicons-welcome-view-site' aria-hidden='true'></span>
                                            </button>
                                            <button type="button" class="csm-edit-sale csm-button csm-edit-button" data-sale-id="${records.id}">
                                                <span class='dashicons dashicons-edit' aria-hidden='true'></span>
                                            </button>
                                        </td>
                                    </tr>
                                    `;
                                    $( ".csm-sale-table tbody" ).append( filterRecords );
                                });

                                $( '.csm-view-sale' ).on( 'click', function() {
                                    let salesData = $( this ).closest( 'td' ).data( 'sale-meta' );
                                    let self = $( this );
                                    CSM_Sale.renderSales( salesData, self );
                                });

                                $( '.csm-inventory-sale' ).on( 'click', function() {
                                    let self = $( this );
                                    CSM_Sale.renderInventory( self );
                                });
                                
                            } else {
                                $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                                $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                                $( ".pagination-btn" ).prop( "disabled", false ).change();
                                $( ".csm-sale-table tbody" ).html( '<tr><td colspan="7">No records found.</td></tr>' );
                            }
                        },
                        error: function() {
                            $( ".csm-sale-filter-btn" ).prop( "disabled", false ).change();
                            $( ".csm-sale-search-btn" ).prop( "disabled", false ).change();
                            $( ".pagination-btn" ).prop( "disabled", false ).change();
                            $( '.csm-sale-filter-btn' ).find( '.csm-loader-icon' ).hide().change();
                            $( '.csm-sale-filter-btn' ).find( '.search-icon' ).show().change();
                            console.error( 'An error occurred while fetching the filtered data.' );
                        }
                    });
                });

                $( document ).on( "click", "#csm-clear-filters-btn", function ( e ) {
                    let tagFilter = $( '#csm-period-filter' ).val( "all_period" );
                    $( ".csm-sale-filter-btn" ).click();
                });
            },     
        };
        CSM_Sale.init();
    });
})( jQuery );







