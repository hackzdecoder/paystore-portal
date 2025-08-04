<?php

require('../../databases/config/db.config.php');

class SaveInventoryController extends Database {

    protected function generateID($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function save_inventory_form(){

        if (isset($_REQUEST['add_inventory_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_inventory_form'] == 1) {

                $query_add_inventory = $this->connection->prepare(
                
                    "INSERT INTO inventory_stocks (inventory_id, item_id, supplier_id, brand_name, description, quantity, price, total_price, remarks, date, created_at, updated_at) 
                    
                    VALUES (:inventory_id, :item_id, :supplier_id, :brand_name, :description, :quantity, :price, :total_price, :remarks, :date, :created_at, :updated_at)"
                    
                );

                $generate_id = md5($this->generateID());

                $add_price = number_format($_REQUEST['item_price'], 2, '.', '');
                $add_total_price = number_format($_REQUEST['item_total_price'], 2, '.', '');

                $query_add_inventory->bindParam(':inventory_id', $generate_id);                
                $query_add_inventory->bindParam(':item_id', $_REQUEST['equipment']);
                $query_add_inventory->bindParam(':supplier_id', $_REQUEST['supplier_name_id']);
                $query_add_inventory->bindParam(':brand_name', $_REQUEST['brand_name']);
                $query_add_inventory->bindParam(':description', $_REQUEST['item_description']);
                $query_add_inventory->bindParam(':quantity', $_REQUEST['item_quantity']);
                $query_add_inventory->bindParam(':price', $add_price);
                $query_add_inventory->bindParam(':total_price', $add_total_price);
                $query_add_inventory->bindParam(':remarks', $_REQUEST['item_remarks']);
                $query_add_inventory->bindParam(':date', $_REQUEST['inventory_date']);
                $query_add_inventory->bindParam(':created_at', $date_time);
                $query_add_inventory->bindParam(':updated_at', $date_time);
                $query_add_inventory->execute();
    
                $query_item = $this->connection->prepare(
                
                    "SELECT item_name FROM items WHERE item_id = :equipment"
        
                );
    
                $query_item->bindParam(':equipment', $_REQUEST['equipment']);
                $query_item->execute();
    
                $item = $query_item->fetch(PDO::FETCH_ASSOC);
    
                $log_activity = "Inventory has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                    
                with (Equipment : ". $item['item_name'] .", Brand Name : ". $_REQUEST['brand_name'] .", quantity of : ". $_REQUEST['item_quantity'] .") " . $_REQUEST['item_description'] . ", with
                
                price of : ₱ ".$add_price." and total amount of ₱ ".$add_total_price."";
    
                $query_log_activity = $this->connection->prepare(
            
                    "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                    
                    VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                    
                ");
    
                $activity_id = md5(strtoupper(uniqid()));
                
                $query_log_activity->bindParam(':activity_id', $activity_id);
                $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
                $query_log_activity->bindParam(':role', $_REQUEST['role']);
                $query_log_activity->bindParam(':description', $log_activity);
                $query_log_activity->bindParam(':created_at', $date_time);
                $query_log_activity->bindParam(':updated_at', $date_time);
                $query_log_activity->execute();
    
                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Inventory has been successfully added',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function update_inventory_form(){

        if (isset($_REQUEST['update_inventory_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['update_inventory_form'] == 1) {

                $query_update_inventory = $this->connection->prepare(
                
                    "UPDATE inventory_stocks SET

                    supplier_id = :supplier_id,
                    item_id = :item_id,                    
                    brand_name = :brand_name,
                    description = :description,
                    quantity = :quantity,
                    price = :price,
                    total_price = :total_price,
                    remarks = :remarks,
                    date = :date,
                    updated_at = :updated_at

                    WHERE inventory_id = :inventory_id"
                    
                );

                $supplier = $_REQUEST['supplier_id'] . $_REQUEST['edit_supplier_name_id'];
                $item = $_REQUEST['equipment_id'] . $_REQUEST['edit_equipment_id'];

                $update_price = number_format($_REQUEST['edit_item_price'], 2, '.', '');
                $update_total_price = number_format($_REQUEST['edit_item_total_price'], 2, '.', '');

                $query_update_inventory->bindParam(':inventory_id', $_REQUEST['edit_inventory_id']);
                $query_update_inventory->bindParam(':supplier_id', $supplier);
                $query_update_inventory->bindParam(':item_id', $item);
                $query_update_inventory->bindParam(':brand_name', $_REQUEST['edit_brand_name']);
                $query_update_inventory->bindParam(':description', $_REQUEST['edit_item_description']);
                $query_update_inventory->bindParam(':quantity', $_REQUEST['edit_item_quantity']);
                $query_update_inventory->bindParam(':price', $update_price);
                $query_update_inventory->bindParam(':total_price', $update_total_price);
                $query_update_inventory->bindParam(':remarks', $_REQUEST['edit_item_remarks']);
                $query_update_inventory->bindParam(':date', $_REQUEST['edit_inventory_date']);
                $query_update_inventory->bindParam(':updated_at', $date_time);
                $query_update_inventory->execute();
    
                $query_item = $this->connection->prepare(
                
                    "SELECT item_name FROM items WHERE item_id = :equipment"
        
                );

                $equipment_item = $_REQUEST['equipment_id'] . $_REQUEST['edit_equipment_id'];
    
                $query_item->bindParam(':equipment', $equipment_item);
                $query_item->execute();
    
                $item = $query_item->fetch(PDO::FETCH_ASSOC);
    
                $log_activity = "Inventory has been updated by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                    
                with (Equipment : ". $item['item_name'] .", Brand Name : ". $_REQUEST['edit_brand_name'] .", quantity of : ". $_REQUEST['edit_item_quantity'] .") " . $_REQUEST['edit_item_description'] . ", with
                
                price of : ₱ ".number_format($_REQUEST['edit_item_price'], 2, '.', ',')." and total amount of ₱ ".$_REQUEST['edit_item_total_price']." Remarks : ".$_REQUEST['edit_item_remarks']."";
    
                $query_log_activity = $this->connection->prepare(
            
                    "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                    
                    VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                    
                ");
    
                $activity_id = md5(strtoupper(uniqid()));
                
                $query_log_activity->bindParam(':activity_id', $activity_id);
                $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
                $query_log_activity->bindParam(':role', $_REQUEST['role']);
                $query_log_activity->bindParam(':description', $log_activity);
                $query_log_activity->bindParam(':created_at', $date_time);
                $query_log_activity->bindParam(':updated_at', $date_time);
                $query_log_activity->execute();
    
                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Inventory has been successfully updated',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function add_stock_form(){

        if (isset($_REQUEST['add_stock_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_stock_form'] == 1) {

                $query_add_stock = $this->connection->prepare(
                
                    "UPDATE inventory_stocks SET quantity = :update_quantity, total_price = :update_total_price, updated_at = :updated_at WHERE inventory_id = :inventory_id"
                    
                );

                $update_quantity = $_REQUEST['add_stock_existing_quantity'] + $_REQUEST['add_stock_item_quantity'];
                $update_total_price = number_format($_REQUEST['add_stock_existing_total_price'] + $_REQUEST['add_stock_item_total_price'], 2, '.', '');

                $query_add_stock->bindParam(':inventory_id', $_REQUEST['add_stock_inventory_id']);                
                $query_add_stock->bindParam(':update_quantity', $update_quantity);
                $query_add_stock->bindParam(':update_total_price', $update_total_price);
                $query_add_stock->bindParam(':updated_at', $date_time);
                $query_add_stock->execute();
    
                $query_item = $this->connection->prepare(
                
                    "SELECT item_name FROM items WHERE item_id = :equipment"
        
                );
    
                $query_item->bindParam(':equipment', $_REQUEST['add_stock_item_id']);
                $query_item->execute();
    
                $item = $query_item->fetch(PDO::FETCH_ASSOC);
    
                $log_activity = "Stock has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                    
                with (Equipment : ". $item['item_name'] .", Brand Name : ". $_REQUEST['add_stock_brand_name'] .", quantity of : ". $_REQUEST['add_stock_item_quantity'] .") " . $_REQUEST['add_stock_description'] . ", with
                
                price of : ₱ ".$_REQUEST['add_stock_item_price']." and total amount of ₱ ".$_REQUEST['add_stock_item_total_price']."";
    
                $query_log_activity = $this->connection->prepare(
            
                    "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                    
                    VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                    
                ");
    
                $activity_id = md5(strtoupper(uniqid()));
                
                $query_log_activity->bindParam(':activity_id', $activity_id);
                $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
                $query_log_activity->bindParam(':role', $_REQUEST['role']);
                $query_log_activity->bindParam(':description', $log_activity);
                $query_log_activity->bindParam(':created_at', $date_time);
                $query_log_activity->bindParam(':updated_at', $date_time);
                $query_log_activity->execute();
    
                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Inventory has been successfully added',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function delete_inventory(){

        if (isset($_REQUEST['delete_inventory_details'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            $query_item = $this->connection->prepare(
                
                "SELECT inventory_stocks.brand_name,
                        items.item_name
                
                FROM inventory_stocks 

                INNER JOIN items ON inventory_stocks.item_id = items.item_id
                
                WHERE inventory_id = :inventory_id"
    
            );

            $query_item->bindParam(':inventory_id', $_REQUEST['inventory_id']);
            $query_item->execute();

            $item = $query_item->fetch(PDO::FETCH_ASSOC);

            $log_activity = "Inventory ".$item['brand_name']." (".$item['item_name'].") has been successfully deleted by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

            $query_log_activity = $this->connection->prepare(
        
                "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                
                VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                
            ");

            $activity_id = md5(strtoupper(uniqid()));
            
            $query_log_activity->bindParam(':activity_id', $activity_id);
            $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
            $query_log_activity->bindParam(':role', $_REQUEST['role']);
            $query_log_activity->bindParam(':description', $log_activity);
            $query_log_activity->bindParam(':created_at', $date_time);
            $query_log_activity->bindParam(':updated_at', $date_time);
            $query_log_activity->execute();

            $query_delete_inventory = $this->connection->prepare(
                
                "DELETE FROM inventory_stocks WHERE inventory_id = :inventory_id"
                
            );

            $query_delete_inventory->bindParam(':inventory_id', $_REQUEST['inventory_id']);            
            $query_delete_inventory->execute();

            $response = array(
                'status'=> 1,
                'icon' => 'success',
                'title' => 'Inventory has been successfully deleted',
            );

            echo json_encode($response);

        }

    }

    public function add_item(){

        if (isset($_REQUEST['add_item_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_item_form'] == 1) {

                $query_add_item = $this->connection->prepare(
                
                    "INSERT INTO items (item_id, item_name, created_at, updated_at) 
                    
                    VALUES (:item_id, :item_name, :created_at, :updated_at)"
                    
                );

                $generate_id = strtoupper(substr(md5($this->generateID()), 0, 10));

                $query_add_item->bindParam(':item_id', $generate_id);
                $query_add_item->bindParam(':item_name', $_REQUEST['add_item_name']);
                $query_add_item->bindParam(':created_at', $date_time);
                $query_add_item->bindParam(':updated_at', $date_time);
                $query_add_item->execute();

                $log_activity = "Item ".$_REQUEST['add_item_name']." has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

                $query_log_activity = $this->connection->prepare(
            
                    "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                    
                    VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                    
                ");

                $activity_id = md5(strtoupper(uniqid()));
                
                $query_log_activity->bindParam(':activity_id', $activity_id);
                $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
                $query_log_activity->bindParam(':role', $_REQUEST['role']);
                $query_log_activity->bindParam(':description', $log_activity);
                $query_log_activity->bindParam(':created_at', $date_time);
                $query_log_activity->bindParam(':updated_at', $date_time);
                $query_log_activity->execute();

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Item has been successfully Added',
                );

                echo json_encode($response);

            }

        }

    }

    public function delete_item_details(){

        if (isset($_REQUEST['delete_item_details'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            $query_item = $this->connection->prepare(
                
                "SELECT item_name
                
                FROM items
                
                WHERE item_id = :item_id"
    
            );

            $query_item->bindParam(':item_id', $_REQUEST['item_id']);
            $query_item->execute();

            $item = $query_item->fetch(PDO::FETCH_ASSOC);

            $log_activity = "Item ".$item['item_name']." has been successfully deleted by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

            $query_log_activity = $this->connection->prepare(
        
                "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                
                VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                
            ");

            $activity_id = md5(strtoupper(uniqid()));
            
            $query_log_activity->bindParam(':activity_id', $activity_id);
            $query_log_activity->bindParam(':user_id', $_REQUEST['user_id']);
            $query_log_activity->bindParam(':role', $_REQUEST['role']);
            $query_log_activity->bindParam(':description', $log_activity);
            $query_log_activity->bindParam(':created_at', $date_time);
            $query_log_activity->bindParam(':updated_at', $date_time);
            $query_log_activity->execute();

            $query_delete_inventory = $this->connection->prepare(
                
                "DELETE FROM items WHERE item_id = :item_id"
                
            );

            $query_delete_inventory->bindParam(':item_id', $_REQUEST['item_id']);            
            $query_delete_inventory->execute();

            $response = array(
                'status'=> 1,
                'icon' => 'success',
                'title' => 'Item has been successfully deleted',
            );

            echo json_encode($response);

        }

    }
    
}

$update_inventory = new SaveInventoryController();
$update_inventory->save_inventory_form();
$update_inventory->update_inventory_form();
$update_inventory->add_stock_form();
$update_inventory->delete_inventory();
$update_inventory->add_item();
$update_inventory->delete_item_details();

?>