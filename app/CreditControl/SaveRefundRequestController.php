<?php

require('../../databases/config/db.config.php');

class SaveRefundRequestController extends Database {

    protected function generateID($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function update_form_request_cancellation(){

        if (isset($_REQUEST['request_cancellation_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $generate_id = md5($this->generateID());

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['request_cancellation_form'] == 1) {

                $query_request_for_cancellation = $this->connection->prepare(
                
                    "INSERT INTO request_for_cancellations (request_form_id, requested_by, response_id, request_id, reference_no, refund_amount, request_remarks, date_process, created_at, updated_at) 
                    
                    VALUES (:request_form_id, :requested_by, :response_id, :request_id, :reference_no, :refund_amount, :request_remarks, :date_process, :created_at, :updated_at)"
                    
                );

                $refund_amount = number_format($_REQUEST['refund_amount'], 2, '.', '');
                
                $query_request_for_cancellation->bindParam(':request_form_id', $generate_id);
                $query_request_for_cancellation->bindParam(':requested_by', $_REQUEST['requested_by']);
                $query_request_for_cancellation->bindParam(':response_id', $_REQUEST['response_id']);
                $query_request_for_cancellation->bindParam(':request_id', $_REQUEST['request_id']);
                $query_request_for_cancellation->bindParam(':reference_no', $_REQUEST['reference_no']);
                $query_request_for_cancellation->bindParam(':refund_amount', $refund_amount);
                $query_request_for_cancellation->bindParam(':request_remarks', $_REQUEST['request_remarks']);
                $query_request_for_cancellation->bindParam(':date_process', $_REQUEST['date_process']);
                $query_request_for_cancellation->bindParam(':created_at', $date_time);
                $query_request_for_cancellation->bindParam(':updated_at', $date_time);
                $query_request_for_cancellation->execute();


                $log_activity = "Refund & Request for cancellation has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Request for Cancellation has been successfully added',
                );
    
                echo json_encode($response);

            } else if ($_REQUEST['request_cancellation_form'] == 2) {

                $query_request_for_cancellation = $this->connection->prepare(
                
                    "UPDATE request_for_cancellations SET
                    
                    requested_by = :requested_by,
                    response_id = :response_id,
                    request_id = :request_id,
                    reference_no = :reference_no,
                    refund_amount = :refund_amount,
                    request_remarks = :request_remarks,
                    date_process = :date_process,
                    updated_at = :updated_at

                    WHERE request_form_id = :request_form_id"
                    
                );

                $refund_amount = number_format($_REQUEST['refund_amount'], 2, '.', '');
                
                $query_request_for_cancellation->bindParam(':request_form_id', $_REQUEST['request_form_id']);
                $query_request_for_cancellation->bindParam(':requested_by', $_REQUEST['requested_by']);
                $query_request_for_cancellation->bindParam(':response_id', $_REQUEST['response_id']);
                $query_request_for_cancellation->bindParam(':request_id', $_REQUEST['request_id']);
                $query_request_for_cancellation->bindParam(':reference_no', $_REQUEST['reference_no']);
                $query_request_for_cancellation->bindParam(':refund_amount', $refund_amount);
                $query_request_for_cancellation->bindParam(':request_remarks', $_REQUEST['request_remarks']);
                $query_request_for_cancellation->bindParam(':date_process', $_REQUEST['date_process']);
                $query_request_for_cancellation->bindParam(':updated_at', $date_time);
                $query_request_for_cancellation->execute();


                $log_activity = "Refund & Request for cancellation has been updated by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Request for Cancellation has been successfully Updated',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function view_edit_details(){

        if (isset($_REQUEST['view_details'])) {

            header('Content-type: application/json');

            $query_request_for_cancellation = $this->connection->prepare(
                
                "SELECT request_form_id,
                        requested_by,
                        response_id,
                        request_id,
                        reference_no,
                        refund_amount,
                        request_remarks,
                        date_process

                FROM request_for_cancellations
                
                WHERE request_form_id = '". $_REQUEST['request_form_id'] ."'"
                
            );
            
            $query_request_for_cancellation->execute();
    
            $request_for_cancellation = $query_request_for_cancellation->fetch(PDO::FETCH_ASSOC);

            echo json_encode($request_for_cancellation);

        }

    }

    public function delete_details(){

        if (isset($_REQUEST['delete_details'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            $query_request_for_cancellation = $this->connection->prepare(
                
                "DELETE FROM request_for_cancellations WHERE request_form_id = :request_form_id"
                
            );

            $query_request_for_cancellation->bindParam(':request_form_id', $_REQUEST['request_form_id']);            
            $query_request_for_cancellation->execute();

            $log_activity = "Refund & Request for cancellation has been deleted by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                'title' => 'Request for Cancellation has been successfully deleted',
            );

            echo json_encode($response);

        }

    }
    
}

$update_expenses = new SaveRefundRequestController();
$update_expenses->update_form_request_cancellation();
$update_expenses->view_edit_details();
$update_expenses->delete_details();


?>