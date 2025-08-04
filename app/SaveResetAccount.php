<?php

require('../../databases/config/db.config.php');

class SaveResetAccount extends Database {

    public function update_reset_acount(){

        if (isset($_REQUEST['reset_email_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['reset_email_form'] == 1) {

                $query_reset_account = $this->connection->prepare(
                
                    "UPDATE users SET 
                    
                    email = :email,

                    password = :new_password,

                    plain = :password,

                    updated_at = :updated_at

                    WHERE user_id = :user_id"
                    
                );

                $new_password = md5($_REQUEST['new_password']);

                $query_reset_account->bindParam(':user_id', $_REQUEST['user_id']);                
                $query_reset_account->bindParam(':email', $_REQUEST['reset_email']);
                $query_reset_account->bindParam(':new_password', $new_password);
                $query_reset_account->bindParam(':password', $_REQUEST['new_password']);
                $query_reset_account->bindParam(':updated_at', $date_time);
                $query_reset_account->execute();



                $query_destroy_session = $this->connection->prepare(
                
                    "UPDATE users SET 
                    
                    user_id = :reset_session

                    WHERE user_id = :user_id"
                    
                );

                $new_session = md5(uniqid());

                $query_destroy_session->bindParam(':user_id', $_REQUEST['user_id']);                
                $query_destroy_session->bindParam(':reset_session', $new_session);
                $query_destroy_session->execute();

                

                $log_activity = $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ") account has been reset";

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

$reset_account = new SaveResetAccount();
$reset_account->update_reset_acount();

?>