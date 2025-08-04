<?php

require('../../databases/config/db.config.php');

class ApprovalApplicationController extends Database{

    public function approval_application(){

        if (isset($_REQUEST['approval_application'])) {

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            header('Content-type: application/json');

            if ($_REQUEST['approval_application'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $query_update_contract = $this->connection->prepare(
            
                    "UPDATE contracts SET 
                    
                    application_status = :approval_application,

                    updated_at = :updated_at
                    
                    WHERE contract_id = :contract_id"
                    
                );

                $query_update_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_update_contract->bindParam(':approval_application', $_REQUEST['approval_application']);
                $query_update_contract->bindParam(':updated_at', $date_time);
                $query_update_contract->execute();

                $query_approve_application = $this->connection->prepare(
            
                    "INSERT INTO approved_applications (client_id, contract_id, application_remarks, date_time_approval, created_at, updated_at)
                                  
                    VALUES (:client_id, :contract_id, :approval_application_remarks, :date_time_approval, :created_at, :updated_at)"
                    
                );

                $query_approve_application->bindParam(':client_id', $_REQUEST['client_id']);
                $query_approve_application->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_approve_application->bindParam(':approval_application_remarks', $_REQUEST['approval_application_remarks']);
                $query_approve_application->bindParam(':date_time_approval', $date_time);
                $query_approve_application->bindParam(':created_at', $date_time);
                $query_approve_application->bindParam(':updated_at', $date_time);
                $query_approve_application->execute();

                $query_remove_disapprove = $this->connection->prepare("DELETE FROM disapproved_applications WHERE contract_id = :contract_id");
                $query_remove_disapprove->bindParam(':contract_id',  $_REQUEST['contract_id']);
                $query_update_contract->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " has been approved by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'icon' => 'success',
                    'title' => 'Application has successfully approved',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['approval_application'] == 2) {

                $date_time = date("Y-m-d h:i:s a");

                $query_update_contract = $this->connection->prepare(
            
                    "UPDATE contracts SET 
                    
                    application_status = :approval_application,

                    updated_at = :updated_at
                    
                    WHERE contract_id = :contract_id"
                    
                );

                $query_update_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_update_contract->bindParam(':approval_application', $_REQUEST['approval_application']);
                $query_update_contract->bindParam(':updated_at', $date_time);
                $query_update_contract->execute();

                $query_disapprove_application = $this->connection->prepare(
            
                    "INSERT INTO disapproved_applications (client_id, contract_id, application_remarks, date_time_disapproved, created_at, updated_at)
                                  
                    VALUES (:client_id, :contract_id, :approval_application_remarks, :date_time_disapproved, :created_at, :updated_at)"
                    
                );

                $query_disapprove_application->bindParam(':client_id', $_REQUEST['client_id']);
                $query_disapprove_application->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_disapprove_application->bindParam(':approval_application_remarks', $_REQUEST['approval_application_remarks']);
                $query_disapprove_application->bindParam(':date_time_disapproved', $date_time);
                $query_disapprove_application->bindParam(':created_at', $date_time);
                $query_disapprove_application->bindParam(':updated_at', $date_time);
                $query_disapprove_application->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " has been disapproved by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'icon' => 'warning',
                    'title' => 'Application has been disapproved',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['approval_application'] == 3) {

                $date_time = date("Y-m-d h:i:s a");

                $query_update_contract = $this->connection->prepare(
            
                    "UPDATE contracts SET 
                    
                    application_status = :approval_application,

                    updated_at = :updated_at
                    
                    WHERE contract_id = :contract_id"
                    
                );

                $query_update_contract->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_update_contract->bindParam(':approval_application', $_REQUEST['approval_application']);
                $query_update_contract->bindParam(':updated_at', $date_time);
                $query_update_contract->execute();

                $query_approve_application = $this->connection->prepare(
            
                    "INSERT INTO declined_applications (client_id, contract_id, application_remarks, date_time_declined, created_at, updated_at)
                                  
                    VALUES (:client_id, :contract_id, :approval_application_remarks, :date_time_declined, :created_at, :updated_at)"
                    
                );

                $query_approve_application->bindParam(':client_id', $_REQUEST['client_id']);
                $query_approve_application->bindParam(':contract_id', $_REQUEST['contract_id']);
                $query_approve_application->bindParam(':approval_application_remarks', $_REQUEST['approval_application_remarks']);
                $query_approve_application->bindParam(':date_time_declined', $date_time);
                $query_approve_application->bindParam(':created_at', $date_time);
                $query_approve_application->bindParam(':updated_at', $date_time);
                $query_approve_application->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " has been declined by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'icon' => 'error',
                    'title' => 'Application has been declined',
                );
    
                echo json_encode($response);

            }

        }

    }
    
}

$approval_application = new ApprovalApplicationController();
$approval_application->approval_application();

?>