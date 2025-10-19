( function( $ ) { 
    'use strict';

    $( document ).ready( function() {
        let CafeSultanManagment = {
            chart: null,

            init: function() {

                this.recordChart(); 
                this.overviewModalbox();
                this.fetchOutletDetails();
            },

            /**
             * Initialize ChartJS library to compare the records
             */
            recordChart: function() {
                let $chartElement = $( '#salesChart' );

                if ( $chartElement.length === 0 ) {
                    return;
                }

                let ctx = $chartElement[0].getContext('2d');
        

                let weeklySales = csmData.weeklySales;
                let monthlySales = csmData.monthlySales;
                let yearlySales = csmData.yearlySales;

                let weeklyLabels = weeklySales.map( item => 'Week ' + item.week );
                let monthlyLabels = monthlySales.map( item => item.month_name );
                let yearlyLabels = yearlySales.map( item => 'Year ' + item.year );

                let weeklyData = weeklySales.map( item => item.total_sales );
                let monthlyData = monthlySales.map( item => item.total_sales );
                let yearlyData = yearlySales.map( item => item.total_sales );

                this.chart = new Chart( ctx, {
                    type: 'line',
                    data: {
                        labels: weeklyLabels,
                        datasets: [
                            { 
                                label: 'Weekly Sales',
                                data: weeklyData, 
                                borderColor: 'rgba(75, 192, 192, 1)', 
                                backgroundColor: 'rgba(75, 192, 192, 0.2)', 
                                borderWidth: 1 
                            },
                            { 
                                label: 'Monthly Sales', 
                                data: monthlyData, 
                                borderColor: 'rgba(54, 162, 235, 1)', 
                                backgroundColor: 'rgba(54, 162, 235, 0.2)', 
                                borderWidth: 1, 
                                hidden: true 
                            },
                            { 
                                label: 'Yearly Sales', 
                                data: yearlyData, 
                                borderColor: 'rgba(255, 206, 86, 1)', 
                                backgroundColor: 'rgba(255, 206, 86, 0.2)', 
                                borderWidth: 1, 
                                hidden: true 
                            }
                        ]
                    },
                    options: {
                        responsive: true,
                        scales: {
                            x: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Time Period'
                                }
                            },
                            y: {
                                display: true,
                                title: {
                                    display: true,
                                    text: 'Sales Amount'
                                }
                            }
                        }
                    }
                });
            },

            /**
             * Open & Close modal box
             */
            overviewModalbox: function() {
                $( document ).on( "click", "#csm-outlet-detail", function (e) {
                    e.preventDefault();
                    $( '#csm-overview-modal' ).show();
                    $( '#csm-overview-modal-form' ).show();
                });

                $( '#csm-overview-close-btn' ).click( function() {
                    $( '#csm-overview-modal' ).hide();
                });
            },

            fetchOutletDetails: function() {
                $( document ).on( 'click', '#csm-outlet-detail', function( e ) {
                    e.preventDefault();
        
                    var outletId = $( this ).data( 'outlet-id' );
        
                    $.ajax({
                        url: ajaxurl, 
                        type: 'POST',
                        data: {
                            action: 'fetch_outlet_details',
                            outlet_id: outletId
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                var data = response.data;
        
                                $( '#outlet-name-placeholder' ).text( data.name );
                                $( '#outlet-description-placeholder' ).html( data.description );
                                $( '#outlet-name-detail' ).text( data.name );
                                $( '#branch-manager-placeholder' ).text( data.branch_manager );
                                $( '#branch-code' ).text( data.branch_code );
                                $( '#open-time' ).text( data.open_time );
                                $( '#close-time' ).text( data.close_time );
                                $( '#num-employees' ).text( data.num_employees );
                                $( '#last-month-sell' ).text( data.last_month_sell );
                                $( '#current-month-sell' ).text( data.current_month_sell );
        
                                if ( data.is_admin ) {
                                    $( '.hidden-element ').hide();
                                } else {
                                    $( '.hidden-element' ).show();
                                }
        
                                $( '#csm-overview-modal' ).show();
                            } else {
                                console.log( 'Failed to fetch outlet details.' );
                            }
                        }
                    });
                });
            },
            
        };

        CafeSultanManagment.init();
    } );
} )( jQuery );
