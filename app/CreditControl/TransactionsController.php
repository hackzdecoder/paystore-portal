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

                            }
                        
                        ?>

                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <?php 

                                    if ($rows['status'] == 0) {

                                        ?>
                                            <a href="javascript:void(0)" class="dropdown-item text-success has-icon mark-as-delivered" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-check"></i> Mark as Delivered</a>
                                            <a href="javascript:void(0)" class="dropdown-item text-warning has-icon cancel-transaction" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-times"></i> Cancel Transaction</a>
                                        <?php

                                    } else if ($rows['status'] == 1) {

                                        ?><a href="javascript:void(0)" class="dropdown-item text-dark has-icon return-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-reply"></i> Return Item</a><?php

                                    } else if ($rows['status'] == 2) {

                                        ?>
                                            <a href="javascript:void(0)" class="dropdown-item text-success has-icon mark-as-delivered" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-check"></i> Mark as Delivered</a>
                                            <a href="javascript:void(0)" class="dropdown-item text-dark has-icon return-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-reply"></i> Return Item</a>
                                        <?php

                                    } else if ($rows['status'] == 3) {

                                        ?>
                                            <a href="javascript:void(0)" class="dropdown-item text-warning has-icon retain-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-redo"></i> Retained Item</a>
                                            <a href="javascript:void(0)" class="dropdown-item text-danger has-icon move-damage-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-arrow-right"></i> Move to Damage / Defect Item</a>
                                        <?php

                                    } else if ($rows['status'] == 5) {

                                        ?><a href="javascript:void(0)" class="dropdown-item text-info has-icon view-details" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-eye"></i> View Details</a><?php

                                    }
                                
                                ?>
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
                                <a href="javascript:void(0)" class="dropdown-item text-success has-icon mark-as-delivered" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-check"></i> Mark as Delivered</a>
                                <a href="javascript:void(0)" class="dropdown-item text-warning has-icon cancel-transaction" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-times"></i> Cancel Transaction</a>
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
                                <a href="javascript:void(0)" class="dropdown-item text-dark has-icon return-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-reply"></i> Return Item</a>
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
                                <a href="javascript:void(0)" class="dropdown-item text-success has-icon mark-as-delivered" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-check"></i> Mark as Delivered</a>
                                <a href="javascript:void(0)" class="dropdown-item text-dark has-icon return-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-reply"></i> Return Item</a>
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
                                <a href="javascript:void(0)" class="dropdown-item text-warning has-icon retain-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-redo"></i> Retained Item</a>
                                <a href="javascript:void(0)" class="dropdown-item text-danger has-icon move-damage-item" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-arrow-right"></i> Move to Damage / Defect Item</a>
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
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-transaction" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-eye"></i> View Details</a>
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
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-transaction" id="<?php echo $rows['transaction_id']?>"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }
        
    }

    public function client_lists(){

        $query_client_lists = $this->connection->prepare(
            
            "SELECT clients.id,
                    clients.client_id,
                    clients.contract_id,
                    clients.name_of_franchisee,
                    clients.contact_no,
                    clients.email_address,
                    clients.created_at,
                    contracts.contract_status,
                    contracts.payment_status,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.date_time_application,
                    availed_packages.package_name,
                    availed_packages.years_of_term
            
            FROM clients 

            LEFT JOIN contracts ON clients.contract_id = contracts.contract_id

            LEFT JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.application_status = 1
            
            && contracts.contract_status = 1"

        );

        $query_client_lists->execute();

        $client_lists = $query_client_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($client_lists as $rows) {

            $query_client_franchise_count = $this->connection->prepare(
            
                "SELECT clients.id 
            
                FROM clients 
    
                INNER JOIN contracts ON clients.contract_id = contracts.contract_id
    
                INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
    
                WHERE clients.contract_id = '".trim($rows['contract_id'], "'")."'
                
                && contracts.contract_status = 1"
    
            );
    
            $query_client_franchise_count->execute();
    
            $get_data_count = $query_client_franchise_count->rowCount();

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']; ?></td>
                    <td><strong class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></strong></td>
                    <td><strong><?php echo $rows['name_of_franchisee']; ?></strong></td>
                    <td><?php echo $rows['contact_no']; ?></td>
                    <td><?php echo $rows['email_address']; ?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="view-create-transaction?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-success has-icon"><i class="fas fa-edit"></i> View / Create Transaction</a>
                            </div>
                        </div>
                    </td>
                </tr>
            
            <?php

        }

    }

    public function add_equipment_details() {

        ?>
            <form method="POST" id="form_add_transaction">
                <div class="row">
                    <div class="form-group col-md-12" hidden>
                        <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                        <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                        <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                        <input type="text" value="<?php echo $_GET['client_id']?>" name="client_id" id="client_id" class="form-control bg-transparent"/>
                        <input type="text" name="item_id" id="item_id" class="form-control bg-transparent"/>
                        <input type="text" name="inventory_id" id="inventory_id" class="form-control bg-transparent"/>
                        <input type="text" name="add_transaction_form" id="add_transaction_form" class="form-control bg-transparent"/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Equipment &nbsp<span class="text-danger">*</span></label>
                        <label class="text-sm text-danger error" for="transaction_equipment"></label>
                        <select class="form-control bg-transparent bg-transparent" name="transaction_equipment" id="transaction_equipment">
                            <option value="">--Select Here--</option>
                            <?php $this->equipment(); ?>
                        </select>                                                
                    </div>
                    <div class="form-group col-md-12">
                        <label>Description &nbsp</label>
                        <textarea class="form-control bg-transparent" style="height:100px" name="transaction_equipment_description" id="transaction_equipment_description" placeHolder="Description" readOnly></textarea>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Available Stocks &nbsp</label>
                        <input type="number" class="form-control bg-transparent" name="transaction_equipment_available_stocks" id="transaction_equipment_available_stocks" placeHolder="0" readOnly/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Quantity &nbsp<span class="text-danger">*</span></label>
                        <label class="text-sm text-danger error" for="transaction_equipment_quantity"></label>
                        <input type="number" class="form-control bg-transparent" name="transaction_equipment_quantity" id="transaction_equipment_quantity" placeHolder="0"/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Price (&#8369;) &nbsp</label>
                        <input type="text" class="form-control bg-transparent" name="transaction_equipment_price" id="transaction_equipment_price" placeHolder="0.00" readOnly/>
                    </div>
                    <div class="form-group col-md-12" hidden>
                        <label>Total (&#8369;) &nbsp</label>
                        <input type="text" class="form-control bg-transparent" name="transaction_equipment_total_price" id="transaction_equipment_total_price" placeHolder="0.00" readOnly/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Markup Value(&#8369;) &nbsp</label>
                        <label class="text-sm text-danger error" for="transaction_markup"></label>
                        <input type="number" class="form-control bg-transparent" name="transaction_markup" id="transaction_markup" placeHolder="0.00"/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Total Cost (&#8369;) &nbsp</label>
                        <input type="number" class="form-control bg-transparent" name="transaction_accumulated_amount" id="transaction_accumulated_amount" placeHolder="0.00" readOnly/>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Remarks &nbsp</label>
                        <textarea class="form-control bg-transparent" style="height:100px" name="transaction_remarks" id="transaction_remarks" placeHolder="Remarks"></textarea>
                    </div>
                    <div class="form-group col-md-12">
                        <label>Transaction Date &nbsp</label>
                        <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control bg-transparent" name="transaction_date" id="transaction_date" />
                    </div>
                    <div class="form-group col-md-12 buttons">
                        <button type="button" class="btn btn-md btn-dark float-right" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                        <button type="submit" class="btn btn-md btn-success float-right" id="save_item_btn"><i class="fas fa-check"></i> Save</button>
                    </div>
                </div>
            </form>
        <?php

    }

    public function equipment(){

        $query_inventory = $this->connection->prepare(

            "SELECT inventory_stocks.id,
                    inventory_stocks.inventory_id,
                    inventory_stocks.brand_name, 
                    inventory_stocks.description, 
                    inventory_stocks.quantity, 
                    inventory_stocks.price, 
                    inventory_stocks.total_price, 
                    inventory_stocks.date, 
                    inventory_stocks.created_at, 
                    inventory_stocks.updated_at,
                    items.item_id,
                    items.item_name,
                    suppliers.supplier_id,
                    suppliers.supplier_name,
                    suppliers.supplier_company
            
            FROM inventory_stocks
            
            LEFT JOIN items ON inventory_stocks.item_id = items.item_id

            LEFT JOIN suppliers ON inventory_stocks.supplier_id = suppliers.supplier_id"

        );

        $query_inventory->execute();

        $inventory = $query_inventory->fetchAll(PDO::FETCH_ASSOC);

        foreach ($inventory as $rows) {

            ?><option value="<?php echo $rows['inventory_id']?>"><?php echo $rows['item_name']?> (<?php echo $rows['brand_name']?>)</option><?php
            
        }

    }

    public function new_transaction(){

        ?>
            <!-- ======= Modal New Transaction ======= -->

                <div class="modal fade" id="create-transaction" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="formModal">Search Client</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-12 table-responsive">
                                        <table class="table table-striped table-hover" id="search-client-lists" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th hidden>ID</th>
                                                    <th>Client ID</th>
                                                    <th>Client Info</th>
                                                    <th>Contact No.</th>
                                                    <th>Email Address</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php $this->client_lists(); ?></tbody>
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

            <!-- ======= End Modal New Transaction ======= -->
        <?php

    }

    public function modal_set_transaction(){

        ?>
            <!-- ======= Modal Set Transaction ======= -->

            <form method="POST" id="form_save_transaction">
                <div class="modal fade" id="modal_set_transaction" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                        <div class="modal-content" style="height : 400px;">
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
                                            <tr>
                                                <td><strong>Equipment :</strong></td>
                                                <td id="set_transaction_equipment"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Brand Name : </strong></td>
                                                <td id="set_brand_name"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Description :</strong></td>
                                                <td id="set_description"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Quantity : </strong></td>
                                                <td id="set_quantity"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Price : </strong></td>
                                                <td id="set_price"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Mark Up Value : </strong></td>
                                                <td id="set_markup"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Costs : </strong></td>
                                                <td id="set_total"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Transaction Remarks : </strong></td>
                                                <td id="set_transaction_remarks"></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="form-group col-md-12" hidden>
                                        <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                        <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                        <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>                                            
                                        <input type="text" class="form-control bg-transparent" name="client_id" id="client_id"/>
                                        <input type="text" class="form-control bg-transparent" name="name_of_franchisee" id="name_of_franchisee"/>
                                        <input type="text" class="form-control bg-transparent" name="availed_equipment" id="availed_equipment"/>
                                        <input type="text" class="form-control bg-transparent" name="availed_brand_name" id="availed_brand_name"/>
                                        <input type="number" class="form-control bg-transparent" name="existing_quantity" id="existing_quantity" readOnly/>
                                        <input type="number" class="form-control bg-transparent" name="availed_quantity" id="availed_quantity"/>
                                        <input type="number" class="form-control bg-transparent" name="availed_price" id="availed_price"/>
                                        <input type="number" class="form-control bg-transparent" name="availed_markup_value" id="availed_markup_value"/>
                                        <input type="number" class="form-control bg-transparent" name="availed_total_costs" id="availed_total_costs"/>
                                        <input type="text" class="form-control bg-transparent" name="transaction_id" id="transaction_id"/>
                                        <input type="text" class="form-control bg-transparent" name="inventory_id" id="inventory_id"/>
                                        <input type="text" class="form-control bg-transparent" name="update_transaction_status" id="update_transaction_status"/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="form-group col-md-12">
                                            <label>Set Remarks</label>
                                            <label class="text-danger error" for="update_transaction_remarks"></label>
                                            <textarea class=" form-control col-md-12" name="update_transaction_remarks" id="update_transaction_remarks" style="height: 200px"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" id="btn_update_transaction"></button>
                                <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- ======= End Modal Set Transaction ======= -->
        <?php

    }

    public function modal_return_item(){

        ?>
            <!-- ======= Modal Return Item ======= -->

            <form method="POST" id="form_return_item">
                <div class="modal fade" id="modal_return_item" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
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
                                            <tr>
                                                <td><strong>Equipment :</strong></td>
                                                <td id="return_transaction_equipment_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Brand Name : </strong></td>
                                                <td id="return_brand_name_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Description :</strong></td>
                                                <td id="return_description_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Quantity : </strong></td>
                                                <td id="return_quantity_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Price : </strong></td>
                                                <td id="return_price_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Mark Up Value : </strong></td>
                                                <td id="return_markup_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Total Costs: </strong></td>
                                                <td id="return_total_text"></td>
                                            </tr>
                                            <tr>
                                                <td><strong>Transaction Remarks: </strong></td>
                                                <td id="return_transaction_remarks"></td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="form-group col-md-12" hidden>
                                        <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                        <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                        <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>                                            
                                        <input type="text" class="form-control bg-transparent" name="return_client_id" id="return_client_id"/>
                                        <input type="text" class="form-control bg-transparent" name="return_name_of_franchisee" id="return_name_of_franchisee"/>
                                        <input type="text" class="form-control bg-transparent" name="return_equipment" id="return_equipment"/>
                                        <input type="text" class="form-control bg-transparent" name="return_item_brand_name" id="return_item_brand_name"/>
                                        <input type="text" class="form-control bg-transparent" name="return_transaction_id" id="return_transaction_id"/>
                                        <input type="text" class="form-control bg-transparent" name="update_return_item_status" id="update_return_item_status"/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="form-group col-md-12">
                                            <label>Availed Quantity</label>
                                            <input type="number" class="form-control bg-transparent" name="availed_quantity_item" id="availed_quantity_item" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Return Quantity</label>
                                            <label class="text-danger">*</label>
                                            <label class="text-danger error" for="return_quantity"></label>
                                            <input type="number" class="form-control bg-transparent" name="return_quantity" id="return_quantity" placeHolder="0"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Price</label>
                                            <input type="number" class="form-control bg-transparent" name="return_price" id="return_price" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Markup Percentage (%)</label>
                                            <input type="number" class="form-control bg-transparent" name="return_markup_value" id="return_markup_value" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Total Costs</label>
                                            <input type="number" class="form-control bg-transparent" name="return_total_costs" id="return_total_costs" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Set Remarks</label>
                                            <label class="text-danger">*</label>
                                            <label class="text-danger error" for="update_return_item_remarks"></label>
                                            <textarea class=" form-control col-md-12" name="update_return_item_remarks" id="update_return_item_remarks" style="height: 200px"></textarea>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" id="btn_return_item"></button>
                                <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- ======= End Modal Return Item ======= -->
        <?php

    }

    public function modal_view_transaction(){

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
                                        <tfoot>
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
                                        </tfoot>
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