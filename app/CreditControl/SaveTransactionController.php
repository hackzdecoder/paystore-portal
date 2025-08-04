<?php

require('../../databases/config/db.config.php');

class SaveTransactionController extends Database {

    public function save_transaction(){

        if (isset($_REQUEST['add_transaction_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_transaction_form'] == 1) {

                $query_save_transaction_item = $this->connection->prepare(

                    "INSERT INTO transactions (transaction_id, inventory_id, client_id, equipment, quantity, price, total_price, markup_total, markup_value, remarks, date_transaction, status, created_at, updated_at) 
                    
                    VALUES (:transaction_id, :inventory_id, :client_id, :equipment, :quantity, :price, :total_price, :markup_total, :markup_value, :remarks, :date_transaction, :status, :created_at, :updated_at)"
        
                );

                $transaction_id = md5(uniqid());

                $transaction_status = 0;

                $markup_value = number_format($_REQUEST['transaction_markup'], 2, '.', ''); 

                $query_save_transaction_item->bindParam(':transaction_id', $transaction_id);
                $query_save_transaction_item->bindParam(':inventory_id', $_REQUEST['inventory_id']);
                $query_save_transaction_item->bindParam(':client_id', $_REQUEST['client_id']);
                $query_save_transaction_item->bindParam(':equipment', $_REQUEST['transaction_equipment']);
                $query_save_transaction_item->bindParam(':quantity', $_REQUEST['transaction_equipment_quantity']);
                $query_save_transaction_item->bindParam(':price', $_REQUEST['transaction_equipment_price']);
                $query_save_transaction_item->bindParam(':total_price', $_REQUEST['transaction_equipment_total_price']);
                $query_save_transaction_item->bindParam(':markup_total', $_REQUEST['transaction_accumulated_amount']);
                $query_save_transaction_item->bindParam(':markup_value', $markup_value);
                $query_save_transaction_item->bindParam(':remarks', $_REQUEST['transaction_remarks']);
                $query_save_transaction_item->bindParam(':date_transaction', $_REQUEST['transaction_date']);
                $query_save_transaction_item->bindParam(':status', $transaction_status);
                $query_save_transaction_item->bindParam(':created_at', $date_time);
                $query_save_transaction_item->bindParam(':updated_at', $date_time);
                $query_save_transaction_item->execute();

                $query_inventory_item = $this->connection->prepare(
                
                    "SELECT brand_name, quantity, total_price
                    
                    FROM inventory_stocks
                    
                    WHERE inventory_id = :inventory_id"
        
                );
    
                $query_inventory_item->bindParam(':inventory_id', $_REQUEST['inventory_id']);
                $query_inventory_item->execute();

                $inventory_item = $query_inventory_item->fetch(PDO::FETCH_ASSOC);

                $query_inventory_update = $this->connection->prepare(
                
                    "UPDATE inventory_stocks SET 

                    quantity = :update_quantity,

                    total_price = :update_total_price
                    
                    WHERE inventory_id = :inventory_id"
        
                );

                $update_stocks = abs($_REQUEST['transaction_equipment_quantity'] - $inventory_item['quantity']);
                $update_total_price_stocks = number_format(abs($_REQUEST['transaction_equipment_price'] - $inventory_item['total_price']), 2, '.', '');
    
                $query_inventory_update->bindParam(':inventory_id', $_REQUEST['inventory_id']);
                $query_inventory_update->bindParam(':update_quantity', $update_stocks);
                $query_inventory_update->bindParam(':update_total_price', $update_total_price_stocks);
                $query_inventory_update->execute();

                $query_item = $this->connection->prepare(
                
                    "SELECT item_name FROM items
                    
                    WHERE item_id = :item_id"
        
                );
    
                $query_item->bindParam(':item_id', $_REQUEST['item_id']);
                $query_item->execute();
    
                $item = $query_item->fetch(PDO::FETCH_ASSOC);

                $markup_value =  $_REQUEST['transaction_markup'];

                $log_activity = "Transaction has been added by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                (Equiment : ".$item['item_name']." (Brand name : ".$inventory_item['brand_name']."),
                Quantity : ".$_REQUEST['transaction_equipment_quantity'].", 
                Price : ".number_format($_REQUEST['transaction_equipment_price'], 2, '.', ',').",
                Markup Percentage : ". $markup_value ."%
                Total Amount of : ". number_format($_REQUEST['transaction_accumulated_amount'], 2, '.', ',') .")";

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
                    'title' => 'Transaction has been successfully saved',
                );

                echo json_encode($response);

            }

        }

    }

    public function update_transaction_status(){

        if (isset($_REQUEST['update_transaction_status'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['update_transaction_status'] == 1) {

                $query_update_transaction = $this->connection->prepare(
    
                    "UPDATE transactions SET 
                    remarks = :remarks, 
                    status = :transaction_status,
                    updated_at = :updated_at

                    WHERE transaction_id = :transaction_id"
                    
                );

                $query_update_transaction->bindParam(':transaction_id', $_REQUEST['transaction_id']);
                $query_update_transaction->bindParam(':remarks', $_REQUEST['update_transaction_remarks']);
                $query_update_transaction->bindParam(':transaction_status', $_REQUEST['update_transaction_status']);
                $query_update_transaction->bindParam(':updated_at', $date_time);
                $query_update_transaction->execute();

                $log_activity = "Transaction has been marked as delivered by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                (Client Name : ".$_REQUEST['name_of_franchisee'].")
                (Availed Item : ".$_REQUEST['availed_equipment']." (Brand name : ".$_REQUEST['availed_brand_name']."),
                Quantity : ".$_REQUEST['availed_quantity'].", 
                Price : ".number_format($_REQUEST['availed_price'], 2, '.', ',').",
                Markup Percentage : ". $_REQUEST['availed_markup_value'] ."%
                Total Amount of : ". number_format($_REQUEST['availed_total_costs'], 2, '.', ',') .")
                Remarks : " . $_REQUEST['update_transaction_remarks'];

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
                    'title' => 'Transaction has been successfully delivered',
                );

                echo json_encode($response);

            } else if ($_REQUEST['update_transaction_status'] == 2) {

                $query_update_transaction = $this->connection->prepare(
    
                    "UPDATE transactions SET
                    remarks = :remarks,  
                    status = :transaction_status, 
                    updated_at = :updated_at

                    WHERE transaction_id = :transaction_id"
                    
                );

                $query_update_transaction->bindParam(':transaction_id', $_REQUEST['transaction_id']);
                $query_update_transaction->bindParam(':remarks', $_REQUEST['update_transaction_remarks']);
                $query_update_transaction->bindParam(':transaction_status', $_REQUEST['update_transaction_status']);
                $query_update_transaction->bindParam(':updated_at', $date_time);
                $query_update_transaction->execute();

                $log_activity = "Transaction has been cancelled by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                (Client Name : ".$_REQUEST['name_of_franchisee'].")
                (Availed Item : ".$_REQUEST['availed_equipment']." (Brand name : ".$_REQUEST['availed_brand_name']."),
                Quantity : ".$_REQUEST['availed_quantity'].", 
                Price : ".number_format($_REQUEST['availed_price'], 2, '.', ',').",
                Markup Percentage : ". $_REQUEST['availed_markup_value'] ."%
                Total Amount of : ". number_format($_REQUEST['availed_total_costs'], 2, '.', ',') .")
                Remarks : " . $_REQUEST['update_transaction_remarks'];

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
                    'title' => 'Transaction has been successfully cancelled',
                );

                echo json_encode($response);

            } else if ($_REQUEST['update_transaction_status'] == 4) {

                $query_update_inventory = $this->connection->prepare(
                
                    "UPDATE inventory_stocks SET

                    quantity = :quantity,
                    price = :price,
                    total_price = :total_price,
                    remarks = :remarks,
                    updated_at = :updated_at

                    WHERE inventory_id = :inventory_id"
                    
                );

                $update_quantity = $_REQUEST['existing_quantity'] + $_REQUEST['availed_quantity'];
                $update_price = number_format($_REQUEST['availed_price'], 2, '.', '');
                $update_total_price = number_format($_REQUEST['availed_total_costs'], 2, '.', '');

                $query_update_inventory->bindParam(':inventory_id', $_REQUEST['inventory_id']);
                $query_update_inventory->bindParam(':quantity', $update_quantity);
                $query_update_inventory->bindParam(':price', $update_price);
                $query_update_inventory->bindParam(':total_price', $update_total_price);
                $query_update_transaction->bindParam(':remarks', $_REQUEST['update_transaction_remarks']);
                $query_update_inventory->bindParam(':updated_at', $date_time);
                $query_update_inventory->execute();


                $log_activity = "Equipment ".$_REQUEST['availed_equipment']." (Brand name : ".$_REQUEST['availed_brand_name'].") 
                has been retained by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ") from 
                (Client Name : ".$_REQUEST['name_of_franchisee'].")
                Quantity : ".$_REQUEST['availed_quantity'].", 
                Price : ".number_format($_REQUEST['availed_price'], 2, '.', ',').",
                Markup Percentage : ". $_REQUEST['availed_markup_value'] ."%
                Total Amount of : ". number_format($_REQUEST['availed_total_costs'], 2, '.', ',') .")
                Remarks : " . $_REQUEST['update_transaction_remarks'] . "";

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

                $query_update_transaction = $this->connection->prepare(
    
                    "DELETE FROM transactions WHERE transaction_id = :transaction_id"
                    
                );

                $query_update_transaction->bindParam(':transaction_id', $_REQUEST['transaction_id']);
                $query_update_transaction->execute();

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Equipment has been successfully retained to inventory',
                );

                echo json_encode($response);

            } else if ($_REQUEST['update_transaction_status'] == 5) {

                $query_update_transaction = $this->connection->prepare(
    
                    "UPDATE transactions SET 
                    remarks = :remarks,
                    status = :transaction_status, 
                    updated_at = :updated_at

                    WHERE transaction_id = :transaction_id"
                    
                );

                $query_update_transaction->bindParam(':transaction_id', $_REQUEST['transaction_id']);
                $query_update_transaction->bindParam(':remarks', $_REQUEST['update_transaction_remarks']);
                $query_update_transaction->bindParam(':transaction_status', $_REQUEST['update_transaction_status']);
                $query_update_transaction->bindParam(':updated_at', $date_time);
                $query_update_transaction->execute();

                $log_activity = "Equipment has been moved to damage / defect transactions
                (Client Name : ".$_REQUEST['name_of_franchisee'].")
                (Availed Item : ".$_REQUEST['availed_equipment']." (Brand name : ".$_REQUEST['availed_brand_name']."),
                Quantity : ".$_REQUEST['availed_quantity'].", 
                Price : ".number_format($_REQUEST['availed_price'], 2, '.', ',').",
                Markup Percentage : ". $_REQUEST['availed_markup_value'] ."%
                Total Amount of : ". number_format($_REQUEST['availed_total_costs'], 2, '.', ',') .")
                Remarks : " . $_REQUEST['update_transaction_remarks'] . " processed by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Equipment has been successfully moved to damaged and defect transaction',
                );

                echo json_encode($response);

            }
            
        }

    }

    public function return_item(){

        if (isset($_REQUEST['update_return_item_status'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['update_return_item_status'] == 3) {

                $query_update_transaction = $this->connection->prepare(

                    "UPDATE transactions SET 
                    remarks = :remarks, 
                    status = :transaction_status,
                    updated_at = :updated_at

                    WHERE transaction_id = :transaction_id"
                    
                );

                $query_update_transaction->bindParam(':transaction_id', $_REQUEST['return_transaction_id']);
                $query_update_transaction->bindParam(':remarks', $_REQUEST['update_return_item_remarks']);
                $query_update_transaction->bindParam(':transaction_status', $_REQUEST['update_return_item_status']);
                $query_update_transaction->bindParam(':updated_at', $date_time);
                $query_update_transaction->execute();

                $log_activity = "Equipment ".$_REQUEST['return_equipment']." (Brand name : ".$_REQUEST['return_item_brand_name'].") 
                has been returned by : 
                (Client Name : ".$_REQUEST['return_name_of_franchisee'].")
                Quantity : ".$_REQUEST['return_quantity'].", 
                Price : ".number_format($_REQUEST['return_price'], 2, '.', ',').",
                Markup Percentage : ". $_REQUEST['return_markup_value'] ."%
                Total Amount of : ". number_format($_REQUEST['return_total_costs'], 2, '.', ',') .")
                Remarks : " . $_REQUEST['update_return_item_remarks'] . ", processed by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

                $query_log_activity = $this->connection->prepare(
            
                    "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                    
                    VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)"
                
                );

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
                    'title' => 'Transaction has been successfully returned',
                );

                echo json_encode($response);

            }

        }

    }
    
}

$save_transaction = new SaveTransactionController();
$save_transaction->save_transaction();
$save_transaction->update_transaction_status();
$save_transaction->return_item();


?>