<?php

require('../../databases/config/db.config.php');

class ViewExpensesController extends Database {

    public function view_expenses(){

        if (isset($_REQUEST['receipt_no'])) {

            header('Content-type: application/json');

            $query_expenses = $this->connection->prepare(
                    
                "SELECT tin_no, invoice_no, type_expense, description, quantity, amount, total_amount, requested_by, date_expense, created_at, updated_at
                
                FROM expenses WHERE invoice_no = '".$_REQUEST['receipt_no']."' || tin_no = '".$_REQUEST['receipt_no']."'"
                
            );
            
            $query_expenses->execute();

            $expenses_data = $query_expenses->fetch(PDO::FETCH_ASSOC);

            echo json_encode($expenses_data);

        }

    }
    
}

$update_expenses = new ViewExpensesController();
$update_expenses->view_expenses();


?>