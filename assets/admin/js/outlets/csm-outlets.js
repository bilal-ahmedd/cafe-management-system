(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CSM_Outlets = {
            init: function() {
                this.outletTimeDiff();
            },

            /**
             * Validation on open & close time 
             * close time must be 1 hour ahead of open time
             */
            outletTimeDiff: function() {

                $( '#close_time, #open_time' ).on( 'change', function() {
            
                    let openTime = $( '#open_time' ).val();
                    let closeTime = $( '#close_time' ).val();

                    if ( openTime && !closeTime ) {
                        $( '.csm-error-message' ).hide().change();
                    }
            
                    if ( !openTime && !closeTime ) {
                        $( '.csm-error-message' ).text( 'Both open time and close time are required' ).show().change();
                        return;
                    }
            
                    let open = new Date('1970-01-01T' + openTime + ':00');
                    let close = new Date('1970-01-01T' + closeTime + ':00');
            
                    if ( openTime === closeTime ) {
                        $( '.csm-error-message' ).text( 'Open time and close time cannot be the same' ).show().change();
                        return;
                    }
            
                    if ( close <= open ) {
                        $( '.csm-error-message' ).text( 'Close time must be greater than open time' ).show().change();
                        return;
                    }
            
                    let timeDifference = ( close - open ) / ( 1000 * 60 * 60 );

                    if ( timeDifference < 1 ) {
                        $( '.csm-error-message' ).text( 'Close time must be at least one hour ahead of open time' ).show().change();
                        return;
                    }

                    $( '.csm-error-message' ).hide().change();
                });
            },                        
            
        };
        CSM_Outlets.init();
    });
})( jQuery );







