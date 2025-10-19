(function( $ ) { 'use strict';
    $( document ).ready( function() {
        
        let CSM_Menu = {
            init: function() {
                this.disabledInputField();
                this.addIngredients();
                this.createTable();
            },

            /**
             * Show select box option changes for category
             */
            disabledInputField: function() {

                $( document ).on( 'change', '#category', function( e ) {
                    e.preventDefault();

                    let categoryType = $( "#category" ).val();
                    if( categoryType === "other" ) {

                        let customCategory = $( "#custom_category" ).prop( 'disabled' , false ).change();
                    } else {
                        let customCategory = $( "#custom_category" ).prop( 'disabled' , true ).change();
                    }
                });
            },                            
                      
            /**
             * Add input repeatable fields and disabled remove button if one row is there   
             */
            addIngredients : function() {

                $( '#csm_add_ingredient' ).click( function() {
                    $( '#csm-ingredients-container' ).append( `
                        <div class="csm-form-div ingredient-item" data-meta-id="0">
                            <div class="csm-form-control">
                                <label for="ingredient"> ${CSM_MENU.ingredient_text} </label>
                                <input type="text" class="ingredient" name="ingredient[]">
                            </div>
                            <div class="csm-form-control">
                                <label for="">${CSM_MENU.ingredient_quantity}</label>
                                <div class="csm-input-group">
                                <input type="number" name="ingredient_qty[]" data-unit-selector="ingredient-unit" class="ingredient_qty">
                                    <select name="ingredient_unit[]" class="ingredient-unit">
                                        <option value="gm"> ${CSM_MENU.gm_unit} </option>
                                        <option value="kg"> ${CSM_MENU.kg_unit}</option>
                                        <option value="item"> ${CSM_MENU.item_unit}</option>
                                    </select>
                                </div>
                            </div>
                            <button class="remove_ingredient" type="button" data-ingredient-id=""> 
                                <span class="dashicons dashicons-trash"></span> 
                            </button>
                        </div>
                    ` );

                    let ingredientItems = $( '#csm-ingredients-container .ingredient-item' );
                    ingredientItems.find( '.remove_ingredient' ).attr( 'disabled', false ).removeClass( 'csm-disabled' );

                    if (ingredientItems.length === 1) {

                        ingredientItems.find( '.remove_ingredient' ).first().attr( 'disabled', true ).addClass( 'csm-disabled' );
                    }
                });
            
                $( document ).on( 'click', '.remove_ingredient', function() {
                    if ( confirm( CSM_MENU.ingredient_remove_message ) ) {
                        $( this ).closest( '.ingredient-item' ).remove();
                        let ingredientId = $( this ).data( 'ingredient-id' ) ;

                        if ( ingredientId > 0 ) {
                            
                            alert(ingredientId)

                            $.ajax( {
                                url: CSM_MENU.ajaxUrl,
                                type: 'POST',
                                data: {
                                    action: 'delete_ingredient_records',
                                    ingredient_id: ingredientId,
                                    nonce: CSM_MENU.delete_ingredient_nonce
                                },
                                success: function(response) {

                                    console.log('Ingredient deleted successfully.');
                                },
                                error: function() {
                                    alert('There was an error while deleting the ingredient.');
                                }
                            });
                        }

                        let ingredientItems = $( '#csm-ingredients-container .ingredient-item' );

                        if ( ingredientItems.length === 1 ) {

                            ingredientItems.find( '.remove_ingredient' ).first().attr( 'disabled', true ).addClass( 'csm-disabled' );
                        } else {
                            ingredientItems.find( '.remove_ingredient' ).first().attr( 'disabled', false ).removeClass( 'csm-disabled' );
                        }
                    }
                });
            },

            /**
             * Creating Table if not exist
             */
            createTable: function() {
                
                $( '.create-tables-link' ).on( 'click', function( e ) {
                    e.preventDefault();
            
                    if ( !confirm( CSM_MENU.confirmation_text ) ) {
                        return; 
                    }
                    
                    let $this = $( this );
                    $this.prop( 'disabled', true ).text( CSM_MENU.processing );

                    let action = $( this ).data( 'action' );
                    let tables = $( this ).data( 'tables' );
            
                    $.ajax({
                        url: CSM_MENU.ajaxUrl,
                        type: 'POST',
                        data: {
                            action: action,
                            tables: JSON.stringify(tables),
                            nonce: CSM_MENU.create_table_nonce
                        },
                        success: function( response ) {
                            if ( response.success ) {
                                $( '.csm-para-content' ).html( response.data ).show().change();
                                $( '.csm-para' ).hide().change();
                            } else {
                                alert( CSM_MENU.error_text + ': ' + response.data.message );
                                $this.prop( 'disabled', false ).text( CSM_MENU.create_table ).change();
                            }
                        }
                    });
                });
            }, 
        };
        CSM_Menu.init();
    });
})( jQuery );







