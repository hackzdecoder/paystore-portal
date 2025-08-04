<?php

class DashboardController extends Database {

    public function gross_sales(){

        $query_gross_sales = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_gross_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE contracts.payment_status = 1
            
            && contracts.contract_status = 1
            
            && contracts.account_status = 1"

        );

        $query_gross_sales->execute();

        $gross_sales = $query_gross_sales->fetch(PDO::FETCH_ASSOC);

        return $gross_sales['total_gross_sales'];

    }

    public function gross_sales_table(){

        $query_package_availed_lists = $this->connection->prepare(

            "SELECT availed_packages.id,
                    availed_packages.client_id,
                    availed_packages.package_category_id,
                    availed_packages.package_name,
                    availed_packages.years_of_term,
                    availed_packages.package_price,
                    availed_packages.amount_paid,
                    availed_packages.created_at,
                    contracts.contract_id,
                    contracts.client_id,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.date_time_application,
                    contracts.term,
                    contracts.contract_status
            
            FROM availed_packages
            
            LEFT JOIN contracts ON availed_packages.contract_id = contracts.contract_id
            
            WHERE contracts.payment_status = 1
            
            && contracts.account_status = 1"
            
        );
            
            $query_package_availed_lists->execute();
            
            $package_availed_lists = $query_package_availed_lists->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($package_availed_lists as $rows) {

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
                        <td><strong><?php echo "TRANSID-" . strtoupper(substr(md5($rows['contract_id']), 0, 5)) . '-' . date('Y', strtotime($rows['created_at'])); ?></strong></td>
                        <td>
                            <strong><?php echo $rows['package_name']?></strong><br/>
                            <small>
                                <strong>Years of Term : </strong>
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

                                    ?><br/><?php

                                    if ($rows['application_type'] == 1) {

                                        ?><label class="text-info font-bold text-small">New Application</label><?php
                        
                                    } else if ($rows['application_type'] == 2) {
                        
                                        ?><label class="text-success font-bold text-small">Renewal</label><?php
                        
                                    } else if ($rows['application_type'] == 3) {
                        
                                        ?><label class="text-warning font-bold text-small">Upgrade</label><?php
                        
                                    }
                                
                                ?>
                            </small>
                        </td>
                        <td>
                            <?php

                                if ($rows['application_status'] == 0) {

                                    ?><small><strong>Date of Application </strong> : <br/> <?php echo date('F d, Y', strtotime($rows['date_time_application']));?></small><?php                                

                                } else if ($rows['application_status'] == 1) {

                                    $query_approved = $this->connection->prepare("SELECT date_time_approval FROM approved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                    $query_approved->execute();

                                    $date_approved = $query_approved->fetch(PDO::FETCH_ASSOC);

                                    ?><small><strong>Date Approved</strong> : <br/> <?php echo date('F d, Y', strtotime($date_approved['date_time_approval']));?></small><?php

                                } else if ($rows['application_status'] == 2) {

                                    $query_disapproved = $this->connection->prepare("SELECT date_time_disapproved FROM disapproved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                    $query_disapproved->execute();

                                    $date_disapproved = $query_disapproved->fetch(PDO::FETCH_ASSOC);

                                    ?><small><strong>Date Disapproved</strong> : <br/> <?php echo date('F d, Y', strtotime($date_disapproved['date_time_disapproved']));?></small><?php
                                    
                                } else if ($rows['application_status'] == 3) {

                                    $query_decline = $this->connection->prepare("SELECT date_time_declined FROM declined_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                    $query_decline->execute();

                                    $date_decline = $query_decline->fetch(PDO::FETCH_ASSOC);

                                    ?><small><strong>Date Declined</strong> : <br/> <?php echo date('F d, Y', strtotime($date_decline['date_time_declined']));?></small><?php
                                    
                                }
                            
                            ?>
                        </td>
                        <td>1</td>
                        <td><strong>&#8369;</strong> <?php echo number_format($rows['package_price'], 2, '.', ','); ?></td>
                        <td><strong class="text-info">None</strong></td>
                        <td><strong>&#8369;</strong> <?php echo number_format($rows['amount_paid'], 2, '.', ','); ?></td>
                    </tr>
                    
                <?php
            
            }

    }

    public function inventory_gross_table() {

        $query_transaction_lists = $this->connection->prepare(
            
            "SELECT transactions.id, 
                    transactions.transaction_id, 
                    transactions.inventory_id, 
                    transactions.client_id, 
                    transactions.equipment, 
                    transactions.quantity, 
                    transactions.price,
                    transactions.total_price,
                    transactions.markup_total,
                    transactions.markup_value,
                    transactions.remarks,
                    transactions.status,
                    transactions.date_transaction,
                    transactions.updated_at,
                    clients.client_id,
                    clients.contract_id,
                    clients.name_of_franchisee,
                    clients.created_at,
                    inventory_stocks.item_id,
                    inventory_stocks.brand_name,
                    items.item_name
                    
            FROM transactions
            
            LEFT JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            LEFT JOIN items ON inventory_stocks.item_id = items.item_id

            LEFT JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status = 1 && transactions.status != 5"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

            ?>
                <tr>
                    <td hidden><?php $rows['id']?></td>
                    <td><strong><?php echo "TRANSID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['item_name']?></strong><br/>
                        <small><?php echo $rows['brand_name']?></small>
                    </td>
                    <td><small><strong>Date Purchase :</strong> <br/> <?php echo date('F d, Y', strtotime($rows['date_transaction']))?></small></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['price'], 2, '.', ',')?></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['markup_value'], 2, '.', ',')?></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['markup_total'], 2, '.', ',')?></td>
                </tr>
            <?php

        }

    }

    public function expenses_table(){

        $query_expenses_lists = $this->connection->prepare(
            
            "SELECT id,
                    tin_no,
                    invoice_no,
                    type_expense,
                    quantity, 
                    amount,
                    total_amount, 
                    requested_by, 
                    date_expense,
                    created_at, 
                    updated_at 
                    
            FROM expenses 
            
            ORDER BY date_expense DESC"

        );

        $query_expenses_lists->execute();

        $expenses_lists = $query_expenses_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($expenses_lists as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id'] ?></td>
                    <td>
                        <?php 

                            if ($rows['invoice_no'] != NULL) {

                                echo $rows['invoice_no'];

                            } else if($rows['tin_no'] != NULL){

                                echo $rows['tin_no'];

                            }
                        
                        ?>
                    </td>
                    <td>
                        <?php 
                            
                            if ($rows['type_expense'] == 1) {

                                echo 'Voucher';
                                

                            } else if ($rows['type_expense'] == 2) {

                                echo 'Tax Reciept';
                                

                            }


                        ?>
                    </td>
                    <td><strong><?php echo $rows['requested_by']?></strong></td>
                    <td><?php echo date('F d, Y', strtotime($rows['date_expense'])); ?></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong class="font-bold">&#8369;</strong> <?php echo number_format($rows['amount'], 2, '.', ',');?></td>
                    <td><strong class="font-bold">&#8369;</strong> <?php echo number_format($rows['total_amount'], 2, '.', ',');?></td>
                </tr>

            <?php
            
        }

    }

    public function expenses(){

        $query_expenses = $this->connection->prepare(
            
            "SELECT SUM(expenses.total_amount) AS total_expenses FROM expenses"

        );

        $query_expenses->execute();

        $expenses = $query_expenses->fetch(PDO::FETCH_ASSOC);

        return $expenses['total_expenses'];

    }

    public function net_sales_table(){

        $query_package_availed_lists = $this->connection->prepare(

            "SELECT availed_packages.id,
                    availed_packages.client_id,
                    availed_packages.package_category_id,
                    availed_packages.package_name,
                    availed_packages.years_of_term,
                    availed_packages.package_price,
                    availed_packages.amount_paid,
                    availed_packages.created_at,
                    contracts.contract_id,
                    contracts.client_id,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.date_time_application,
                    contracts.term,
                    contracts.contract_status
            
            FROM availed_packages
            
            LEFT JOIN contracts ON availed_packages.contract_id = contracts.contract_id
            
            WHERE contracts.payment_status = 1
            
            && contracts.account_status = 1"
            
            );
            
            $query_package_availed_lists->execute();
            
            $package_availed_lists = $query_package_availed_lists->fetchAll(PDO::FETCH_ASSOC);
            
            foreach ($package_availed_lists as $rows) {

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
                    <td><strong><?php echo "TRANSID-" . strtoupper(substr(md5($rows['contract_id']), 0, 5)) . '-' . date('Y', strtotime($rows['created_at'])); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['package_name']?></strong><br/>
                        <small>
                            <strong>Years of Term : </strong>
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

                                ?><br/><?php

                                if ($rows['application_type'] == 1) {

                                    ?><label class="text-info font-bold text-small">New Application</label><?php
                    
                                } else if ($rows['application_type'] == 2) {
                    
                                    ?><label class="text-success font-bold text-small">Renewal</label><?php
                    
                                } else if ($rows['application_type'] == 3) {
                    
                                    ?><label class="text-warning font-bold text-small">Upgrade</label><?php
                    
                                }
                            
                            ?>
                        </small>
                    </td>
                    <td>
                        <?php

                            if ($rows['application_status'] == 0) {

                                ?><small><strong>Date of Application </strong> : <br/> <?php echo date('F d, Y', strtotime($rows['date_time_application']));?></small><?php                                

                            } else if ($rows['application_status'] == 1) {

                                $query_approved = $this->connection->prepare("SELECT date_time_approval FROM approved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_approved->execute();

                                $date_approved = $query_approved->fetch(PDO::FETCH_ASSOC);

                                ?><small><strong>Date Approved</strong> : <br/> <?php echo date('F d, Y', strtotime($date_approved['date_time_approval']));?></small><?php

                            } else if ($rows['application_status'] == 2) {

                                $query_disapproved = $this->connection->prepare("SELECT date_time_disapproved FROM disapproved_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_disapproved->execute();

                                $date_disapproved = $query_disapproved->fetch(PDO::FETCH_ASSOC);

                                ?><small><strong>Date Disapproved</strong> : <br/> <?php echo date('F d, Y', strtotime($date_disapproved['date_time_disapproved']));?></small><?php
                                
                            } else if ($rows['application_status'] == 3) {

                                $query_decline = $this->connection->prepare("SELECT date_time_declined FROM declined_applications WHERE contract_id = '". $rows['contract_id'] ."'");

                                $query_decline->execute();

                                $date_decline = $query_decline->fetch(PDO::FETCH_ASSOC);

                                ?><small><strong>Date Declined</strong> : <br/> <?php echo date('F d, Y', strtotime($date_decline['date_time_declined']));?></small><?php
                                
                            }
                        
                        ?>
                    </td>
                    <td>1</td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['package_price'], 2, '.', ','); ?></td>
                    <td><strong class="text-info">None</strong></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['amount_paid'], 2, '.', ','); ?></td>
                </tr>
                
            <?php
            
        }

    }

    public function inventory_expenses(){

        $query_inventory_expenses = $this->connection->prepare(
            
            "SELECT SUM(transactions.total_price) AS total_inventory_expenses FROM transactions WHERE transactions.status = 1"

        );

        $query_inventory_expenses->execute();

        $inventory_expenses = $query_inventory_expenses->fetch(PDO::FETCH_ASSOC);

        return $inventory_expenses['total_inventory_expenses'];

    }

    public function inventory_gross_sales(){

        $query_inventory_gross = $this->connection->prepare(
            
            "SELECT SUM(transactions.markup_value) AS total_markup FROM transactions WHERE transactions.status = 1"

        );

        $query_inventory_gross->execute();

        $inventory_gross = $query_inventory_gross->fetch(PDO::FETCH_ASSOC);

        return $inventory_gross['total_markup'];

    }

    public function transact_items(){

        $query_transaction_lists = $this->connection->prepare(
            
            "SELECT transactions.id, 
                    transactions.transaction_id, 
                    transactions.inventory_id, 
                    transactions.client_id, 
                    transactions.equipment, 
                    transactions.quantity, 
                    transactions.price,
                    transactions.total_price,
                    transactions.markup_total,
                    transactions.markup_value,
                    transactions.remarks,
                    transactions.status,
                    transactions.date_transaction,
                    transactions.updated_at,
                    clients.client_id,
                    clients.contract_id,
                    clients.name_of_franchisee,
                    clients.created_at,
                    inventory_stocks.item_id,
                    inventory_stocks.brand_name,
                    items.item_name
                    
            FROM transactions
            
            LEFT JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            LEFT JOIN items ON inventory_stocks.item_id = items.item_id

            LEFT JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status = 1 && transactions.status != 5"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

            $query_client_franchise_count = $this->connection->prepare(
            
                "SELECT clients.id 
            
                FROM clients 
    
                LEFT JOIN contracts ON clients.contract_id = contracts.contract_id
    
                LEFT JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
    
                WHERE clients.contract_id = '".trim($rows['contract_id'], "'")."'"
    
            );
    
            $query_client_franchise_count->execute();
    
            $get_data_count = $query_client_franchise_count->rowCount();

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td><strong>&#8369;</strong><?php echo number_format($rows['price'], 2, '.', ',')?></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong>&#8369;</strong><?php echo number_format($rows['total_price'], 2, '.', ',')?></td>
                </tr>

            <?php
            
        }

    }

    public function total_purchase_expenses(){

        $query_transaction_total = $this->connection->prepare(
            
            "SELECT SUM(total_price) AS total_purchase FROM transactions WHERE transactions.status = 1 && transactions.status != 5"

        );

        $query_transaction_total->execute();

        $transaction_total = $query_transaction_total->fetch(PDO::FETCH_ASSOC);

        echo number_format($transaction_total['total_purchase'], 2, '.',',');

    }

    public function premium_lite(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'PREMIUM LITE (LT)' 
            
            && contracts.payment_status = 1
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function pending(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 0"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function approved(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 1 && contracts.account_status != 2 && contracts.contract_status != 2 && contracts.contract_status != 3"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function disapproved() {

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 2 && contracts.account_status != 2 && contracts.contract_status != 3"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function total_clients() {

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.contract_status = 1 && contracts.account_status != 2 && contracts.contract_status != 3"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function premium_lite_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'PREMIUM LITE (LT)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function premium_pro(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'PREMIUM PRO (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function premium_pro_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'PREMIUM PRO (LT)'
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_3Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (3Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_3Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (3Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_5Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (5Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_5Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (5Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_LT(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_LT_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (LT)'
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_3Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (3Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_3Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (3Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_5Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (5Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_5Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (5Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_LT(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_LT_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (LT)'

            && contracts.contract_status = 1 "

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function atm_withdrawals(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'ATM WITHDRAWAL' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function atm_withdrawal_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'ATM WITHDRAWAL' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function credit_swipers(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'CREDIT SWIPER' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function credit_swiper_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.contract_id = availed_packages.contract_id 
            
            WHERE availed_packages.package_name = 'CREDIT SWIPER' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }
    
}

$dashboard = new DashboardController();

?>