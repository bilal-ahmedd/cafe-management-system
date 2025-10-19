<?php
/**
 * Contains functions for handling database features.
 */

defined( 'ABSPATH' ) || exit;

/**
 * CSM_Table_Query class.
 */
Abstract class CSM_Table_Query {

    /**
	 * Execute Raw Query
	 */ 
	/**
	 * Execute Raw Query with parameterized WHERE clause
	 *
	 * @param String $query_data Contains a multi dimentional array of all the required data.
	 *
	 * @return mixed The result of the query
	 */
	private function csm_db_join_raw_query( $query_data ) {
		
		global $wpdb;

		if( !isset( $query_data['type'] ) ) {
			return __( 'Query type is not defined.', 'cafe-sultan-management' );
		} elseif( $query_data['type'] != 'SELECT' ) {
			return __( 'Query type value is not correcrt.', 'cafe-sultan-management' );
		}

		if( !isset( $query_data['menu_table'] ) ) {
			return __( 'Table & column data is not defined.', 'cafe-sultan-management' );
		} elseif( empty($query_data['menu_table']) ) {
			return __( 'Table & column value is not correcrt.', 'cafe-sultan-management' );
		}

		if( !isset( $query_data['join'] ) ) {
			return __( 'Query Join is not defined.', 'cafe-sultan-management' );
		} elseif( empty( $query_data['join'] ) ) {
			return __( 'Query Join value is not correcrt.', 'cafe-sultan-management' );
		}

		if( !isset( $query_data['on'] ) ) {
			return __( 'Query ON data is not defined.', 'cafe-sultan-management' );
		} elseif( empty($query_data['on']) ) {
			return __( 'Query ON value is not correcrt.', 'cafe-sultan-management' );
		}

		if( !isset( $query_data['where'] ) ) {
			$where = ' WHERE 1=1';
		} else {
			$where = "WHERE " . $wpdb->prefix.$query_data['where']['table'].'.'.$query_data['where']['col'] . ' ' .  $query_data['where']['operator'] . ' ' . $query_data['where']['type'];
		}

		if( !isset( $query_data['similar_rows'] ) ) {
			$similar_rows = [];
		} else {
			$similar_rows = $query_data['similar_rows'][0];
		}

		if( !isset( $query_data['order_by'] ) ) {
			$order_by = '';
		} else {
			$order_by = "ORDER BY " . $wpdb->prefix.$query_data['order_by']['table'].'.'.$query_data['order_by']['col'] . ' ' .  $query_data['order_by']['operator'];
		}

		if( !isset( $query_data['group_by'] ) ) {
			$group_by = '';
		} else {
			$group_by = "GROUP BY " . $wpdb->prefix.$query_data['group_by']['table'].'.'.$query_data['group_by']['col'];
		}

		$limit =  isset( $query_data['limit'] ) ? (int) $query_data['limit'] : 10;
		$offset =  isset( $query_data['offset'] ) ? (int) $query_data['offset'] : 0; 

		$type = $query_data['type'];
		$join = $query_data['join'];
		$table_1 = '';
		$table_2 = '';
		$columns = '';
		$x = 2;

		foreach( $query_data['menu_table'] as $table_name => $column ) {
			
			
			$united_rows = '';
			foreach( $column as $col ) {
				if( $similar_rows && $x>2 ) {

					$united_rows .= "'$col:',$wpdb->prefix{$table_name}.$col,'&',";	
				} else {
					$columns .= $wpdb->prefix . $table_name.'.'.$col.',';
				}
			}

			if( $similar_rows && $x>2 ) {
				$united_rows = rtrim( $united_rows, '&,' );
				$columns .= 'GROUP_CONCAT(CONCAT('.$united_rows.') '.$order_by.' SEPARATOR "; ") AS '.$query_data['similar_rows'][1];
			}

			
			if( $x == 2 ) {
				$table_1 = $wpdb->prefix . $table_name;
				$table_1_on = $wpdb->prefix . $table_name.'.'.$query_data['on'][$table_name][0];
			}

			if( $x > 2 ) {
				$table_2 = $wpdb->prefix . $table_name;
				$table_2_on = $wpdb->prefix . $table_name.'.'.$query_data['on'][$table_name][0];
			}

			$x++;
 		}
		$columns = rtrim( $columns, ',' );
 
		
		// if( $similar_rows ) {
		// 	$order_by = '';
		// }
		$query = "$type $columns FROM $table_1 $join $table_2 ON $table_1_on = $table_2_on $where $group_by $order_by LIMIT $limit OFFSET $offset";
		if( empty( $query_data['where'] )  ) {
			$res = $wpdb->get_results( $query );
		} else {
			$res = $wpdb->get_results( $wpdb->prepare( $query, $query_data['where']['val'] ) );
		}
		
		return $res;
	}
	

	/**
	 * Perform a select/delete operation
	 *
	 * @param String    $query_type Define whether it's a "select" or "delete" query
	 * @param String    $table      Database table name
	 * @param String    $where      To define WHERE statement in query 
	 * @param String    $join       To define JOIN statement in query 
	 * @param Array     $columns    To define column names to fetch in the query
	 */
	public function csm_db_join_query( $query_data ) {
		
		return $this->csm_db_join_raw_query( $query_data );
	}
    
    /**
	 * Perform a select/delete operation
	 *
	 * @param String 	$type 		Define whether it is a select or a delete query
	 * @param String 	$table 		Database table name
	 * @param Bool 		$prefix 	Prepend default prefix with table.
	 * @param Array 	$ids 		Database table rows ids 
	 * @param String 	$where 		To define WHERE statement in query 
	 */
	private function csm_db_query_private( $query_type, $table, $params = [], $columns = [], $order_by = '', $limit = '', $offset = '' ) {

		global $wpdb;
	
		$type = false;
	
		if( 'select' == $query_type ) {

			if ( !empty( $columns ) && is_array( $columns ) ) {
				$columns = implode( ', ', $columns );
			} else {
				$columns = '*';
			}
	
			$type = "SELECT $columns FROM";
	
		} elseif( 'delete' == $query_type ) {
	
			$type = 'DELETE FROM';
	
		} elseif( 'drop' == $query_type ) {
	
			$type = 'DROP TABLE';
	
		}
	
		$table = $wpdb->prefix.$table;
	
		$where_params = [];
		$where = '';
	
		if ( !empty( $params ) ) {
	
			$where_clauses = [];
			foreach ( $params as $param ) {
				$where_params[] = $param['value'];
				$where_clauses[] = $param['field'] . ' ' . $param['operator'] . ' ' . $param['type'];
			}
			$where = 'WHERE ' . implode( ' AND ', $where_clauses );
		}
	
		if( 'select' == $query_type && $table ) {
	
			$order_by_clause = !empty( $order_by ) ? ' ORDER BY ' . $order_by : '';
			$limit_clause = !empty( $limit ) ? ' LIMIT ' . $limit : '';
			$offset_clause = !empty( $offset ) ? ' OFFSET ' . $offset : '';
	
			$query = "$type $table $where $order_by_clause $limit_clause $offset_clause";
	
			if ( !empty( $where_params ) ) {
				$res = $wpdb->get_results( $wpdb->prepare( $query, $where_params ) );
			} else {
				$res = $wpdb->get_results( $query );
			}
	
		} else {
	
			$query = "$type $table $where";
			
			if ( !empty( $where_params ) ) {
				$res = $wpdb->query( $wpdb->prepare( $query, $where_params ) );
			} else {
				$res = $wpdb->query( $query );
			}
		}
	
		return $res;
	}
	

	/**
	 * Perform a insert operation
	 *
	 * @param String 	$table 		Database table name
	 * @param Array 	$data 		Data to insert 
	 */
	private function csm_db_insert_private( $table, $data ) {

		global $wpdb;
		$table = $wpdb->prefix . $table;
		$result = $wpdb->insert( $table, $data );
	    return $result;
	}

	/**
	 * Perform a insert operation
	 *
	 * @param String 	$table 		Database table name
	 * @param Array 	$data 		Data to insert 
	 */
	public function csm_db_insert( $table, $data ) {

		return $this->csm_db_insert_private( $table, $data );
	}	

	/**
	 * Perform a select/delete operation
	 *
	 * @param String 	$type 		Define whether it's "select" or "delete" query
	 * @param String 	$table 		Database table name
	 * @param String 	$where 		To define WHERE statement in query 
	 */
	public function csm_db_query( $query_type, $table, $params = [], $columns = '*', $order_by = '', $limit = '', $offset = '' ) {

		return $this->csm_db_query_private( $query_type, $table, $params, $columns, $order_by, $limit, $offset );
	}

	/**
	 * Create a new database table
	 *
	 * @param String 	$table_name 	Name of database table
	 * @param Array 	$columns 		columns of database table
	 */
	/**
     * Create a new database table (Private)
     */
    private function csm_create_db_table_private( $table_name, $columns, $is_prefix=true ) {

        global $wpdb;
        
        if( $is_prefix ) {
            $table_name = $wpdb->prefix . $table_name; 
        } else {
            $table_name = $table_name; 
        }
        
        $table_exists = $wpdb->get_var( $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name ) );
    
        if( $table_exists ) {
            return __( 'Table already exists', 'cafe-sultan-management' );
        } else {
            $sql = "CREATE TABLE `$table_name` ( $columns )";
            $wpdb->query( $sql );
        }
    }

    /**
     * Call this table when passing parameters for the table creation ( Public )
     */
    public function csm_create_db_table( $table_name, $columns, $is_prefix=true ) {

		
        return $this->csm_create_db_table_private( $table_name, $columns, $is_prefix );
    }

	/**
	 * Function to check table exist or not
	 * @param String $table_name
	 */
	private function csm_check_table_exists( $table_name ) {
        
		global $wpdb;
        
		$query = $wpdb->prepare( "SHOW TABLES LIKE %s", $table_name );
		
		if( ($wpdb->get_var( $query ) === $table_name ) === true ) {

			return true;
		} 
		return false;
    }

	/**
	 * call this function to check table exist or not in the other files ( Public )
	 * @param String $table_name
	 */
	public function csm_table_exists( $table_name ) {
		
        return $this->csm_check_table_exists( $table_name );
    }

	
}