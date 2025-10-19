<?php

if ( !defined( 'ABSPATH' ) ) exit;

/**
 * Class Cafe_Sultan_admin_Modalbox
 */
class Cafe_Sultan_admin_Modalbox {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_admin  ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }
    
     /**
     * Get admin Insert Modalbox Template
     */
    public function insert_admin_modalbox() {
        ?>
        <div id="csm-admin-modal">
            <div id="csm-admin-modal-form">
            <h1> Add admin </h1>
            <table cellpadding="10px" width="100%" id="table-data">
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="admin_id"><?php echo __( 'Admin Name', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="text" id="admin_name" name="admin_name">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Phone #"><?php echo __( 'Phone #', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="text" maxlength="11" id="admin_phone" name="admin_phone">
                            <div id="csm-error-message">Invalid phone number. Format: 1234 1234567</div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Cnic #"><?php echo __( 'Cnic #', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" id="admin_cnic" name="admin_cnic">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="admin Address"><?php echo __( 'Address', CSM_TEXT_DOMAIN ); ?></label>
                            <textarea name="admin_address" id="admin_address" cols="30" rows="10"></textarea>
                        </div>
                    </div>

                    <button id="insert_admin" type="button" class="csm-insert-admin"> <?php echo __( 'Publish', CSM_TEXT_DOMAIN ); ?></button>
                    <button id="add_admin" type="button" class="csm-add-admin"> <?php echo __( 'Add admin', CSM_TEXT_DOMAIN ); ?></button>
                    <div class="loader-message"></div>
                    <div class="csm-error-message"></div>
                    <div class="csm-success-message"></div>
                </table>
                <div id="csm-admin-close-btn">X</div>
            </div>
        </div>
        <?php 
    }
    public function update_admin_modalbox() {
        ?>
        <div id="csm-admin-update-modal">
            <div id="csm-admin-update-modal-form">
            <h1> Update Admin Details </h1>
            <table cellpadding="10px" width="100%" id="table-data">
                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="admin_id"><?php echo __( 'Admin Name', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="text" id="update_admin_name" name="update_admin_name">
                            <input type="hidden" id="update_admin_id" name="update_admin_id">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="Phone #"><?php echo __( 'Phone #', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="text" maxlength="11" id="update_admin_phone" name="update_admin_phone">
                            <div id="csm-error-message">Invalid phone number. Format: 1234 1234567</div>
                        </div>
                        <div class="csm-form-control">
                            <label for="Cnic #"><?php echo __( 'Cnic #', CSM_TEXT_DOMAIN ); ?></label>
                            <input type="number" id="update_admin_cnic" name="update_admin_cnic">
                        </div>
                    </div>

                    <div class="csm-form-div">
                        <div class="csm-form-control">
                            <label for="admin Address"><?php echo __( 'Address', CSM_TEXT_DOMAIN ); ?></label>
                            <textarea name="update_admin_address" id="update_admin_address" cols="30" rows="10"></textarea>
                        </div>
                    </div>

                    <button id="update_admin" type="button" class="csm-update-admin"> <?php echo __( 'Update', CSM_TEXT_DOMAIN ); ?></button>
                    <div class="loader-message"></div>
                    <div class="csm-error-message"></div>
                    <div class="csm-success-message"></div>
                </table>
                <div id="csm-admin-update-close-btn">X</div>
            </div>
        </div>
        <?php 
    }


}

Cafe_Sultan_admin_Modalbox::instance();