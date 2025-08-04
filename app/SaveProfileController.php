<?php

require('../../databases/config/db.config.php');

class SaveProfileController extends Database {

    public function update_profile_name(){

        if (isset($_REQUEST['profile_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['profile_form'] == 1) {

                $query_profile_name = $this->connection->prepare(
                
                    "UPDATE users SET 
                    
                    name = :profile_name,

                    updated_at = :updated_at

                    WHERE user_id = :user_id"
                    
                );

                $query_profile_name->bindParam(':user_id', $_REQUEST['user_id']);                
                $query_profile_name->bindParam(':profile_name', $_REQUEST['profile_name']);
                $query_profile_name->bindParam(':updated_at', $date_time);
                $query_profile_name->execute();
                

                $log_activity = $_REQUEST['profile_name'] . "(" . $user_role[$_REQUEST['role']] . ") account name has been updated";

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
                    'title' => 'Successfully Saved',
                );

                echo json_encode($response);

            } else if ($_REQUEST['profile_form'] == 2) {                

                $log_activity = $_REQUEST['profile_name'] . "(" . $user_role[$_REQUEST['role']] . ") profile picture has been updated";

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
                    'title' => 'Successfully Saved',
                );

                echo json_encode($response);

            }

        }

    }

}

$save_profile = new SaveProfileController();
$save_profile->update_profile_name();

?>