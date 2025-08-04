<?php

require('../databases/config/db.config.php');

class LogoutController extends Database {

    protected function logout_id($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function logout(){

        session_start();

        $date_time = date("Y-m-d h:i:s a");

        $logout_id = md5($this->logout_id());

        $user_role = array(

            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',

        );

        if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2 || $_SESSION['role'] == 3) {

            $log_activity = $_SESSION['name'] . " " . $user_role[$_SESSION['role']] . " has been logged out";

            $query_log_activity = $this->connection->prepare(

                "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                
                VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                
            ");        
            
            $query_log_activity->bindParam(':activity_id', $logout_id);
            $query_log_activity->bindParam(':user_id', $_SESSION['user_id']);
            $query_log_activity->bindParam(':role', $_SESSION['role']);
            $query_log_activity->bindParam(':description', $log_activity);
            $query_log_activity->bindParam(':created_at', $date_time);
            $query_log_activity->bindParam(':updated_at', $date_time);
            $query_log_activity->execute();

        }

        session_destroy();

        header('location:../login');

        exit();        

    }


}

$logout = new LogoutController();
$logout->logout();

?>