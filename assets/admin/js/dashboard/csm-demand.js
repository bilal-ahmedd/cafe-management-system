(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CafeSultanManagment = {
            init: function() {
                
                this.demandModalBox();
                this.modalboxCalculation();
                this.filterDemandRecords();
                this.fetchDemandRecords();
                this.insertDemand();
                this.removeDemandRecord();
                this.updateDemand();
            },

            demandModalBox : function() {
                /**
                 * Demand Insert ModalBox Open & Close Button
                 */
                $( ".csm-add-demand" ).click( function ( e ) {
                    e.preventDefault();
                    $('#csm-demand-modal').show();
                    $('#csm-demand-modal-form').show();
                });

                $( '#csm-demand-close-btn' ).click( function() {
                    $('#csm-demand-modal').hide();
                    $( '.csm-success-message' ).slideUp();
                });

                /**
                 * Demand Update ModalBox Open & Close Button
                 */
                $( document ).on( "click", ".csm-edit-demand", function() {
                    $( "#csm-update-demand-modal" ).show();
                    $( "#csm-update-demand-modal-form" ).show();
                });
                
                $( '#csm-update-demand-close-btn' ).click( function() {
                    $('#csm-update-demand-modal').hide();
                    $( '.csm-success-message' ).slideUp();
                });
            },

            /**
             * Demand Modalboxes
             * Calculations
             */
            modalboxCalculation : function() {

                $( '#demand_today_sell, #demand_chicken, #demand_ketchup, #demand_mayo, #demand_iceberg, #demand-unit, #demand-ketchup-unit, #demand-mayo-unit, #demand-iceberg-unit' ).on( 'input change', function() {
                    let row = $( this ).closest( '#csm-demand-modal-form' );
                    
                    let todaySell = parseFloat( row.find( "[name='demand_today_sell']" ).val() ) || 0;
                    
                    let chickenUnit = row.find( "[name='demand_unit']" ).val();
                    let chickenPerPieceUnit = parseFloat( row.find( "[name='demand_chicken']" ).val() ) || 0;
                    
                    let ketchupUnit = row.find( "[name='demand_ketchup_unit']" ).val();
                    let ketchupPerPieceUnit = parseFloat( row.find("[name='demand_ketchup']" ).val() ) || 0;
                    
                    let mayoUnit = row.find( "[name='demand_mayo_unit']" ).val();
                    let mayoPerPieceUnit = parseFloat( row.find( "[name='demand_mayo']" ).val() ) || 0;
                    
                    let icebergUnit = row.find( "[name='demand_iceberg_unit']" ).val();
                    let icebergPerPieceUnit = parseFloat( row.find( "[name='demand_iceberg']" ).val() ) || 0;
                
                    let chickentotalprice = 0;
                    let ketchuptotalprice = 0;
                    let mayototalprice = 0;
                    let icebergtotalprice = 0;
                
                    if ( chickenUnit === 'kg' ) {
                        chickentotalprice = todaySell * chickenPerPieceUnit;
                    } else if ( chickenUnit === 'gm' ) {
                        chickentotalprice = ( todaySell / 1000 ) * chickenPerPieceUnit;
                    }
                
                    if ( ketchupUnit === 'kg' ) {
                        ketchuptotalprice = todaySell * ketchupPerPieceUnit;
                    } else if ( ketchupUnit === 'gm' ) {
                        ketchuptotalprice = ( todaySell / 1000 ) * ketchupPerPieceUnit;
                    }
                
                    if (mayoUnit === 'kg') {
                        mayototalprice = todaySell * mayoPerPieceUnit;
                    } else if (mayoUnit === 'gm') {
                        mayototalprice = ( todaySell / 1000 ) * mayoPerPieceUnit;
                    }
                
                    if ( icebergUnit === 'kg' ) {
                        icebergtotalprice = todaySell * icebergPerPieceUnit;
                    } else if ( icebergUnit === 'gm' ) {
                        icebergtotalprice = ( todaySell / 1000 ) * icebergPerPieceUnit;
                    }
                
                    row.find( "[name='demand_total_chicken']" ).val( chickentotalprice.toFixed(2) );
                    row.find( "[name='demand_total_ketchup']" ).val( ketchuptotalprice.toFixed(2) );
                    row.find( "[name='demand_total_mayo']" ).val( mayototalprice.toFixed(2) );
                    row.find( "[name='demand_total_iceberg']" ).val( icebergtotalprice.toFixed(2) );
                });
                

                /**
                 * Update Modalbox Calculation
                 */
                $( '#update_demand_today_sell, #update_demand_chicken, #update-demand-unit,     #update_demand_ketchup, #update-demand-ketchup-unit, #update_demand_mayo, #update-demand-mayo-unit, #update_demand_iceberg, #update-demand-iceberg-unit' ).on( 'input change', function() {
                    let row = $( this ).closest( '#csm-update-demand-modal-form' );
                    
                    let todaySell = parseFloat( row.find( "[name='update_demand_today_sell']" ).val() ) || 0;
                
                    /**
                     * Chicken
                     */
                    let chickenUnit = row.find( "[name='update_demand_unit']" ).val();
                    let chickenPerPieceUnit = parseFloat( row.find( "[name='update_demand_chicken']" ).val() ) || 0;
                    let chickentotalprice = 0;
                    if ( chickenUnit === 'kg' ) {
                        chickentotalprice = todaySell * chickenPerPieceUnit;
                    } else if ( chickenUnit === 'gm' ) {
                        chickentotalprice = ( todaySell / 1000 ) * chickenPerPieceUnit;
                    }
                    row.find( "[name='update_demand_total_chicken']" ).val( chickentotalprice.toFixed(2) );
                
                    /**
                     * Ketchup
                     */
                    let ketchupUnit = row.find( "[name='update_demand_ketchup_unit']" ).val();
                    let ketchupPerPieceUnit = parseFloat( row.find( "[name='update_demand_ketchup']" ).val() ) || 0;
                    let ketchuptotalprice = 0;
                    if ( ketchupUnit === 'kg' ) {
                        ketchuptotalprice = todaySell * ketchupPerPieceUnit;
                    } else if ( ketchupUnit === 'gm' ) {
                        ketchuptotalprice = ( todaySell / 1000 ) * ketchupPerPieceUnit;
                    }
                    row.find( "[name='update_demand_total_ketchup']" ).val( ketchuptotalprice.toFixed(2) );
                
                    /**
                     * Mayo
                     */
                    let mayoUnit = row.find( "[name='update_demand_mayo_unit']" ).val();
                    let mayoPerPieceUnit = parseFloat( row.find( "[name='update_demand_mayo']" ).val() ) || 0;
                    let mayototalprice = 0;
                    if ( mayoUnit === 'kg' ) {
                        mayototalprice = todaySell * mayoPerPieceUnit;
                    } else if ( mayoUnit === 'gm' ) {
                        mayototalprice = ( todaySell / 1000 ) * mayoPerPieceUnit;
                    }
                    row.find( "[name='update_demand_total_mayo']" ).val( mayototalprice.toFixed(2) );
                
                    /**
                     * Iceberg
                     */
                    let icebergUnit = row.find( "[name='update_demand_iceberg_unit']" ).val();
                    let icebergPerPieceUnit = parseFloat( row.find( "[name='update_demand_iceberg']" ).val() ) || 0;
                    let icebergtotalprice = 0;
                    if ( icebergUnit === 'kg' ) {
                        icebergtotalprice = todaySell * icebergPerPieceUnit;
                    } else if ( icebergUnit === 'gm' ) {
                        icebergtotalprice = ( todaySell / 1000 ) * icebergPerPieceUnit;
                    }
                    row.find( "[name='update_demand_total_iceberg']" ).val( icebergtotalprice.toFixed(2) );
                });
                

                /**
                 * Applying Selectize in demand Modalbox
                 */
                $( '#food_item' ).selectize({
                    sortField: 'Text',
                })
            },

            /**
             * Filter Records
             */
            filterDemandRecords : function() {
                $( '#date-filter' ).change( function() {
                    var selectedDate = $( this ).val();
            
                    $.ajax({
                        url: ajaxurl, 
                        type: 'POST',
                        data: {
                            action: 'filter_demand_records',
                            date: selectedDate
                        },
                        success: function( response ) {
                            $( 'tbody' ).html( response );
                        },
                        error: function( error ) {
                            console.log( error );
                        }
                    });
                });
            
                $( '#date-filter' ).change();
            },

            /**
             * Fetching Records in the table
             */
            fetchDemandRecords: function() {
                $( "#loader-message" ).html(
                    '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Fetching Records...</div>'
                ).show();
            
                $.ajax({
                    url: ajaxurl,
                    type: 'POST',
                    data: {
                        action: 'fetch_demand_records'
                    },
                    success: function( response ) {
                        $( "#loader-message" ).hide();
            
                        if ( response && Array.isArray( response ) && response.length > 0 ) {

                            $( '.csm-demand-table tbody' ).empty().append( response.join( '' ) );
                        } else {

                            $( '.csm-demand-table tbody' ).html( '<tr class="insert-hide"><td colspan="13">No record found</td></tr>' );
                        }
                    },
                    error: function( xhr, status, error ) {
                        console.error( xhr.responseText );
                    }
                });
            },            

            /**
             * Inserting Record Using Ajax
             */
            insertDemand : function() {

                $( document ).on( "click", "#insert_demand", function () {
                    let food_item = $( "#food_item" ).val();
                    let total_sell_out = $( "#demand_today_sell" ).val();
                    let chickenPerPiece = $( "#demand_chicken" ).val();
                    let chickenPerPieceUnit = $( "#demand-unit" ).val();
                    let ketchupPerPiece = $( "#demand_ketchup" ).val();
                    let ketchupPerPieceUnit = $( "#demand-ketchup-unit" ).val();
                    let mayoPerPiece = $( "#demand_mayo" ).val();
                    let mayoPerPieceUnit = $( "#demand-mayo-unit" ).val();
                    let icebergPerPiece = $( "#demand_iceberg" ).val();
                    let icebergPerPieceUnit = $( "#demand-iceberg-unit" ).val();
                    let totalChicken = $( "#demand_total_chicken" ).val();
                    let totalKetchup = $( "#demand_total_ketchup" ).val();
                    let totalMayo = $( "#demand_total_mayo" ).val();
                    let totalIceberg = $( "#demand_total_iceberg" ).val();
            
                    if ( !food_item || !total_sell_out || !chickenPerPiece || !chickenPerPieceUnit || !totalChicken ) {
                        console.error( "Required fields are missing." );
                        $( ".csm-error-message" ).html( "Required fields are missing." ).slideDown();
                        return;
                    }
            
                    $( ".loader-message" ).html(
                        '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Recording menu...</div>'
                    ).show();
            
                    $.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "insert_dashboard",
                            food_item: food_item,
                            total_sell_out: total_sell_out,
                            chicken_per_piece: chickenPerPiece,
                            chicken_per_piece_unit: chickenPerPieceUnit,
                            total_chicken: totalChicken,
                            ketchup_per_piece: ketchupPerPiece,
                            ketchup_per_piece_unit: ketchupPerPieceUnit,
                            total_ketchup: totalKetchup,
                            mayo_per_piece: mayoPerPiece,
                            mayo_per_piece_unit: mayoPerPieceUnit,
                            total_mayo: totalMayo,
                            iceberg_per_piece: icebergPerPiece,
                            iceberg_per_piece_unit: icebergPerPieceUnit,
                            total_iceberg: totalIceberg
                        },
                        success: function( response ) {
                            $( ".loader-message" ).hide();
                            if ( response.success ) {
                                $( ".csm-success-message" ).html( response.data.message ).slideDown();

                                $( '.csm-demand-table tbody' ).append( response.data.html_row );
                                $( "#insert_demand" ).prop( "disabled", true ).addClass( "csm-disabled" );
                            } else {
                                $( ".csm-error-message" ).html( response.data ).slideDown();
                            }
                        },
                        error: function( xhr, status, error ) {
                            $( ".loader-message" ).hide();
                            console.error( "AJAX request failed:", status, error );
                            $( ".csm-error-message" ).html( "Failed to insert demand record." ).slideDown();
                        }
                    });
                });
            
                $( document ).on( "click", "#add_demand", function() {
                    if ( !$( "#food_item" ).hasClass( 'selectized' ) ) {
                        $( "#food_item" ).selectize();
                    }
            
                    let foodItemSelectize = $( "#food_item" )[0].selectize;
                    foodItemSelectize.clear();
            
                    $( "#demand_today_sell" ).val("");
                    $( "#demand_chicken" ).val("");
                    $( "#demand-unit" ).val("");
                    $( "#demand_total_chicken" ).val("");
                    $( "#demand_ketchup" ).val("");
                    $( "#demand-ketchup-unit" ).val("");
                    $( "#demand_mayo" ).val("");
                    $( "#demand-mayo-unit" ).val("");
                    $( "#demand_iceberg" ).val("");
                    $( "#demand-iceberg-unit" ).val("");
                    $( "#demand_total_chicken" ).val("");
                    $( "#demand_total_ketchup" ).val("");
                    $( "#demand_total_mayo" ).val("");
                    $( "#demand_total_iceberg" ).val("");
            
                    $( "#insert_demand" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                    $( ".csm-success-message" ).slideUp();
                    $( ".csm-error-message" ).slideUp();
                });
            },

            /**
             * Remove record from demand_control table
             */
            removeDemandRecord: function() {
                $( document ).on( "click", ".csm-remove-demand", function () {
                    let removeButton = $( this );
                
                    let confirmDelete = confirm( "Are you sure you want to delete this demand?" );
                    if ( !confirmDelete ) {
                        return;
                    }
                
                    let demandId = removeButton.data( "demand-id" );
                
                    $( "#loader-message" ).html(
                        '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Deleting demand...</div>'
                    ).show();
                
                    $.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "delete_demand_record",
                            demand_id: demandId,
                            nonce: removeEmployeeRecord.delete_demand_nonce,
                        },
                        success: function ( response ) {
                            $( "#loader-message" ).hide();
                
                            if ( response.success ) {
                                console.log( "demand record deleted successfully." );
                                removeButton.closest( "tr" ).remove();
                
                                $( "#csm-success-message" )
                                    .html( "demand record deleted successfully." )
                                    .slideDown();

                            } else {
                                console.error( response.data.message );
                                $( "#csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                            }
                        },
                        error: function ( xhr, status, error ) {
                            $( "#loader-message" ).hide();
                
                            console.error( status + ": " + error );
                            $( "#csm-error-message" )
                                .html( "Failed to delete demand record." )
                                .slideDown();
                        },
                    });
                });
            },

            /**
             * Update Records In the table using ajax
             */
            updateDemand: function() {
                $( document ).on( "click", ".csm-edit-demand", function( e ) {
                    e.preventDefault();

                    let demandId = $( this ).data( "demand-id" );
                    $( '#update_food_item' ).selectize({
                        create: false,
                        sortField: 'text'
                    });

                    $( ".loader-message" ).html(
                        '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Fetching record details...</div>'
                    ).show();

                    $.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "get_demand_record",
                            demand_id: demandId
                        },
                        success: function ( response ) {
                            $( ".loader-message" ).hide();
            
                            if ( response.success ) {
                                let demand = response.data;
                                $( "#update_demand_id" ).val( demand.id );
            
                                var selectize = $( "#update_food_item" )[0].selectize;
                                if ( selectize ) {
                                    let options = selectize.options;
                                    
                                    if ( options[demand.food_item] ) {
                                        selectize.setValue( demand.food_item );
                                    } else {
                                        console.error( "Value not found in Selectize options." );
                                    }
                                } else {
                                    console.error( "Selectize instance not found." );
                                }
                                
                                $( "#update_demand_today_sell" ).val( demand.today_sell_out );
                                $( "#update_demand_chicken" ).val( demand.chicken_per_piece );
                                $( "#update-demand-unit" ).val( demand.chicken_per_piece_unit );
                                $( "#update_demand_total_chicken" ).val( demand.total_chicken );
                                $( "#update_demand_ketchup" ).val( demand.ketchup_per_piece );
                                $( "#update-demand-ketchup-unit" ).val( demand.ketchup_per_piece_unit );
                                $( "#update_demand_total_ketchup" ).val( demand.total_ketchup );
                                $( "#update_demand_mayo" ).val( demand.mayo_per_piece );
                                $( "#update-demand-mayo-unit" ).val( demand.mayo_per_piece_unit );
                                $( "#update_demand_total_mayo" ).val( demand.total_mayo );
                                $( "#update_demand_iceberg" ).val( demand.iceberg_per_piece );
                                $( "#update-demand-iceberg-unit" ).val( demand.iceberg_per_piece_unit );
                                $( "#update_demand_total_iceberg" ).val( demand.total_iceberg );
            
                            } else {
                                console.error( "Failed to fetch demand record:", response.data.message );
                            }
                        },
                        error: function ( xhr, status, error ) {
                            console.error( "Failed to fetch demand record:", status, error );
                        },
                    });
                });
            
                $( document ).on( "click", "#csm-update-demand", function( e ) {
                    e.preventDefault();
                
                    // Collecting form data
                    let demandId = $( "#update_demand_id" ).val();
                    let food_item = $( "#update_food_item" ).val();
                    let today_sell_out = $( "#update_demand_today_sell" ).val();
                    let chicken_per_piece = $( "#update_demand_chicken" ).val();
                    let chicken_per_piece_unit = $( "#update-demand-unit" ).val();
                    let total_chicken = $( "#update_demand_total_chicken" ).val();
                    let ketchup_per_piece = $( "#update_demand_ketchup" ).val();
                    let ketchup_per_piece_unit = $( "#update-demand-ketchup-unit" ).val();
                    let total_ketchup = $( "#update_demand_total_ketchup" ).val();
                    let mayo_per_piece = $( "#update_demand_mayo" ).val();
                    let mayo_per_piece_unit = $( "#update-demand-mayo-unit" ).val();
                    let total_mayo = $( "#update_demand_total_mayo" ).val();
                    let iceberg_per_piece = $( "#update_demand_iceberg" ).val();
                    let iceberg_per_piece_unit = $( "#update-demand-iceberg-unit" ).val();
                    let total_iceberg = $( "#update_demand_total_iceberg" ).val();
                
                    // AJAX request to update demand record
                    $.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "update_demand_record",
                            demand_id: demandId,
                            food_item: food_item,
                            today_sell_out: today_sell_out,
                            chicken_per_piece: chicken_per_piece,
                            chicken_per_piece_unit: chicken_per_piece_unit,
                            total_chicken: total_chicken,
                            ketchup_per_piece: ketchup_per_piece,
                            ketchup_per_piece_unit: ketchup_per_piece_unit,
                            total_ketchup: total_ketchup,
                            mayo_per_piece: mayo_per_piece,
                            mayo_per_piece_unit: mayo_per_piece_unit,
                            total_mayo: total_mayo,
                            iceberg_per_piece: iceberg_per_piece,
                            iceberg_per_piece_unit: iceberg_per_piece_unit,
                            total_iceberg: total_iceberg,
                            nonce: removeEmployeeRecord.update_demand_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                /**
                                 * Updating the table row with new values
                                 */
                                $( `.csm-edit-demand[data-demand-id='${demandId}']` ).closest( "tr" ).find( ".display-value" ).each( function( index ) {
                                    switch (index) {
                                        case 0: $( this ).text( food_item ); break;
                                        case 1: $( this ).text( today_sell_out ); break;
                                        case 2: $( this ).text( chicken_per_piece + " " + chicken_per_piece_unit ); break;
                                        case 3: $( this ).text( ketchup_per_piece + " " + ketchup_per_piece_unit ); break;
                                        case 4: $( this ).text( mayo_per_piece + " " + mayo_per_piece_unit ); break;
                                        case 5: $( this ).text( iceberg_per_piece + " " + iceberg_per_piece_unit ); break;
                                        case 6: $( this ).text( total_chicken + chicken_per_piece_unit ); break;
                                        case 7: $( this ).text( total_ketchup + ketchup_per_piece_unit ); break;
                                        case 8: $( this ).text( total_mayo + mayo_per_piece_unit ); break;
                                        case 9: $( this ).text( total_iceberg + iceberg_per_piece_unit ); break;
                                    }
                                });

                                $( ".csm-success-message" ).html( response.data ).slideDown();
                            } else {

                                $( ".csm-error-message" ).html( response.data ).slideDown();
                            }
                        },
                        error: function( xhr, status, error ) {
                            
                            console.error( "Failed to update demand record:", status, error );
                            $( ".csm-error-message" ).html( "Failed to update demand record. Please try again." ).slideDown();
                        }
                    });
                });                
            },
        };
        CafeSultanManagment.init();
    });
})( jQuery );
