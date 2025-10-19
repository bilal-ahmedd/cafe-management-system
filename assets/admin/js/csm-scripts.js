(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CafeSultanManagment = {
            init: function() {
                this.toggleOutletSelectBox();
                this.eventHandling();
                this.outletTimeDiff();
                this.hideAccordionContents();
                this.employeeAccordion();
                this.leaveReason();
                this.fieldDisable();
                this.timeDiff();
                this.selectOutLet();
            },

            /**
             * Update the URL when admin selects Outlet
             */
            selectOutLet: function() {

                /** 
                 * Outlet param set with the value on page loads 
                 */
                $( window ).on( "load", function() {
                    let url = new URL( window.location.href );
                    let selectedValue = $( '#csm-outlet-select' ).val();

                    if ( url.searchParams.has( 'page' ) && ( url.searchParams.get('page').startsWith('csm') || url.searchParams.get('page') === 'cafe_sultan_management' ) && !url.searchParams.has( 'outlet' ) ) {

                        $( ".csm-table-striped tbody" ).empty();
                        $( ".csm-table-striped tbody" ).append( `<tr><td colspan="7">Fetching records....</td></tr>` );
                        
                        url.searchParams.set( 'outlet', selectedValue );
                        window.location.replace( url );
                    }

                    url.searchParams.set( 'outlet', selectedValue );
                });

                /** 
                 * Outlet param set with the value on selecting other other outlet from the select box 
                 */
                $( '#csm-outlet-select' ).on( 'change', function() {
                    let newValue = $( this ).val();
                    $( '.outletInput' ).val( newValue );

                    let url = new URL( window.location.href );
                    url.searchParams.set( 'outlet', newValue );
                    window.location.href = url;
                });
                
            },

            /**
             * Adding User Role in the wordpress setting general page
             */
            toggleOutletSelectBox: function() {
                if ( $( '#role' ).val() === 'outlet_admin' || $( '#role' ).val() === 'outlet_manager' ) {
                    $( '#outlet-selection' ).show().change();
                } else {
                    $( '#outlet-selection' ).hide().change();
                    $( '.outlet_manager' ).hide().change();
                }
            },

            eventHandling: function() {
                $( '#role' ).on( 'change', this.toggleOutletSelectBox.bind( this ) );
            },

            /**
             * Adding Outlets
             * Time Difference
             */
            outletTimeDiff: function() {
                $( '#close_time, #open_time' ).on( 'change', function() {
                    let openTime = $( '#open_time' ).val();
                    let closeTime = $( '#close_time' ).val();
                
                    if ( !openTime || !closeTime ) {
                        $( '.csm-error-message' ).text( 'Both open time and close time are required' ).show();
                        return;
                    }
                
                    let openDateTime = new Date( '2000-01-01T' + openTime + ':00' );
                    let closeDateTime = new Date( '2000-01-01T' + closeTime + ':00' );
                
                    let openHours = openDateTime.getHours();
                    let closeHours = closeDateTime.getHours();
                
                    if ( openHours >= 12 && closeHours < 12 ) {
                        closeDateTime.setDate( closeDateTime.getDate() + 1 );
                    }
                
                    let timeDifference = closeDateTime - openDateTime;
                
                    let timeDifferenceHours = timeDifference / ( 1000 * 60 * 60 );
                
                    if ( timeDifferenceHours < 1 ) {
                        $( '.csm-error-message' ).text( 'Close time must be at least 1 hour ahead of open time' ).show();
                    } else {
                        $( '.csm-error-message' ).hide();
                    }
                });
                
            },            
            
            /**
             * SULTAN OUTLETS
             * Hide Accordian Content
             */
            hideAccordionContents: function () {
                $( ".csm-accordion-content" ).hide();
            },

            /**
             * SULTAN OUTLETS
             * Accordian Header Toggle
             */
            employeeAccordion: function () {
                $( ".csm-accordion-header" ).click(  function () {
                $( this ).next( ".csm-accordion-content" ).toggle();
                });
            },

            /**
             * SULTAN OUTLETS
             * Employee Leave reason function
             */
            leaveReason: function () {
                $( document ).on( "change", "#attendance", function () {
                let leaveReasonField = $( "#leave_reason_field" );
                if ( $( this ).val() === "leave" ) {
                    leaveReasonField.show();
                } else {
                    leaveReasonField.hide();
                }
                });
            },
            /**
             * SULTAN OUTLETS
             * If The Marital Status Is "Unmarried", Children count input field will be disabled
             */
            fieldDisable : function() {
                $( 'select[name="marital_status[]"]').change( function(){
                let maritalStatus = $( this ).val();
                if( maritalStatus === 'unmarried' ) {
                    $( 'input[name="employee_children_count[]"]' ).prop( 'disabled', true );
                } else {
                    $( 'input[name="employee_children_count[]"]' ).prop( 'disabled', false );
                }
                });
            },

            /**
             * SULTAN OUTLETS
             * Time Difference Function When Adding Employee 
             */
            timeDiff: function() {
                $( 'input[name="employee_start_time[]"], input[name="employee_off_time[]"]' ).change( function () {
                    const startTimeInput = $( this ).closest( '.csm-employee-fields' ).find( 'input[name="employee_start_time[]"]' );
                    const offTimeInput = $( this ).closest( '.csm-employee-fields' ).find( 'input[name="employee_off_time[]"]' );
                
                    const startTime = new Date( `2000-01-01T${startTimeInput.val()}` );
                    const offTime = new Date( `2000-01-01T${offTimeInput.val()}` );
                
                    const minOffTime = new Date( startTime.getTime() + 3600000 ); 
                
                    if ( offTime < minOffTime ) {
                        console.error( "Day off time must be at least 1 hour ahead of Day start time." );
                        $( "#csm-errors-message" )
                            .html( "Day off time must be at least 1 hour ahead of Day start time." )
                            .slideDown();
                    } else {
                        $( "#csm-errors-message" ).slideUp();
                    }
                });
            },
            
            
        };
        CafeSultanManagment.init();
    });
})( jQuery );







