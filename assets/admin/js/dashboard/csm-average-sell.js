(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CafeSultanManagment = {

            progressBars: {},

            init: function() {
                this.averageFilters();
                this.renderAverageSellChart();
                this.filterData();
            },

            averageFilters: function() {
                $('#menu-filter').select2();
    
                $('#csm-time-filter').on('change', function() {
                    if ($(this).val() === 'custom') {
                        $('#custom-date-fields').slideDown();
                    } else {
                        $('#custom-date-fields').slideUp();
                    }
                });
            },

            renderAverageSellChart: function() {
                let $chartElement = $( '#averageSellChart' );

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

            filterData: function() {
                $( '#csm-average-filter-btn' ).on( "click" , function( e ) {

                    e.preventDefault();
                    let filter_outlet = $( "#csm-outlet-filter" ).val();
                    let filter_time = $( "#csm-time-filter" ).val();
                    let filter_menu = $( "#menu-filter" ).val();
                    let filter_start_date = $( "#csm-start-date" ).val();
                    let filter_end_date = $( "#csm-end-date" ).val();

                    $.ajax({
                        url: ajax_url,
                        type: 'POST',
                        data: {
                            action: 'filter_average_sell_data',
                            filter_outlet: filter_outlet,
                            filter_time: filter_time,
                            filter_menu: filter_menu,
                            filter_start_date: filter_start_date,
                            filter_end_date: filter_end_date
                        },
                        success: function( response ) {
                            
                        }
                    });

                    
                });
            },
            
        };
        CafeSultanManagment.init();
    });
})( jQuery );
