(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CafeSultanManagment = {

            progressBars: {},

            init: function() {
                this.dashboardTabs(); 
                
            },
            
            dashboardTabs : function() {
                let activeTab = localStorage.getItem( 'activeTab' );

                if ( activeTab ) {
                    $( '.nav-tab' ).removeClass( 'nav-tab-active' );
                    $( `.nav-tab[href='${activeTab}']` ).addClass( 'nav-tab-active' );
                    $( '.tab-content' ).hide();
                    $( activeTab ).show();
                } else {
                    $( '.nav-tab:first' ).addClass( 'nav-tab-active' );
                    $( '.tab-content:first' ).show();
                }
            
                $( '.nav-tab' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    $( '.nav-tab' ).removeClass( 'nav-tab-active' );
            
                    $( this ).addClass( 'nav-tab-active' );
            
                    $( '.tab-content' ).hide();
            
                    let target = $( this ).attr( 'href' );
                    $( target ).show();
        
                    localStorage.setItem( 'activeTab', target );
                });
            },
            
        };
        CafeSultanManagment.init();
    });
})( jQuery );
