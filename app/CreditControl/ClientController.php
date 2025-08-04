<?php

class ClientController extends Database {

    public function clients_lists() {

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
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.date_time_application
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            ORDER BY contracts.application_status, contracts.date_time_application DESC"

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
                        <div class="media-body">
                            <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee']?></div>
                            <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                            <?php

                                if ($rows['contract_status'] == 0) {

                                    ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                }else if ($rows['contract_status'] == 1) {

                                    ?><div class="text-success text-small font-600-bold"><i class="fas fa-circle"></i> Active</div><?php

                                } else if ($rows['contract_status'] == 2) {

                                    ?><div class="text-warning text-small font-600-bold"><i class="fas fa-circle"></i> Disabled</div><?php

                                } else if ($rows['contract_status'] == 3) {

                                    ?><div class="text-danger text-small font-600-bold"><i class="fas fa-circle"></i> Terminated</div><?php

                                }

                            ?>                            
                        </div>
                    </td>
                    <td>
                        <div class="col-md-12">
                            <strong class="text-small">Contact No. </strong> : <label class="text-dark font-bold text-small"><?php echo $rows['contact_no']; ?></label><br/>
                            <strong class="text-small">Email Address </strong> : <label class="text-dark font-bold text-small"><?php echo $rows['email_address']; ?></label><br/>
                        </div>
                    </td>
                    <td>

                        <div class="col-md-12">

                            <strong class="text-small">Type </strong> : 

                            <?php

                                if ($rows['application_type'] == 1) {

                                    ?><label class="text-info font-bold text-small">New Application</label><?php

                                } else if ($rows['application_type'] == 2) {

                                    ?><label class="text-success font-bold text-small">Renewal</label><?php

                                } else if ($rows['application_type'] == 3) {

                                    ?><label class="text-warning font-bold text-small">Upgrade</label><?php

                                }

                            ?>

                            <br/>

                            <strong class="text-small">Application </strong> : 
                            
                            <?php

                                if ($rows['application_status'] == 0) {

                                    ?><label class="text-info font-bold text-small">Pending</label><?php

                                } else if ($rows['application_status'] == 1) {

                                    ?><label class="text-success font-bold text-small">Approved</label><?php

                                } else if ($rows['application_status'] == 2) {

                                    ?><label class="text-warning font-bold text-small">Disapproved</label><?php

                                } else if ($rows['application_status'] == 3) {

                                    ?><label class="text-danger font-bold text-small">Declined</label><?php

                                }
                            
                            ?>

                            <br/>

                            <strong class="text-small">Payment </strong> : 

                            <?php

                                if ($rows['payment_status'] == 0) {

                                    ?><label class="text-info font-bold text-small">Pending</label><?php

                                } else if ($rows['payment_status'] == 1) {

                                    ?><label class="text-success font-bold text-small">Received</label><?php

                                }
                            
                            ?>
                            
                        </div>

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

                                if ($rows['contract_status'] == 1) {

                                    ?>  
                                        <br/>
                                        <small><strong>Start Contract</strong> : <br/><?php echo date('F d, Y', strtotime($rows['start_contract'])); ?></small><br/>
                                        <small><strong>End Contract</strong> : <br/><?php echo date('F d, Y', strtotime($rows['end_contract'])); ?></small><br/>
                                    <?php

                                }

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
                </tr>
            
            <?php

        }

    }

    public function renew_accounts(){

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
                    availed_packages.package_price,
                    availed_packages.amount_paid
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.application_type = 2"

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
                    <td hidden></td>
                    <td>
                        <div class="media-body">
                            <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee']?></div>
                            <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                            <?php

                                if ($rows['contract_status'] == 0) {

                                    ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                }else if ($rows['contract_status'] == 1) {

                                    ?><div class="text-success text-small font-600-bold"><i class="fas fa-circle"></i> Active</div><?php

                                } else if ($rows['contract_status'] == 2) {

                                    ?><div class="text-warning text-small font-600-bold"><i class="fas fa-circle"></i> Disabled</div><?php

                                } else if ($rows['contract_status'] == 3) {

                                    ?><div class="text-danger text-small font-600-bold"><i class="fas fa-circle"></i> Terminated</div><?php

                                }

                            ?>                            
                        </div>
                    </td>
                    <td><strong><?php echo $rows['package_name']; ?></strong></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_time_application'])); ?></strong></td>
                    <td><strong>&#8369; </strong> <?php echo number_format($rows['amount_paid'], 2, '.', ',') ?></td>
                </tr>
            <?php
            
        }

    }

    public function upgrade_accounts(){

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
                    availed_packages.package_price,
                    availed_packages.amount_paid
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.application_type = 3"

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
                    <td hidden></td>
                    <td>
                        <div class="media-body">
                            <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee']?></div>
                            <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                            <?php

                                if ($rows['contract_status'] == 0) {

                                    ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                }else if ($rows['contract_status'] == 1) {

                                    ?><div class="text-success text-small font-600-bold"><i class="fas fa-circle"></i> Active</div><?php

                                } else if ($rows['contract_status'] == 2) {

                                    ?><div class="text-warning text-small font-600-bold"><i class="fas fa-circle"></i> Disabled</div><?php

                                } else if ($rows['contract_status'] == 3) {

                                    ?><div class="text-danger text-small font-600-bold"><i class="fas fa-circle"></i> Terminated</div><?php

                                }

                            ?>                            
                        </div>
                    </td>
                    <td><strong><?php echo $rows['package_name']; ?></strong></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_time_application'])); ?></strong></td>
                    <td><strong>&#8369; </strong> <?php echo number_format($rows['package_price'], 2, '.', ',') ?></td>
                    <td><strong>&#8369; </strong> <?php echo number_format($rows['amount_paid'], 2, '.', ',') ?></td>
                </tr>
            <?php
            
        }

    }

    public function modal_approval(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        $query_client_details = $this->connection->prepare(
            
            "SELECT clients.contract_id,
                    clients.client_id,
                    clients.name_of_franchisee

            FROM clients
            
            WHERE clients.client_id = '".trim($_GET['client_id'], "'")."'"
        
        );

        $query_client_details->execute();

        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

        ?>

            <!-- ======= Modal Approval Application ======= -->

                <form method="POST" id="form_approval_application">
                    <div class="modal fade" id="modal_approval_application" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h4 class="modal-title" id="approval_title"></h4>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" class="form-control bg-transparent" name="approval_application" id="approval_application"/>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control" name="name" id="name"/>                                            
                                            <input type="text" value="<?php echo $client_details['client_id']?>" class="form-control" name="client_id" id="client_id"/>
                                            <input type="text" value="<?php echo $client_details['contract_id']?>" class="form-control bg-transparent" name="contract_id" id="contract_id"/>
                                            <input type="text" value="<?php echo $client_details['name_of_franchisee']?>" class="form-control" name="name_of_franchisee" id="name_of_franchisee"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label class="text-danger error" for="approval_application_remarks"></label>
                                            <textarea class=" form-control col-md-12" name="approval_application_remarks" id="approval_application_remarks" style="height: 400px"></textarea>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-success btn-icon icon-left float-right" id="btn_approve"><i class="fas fa-check"></i> Approve</button>
                                    <button type="submit" class="btn btn-warning btn-icon icon-left float-right" id="btn_disapprove"><i class="fas fa-ban"></i> Disapprove</button>
                                    <button type="submit" class="btn btn-danger btn-icon icon-left float-right" id="btn_decline"><i class="fas fa-times"></i> Declined</button>                        
                                    <button type="button" class="btn btn-dark btn-icon icon-left float-right" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Approval Application ======= -->
        <?php

    }
    
}

$client = new ClientController();

?>