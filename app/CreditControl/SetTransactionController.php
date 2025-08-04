<?php

require('../../databases/config/db.config.php');

class SetTransactionController extends Database {

    public function set_transaction(){

        if (isset($_REQUEST['transaction_form'])) {

            header('Content-type: application/json');

            $query_set_transaction = $this->connection->prepare(
                    
                "SELECT transactions.id, 
                        transactions.transaction_id, 
                        transactions.inventory_id, 
                        transactions.client_id, 
                        transactions.equipment,
                        transactions.quantity, 
                        transactions.price,
                        transactions.total_price,
                        transactions.markup_total,
                        transactions.markup_value,
                        transactions.remarks,
                        transactions.status,
                        transactions.date_transaction,
                        transactions.updated_at,
                        clients.client_id,
                        clients.contract_id,
                        clients.name_of_franchisee,
                        clients.created_at,
                        inventory_stocks.item_id,
                        inventory_stocks.brand_name,
                        inventory_stocks.quantity AS existing_quantity,
                        inventory_stocks.description,
                        items.item_id,
                        items.item_name
                        
                FROM transactions
                
                INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

                INNER JOIN items ON inventory_stocks.item_id = items.item_id

                INNER JOIN clients ON transactions.client_id = clients.client_id
                
                WHERE transactions.transaction_id = '".trim($_REQUEST['transaction_id'], "'")."'"
                
            );
            
            $query_set_transaction->execute();

            $set_transaction = $query_set_transaction->fetch(PDO::FETCH_ASSOC);

            echo json_encode($set_transaction);

        }

    }
    
}

$set_transaction_update = new SetTransactionController();
$set_transaction_update->set_transaction();


?>