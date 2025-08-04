<?php

require('../../databases/config/db.config.php');

class SaveExpensesController extends Database {

    public function update_form_expenses(){

        if (isset($_REQUEST['update_expenses_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            $type_expenses = array(

                1 => 'Voucher',
                2 => 'With Tax Receipt',  

            );

            if ($_REQUEST['update_expenses_form'] == 1) {

                if ($_REQUEST['type_expense'] == 1) {

                    $query_expenses = $this->connection->prepare(
                
                        "INSERT INTO expenses (invoice_no, type_expense, description, quantity, amount, total_amount, requested_by, date_expense, created_at, updated_at) 
                        
                        VALUES (:invoice_no, :type_expense, :description, :quantity, :amount, :total_amount, :requested_by, :date_expense, :created_at, :updated_at)"
                        
                    );
                    
                    $query_expenses->bindParam(':invoice_no', $_REQUEST['invoice_no']);
                    $query_expenses->bindParam(':type_expense', $_REQUEST['type_expense']);
                    $query_expenses->bindParam(':description', $_REQUEST['description']);
                    $query_expenses->bindParam(':quantity', $_REQUEST['expense_quantity']);
                    $query_expenses->bindParam(':amount', $_REQUEST['expense_amount']);
                    $query_expenses->bindParam(':total_amount', $_REQUEST['expense_total_amount']);
                    $query_expenses->bindParam(':requested_by', $_REQUEST['requested_by']);
                    $query_expenses->bindParam(':date_expense', $_REQUEST['date_expense']);
                    $query_expenses->bindParam(':created_at', $date_time);
                    $query_expenses->bindParam(':updated_at', $date_time);
                    $query_expenses->execute();
                    

                    $log_activity = "Expenses has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                
                    with (Expense Type : ". $type_expenses[$_REQUEST['type_expense']] .", Invoice No. : ". $_REQUEST['invoice_no'] .") " . $_REQUEST['description'] . ", with
                    
                    amount of : ".$_REQUEST['expense_amount']." and total amount of ".$_REQUEST['expense_total_amount']."";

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
                        'title' => 'Expenses has been successfully added',
                    );
        
                    echo json_encode($response);


                } else if ($_REQUEST['type_expense'] == 2) {

                    $query_expenses = $this->connection->prepare(
                
                        "INSERT INTO expenses (tin_no, type_expense, description, quantity, amount, total_amount, requested_by, date_expense, created_at, updated_at) 
                        
                        VALUES (:tin_no, :type_expense, :description, :quantity, :amount, :total_amount, :requested_by, :date_expense, :created_at, :updated_at)"
                        
                    );

                    $amount = number_format($_REQUEST['expense_amount'], 2, '.', '');
                    
                    $query_expenses->bindParam(':tin_no', $_REQUEST['receipt_tin_no']);
                    $query_expenses->bindParam(':type_expense', $_REQUEST['type_expense']);
                    $query_expenses->bindParam(':description', $_REQUEST['description']);
                    $query_expenses->bindParam(':quantity', $_REQUEST['expense_quantity']);
                    $query_expenses->bindParam(':amount', $amount);
                    $query_expenses->bindParam(':total_amount', $_REQUEST['expense_total_amount']);
                    $query_expenses->bindParam(':requested_by', $_REQUEST['requested_by']);
                    $query_expenses->bindParam(':date_expense', $_REQUEST['date_expense']);
                    $query_expenses->bindParam(':created_at', $date_time);
                    $query_expenses->bindParam(':updated_at', $date_time);
                    $query_expenses->execute();


                    $log_activity = "Expenses has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                
                    with (Expense Type : ". $type_expenses[$_REQUEST['type_expense']] .", Tin No. : ". $_REQUEST['receipt_tin_no'] .") " . $_REQUEST['description'] . ", with
                    
                    amount of : ".$_REQUEST['expense_amount']." and total amount of ".$_REQUEST['expense_total_amount']."";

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
                        'title' => 'Expenses has been successfully added',
                    );
        
                    echo json_encode($response);

                }

            } else if ($_REQUEST['update_expenses_form'] == 2) {


                $query_expenses = $this->connection->prepare(
                
                    "SELECT tin_no, invoice_no, type_expense, description, quantity, amount, total_amount, requested_by, date_expense
                    
                    FROM expenses WHERE invoice_no = '".$_REQUEST['receipt_no']."' || tin_no = '".$_REQUEST['receipt_no']."'"
                    
                );
                
                $query_expenses->execute();

                $receipt_no = $query_expenses->fetch(PDO::FETCH_ASSOC);

                $log_activity = "Expenses has been deleted by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")
                
                with (Expense Type : ". $type_expenses[$receipt_no['type_expense']] .", Receipt No. : ". $receipt_no['invoice_no'] . $receipt_no['tin_no'] .") " . $receipt_no['description'] . ", with
                
                amount of : ".$receipt_no['amount']." and total amount of ".$receipt_no['total_amount']."";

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


                $query_delete_expenses = $this->connection->prepare(
                
                    "DELETE FROM expenses WHERE tin_no = :tin_no || invoice_no = :invoice_no"
                    
                );

                $query_delete_expenses->bindParam(':tin_no', $_REQUEST['receipt_no']);
                $query_delete_expenses->bindParam(':invoice_no', $_REQUEST['receipt_no']);
                $query_delete_expenses->execute();

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Deleted Successfully',
                );
    
                echo json_encode($response);

            }

        }

    }
    
}

$update_expenses = new SaveExpensesController();
$update_expenses->update_form_expenses();


?>