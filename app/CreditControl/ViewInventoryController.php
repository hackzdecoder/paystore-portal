<?php

require('../../databases/config/db.config.php');

class ViewInventoryController extends Database {

    public function view_inventory_details(){

        if (isset($_REQUEST['inventory_details'])) {

            if ($_REQUEST['inventory_details'] == 1) {

                header('Content-type: application/json');

                $query_inventory = $this->connection->prepare(

                    "SELECT inventory_stocks.id,
                            inventory_stocks.inventory_id,
                            inventory_stocks.brand_name, 
                            inventory_stocks.description, 
                            inventory_stocks.quantity, 
                            inventory_stocks.price, 
                            inventory_stocks.total_price,
                            inventory_stocks.remarks,
                            inventory_stocks.date, 
                            inventory_stocks.created_at, 
                            inventory_stocks.updated_at,
                            items.item_id,
                            items.item_name,
                            suppliers.supplier_id,
                            suppliers.supplier_name
                    
                    FROM inventory_stocks
                    
                    INNER JOIN items ON inventory_stocks.item_id = items.item_id
        
                    INNER JOIN suppliers ON inventory_stocks.supplier_id = suppliers.supplier_id
                    
                    WHERE inventory_stocks.inventory_id = '".$_REQUEST['inventory_id']."'"
        
                );
        
                $query_inventory->execute();
        
                $inventory = $query_inventory->fetch(PDO::FETCH_ASSOC);

                echo json_encode($inventory);

            }

        }

    }

    public function add_stock(){

        if (isset($_REQUEST['add_stock_details'])) {

            if ($_REQUEST['add_stock_details'] == 2) {

                header('Content-type: application/json');

                $query_stock = $this->connection->prepare(

                    "SELECT inventory_stocks.id,
                            inventory_stocks.inventory_id,
                            inventory_stocks.brand_name, 
                            inventory_stocks.description, 
                            inventory_stocks.quantity, 
                            inventory_stocks.price, 
                            inventory_stocks.total_price, 
                            inventory_stocks.date, 
                            inventory_stocks.created_at, 
                            inventory_stocks.updated_at,
                            items.item_id,
                            items.item_name,
                            suppliers.supplier_id,
                            suppliers.supplier_name
                    
                    FROM inventory_stocks
                    
                    INNER JOIN items ON inventory_stocks.item_id = items.item_id
        
                    INNER JOIN suppliers ON inventory_stocks.supplier_id = suppliers.supplier_id
                    
                    WHERE inventory_stocks.inventory_id = '".$_REQUEST['add_stock_id']."'"
        
                );
        
                $query_stock->execute();
        
                $add_stock_details = $query_stock->fetch(PDO::FETCH_ASSOC);

                echo json_encode($add_stock_details);

            }

        }

    }
    
}

$view_inventory = new ViewInventoryController();
$view_inventory->view_inventory_details();
$view_inventory->add_stock();


?>