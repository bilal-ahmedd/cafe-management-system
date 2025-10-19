<?php 

/**
 * This functions checks for the class that if it is exists then check for the files
 * & create and objects of the classes and calls the classes functions 
 * @return void
 */
function csm_configure_db() {

    require_once CSM_INCLUDES_DIR . 'db/db.query.php'; 
    require_once CSM_INCLUDES_DIR . 'db/models/class.admin.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.demand.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.emp.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.emp_attend.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.menu_category.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.menu.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.menu_ingred.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.vendor.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_item.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_category.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_management.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.order.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.order_items.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.sale.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.sale_meta.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.items.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_payments.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.inventory_payment_details.php';
    require_once CSM_INCLUDES_DIR . 'db/models/class.employee_salary.php';
    
    $employee_table = new CSM_Create_Employee();
    $employee_table->create_table();
    $employee_attendance = new CSM_Create_Employee_Attendance();
    $employee_attendance->create_table();
    $inventory_table = new CSM_Create_Inventory();
    $inventory_table->create_table();
    $inventory_item_table = new CSM_Create_Inventory_Item();
    $inventory_item_table->create_table();
    $inventory_category_table = new CSM_Create_Inventory_Category();
    $inventory_category_table->create_table();
    $vendor = new CSM_Create_Vendor();
    $vendor->create_table();
    $menu_category = new CSM_Create_Menu_Category();
    $menu_category->create_table();
    $menu = new CSM_Create_Menu();
    $menu->create_table();
    $menu_ingredient = new CSM_Create_Menu_Ingredient();
    $menu_ingredient->create_table();
    $admin = new CSM_Create_Admin();
    $admin->create_table();
    $sale = new CSM_Create_Sale();
    $sale->create_table();
    $sale_meta = new CSM_Create_Sale_Meta();
    $sale_meta->create_table();
    $inventory_management = new CSM_Create_Inventory_Management();
    $inventory_management->create_table();
    $item = new CSM_Create_Item();
    $item->create_table();
    $inventory_payments = new CSM_Create_Inventory_Payments();
    $inventory_payments->create_table();
    $inventory_payment_details = new CSM_Create_Inventory_Payment_Details();
    $inventory_payment_details->create_table();
    $empoyee_salary = new CSM_Create_Salary();
    $empoyee_salary->create_table();
    
    $order = new CSM_Create_Order();
    $order_items  = new CSM_Create_Order_Items();
    $demand = new CSM_Create_Demand();
}