<?php

class SalesReportController extends Database {

    public function clients_lists() {

        $query_client_lists = $this->connection->prepare(
            
            "SELECT clients.id,
                    clients.client_id,
                    clients.contract_id,
                    clients.name_of_franchisee,
                    clients.contact_no,
                    clients.email_address,
                    clients.created_at,
                    availed_packages.package_name,
                    availed_packages.package_price,
                    availed_packages.years_of_term,
                    contracts.payment_status,
                    contracts.term,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.date_time_application
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.contract_status = 1"

        );

        $query_client_lists->execute();

        $client_lists = $query_client_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($client_lists as $rows) {

            $query_client_franchise_count = $this->connection->prepare(
            
                "SELECT clients.id 
            
                FROM clients 
    
                INNER JOIN contracts ON clients.contract_id = contracts.contract_id
    
                INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
    
                WHERE clients.contract_id = '".trim($rows['contract_id'], "'")."'"
    
            );
    
            $query_client_franchise_count->execute();
    
            $get_data_count = $query_client_franchise_count->rowCount();

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']; ?></td>
                    <td>
                        <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee']?></div>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><label class="text-uppercase"><?php echo $rows['package_name']?></label></td>
                    <td>
                        <?php

                            switch ($rows['term']) {

                                case 'LT':

                                    echo "Life Time";

                                    break;
                                
                                default:

                                    if ($rows['term'] == NULL) {
                
                                        ?><label class="text-dark font-bold text-small">Not yet set</label><?php
                    
                                    } else {
                    
                                        echo $rows['years_of_term'];
                    
                                    }
                                    
                                break;
                            }
                        
                        ?>
                    </td>
                    <td>
                        <?php

                            if ($rows['application_status'] == 0) {

                                ?><strong><?php echo date('F d, Y', strtotime($rows['date_time_application']));?></strong><?php

                            } else if ($rows['application_status'] == 1) {

                                $query_approved = $this->connection->prepare("SELECT date_time_approval FROM approved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_approved->execute();

                                $date_approved = $query_approved->fetch(PDO::FETCH_ASSOC);

                                ?><strong><?php echo date('F d, Y', strtotime($date_approved['date_time_approval']));?></strong><?php

                            } else if ($rows['application_status'] == 2) {

                                $query_disapproved = $this->connection->prepare("SELECT date_time_disapproved FROM disapproved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_disapproved->execute();

                                $date_disapproved = $query_disapproved->fetch(PDO::FETCH_ASSOC);

                                ?><strong><?php echo date('F d, Y', strtotime($date_disapproved['date_time_disapproved']));?></strong><?php
                                
                            } else if ($rows['application_status'] == 3) {

                                $query_decline = $this->connection->prepare("SELECT date_time_declined FROM declined_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_decline->execute();

                                $date_decline = $query_decline->fetch(PDO::FETCH_ASSOC);

                                ?><strong><?php echo date('F d, Y', strtotime($date_decline['date_time_declined']));?></strong><?php
                                
                            }
                        
                        ?>

                        <br/>
                        
                        <?php

                            if ($rows['application_status'] == 0) {

                                ?><small><?php echo date('h:i:s a', strtotime($rows['date_time_application']));?></small><?php

                            } else if ($rows['application_status'] == 1) {

                                $query_approved = $this->connection->prepare("SELECT date_time_approval FROM approved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_approved->execute();

                                $date_approved = $query_approved->fetch(PDO::FETCH_ASSOC);

                                ?><small><?php echo date('h:i:s a', strtotime($date_approved['date_time_approval']));?></small><?php

                            } else if ($rows['application_status'] == 2) {

                                $query_disapproved = $this->connection->prepare("SELECT date_time_disapproved FROM disapproved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_disapproved->execute();

                                $date_disapproved = $query_disapproved->fetch(PDO::FETCH_ASSOC);

                                ?><small><?php echo date('h:i:s a', strtotime($date_disapproved['date_time_disapproved']));?></small><?php
                                
                            } else if ($rows['application_status'] == 3) {

                                $query_decline = $this->connection->prepare("SELECT date_time_declined FROM declined_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_decline->execute();

                                $date_decline = $query_decline->fetch(PDO::FETCH_ASSOC);

                                ?><small><?php echo date('h:i:s a', strtotime($date_decline['date_time_declined']));?></small><?php
                                
                            }

                        ?>

                    </td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['package_price'], 2, '.', ','); ?></td>
                </tr>
            
            <?php

        }

        ?>

            <tr>
                <td hidden></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-right"><strong>Total :</strong></td>
                <td><strong>&#8369;</strong> <?php echo $this->total_sales(); ?></td>
            </tr>
            
        <?php

    }

    public function total_sales(){

        $query_total_sales = $this->connection->prepare(
            
            "SELECT availed_packages.package_price AS total_sales
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.payment_status = 1
            
            && contracts.contract_status = 1"

        );

        $query_total_sales->execute();

        $total_sales = $query_total_sales->fetch(PDO::FETCH_ASSOC);

        echo number_format($total_sales['total_sales'] ?? 0, 2, '.', ',');

    }
    
}

$sales_report = new SalesReportController();

?>