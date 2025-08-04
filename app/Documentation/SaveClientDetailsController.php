<?php

require('../../databases/config/db.config.php');

class SaveClientDetailsController extends Database {

    public function update_client_details(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['client_form'])) {

            if ($_REQUEST['client_form'] == 1) {

                header('Content-type: application/json');

                $date_time = date("Y-m-d h:i:s a");

                $query_save_client_details = $this->connection->prepare(
        
                    "UPDATE clients SET 
                
                    name_of_franchisee  = :name_of_franchisee,
                    date_of_birth       = :date_of_birth,
                    age                 = :age,
                    place_of_birth      = :place_of_birth,
                    nationality         = :nationality,
                    present_address     = :present_address,
                    permanent_address   = :permanent_address,
                    zip_code            = :zip_code,
                    years_of_residency  = :years_of_residency,
                    contact_no          = :contact_no,
                    email_address       = :email_address,
                    primary_id          = :primary_id,
                    secondary_id        = :secondary_id,
                    updated_at          = :updated_at
                
                    WHERE client_id     = :client_id"
                    
                );

                $query_save_client_details->bindParam(':client_id', $_REQUEST['client_id']);
                $query_save_client_details->bindParam(':name_of_franchisee', $_REQUEST['name_of_franchisee']);
                $query_save_client_details->bindParam(':date_of_birth', $_REQUEST['date_of_birth']);
                $query_save_client_details->bindParam(':age', $_REQUEST['age']);
                $query_save_client_details->bindParam(':place_of_birth', $_REQUEST['place_of_birth']);
                $query_save_client_details->bindParam(':nationality', $_REQUEST['nationality']);
                $query_save_client_details->bindParam(':present_address', $_REQUEST['present_address']);
                $query_save_client_details->bindParam(':permanent_address', $_REQUEST['permanent_address']);
                $query_save_client_details->bindParam(':zip_code', $_REQUEST['zip_code']);
                $query_save_client_details->bindParam(':years_of_residency', $_REQUEST['years_of_residency']);
                $query_save_client_details->bindParam(':contact_no', $_REQUEST['contact_no']);
                $query_save_client_details->bindParam(':email_address', $_REQUEST['email_address']);
                $query_save_client_details->bindParam(':primary_id', $_REQUEST['primary_id']);
                $query_save_client_details->bindParam(':secondary_id', $_REQUEST['secondary_id']);
                $query_save_client_details->bindParam(':updated_at', $_REQUEST['updated_at']);
                $query_save_client_details->execute();


                $log_activity = $_REQUEST['name_of_franchisee'] . " details has been updated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Client Details has been successfully saved',
                );
    
                echo json_encode($response);

            }

        }

    }
    
}

$update_client_details = new SaveClientDetailsController();
$update_client_details->update_client_details();


?>