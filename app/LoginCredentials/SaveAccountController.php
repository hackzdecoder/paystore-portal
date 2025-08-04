<?php

require('../../databases/config/db.config.php');

class SaveAccountController extends Database {

    public function update_account(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['activation_account_form'])) {

            header('Content-type: application/json');

            if ($_REQUEST['activation_account_form'] == 0) {

                $date_time = date("Y-m-d h:i:s a");

                $query_save_contract = $this->connection->prepare(
        
                    "UPDATE contracts SET 

                    contract_remarks    = :contract_remarks,
                    contract_status     = :contract_status,
                    account_status      = :account_status, 
                    updated_at          = :updated_at

                    WHERE contract_id = :contract_id"
                    
                );

                $query_save_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_save_contract->bindParam(':contract_remarks', $_REQUEST['activation_remarks']);
                $query_save_contract->bindParam(':contract_status', $_REQUEST['activation_account_form']);
                $query_save_contract->bindParam(':account_status', $_REQUEST['activation_account_form']);
                $query_save_contract->bindParam(':updated_at', $date_time);
                $query_save_contract->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " account has been deactivated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ") Remarks : ".$_REQUEST['activation_remarks']."";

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
                    'title' => 'Account has been successfully deactivated',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['activation_account_form'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $query_save_contract = $this->connection->prepare(
        
                    "UPDATE contracts SET 

                    contract_remarks    = :contract_remarks,
                    contract_status     = :contract_status,
                    account_status      = :account_status, 
                    updated_at          = :updated_at

                    WHERE contract_id = :contract_id"
                    
                );

                $query_save_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_save_contract->bindParam(':contract_remarks', $_REQUEST['activation_remarks']);
                $query_save_contract->bindParam(':contract_status', $_REQUEST['activation_account_form']);
                $query_save_contract->bindParam(':account_status', $_REQUEST['activation_account_form']);
                $query_save_contract->bindParam(':updated_at', $date_time);
                $query_save_contract->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " account has been activated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ") Remarks : ".$_REQUEST['activation_remarks']."";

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
                    'title' => 'Account has been successfully activated',
                );
    
                echo json_encode($response);

            }

        }

    }

}

$save_account = new SaveAccountController();
$save_account->update_account();

?>