<?php

require('../../databases/config/db.config.php');

class SaveClientDetailsController extends Database {

    public function delete_client_details(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        if (isset($_REQUEST['delete_client_details'])) {

            header('Content-type: application/json');

            $date_time = date("Y-m-d h:i:s a");

            if ($_REQUEST['delete_client_details'] == 1) {
                
                $query_client_details = $this->connection->prepare(
                
                    "SELECT name_of_franchisee
                    
                    FROM clients
                    
                    WHERE client_id = :client_id"
        
                );
    
                $query_client_details->bindParam(':client_id', $_REQUEST['client_id']);
                $query_client_details->execute();
    
                $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

                $log_activity = "Client " . $client_details['name_of_franchisee'] . " franchisee has been deleted by " . $_REQUEST['name'] . "(" . $user_role[$_REQUEST['role']] . ")";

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

                $query_client = $this->connection->prepare(
                
                    "DELETE clients, agents, approved_applications, authorized_representatives, authorized_representative_ids, availed_packages, bdo_bank_transfers, bpi_bank_transfers, cebuana_transfers, contracts, declined_applications, disapproved_applications, gcash_transfers, metro_bank_transfers, over_counter_transfers, paymaya_transfers, payment_slips, paypal_transfers, requirements, surveys, transactions

                    FROM clients 
                    
                    LEFT JOIN agents
                    
                    ON clients.client_id = agents.client_id
                    
                    LEFT JOIN approved_applications
                    
                    ON clients.client_id = approved_applications.client_id
                    
                    LEFT JOIN authorized_representatives
                    
                    ON clients.client_id = authorized_representatives.client_id
                    
                    LEFT JOIN authorized_representative_ids
                    
                    ON clients.client_id = authorized_representative_ids.client_id
                    
                    LEFT JOIN availed_packages
                    
                    ON clients.client_id = availed_packages.client_id
                    
                    LEFT JOIN bdo_bank_transfers
                    
                    ON clients.client_id = bdo_bank_transfers.client_id
                    
                    LEFT JOIN bpi_bank_transfers
                    
                    ON clients.client_id = bpi_bank_transfers.client_id
                    
                    LEFT JOIN cebuana_transfers
                    
                    ON clients.client_id = cebuana_transfers.client_id
                    
                    LEFT JOIN contracts
                    
                    ON clients.client_id = contracts.client_id
                    
                    LEFT JOIN declined_applications
                    
                    ON clients.client_id = declined_applications.client_id
                    
                    LEFT JOIN disapproved_applications
                    
                    ON clients.client_id = disapproved_applications.client_id
                    
                    LEFT JOIN gcash_transfers
                    
                    ON clients.client_id = gcash_transfers.client_id
                    
                    LEFT JOIN metro_bank_transfers
                    
                    ON clients.client_id = metro_bank_transfers.client_id
                    
                    LEFT JOIN over_counter_transfers
                    
                    ON clients.client_id = over_counter_transfers.client_id
                    
                    LEFT JOIN paymaya_transfers
                    
                    ON clients.client_id = paymaya_transfers.client_id
                    
                    LEFT JOIN payment_slips
                    
                    ON clients.client_id = payment_slips.client_id
                    
                    LEFT JOIN paypal_transfers
                    
                    ON clients.client_id = paypal_transfers.client_id
                    
                    LEFT JOIN requirements
                    
                    ON clients.client_id = requirements.client_id
                    
                    LEFT JOIN surveys
                    
                    ON clients.client_id = surveys.client_id
                    
                    LEFT JOIN transactions
                    
                    ON clients.client_id = transactions.client_id
                    
                    WHERE clients.client_id = :client_id"
                
                );
    
                $query_client->bindParam(':client_id', $_REQUEST['client_id']);
                $query_client->execute();

                $response = array(
                    'status'=> 1,
                    'icon' => 'success',
                    'title' => 'Client Details has been successfully deleted',
                );
    
                echo json_encode($response);

            }

        }

    }
    
}

$update_client_details = new SaveClientDetailsController();
$update_client_details->delete_client_details();


?>