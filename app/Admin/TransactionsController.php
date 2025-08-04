<?php

class TransactionsController extends Database {

    public function transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status != 5"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-client-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function ongoing_transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status != 5
            
            && transactions.status = 0"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            } else if ($rows['status'] == 5) {

                                ?><span class="badge badge-info">Damaged / Defect Item</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-client-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function delivered_transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status != 5
            
            &&  transactions.status = 1"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-client-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function cancelled_transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status != 5
            
            &&  transactions.status = 2"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-client-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function returned_transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status != 5
            
            &&  transactions.status = 3"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-client-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function damaged_items_transaction_lists(){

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
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.status = 5"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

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
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "TRANS ID-" . strtoupper(substr(md5($rows['transaction_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['name_of_franchisee']?></strong><br/>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                    </td>
                    <td><strong><?php echo $rows['brand_name']?></strong><br/><small><?php echo $rows['item_name']?></small></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_transaction']))?></strong></td>
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 5) {

                                ?><span class="badge badge-danger">Damaged / Defect Item</span><?php

                            } 
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-transaction-details" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function client_details(){

        $query_client_details = $this->connection->prepare(
            
            "SELECT clients.contract_id,
                    clients.client_id,
                    clients.name_of_franchisee,
                    clients.date_of_birth,
                    clients.age,
                    clients.place_of_birth,
                    clients.nationality,
                    clients.present_address,
                    clients.permanent_address,
                    clients.zip_code,
                    clients.years_of_residency,
                    clients.contact_no,
                    clients.email_address,
                    clients.primary_id,
                    clients.secondary_id,
                    clients.created_at,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.date_time_application,
                    availed_packages.package_name,
                    availed_packages.package_price,
                    availed_packages.amount_paid,
                    agents.agent_code,
                    agents.agent_name

            FROM clients

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            LEFT JOIN agents ON clients.client_id = agents.client_id
            
            WHERE clients.client_id = '".trim($_GET['client_id'], "'")."'

            && clients.contract_id = '".trim($_GET['contract_id'], "'")."'"
        
        );

        $query_client_details->execute();

        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

        $query_client_franchise_count = $this->connection->prepare(
            
            "SELECT clients.id 
        
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id

            WHERE clients.contract_id = '".trim($client_details['contract_id'], "'")."'"

        );

        $query_client_franchise_count->execute();

        $get_data_count = $query_client_franchise_count->rowCount();

        ?>
            <table class="table table-striped table-md table-hover" style="width:100%;">
                <tr>
                    <td><strong>Client ID</strong> :</td>
                    <td><strong><?php echo "CLID-" . strtoupper(substr(md5($client_details['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($client_details['created_at'])); ?></strong></td>
                </tr>
                <tr>
                    <td><strong>Client Name</strong> :</td>
                    <td><?php echo $client_details['name_of_franchisee']; ?></td>
                </tr>
                <tr>
                    <td><strong>Address</strong> :</td>
                    <td><?php echo $client_details['permanent_address']; ?></td>
                </tr>
                <tr>
                    <td><strong>Contact No.</strong> :</td>
                    <td><?php echo $client_details['contact_no']; ?></td>
                </tr>
                <tr>
                    <td><strong>Email Address</strong> :</td>
                    <td><?php echo $client_details['email_address']; ?></td>
                </tr>
            </table>  
        <?php

    }

    public function view_client_transaction_lists(){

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
                    transactions.remarks,
                    transactions.status,
                    transactions.date_transaction,
                    transactions.updated_at,
                    clients.contract_id,
                    clients.client_id,
                    clients.name_of_franchisee,
                    clients.created_at,
                    inventory_stocks.item_id,
                    inventory_stocks.brand_name,
                    items.item_name
                    
            FROM transactions
            
            INNER JOIN inventory_stocks ON transactions.inventory_id = inventory_stocks.inventory_id

            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN clients ON transactions.client_id = clients.client_id
            
            WHERE transactions.client_id = '".trim($_GET['client_id'], "'")."'
            
            && transactions.status != 5"

        );

        $query_transaction_lists->execute();

        $transaction_lists = $query_transaction_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($transaction_lists as $rows) {

            $query_client_franchise_count = $this->connection->prepare(
            
                "SELECT clients.client_id
            
                FROM clients 
    
                INNER JOIN contracts ON clients.contract_id = contracts.contract_id
    
                INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
    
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
                    <td>

                        <?php 

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-info">On Going</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success">Delivered</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning">Cancelled</span><?php

                            } else if ($rows['status'] == 3) {

                                ?><span class="badge badge-dark">Returned</span><?php

                            } else if ($rows['status'] == 4) {

                                ?><span class="badge badge-info">Retained</span><?php

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-transaction-details" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }
        
    }

    public function modal_view_transaction_details(){

        ?>
            <!-- ======= Modal View Transaction ======= -->

                <div class="modal fade" id="modal_view_transaction" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="formModal">Transaction Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <table class="table table-md table-bordered">
                                            <tbody>
                                                <tr>
                                                    <td><strong>Equipment :</strong></td>
                                                    <td id="view_transaction_equipment"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Brand Name : </strong></td>
                                                    <td id="view_brand_name"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Description :</strong></td>
                                                    <td id="view_description"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Quantity : </strong></td>
                                                    <td id="view_quantity"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Price : </strong></td>
                                                    <td id="view_price"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Mark Up Value : </strong></td>
                                                    <td id="view_markup_value"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Total Costs: </strong></td>
                                                    <td id="view_total_costs"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Transaction Remarks : </strong></td>
                                                    <td id="view_transaction_remarks"></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- ======= End Modal View Transaction ======= -->
        <?php

    }

    public function modal_view_transact_items(){
        
        ?>
            <!-- ======= Modal View Transact Items ======= -->

            <div class="modal fade" id="transact-items" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title" id="formModal">Transact Items </h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <table class="table table-striped table-hover" id="transact-items-lists-0" style="width:100%;">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Transaction ID</th>
                                                <th>Purchase Items</th>
                                                <th>Date Purchased</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Markup (&#8369;)</th>
                                                <th>Total Amount</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $this->transact_items()?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ======= End Modal View Transact items ======= -->
        <?php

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
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong>&#8369;</strong><?php echo number_format($rows['price'], 2, '.', ',')?></td>
                    <td><?php echo $rows['markup_value']?></td>
                    <td><strong>&#8369;</strong><?php echo number_format($rows['markup_total'], 2, '.', ',')?></td>
                </tr>

            <?php
            
        }

        ?>

            <tr>
                <td hidden></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td><strong>Total Amount : </strong></td>
                <td><strong>&#8369;</strong> <?php echo $this->total_gross_item_income();?></td>
            </tr>

        <?php

    }
    
    public function total_gross_item_income(){

        $query_transaction_total = $this->connection->prepare(
            
            "SELECT SUM(markup_total) AS total_income FROM transactions WHERE transactions.status = 1 && transactions.status != 5"

        );

        $query_transaction_total->execute();

        $transaction_total = $query_transaction_total->fetch(PDO::FETCH_ASSOC);

        echo number_format($transaction_total['total_income'], 2, '.',',');

    }
    
}

$transaction = new TransactionsController();


?>