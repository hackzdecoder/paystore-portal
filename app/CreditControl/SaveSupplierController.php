<?php

require('../../databases/config/db.config.php');

class SaveSupplierController extends Database {

    protected function generateID($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function save_suppliers_form(){

        if (isset($_REQUEST['add_supplier_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $generate_id = md5($this->generateID());

            $user_role = array(
    
                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['add_supplier_form'] == 1) {

                $query_add_supplier = $this->connection->prepare(
                
                    "INSERT INTO suppliers (supplier_id, supplier_name, supplier_company, supplier_address, supplier_email, supplier_contact_no, created_at, updated_at) 
                    
                    VALUES (:supplier_id, :supplier_name, :supplier_company, :supplier_address, :supplier_email, :supplier_contact_no, :created_at, :updated_at)"
                    
                );
                
                $query_add_supplier->bindParam(':supplier_id', $generate_id);
                $query_add_supplier->bindParam(':supplier_name', $_REQUEST['supplier_name']);
                $query_add_supplier->bindParam(':supplier_company', $_REQUEST['supplier_company']);
                $query_add_supplier->bindParam(':supplier_address', $_REQUEST['supplier_address']);
                $query_add_supplier->bindParam(':supplier_email', $_REQUEST['supplier_email']);
                $query_add_supplier->bindParam(':supplier_contact_no', $_REQUEST['supplier_contact_no']);
                $query_add_supplier->bindParam(':created_at', $date_time);
                $query_add_supplier->bindParam(':updated_at', $date_time);
                $query_add_supplier->execute();


                $log_activity = $_REQUEST['supplier_name'] . " (supplier) has been added by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Supplier has been successfully added',
                );
    
                echo json_encode($response);

            }

        }

    }

    public function update_supplier_form(){

        if (isset($_REQUEST['update_supplier_form'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $generate_id = md5($this->generateID());

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            if ($_REQUEST['update_supplier_form'] == 1) {

                $query_supplier = $this->connection->prepare(
                
                    "UPDATE suppliers SET

                    supplier_name = :supplier_name,
                    supplier_company = :supplier_company,
                    supplier_address = :supplier_address,
                    supplier_email = :supplier_email,
                    supplier_contact_no = :supplier_contact_no,
                    updated_at = :updated_at
                                        
                    WHERE supplier_id = :supplier_id"
                    
                );

                $query_supplier->bindParam(':supplier_id', $_REQUEST['edit_supplier_form_id']);                
                $query_supplier->bindParam(':supplier_name', $_REQUEST['edit_view_supplier_name']);
                $query_supplier->bindParam(':supplier_company', $_REQUEST['edit_view_supplier_company']);
                $query_supplier->bindParam(':supplier_address', $_REQUEST['edit_view_supplier_address']);
                $query_supplier->bindParam(':supplier_email', $_REQUEST['edit_view_supplier_email']);
                $query_supplier->bindParam(':supplier_contact_no', $_REQUEST['edit_view_supplier_contact_no']);
                $query_supplier->bindParam(':updated_at', $date_time);
                $query_supplier->execute();


                $log_activity = $_REQUEST['edit_view_supplier_name'] . " (supplier) has been updated by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                    'title' => 'Supplier has been successfully updated',
                );

                echo json_encode($response);

            }

        }

    }

    public function delete_supplier_form(){

        if (isset($_REQUEST['delete_supplier'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            $user_role = array(

                0 => 'Admin (Main)',
                1 => 'Admin (Documentation)',
                2 => 'Admin (Login Credential)',
                3 => 'Credit & Control',
        
            );

            $query_delete_supplier_details = $this->connection->prepare(
            
                "SELECT supplier_name FROM suppliers WHERE supplier_id = :supplier_id"
    
            );

            $query_delete_supplier_details->bindParam(':supplier_id', $_REQUEST['supplier_id']);
            $query_delete_supplier_details->execute();

            $query_delete_supplier = $this->connection->prepare(
            
                "DELETE FROM suppliers WHERE supplier_id = :supplier_id"
    
            );

            $query_delete_supplier->bindParam(':supplier_id', $_REQUEST['supplier_id']);
            $query_delete_supplier->execute();

            $delete_supplier_details = $query_delete_supplier_details->fetch(PDO::FETCH_ASSOC);

            $log_activity = $delete_supplier_details['supplier_name'] . " (supplier) has been deleted by, " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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
                'title' => 'Supplier has been successfully deleted',
            );

            echo json_encode($response);

        }

    }
    
}

$update_suppliers = new SaveSupplierController();
$update_suppliers->save_suppliers_form();
$update_suppliers->update_supplier_form();
$update_suppliers->delete_supplier_form();

?>