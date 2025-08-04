<?php

require('../../databases/config/db.config.php');

class SaveUserController extends Database {

    protected function generateID($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function save_user(){

        if (isset($_REQUEST['add_user_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_user_form'] == 1) {

                $query_user = $this->connection->prepare(
                
                    "INSERT INTO users (user_id, role, name, email, password, plain, status, created_at, updated_at) 
                    
                    VALUES (:user_id, :role, :name, :email, :password, :plain, :status, :created_at, :updated_at)"
                    
                );

                $user_id = md5($this->generateID());
                $account_password = md5($_REQUEST['account_password']);
                $status = 1;
                
                $query_user->bindParam(':user_id', $user_id);
                $query_user->bindParam(':role', $_REQUEST['account_position']);
                $query_user->bindParam(':name', $_REQUEST['account_name']);
                $query_user->bindParam(':email', $_REQUEST['account_email']);
                $query_user->bindParam(':password', $account_password);
                $query_user->bindParam(':plain', $_REQUEST['account_password']);
                $query_user->bindParam(':status', $status);
                $query_user->bindParam(':created_at', $date_time);
                $query_user->bindParam(':updated_at', $date_time);
                $query_user->execute();


                $log_activity = $_REQUEST['account_name'] . " account has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'User has been successfully added',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function edit_user(){

        if (isset($_REQUEST['edit_details'])) {

            header('Content-type: application/json');

            $query_user = $this->connection->prepare(
                    
                "SELECT user_id,
                        role, 
                        name, 
                        email, 
                        password, 
                        plain, 
                        status,
                        created_at,
                        updated_at
            
                FROM users

                WHERE user_id = '" . $_REQUEST['form_user_id'] . "'"
                
            );
            
            $query_user->execute();

            $user_data = $query_user->fetch(PDO::FETCH_ASSOC);

            echo json_encode($user_data);

        }

    }

    public function update_user_details(){

        if (isset($_REQUEST['update_user_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['update_user_form'] == 1) {

                if ($_REQUEST['edit_account_position'] == "") {

                    $query_user = $this->connection->prepare(
                
                        "UPDATE users SET
    
                        name = :name,
                        email = :email,
                        updated_at = :updated_at
                                          
                        WHERE user_id = :user_id"
                        
                    );
                    
                    $query_user->bindParam(':user_id', $_REQUEST['edit_account_user_id']);
                    $query_user->bindParam(':name', $_REQUEST['edit_account_name']);
                    $query_user->bindParam(':email', $_REQUEST['edit_account_email']);
                    $query_user->bindParam(':updated_at', $date_time);
                    $query_user->execute();

                } else {

                    $query_user = $this->connection->prepare(
                
                        "UPDATE users SET
    
                        role = :role,
                        name = :name,
                        email = :email,
                        updated_at = :updated_at
                                          
                        WHERE user_id = :user_id"
                        
                    );

                    
                    $query_user->bindParam(':user_id', $_REQUEST['edit_account_user_id']);
                    $query_user->bindParam(':role', $_REQUEST['edit_account_position']);
                    $query_user->bindParam(':name', $_REQUEST['edit_account_name']);
                    $query_user->bindParam(':email', $_REQUEST['edit_account_email']);
                    $query_user->bindParam(':updated_at', $date_time);
                    $query_user->execute();

                }


                $log_activity = $_REQUEST['edit_account_name'] . " account has been updated by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'User has been successfully updated',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function enable_user(){

        if (isset($_REQUEST['enable_user'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );


            $query_user = $this->connection->prepare(
                
                "UPDATE users SET

                status = :account_status,

                updated_at = :updated_at
                                     
                WHERE user_id = :user_id"
                
            );

            $account_status = 1;
            
            $query_user->bindParam(':user_id', $_REQUEST['user_id']);
            $query_user->bindParam(':account_status', $account_status);
            $query_user->bindParam(':updated_at', $date_time);
            $query_user->execute();


            $query_name = $this->connection->prepare(
                
                "SELECT name, role FROM users WHERE user_id = '". $_REQUEST['user_id'] ."'"
                
            );
            
            $query_name->bindParam(':user_id', $_REQUEST['user_id']);
            $query_name->execute();

            $account_name = $query_name->fetch(PDO::FETCH_ASSOC);


            $log_activity = $account_name['name'] . "(".$user_role[$account_name['role']].")" . " account has been enabled by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                'title' => 'Account has been successfully enabled',
            );

            echo json_encode($response);

        }

    }

    public function disable_user(){

        if (isset($_REQUEST['disable_user'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );


            $query_user = $this->connection->prepare(
                
                "UPDATE users SET

                status = :account_status,

                updated_at = :updated_at
                                     
                WHERE user_id = :user_id"
                
            );

            $account_status = 2;
            
            $query_user->bindParam(':user_id', $_REQUEST['user_id']);
            $query_user->bindParam(':account_status', $account_status);
            $query_user->bindParam(':updated_at', $date_time);
            $query_user->execute();


            $query_name = $this->connection->prepare(
                
                "SELECT name, role FROM users WHERE user_id = '". $_REQUEST['user_id'] ."'"
                
            );
            
            $query_name->bindParam(':user_id', $_REQUEST['user_id']);
            $query_name->execute();

            $account_name = $query_name->fetch(PDO::FETCH_ASSOC);


            $log_activity = $account_name['name'] . "(".$user_role[$account_name['role']].")" . " account has been disabled by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                'title' => 'Account has been successfully disabled',
            );

            echo json_encode($response);

        }

    }

    public function suspend_user(){

        if (isset($_REQUEST['suspend_user'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );


            $query_user = $this->connection->prepare(
                
                "UPDATE users SET

                status = :account_status,

                updated_at = :updated_at
                                     
                WHERE user_id = :user_id"
                
            );

            $account_status = 0;
            
            $query_user->bindParam(':user_id', $_REQUEST['user_id']);
            $query_user->bindParam(':account_status', $account_status);
            $query_user->bindParam(':updated_at', $date_time);
            $query_user->execute();


            $query_name = $this->connection->prepare(
                
                "SELECT name, role FROM users WHERE user_id = '". $_REQUEST['user_id'] ."'"
                
            );
            
            $query_name->bindParam(':user_id', $_REQUEST['user_id']);
            $query_name->execute();

            $account_name = $query_name->fetch(PDO::FETCH_ASSOC);


            $log_activity = $account_name['name'] . "(".$user_role[$account_name['role']].")" . " account has been suspend by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                'title' => 'Account has been successfully suspended',
            );

            echo json_encode($response);

        }

    }

    public function delete_user(){

        if (isset($_REQUEST['delete_user'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );


            $query_name = $this->connection->prepare(
                
                "SELECT name, role FROM users WHERE user_id = '". $_REQUEST['user_id'] ."'"
                
            );
            
            $query_name->bindParam(':user_id', $_REQUEST['user_id']);
            $query_name->execute();

            $account_name = $query_name->fetch(PDO::FETCH_ASSOC);


            $log_activity = $account_name['name'] . "(".$user_role[$account_name['role']].")" . " account has been suspend by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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


            $query_user = $this->connection->prepare(
                
                "DELETE FROM users WHERE user_id = :user_id"
                
            );
            
            $query_user->bindParam(':user_id', $_REQUEST['user_id']);
            $query_user->execute();

            $response = array(
                'status'=> 1,
                'icon' => 'success',
                'title' => 'Account has been successfully deleted',
            );

            echo json_encode($response);

        }

    }

}

$save_users = new SaveUserController();
$save_users->save_user();
$save_users->edit_user();
$save_users->update_user_details();
$save_users->enable_user();
$save_users->disable_user();
$save_users->suspend_user();
$save_users->delete_user();

?>