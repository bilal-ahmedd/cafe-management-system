(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CSM_Frontend_Script = {
            init: function() {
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

                    if ( url.pathname.includes( "employees" ) || url.pathname.includes( "attendance" ) || url.pathname.includes( "menu" ) || url.pathname.includes( "inventory" ) || url.pathname.includes( "sales" ) || url.pathname.includes( "vendor" ) ) {

                        if ( !url.searchParams.has( 'outlet' ) ) {

                            $( ".csm-table-striped tbody" ).empty();
                            $( ".csm-table-striped tbody" ).append( `<tr><td colspan="7">Fetching records....</td></tr>` );
                            
                            url.searchParams.set( 'outlet', selectedValue );
                            window.location.replace( url );
                        }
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
        };
        CSM_Frontend_Script.init();
    });
})( jQuery );







