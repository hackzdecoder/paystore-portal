<?php

require('../../databases/config/db.config.php');

class SaveContractController extends Database {

    public function update_contract(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['update_contract_details_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            if ($_REQUEST['update_contract_details_form'] == 1) {

                $update_contract_existing = $this->connection->prepare(
        
                    "UPDATE contracts SET

                    contract_status = :contract_status,
                    account_status  = :account_status, 
                    updated_at      = :updated_at

                    WHERE client_id = :client_id
                    
                    && contract_status = 1"
                    
                );

                $contract_existing_status = 2;
                $contract_existing_account_status = 0;

                $update_contract_existing->bindParam(':client_id', $_REQUEST['client_id']);
                $update_contract_existing->bindParam(':contract_status', $contract_existing_status);
                $update_contract_existing->bindParam(':account_status', $contract_existing_account_status);
                $update_contract_existing->bindParam(':updated_at', $date_time);
                $update_contract_existing->execute();

                $query_save_contract = $this->connection->prepare(
        
                    "UPDATE contracts SET 
                    
                    start_contract      = :start_contract,
                    end_contract        = :end_contract,
                    date_of_termination = :date_of_termination,
                    term                = :years_of_term,
                    contract_remarks    = :contract_remarks,
                    contract_status     = :contract_status,
                    account_status     = :account_status, 
                    updated_at          = :updated_at

                    WHERE contract_id = :contract_id"
                    
                );

                $contract_status = 1;
                $account_status = 1;
                

                $query_save_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_save_contract->bindParam(':start_contract', $_REQUEST['start_contract']);
                $query_save_contract->bindParam(':end_contract', $_REQUEST['end_contract']);
                $query_save_contract->bindParam(':date_of_termination', $_REQUEST['date_of_termination']);
                $query_save_contract->bindParam(':years_of_term', $_REQUEST['years_of_term']);
                $query_save_contract->bindParam(':contract_remarks', $_REQUEST['contract_remarks']);
                $query_save_contract->bindParam(':contract_status', $contract_status);
                $query_save_contract->bindParam(':account_status', $account_status);
                $query_save_contract->bindParam(':updated_at', $date_time);
                $query_save_contract->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " contract has been updated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Contract details has been successfully updated',
                );
    
                echo json_encode($response);

            }

        } else if (isset($_REQUEST['terminate_contract_details_form'])) {

            header('Content-type: application/json');

            if ($_REQUEST['terminate_contract_details_form'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $query_save_contract = $this->connection->prepare(
        
                    "UPDATE contracts SET 

                    contract_remarks    = :terminate_contract_remarks,
                    contract_status     = :contract_status, 
                    updated_at          = :updated_at

                    WHERE contract_id = :contract_id"
                    
                );

                $contract_status = 3;

                $query_save_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_save_contract->bindParam(':terminate_contract_remarks', $_REQUEST['terminate_contract_remarks']);
                $query_save_contract->bindParam(':contract_status', $contract_status);
                $query_save_contract->bindParam(':updated_at', $date_time);
                $query_save_contract->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " contract has been terminated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Contract details has been successfully terminated',
                );
    
                echo json_encode($response);

            }

        }

    }

}

$save_contract = new SaveContractController();
$save_contract->update_contract();

?>