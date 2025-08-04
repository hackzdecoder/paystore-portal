<?php

require('../../databases/config/db.config.php');

class SaveRequirementsController extends Database {

    public function update_requirements(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['requirements_form'])) {

            header('Content-type: application/json');

            if ($_REQUEST['requirements_form'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $query_save_requirements = $this->connection->prepare(
        
                    "UPDATE requirements SET 
                    
                    valid_ids           = :valid_ids,
                    brgy_clearance      = :brgy_clearance,
                    dti                 = :dti,
                    vicinity_map        = :vicinity_map,
                    picture_business    = :picture_business,
                    mayors_permit       = :mayors_permit,
                    MP_new              = :MP_new,
                    MP_ex               = :MP_ex,
                    active_bank_account = :active_bank_account,
                    bir_permit          = :bir_permit,
                    BP_new              = :BP_new,
                    BP_ex               = :BP_ex,
                    owner_name          = :owner_name,
                    company_name        = :company_name,
                    company_email       = :company_email,
                    office_address      = :office_address,
                    requirements_remarks    = :requirements_remarks,
                    updated_at              = :updated_at

                    WHERE client_id = :client_id"
                    
                );

                $query_save_requirements->bindParam(':client_id', $_REQUEST['client_id']);
                $query_save_requirements->bindParam(':valid_ids', $_REQUEST['chk_valid_ids']);
                $query_save_requirements->bindParam(':brgy_clearance', $_REQUEST['chk_brgy_clearance']);
                $query_save_requirements->bindParam(':dti', $_REQUEST['chk_dti']);
                $query_save_requirements->bindParam(':vicinity_map', $_REQUEST['chk_vicinity_map']);
                $query_save_requirements->bindParam(':picture_business', $_REQUEST['chk_picture_business']);
                $query_save_requirements->bindParam(':mayors_permit', $_REQUEST['chk_mayors_permit']);
                $query_save_requirements->bindParam(':MP_new', $_REQUEST['chk_MP_new']);
                $query_save_requirements->bindParam(':MP_ex', $_REQUEST['chk_MP_ex']);
                $query_save_requirements->bindParam(':active_bank_account', $_REQUEST['chk_active_bank_account']);
                $query_save_requirements->bindParam(':bir_permit', $_REQUEST['chk_bir_permit']);
                $query_save_requirements->bindParam(':BP_new', $_REQUEST['chk_BP_new']);
                $query_save_requirements->bindParam(':BP_ex', $_REQUEST['chk_BP_ex']);
                $query_save_requirements->bindParam(':owner_name', $_REQUEST['owner_name']);
                $query_save_requirements->bindParam(':company_name', $_REQUEST['company_name']);
                $query_save_requirements->bindParam(':company_email', $_REQUEST['company_email']);
                $query_save_requirements->bindParam(':office_address', $_REQUEST['office_address']);
                $query_save_requirements->bindParam(':requirements_remarks', $_REQUEST['requirements_remarks']);
                $query_save_requirements->bindParam(':updated_at', $date_time);
                $query_save_requirements->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " requirements has been updated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Requirements has been successfully saved',
                );
    
                echo json_encode($response);

            }

        } else if (isset($_REQUEST['add_authorize_personnel_form'])) {

            header('Content-type: application/json');

            if ($_REQUEST['add_authorize_personnel_form'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $client_ARID = $_REQUEST['client_ARID'];
    
                $query_authorize_personnel = $this->connection->prepare(
                
                    "INSERT INTO authorized_representatives (client_ARID, client_id, personnel_name, contact_no, position, created_at, updated_at) 
                    
                    VALUES (:client_ARID, :client_id, :personnel_name, :contact_no, :position, :created_at, :updated_at)" 
                
                );

    
                $query_authorize_personnel->bindParam(':client_ARID', $client_ARID);
                $query_authorize_personnel->bindParam(':client_id', $_REQUEST['client_id']);                
                $query_authorize_personnel->bindParam(':personnel_name', $_REQUEST['personnel_name']);
                $query_authorize_personnel->bindParam(':contact_no', $_REQUEST['personnel_contact_no']);
                $query_authorize_personnel->bindParam(':position', $_REQUEST['position']);
                $query_authorize_personnel->bindParam(':created_at', $date_time);
                $query_authorize_personnel->bindParam(':updated_at', $date_time);
                $query_authorize_personnel->execute();
    
    
                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " authorized personnel representative has been added by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";
    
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
                    'title' => 'Authorize Personnel has been successfully added',
                );
    
                echo json_encode($response);
                
            }

        } else if (isset($_REQUEST['update_authorize_personnel_form'])) {

            header('Content-type: application/json');

            if ($_REQUEST['update_authorize_personnel_form'] == 1) {

                $date_time = date("Y-m-d h:i:s a");

                $client_ARID = $_REQUEST['client_ARID'];
    
                $query_authorize_personnel = $this->connection->prepare(
                
                    "UPDATE authorized_representatives SET 

                    personnel_name      = :personnel_name,
                    contact_no          = :contact_no,
                    position            = :position,
                    updated_at          = :updated_at

                    WHERE client_ARID   = :client_ARID"
                
                );
    
                $query_authorize_personnel->bindParam(':client_ARID', $client_ARID);
                $query_authorize_personnel->bindParam(':personnel_name', $_REQUEST['personnel_name']);
                $query_authorize_personnel->bindParam(':contact_no', $_REQUEST['personnel_contact_no']);
                $query_authorize_personnel->bindParam(':position', $_REQUEST['position']);
                $query_authorize_personnel->bindParam(':updated_at', $date_time);
                $query_authorize_personnel->execute();    
    
                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " authorized personnel representative details has been updated by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";
    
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
                    'title' => 'Authorize Personnel has been successfully saved',
                );
    
                echo json_encode($response);
                
            } else if ($_REQUEST['update_authorize_personnel_form'] == 2) {

                $date_time = date("Y-m-d h:i:s a");

                $client_ARID = $_REQUEST['client_ARID'];
    
                $query_authorize_personnel = $this->connection->prepare(
                
                    "DELETE authorized_representatives, authorized_representative_ids 

                    FROM authorized_representatives INNER JOIN authorized_representative_ids
                    
                    ON authorized_representative_ids.client_ARID = authorized_representatives.client_ARID
                    
                    WHERE authorized_representatives.client_ARID = :client_ARID"
                
                );
    
                $query_authorize_personnel->bindParam(':client_ARID', $client_ARID);
                $query_authorize_personnel->execute();

                $log_activity = "Client " . $_REQUEST['name_of_franchisee'] . " authorized personnel representative details has been deleted by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";
    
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
                    'title' => 'Authorize Personnel has been successfully deleted',
                );
    
                echo json_encode($response);

            }

        }

    }

}

$save_requirements = new SaveRequirementsController();
$save_requirements->update_requirements();

?>