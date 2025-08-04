<?php

require('../../databases/config/db.config.php');

class ItemController extends Database {

    public function view_item_details(){

        if (isset($_REQUEST['item_details'])) {

            if ($_REQUEST['item_details'] == 1) {

                header('Content-type: application/json');

                $query_item_inventory = $this->connection->prepare(

                    "SELECT inventory_stocks.id,
                            inventory_stocks.inventory_id,
                            inventory_stocks.item_id,
                            inventory_stocks.brand_name, 
                            inventory_stocks.description, 
                            inventory_stocks.quantity, 
                            inventory_stocks.price, 
                            inventory_stocks.total_price, 
                            inventory_stocks.date, 
                            inventory_stocks.created_at, 
                            inventory_stocks.updated_at,
                            items.item_name
                    
                    FROM inventory_stocks
                    
                    INNER JOIN items ON inventory_stocks.item_id = items.item_id
                    
                    WHERE inventory_stocks.inventory_id = '".$_REQUEST['inventory_id']."'"
        
                );
        
                $query_item_inventory->execute();
        
                $item_inventory = $query_item_inventory->fetch(PDO::FETCH_ASSOC);

                echo json_encode($item_inventory);

            }

        }

    }
    
}

$item_details = new ItemController();
$item_details->view_item_details();


?>