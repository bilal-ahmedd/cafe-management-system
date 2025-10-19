<?php 

if ( !defined( 'ABSPATH' ) ) exit;

require_once CSM_DIR . 'vendor/autoload.php';
use PhpOffice\PhpSpreadsheet\IOFactory;

if ( file_exists( CSM_INCLUDES_DIR . 'db/db.query.php' ) ) {
    require_once CSM_INCLUDES_DIR . 'db/db.query.php';
}

class Cafe_Sultan_Import_Order extends CSM_Table_Query {
    private static $instance = null;

    public static function instance() {
        if ( is_null( self::$instance ) && !( self::$instance instanceof Cafe_Sultan_Import_Order ) ) {
            self::$instance = new self;
        }
        return self::$instance;
    }


    public function __construct() {

        add_action( 'wp_ajax_csm_handle_file_upload', [ $this , 'csm_handle_file_upload' ] );
    }

    /**
    * Import work
    */
    function csm_handle_file_upload() {
        
        if ( isset( $_FILES['csm_import_file'] ) ) {
            global $wpdb;
    
            $order_table = $wpdb->prefix . 'csm_order';
            $order_item_table = $wpdb->prefix . 'csm_order_items';
    
            $extension = pathinfo( $_FILES['csm_import_file']['name'], PATHINFO_EXTENSION );
            if ( !empty( $_FILES['csm_import_file']['name'] ) && in_array( $extension, ['csv', 'xlsx', 'xls'] ) ) {
                $totalInserted = 0;
    
                if ( $extension == 'csv' ) {
                    $csvFile = fopen( $_FILES['csm_import_file']['tmp_name'], 'r' );
                    fgetcsv( $csvFile ); 
                    $isCsv = true;
                } else {
                    try {
                        $inputFileType = IOFactory::identify( $_FILES['csm_import_file']['tmp_name'] );
                        $objReader = IOFactory::createReader( $inputFileType );
                        $objPHPExcel = $objReader->load( $_FILES['csm_import_file']['tmp_name'] );
                        $sheet = $objPHPExcel->getActiveSheet();
    
                        $isCsv = false;
                    } catch ( Exception $e ) {
                        wp_send_json_error( 
                            [
                                'message' => "Error loading Excel file: " . $e->getMessage()
                            ]
                        );
                        return;
                    }
                }
    
                $orders = [];
                if ( $isCsv ) {
                    while ( ( $csvData = fgetcsv( $csvFile ) ) !== FALSE ) {
                        $csvData = array_map( "utf8_encode", $csvData );  
    
                        $id = trim( $csvData[0] );
                        $order_id = trim( $csvData[1]);
                        $post_id = trim( $csvData[2]);
                        $food_name = trim( $csvData[3] );
                        $quantity = trim( $csvData[4] );
                        $subtotal = trim( $csvData[5] );
                        $order_name = trim( $csvData[6] );
                        $status = trim( $csvData[7] );
                        $payment_type = trim( $csvData[8] );
                        $amount_given = trim( $csvData[9] );
                        $change_left = trim( $csvData[10] );
                        $total = trim( $csvData[11]);
    
                        if ( !isset( $orders[$order_id] ) ) {
                            $orders[$order_id] = [
                                'order_name' => $order_name,
                                'post_id' => $post_id,
                                'payment_type' => $payment_type,
                                'status' => $status,
                                'amount_given' => ($payment_type == 'card') ? 0 : $amount_given,
                                'change_left' => ($payment_type == 'card') ? 0 : $change_left,
                                'total' => $total,
                                'items' => []
                            ];
                        }
    
                        $orders[$order_id]['items'][] = [
                            'food_name' => $food_name,
                            'quantity' => $quantity,
                            'subtotal' => $subtotal
                        ];
                    }
    
                    fclose( $csvFile );
                } else {
                    $highestRow = $sheet->getHighestRow();
                    for ( $row = 2; $row <= $highestRow; $row++ ) {
                        $rowData = $sheet->rangeToArray( 'A' . $row . ':K' . $row, NULL, TRUE, FALSE )[0];
    
                        $id = trim( $rowData[0] );
                        $order_id = trim( $rowData[1] );
                        $post_id = trim( $rowData[2] );
                        $food_name = trim( $rowData[3] );
                        $quantity = trim( $rowData[4] );
                        $subtotal = trim( $rowData[5] );
                        $order_name = trim( $rowData[6] );
                        $status = trim( $rowData[7] );
                        $payment_type = trim( $rowData[8] );
                        $amount_given = trim( $rowData[9] );
                        $change_left = trim( $rowData[10] );
                        $total = trim( $rowData[11] );
    
                        if ( !isset( $orders[$order_id] ) ) {
                            $orders[$order_id] = [
                                'order_name' => $order_name,
                                'post_id' => $post_id,
                                'payment_type' => $payment_type,
                                'status' => $status,
                                'amount_given' => ($payment_type == 'card') ? 0 : $amount_given,
                                'change_left' => ($payment_type == 'card') ? 0 : $change_left,
                                'total' => $total,
                                'items' => []
                            ];
                        }
    
                        $orders[$order_id]['items'][] = [
                            'food_name' => $food_name,
                            'quantity' => $quantity,
                            'subtotal' => $subtotal
                        ];
                    }
                }
    
                foreach ( $orders as $order_id => $order ) {
                    $existing_record = $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM $order_table WHERE order_id = %s", $order_id ) );
    
                    if ( $existing_record == 0 ) {
                        $order_data = [
                            'order_id' => $order_id,
                            'order_name' => $order['order_name'],
                            'post_id' => $order['post_id'],
                            'payment_type' => $order['payment_type'],
                            'status' => $order['status'],
                            'amount_given' => $order['amount_given'],
                            'change_left' => $order['change_left'],
                            'total_amount' => $order['total'],
                            'date' => date( " l j F Y" )
                        ];

                        $result = $this->csm_db_insert( 'csm_order', $order_data );
    
                        if ( $result === FALSE ) {
                            wp_send_json_error( 
                                [
                                    'message' => "Error inserting into order table: " . $wpdb->last_error
                                ]
                            );
                            continue;
                        }
    
                        $new_order_id = $wpdb->insert_id;
    
                        foreach ( $order['items'] as $item ) {
                            $order_items_data = [
                                'order_id' => $new_order_id,
                                'food_name' => $item['food_name'],
                                'quantity' => $item['quantity'],
                                'subtotal' => $item['subtotal']
                            ];
    
                            $item_result = $this->csm_db_insert( 'csm_order_items', $order_items_data );
                            
                            if ( $item_result === FALSE ) {
                                wp_send_json_error( 
                                    [
                                        'message' => "Error inserting into order items table: " . $wpdb->last_error
                                    ]
                                );
                                continue;
                            }
                        }
    
                        $totalInserted++;
                    }
                }
    
                if ( $totalInserted > 0 ) {
                    wp_send_json_success( 
                        [
                            'message' => "Total records inserted: $totalInserted",
                        ] 
                    );
                } else {
                    wp_send_json_error( 
                        [
                            'message' => "No records inserted. Either the data is already present or there was no new data."
                        ]
                    );
                }
            } else {
                wp_send_json_error( 
                    [
                        'message' => "Unable to open the uploaded file or invalid file extension. Please upload a CSV, XLSX, or XLS file." 
                    ]
                );
            }
        } else {
            wp_send_json_error( 
                [ 
                    'message' => "No file uploaded. Please upload a CSV, XLSX, or XLS file."
                ]
            );
        }
    
        wp_die();
    }
    
    
    
}

Cafe_Sultan_Import_Order::instance();