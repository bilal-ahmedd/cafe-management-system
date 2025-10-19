(function( $ ) { 'use strict';
    $( document ).ready( function() {
        let CafeSultanManagment = {
            init: function() {
                this.addFoodFields();
                this.orderModalBox();
                this.insertOrder();
                this.fetchOrderDetails();
                this.removeOrder();
                this.updateOrder();
                this.importFile();
            },

            /**
            * Iniialize Selectize select box
            */
            initializeSelectize: function( $elements ) {
                $elements.selectize( {
                    sortField: 'text',
                    onInitialize: function() {
                        var self = this;
                        this.revertSettings.$children.each(function() {
                            var $option = $(this);
                            var value = $option.attr('value');
                            if (self.options.hasOwnProperty(value)) {
                                self.options[value].data_price = $option.data('price');
                            }
                        });
                    },
                    render: {
                        option: function(data, escape) {
                            return '<div class="option" data-price="' + escape(data.data_price) + '">' + 
                                escape(data.text) + 
                                '</div>';
                        },
                        item: function(data, escape) {
                            return '<div class="item" data-price="' + escape(data.data_price) + '">' + 
                                escape(data.text) + 
                                '</div>';
                        }
                    },
                    onChange: function( value ) {
                        let selectedOption = this.options[value];
                        if ( selectedOption ) {
                            let price = selectedOption.data_price;
                            let $parent = this.$wrapper.closest( '.food-item' );
                            $parent.find( '.order_food_price' ).val( price );
            
                            calculateSubtotal($parent);
                        }
                    },
                });
            },

            /**
            * Iniialize Update Selectize select box
            */
            initializeUpdateSelectize: function( $elements ) {
                $elements.each(function() {
                    var $select = $(this);
                    
                    $select.selectize({
                        sortField: 'text',
                        onInitialize: function() {
                            var self = this;
                            this.revertSettings.$children.each(function() {
                                var $option = $(this);
                                var value = $option.attr('value');
                                if (self.options.hasOwnProperty(value)) {
                                    self.options[value].data_price = $option.data('price');
                                }
                            });
                        },
                        render: {
                            option: function(data, escape) {
                                return '<div class="option" data-price="' + escape(data.data_price) + '">' + 
                                    escape(data.text) + 
                                    '</div>';
                            },
                            item: function(data, escape) {
                                return '<div class="item" data-price="' + escape(data.data_price) + '">' + 
                                    escape(data.text) + 
                                    '</div>';
                            }
                        },
                        onChange: function(value) {
                            let selectedOption = this.options[value];
                            if (selectedOption) {
                                let price = selectedOption.data_price;
                                let $parentRow = $select.closest('tr');
                                $parentRow.find('.order_food_price').val(price); 
                                
                                calculateSubtotal($parentRow); 
                            }
                        },
                    });
                });
            },

            
            addFoodFields: function() {
                $( '#csm_add_food_item' ).click( function() {
                    let newFoodItem = $( removeEmployeeRecord.order_html );
                    $( '#csm-food-items-container' ).append( newFoodItem );
            
                    let foodItems = $( '#csm-food-items-container .food-item' );
                    foodItems.find( '.remove_food_item' ).attr( 'disabled', false ).removeClass( 'csm-disabled' );
            
                    if ( foodItems.length === 1 ) {
                        foodItems.find( '.remove_food_item' ).first().attr( 'disabled', true).addClass( 'csm-disabled' );
                    }

                    CafeSultanManagment.initializeSelectize( newFoodItem.find( '.food_name' ) );
                });
            
                $( document ).on( 'click', '.remove_food_item', function() {
                    if ( confirm( "Are you sure you want to delete these fields?" ) ) {
                        $( this ).closest( '.food-item' ).remove();
            
                        let foodItems = $( '#csm-food-items-container .food-item' );
                        if ( foodItems.length === 1 ) {
                            foodItems.find( '.remove_food_item' ).first().prop( 'disabled', true ).addClass( 'csm-disabled' );
                        } else {
                            foodItems.find( '.remove_food_item' ).first().prop( 'disabled', false ).removeClass( 'csm-disabled' );
                        }
                    }
                });            
                

                /**
                 * Calculation ~ Insert ModalBox 
                 * Select food and show food price automatically
                 */

                $( document ).on( 'input', '.food_search', function() {
                    let searchValue = $( this ).val().toLowerCase();
                    let parentDiv = $( this ).closest( '.csm-form-control' );
                    let selectBox = parentDiv.find( '.food_select' );
                
                    selectBox.find( 'option' ).each( function() {
                        let optionText = $( this ).text().toLowerCase();
                        if ( optionText.includes( searchValue ) ) {
                            $( this ).show();
                        } else {
                            $( this ).hide();
                        }
                    });
                });                
                
                $( document ).on( 'change', '.food_select', function() {
                    var selectedOption = $( this ).find( 'option:selected' );
                    var price = selectedOption.data( 'price' );
                    var parentDiv = $( this ).closest( '.csm-form-div' );
                    parentDiv.find( '.order_food_price' ).val( price );
                });

                CafeSultanManagment.initializeSelectize( $( '.food_name' ) );

                /**
                 * Calculation for subtotal for the items selected by customer
                 */
                $( document ).on( "input", ".order_qty, .order_food_price", function() {
                    let parentDiv = $( this ).closest( '.csm-form-div' );
                    let orderQty = parseFloat( parentDiv.find( ".order_qty" ).val() );
                    let orderFoodPrice = parseFloat( parentDiv.find( ".order_food_price" ).val() );
                
                    let subtotal = 0;
                    if ( orderQty && orderFoodPrice ) {
                        subtotal = orderQty * orderFoodPrice;
                    }
                
                    parentDiv.find( ".order_subtotal" ).val( subtotal.toFixed(2) );

                    /**
                     * Calculation for total_Amount of customer
                     */

                    let totalAmount = 0;

                    $( ".order_subtotal" ).each( function() {
                        let subtotal = parseFloat( $( this ).val() );
                        if ( !isNaN( subtotal ) ) {
                            totalAmount += subtotal;
                        }
                    });

                    $( ".total_amount" ).val( totalAmount.toFixed(2) );
                });

                /**
                 * Calculation for amount given by customer
                 */
                $( document ).on( "input", ".amount_given", function() {
                    let totalAmount = parseFloat( $( ".total_amount" ).val() );
                    let amountGiven = parseFloat( $( ".amount_given" ).val() );
                    
                    let changeLeft = 0;
                    if ( !isNaN( totalAmount ) && !isNaN( amountGiven ) ) {
                        changeLeft = amountGiven - totalAmount;
                    }

                    $( "#change_left" ).val( changeLeft.toFixed(2) );
                });
            },

            /**
             * Modal Box
             */
            orderModalBox: function() {
                $( "#csm-add-order-button" ).click( function(){
                    $( "#csm-order-modal" ).show();
                    $( "#csm-order-modal-form" ).show();
                });
                
                $( ".csm-view-order" ).click( function(){
                    $( "#csm-view-order-modal" ).show();
                    $( "#csm-view-order-modal-form" ).show();
                });

                /**
                 * Close Modal Box
                 */
                $( document ).on( "click", "#csm-order-close-btn", function () {
                    $( "#csm-order-modal" ).hide();
                    $( ".csm-success-message" ).slideUp();
                    $( ".csm-error-message" ).slideUp();
                });

                $( document ).on( "click", "#csm-view-order-close-btn", function () {
                    $( "#csm-view-order-modal" ).hide();
                    $( ".csm-success-message" ).slideUp();
                    $( ".csm-error-message" ).slideUp();    
                });

                /**
                 * Show fields according to payment method
                 */
                $( '#payment_type' ).change(function() {
                    if ( $( this ).val() === 'cash' ) {
                        $( '.csm-show-amount' ).show();
                    } else {
                        $( '.csm-show-amount' ).hide();
                    }
                });
            },

            /**
             * Insert record in vendor table
             */
            insertOrder: function() {
                $( document ).on( "click", "#csm_insert_order", function () {

                    let orderItems = [];
                    $( "#csm-food-items-container .food-item" ).each( function() {
                        let foodName = $( this ).find( 'select[name="food_name[]"]' ).val();
                        let quantity = $( this ).find( 'input[name="order_qty[]"]' ).val();
                        let subTotal = $( this ).find( 'input[name="order_subtotal[]"]' ).val();
            
                        if ( foodName && quantity ) {
                            orderItems.push( {
                                food_name: foodName,
                                quantity: quantity,
                                subtotal: subTotal
                            } );
                        }
                    });
            
                    let orderName = $( "#order_name" ).val();
                    let orderStatus = $( "#order_status" ).val();
                    let paymentType = $( "#payment_type" ).val();
                    let amountGiven = $( "#amount_given" ).val();
                    let changeLeft = $( "#change_left" ).val();
                    let totalAmount = $( "#total_amount" ).val();
                    let outletId = $( "#outlet_id" ).val();
            
                    if ( orderItems.length === 0 || !orderStatus || !paymentType ) {
                        console.error( "Required fields are missing." );
                        $( ".csm-error-message" ).html( "Required fields are missing." ).slideDown();
                        return;
                    }
            
                    $( ".loader-message" ).html( '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Recording Order...</div>' ).show();
            
                    $.ajax( {
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "insert_order",
                            order_items: orderItems,
                            order_name: orderName,
                            order_status: orderStatus,
                            payment_type: paymentType,
                            amount_given: amountGiven,
                            change_left: changeLeft,
                            total_amount: totalAmount,
                            outlet_id: outletId
                        },
                        success: function( response ) {
                            $( ".loader-message" ).hide();
            
                            if ( response.success ) {
                                $( ".csm-success-message" ).html( response.data ).slideDown();
                                $( "#csm_insert_order" ).prop( "disabled", true ).addClass( "csm-disabled" );
                            } else {
                                $( ".csm-error-message" ).html( response.data ).slideDown();
                            }
                        },
                        error: function( xhr, status, error ) {
                            $( ".loader-message" ).hide();
                            console.error( "AJAX request failed:", status, error );
                            $( ".csm-error-message" ).html( "Failed to insert order record." ).slideDown();
                        }
                    });
                });
            
                $( document ).on( "click", "#add_order", function () {
                    $( "#order_name" ).val("");
                    $( "#order_status" ).val("");
                    $( "#payment_type" ).val("");
                    $( "#amount_given" ).val("");
                    $( "#change_left" ).val("");
                    $( "#total_amount" ).val("");
                    $( this ).find( 'input[name="food_name[]"]' ).val("");
                    $( this ).find( 'input[name="order_qty[]"]' ).val("");
                    $( this ).find( 'input[name="order_subtotal[]"]' ).val("");
            
                    $( "#insert_order" ).prop( "disabled", false ).removeClass( "csm-disabled" );
                });
            },

            /**
             * Fetch order details in modal box
             */
            fetchOrderDetails: function() {
                $( document ).on( 'click', '.csm-view-order', function() {
                    let orderId = $( this ).data( 'order-id' );
            
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: {
                            action: 'fetch_order_details',
                            order_id: orderId
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                var order = response.data.order;
                                var orderItemsHtml = response.data.order_items;
            
                                $( '#view_order_id' ).val( orderId );
            
                                $( '#view_order_status_text' ).text( order.status );
                                $( '#view_order_status' ).val( order.status );
                                $( '#view_order_name_text' ).text( order.order_name );
                                $( '#view_order_name' ).val( order.order_name );
                                $( '#view_amount_given_text' ).text( order.amount_given );
                                $( '#view_amount_given' ).val( order.amount_given );
                                $( '#view_change_left_text' ).text( order.change_left );
                                $( '#view_change_left' ).val( order.change_left );
                                $( '#view_payment_type_text' ).text( order.payment_type );
                                $( '#view_payment_type' ).val( order.payment_type );
                                $( '#view_total_amount_text' ).text( order.total_amount );
                                $( '#view_total_amount' ).val( order.total_amount );
                                $( '#csm-view-order-modal h1' ).text( 'Order #' + order.order_id );
                                $( '#csm-view-order-modal h4' ).text( order.status );
            
                                $( '#csm-order-items-table' ).html( orderItemsHtml );
            
                                $( '#csm-view-order-modal' ).show();
                                $( '#csm-view-order-modal-form' ).show();
                            } else {
                                alert( 'Failed to fetch order details.' );
                            }
                        },
                        error: function() {
                            alert( 'Error occurred while fetching order details.' );
                        }
                    });
                });
            
                $( document ).on( 'click', '#csm-view-order-close-btn', function() {
                    $( '#csm-view-order-modal' ).hide();
                    $( '#csm-view-order-modal-form' ).hide();
                });
            },            
                        
            /**
             * Delete record from order and order_items table
            */
            removeOrder: function() {
                $( document ).on( "click", ".csm-remove-order", function() {
                    let removeButton = $( this );
            
                    let confirmDelete = confirm( "Are you sure you want to delete this order?" );
                    if ( !confirmDelete ) {
                        return;
                    }
            
                    let orderId = removeButton.data( "order-id" );
                    
                    $(".loader-message").html(
                        '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Deleting Order...</div>'
                    ).show();
            
                    $.ajax({
                        url: ajaxurl,
                        type: "POST",
                        data: {
                            action: "delete_order_record",
                            order_id: orderId,
                            nonce: removeEmployeeRecord.delete_order_nonce,
                        },
                        success: function( response ) {
                            $( ".loader-message" ).hide();
            
                            if ( response.success ) {
                                removeButton.closest( "tr" ).remove();
            
                                $( ".csm-message-text" ).html( "Order deleted successfully." )
                                $( "#csm-message" ).slideDown();
                            } else {
                                console.error( response.data.message );
                                $( ".csm-error-message" )
                                    .html( response.data.message )
                                    .slideDown();
                            }
                        },
                        error: function( xhr, status, error ) {
                            $( ".loader-message" ).hide();
            
                            console.error( status + ": " + error );
                            $( ".csm-error-message" )
                                .html( "Failed to delete order." )
                                .slideDown();
            
                            setTimeout( function() {
                                $( ".csm-error-message" ).slideUp();
                            }, 9000 );
                        },
                    });
                    $( document ).on( "click", ".csm-message-close", function() {
                        $( "#csm-message" ).slideUp();
                        $( ".csm-error" ).slideUp();
                    });
                });
            },
            
            /**
             * Update record from order table
             */
            updateOrder: function() {

                /**
                 * When click on edit button input fields will show
                 */
                $( '#csm-edit-order' ).click( function() {

                    /**
                     * When click on edit button all text fields will be hide
                     * &
                     * Input fields will be visible including table too
                     */
                    $( '#view_order_status_text, #view_payment_type_text, #view_total_amount_text, #view_change_left_text, #view_amount_given_text, #view_order_name_text' ).hide();
                    $( '#view_order_status, #view_payment_type, #view_total_amount, #view_change_left, #view_amount_given, #view_order_name' ).show();
            
                    $( '#csm-edit-order' ).hide();
                    $( '#csm-save-order' ).show();
            
                    $( '.food_name_text, .quantity_text, .food_price_text, .subtotal_text' ).hide();
                    $( '.food_name, .quantity, .order_food_price, .subtotal' ).show();
                    CafeSultanManagment.initializeUpdateSelectize( $( '.food_name' ) );
                    
                });
            
                /**
                 * Updating Records when click on save button
                 */
                $( '#csm-save-order' ).click( function() {
                    var orderId = $( '#view_order_id' ).val();
            
                    /**
                     * Getting values form input fields
                     * &
                     * Table
                     */
                    var updatedOrder = {
                        status: $( '#view_order_status' ).val(),
                        payment_type: $( '#view_payment_type' ).val(),
                        total_amount: $( '#view_total_amount' ).val(),
                        change_left: $( '#view_change_left' ).val(),
                        amount_given: $( '#view_amount_given' ).val(),
                        order_name: $( '#view_order_name' ).val()
                    };
            
                    var updatedOrderItems = [];
                    $( '#csm-order-items-table tbody tr' ).each( function() {
                        var row = $( this );
                        var food_name = row.find( '.food_name' ).val();
                        var quantity = row.find( '.quantity' ).val();  
                        var food_price = row.find( '.order_food_price' ).val();  
                        var subtotal = row.find( '.subtotal' ).val();  
            
                        updatedOrderItems.push({
                            food_name: food_name,
                            quantity: quantity,
                            food_price: food_price,
                            subtotal: subtotal
                        });
                    });
            
                    $( "#loader-message" ).html(
                        '<div class="csm-error-log"><i class="fa fa-spinner fa-spin"></i> Updating Order...</div>'
                    ).show();
            
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        data: {
                            action: 'update_order_details',
                            order_id: orderId,
                            order_data: updatedOrder,
                            order_items: updatedOrderItems
                        },
                        success: function( response ) {
                            $( "#loader-message" ).hide();
                            if ( response.success ) {

                                /**
                                 * Showing all the latest values after updating records
                                 */
                                $( '#view_order_status_text' ).text( updatedOrder.status );
                                $( '#view_payment_type_text' ).text( updatedOrder.payment_type );
                                $( '#view_total_amount_text' ).text( updatedOrder.total_amount );
                                $( '#view_change_left_text' ).text( updatedOrder.change_left );
                                $( '#view_amount_given_text' ).text( updatedOrder.amount_given );
                                $( '#view_order_name_text' ).text( updatedOrder.order_name );
            
                                /**
                                 * Hide input fields
                                 * &
                                 * Showing text fields
                                 */
                                $( '#view_order_status, #view_payment_type, #view_total_amount, #view_change_left, #view_amount_given, #view_order_name' ).hide();
                                $( '#view_order_status_text, #view_payment_type_text, #view_total_amount_text, #view_change_left_text, #view_amount_given_text, #view_order_name_text' ).show();
                                
            
                                $( '#csm-save-order' ).hide();
                                $( '#csm-edit-order' ).show();
            
                                /**
                                 * Latest values in table
                                 */
                                $.each( updatedOrderItems, function( index, item ) {
                                    var row = $( '#csm-order-items-table tbody tr' ).eq( index );
                                    row.find( '.food_name_text' ).text( item.food_name ).show();
                                    row.find( '.quantity_text' ).text( item.quantity ).show();
                                    row.find( '.food_price_text' ).text( item.food_price ).show();
                                    row.find( '.subtotal_text' ).text( item.subtotal ).show();
                                    row.find( '.food_name, .quantity, .order_food_price, .subtotal' ).hide();
                                });

                                $( ".csm-success-message" ).html( response.data.message ).slideDown();
                            } else {

                                $( ".csm-error-message" ).html( response.data.message ).slideDown();
                            }
                        },
                        error: function() {

                            $( ".csm-error-message" ).html( "Error occurred while saving order details." ).slideDown();
                        }
                    });
                });
            
                /**
                 * Fetch the selected food price
                 */
                $( document ).on( 'change', '.food_select', function() {

                    var selectedOption = $( this ).find( 'option:selected' );
                    var price = selectedOption.data( 'price' );
                    var parentRow = $( this ).closest( 'tr' );
                    parentRow.find( '.order_food_price' ).val( price );
                    parentRow.find( '.food_price_text' ).text( price );
                    updateSubtotal( parentRow );
                });
                
                /**
                 * Update the subtotal after changing quantity and food price
                 */
                $( document ).on( 'input', '.quantity', function() {
                    var parentRow = $( this ).closest( 'tr' );
                    updateSubtotal( parentRow );
                });

                function updateSubtotal( parentRow ) {
                    var quantity = parseFloat( parentRow.find( '.quantity' ).val() );
                    var foodPrice = parseFloat( parentRow.find( '.order_food_price' ).val() );

                    var subtotal = 0;
                    if ( !isNaN( quantity ) && !isNaN( foodPrice ) ) {
                        subtotal = quantity * foodPrice;
                    }

                    parentRow.find( '.subtotal' ).val( subtotal.toFixed(2) );
                    parentRow.find( '.subtotal_text' ).text( subtotal.toFixed(2) );

                    updateTotalAmount();
                }

                /**
                 * Update total amount after changing the subtotal
                 */
                function updateTotalAmount() {
                    let totalAmount = 0;
                    $( ".subtotal" ).each( function() {
                        let subtotal = parseFloat( $( this ).val() );
                        if ( !isNaN( subtotal ) ) {
                            totalAmount += subtotal;
                        }
                    });

                    $( "#view_total_amount" ).val( totalAmount.toFixed(2) );
                    $( "#view_total_amount_text" ).text( totalAmount.toFixed(2) );

                    updateChangeLeft();
                }

                /**
                 * Calculation for amount given by customer and update change left
                 */
                $( document ).on( "input", "#view_amount_given", function() {
                    updateChangeLeft();
                });

                function updateChangeLeft() {
                    let totalAmount = parseFloat( $( "#view_total_amount" ).val() );
                    let amountGiven = parseFloat( $( "#view_amount_given" ).val() );

                    let changeLeft = 0;
                    if ( !isNaN( totalAmount ) && !isNaN( amountGiven ) ) {
                        changeLeft = amountGiven - totalAmount;
                    }

                    $( "#view_change_left" ).val( changeLeft.toFixed(2) );
                    $( "#view_change_left_text" ).text( changeLeft.toFixed(2) );
                }

            },            

            /**
             * Importing File CSV or excel
             */
            importFile: function() {
                $( '#csm-import-button' ).on( 'click', function() {
                    $( '#csm-import-form' ).slideToggle();
                });

                $( '#csm-import-file' ).on( 'change', function() {
                    var fileName = $( this ).val().split('\\').pop();
                    $( '#csm-file-name' ).text( fileName );
                });            
            
                $( '#csm-import-submit' ).on( 'click', function( e ) {
                    e.preventDefault();
                    
                    var formData = new FormData();
                    var fileInput = $( '#csm-import-file' )[0];
                    var file = fileInput.files[0];
            
                    formData.append( 'action', 'csm_handle_file_upload' );
                    formData.append( 'csm_import_file', file );
            
                    $.ajax({
                        url: ajaxurl,
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function( response ) {
                            if ( response.success ) {
                                $( ".csm-message-text" ).html( response.data.message )
                                $( "#csm-message" ).slideDown();
                            } else {
                                $( ".csm-message-text" ).html( response.data.message );
                                $( ".csm-error" ).slideDown();
                            }
                        },
                        error: function(xhr, status, error) {
                            console.log('Error:', xhr.responseText);
                        }
                    });
                    $( document ).on( "click", ".csm-message-close", function() {
                        $( "#csm-message" ).slideUp();
                        $( ".csm-error" ).slideUp();
                    });
                });
            }
        };
        CafeSultanManagment.init();
    });
})( jQuery );







