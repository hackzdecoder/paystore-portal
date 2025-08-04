<?php

require('../../databases/config/db.config.php');

class ConfirmPayment extends Database {

    public function confirm_payment(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['confirm_payment'])) {

            header('Content-type: application/json');

            if ($_REQUEST['confirm_payment'] == 0) {

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Payment has been cancelled',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['confirm_payment'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $payment_status = 1;

                $query_confirm_payment = $this->connection->prepare(
        
                    "UPDATE contracts SET payment_status = :payment_status

                    WHERE contract_id = '".$_REQUEST['contract_id']."'"
                    
                );

                $query_confirm_payment->bindParam(':payment_status', $payment_status); 
                $query_confirm_payment->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " payment has been confirmed by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'status'=> 0,
                    'icon' => 'success',
                    'title' => 'Payment has been confirmed',
                );
    
                echo json_encode($response);

            }

        }

    }

}

$payments = new ConfirmPayment();
$payments->confirm_payment();

?>