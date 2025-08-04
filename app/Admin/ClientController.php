<?php

class ClientController extends Database
{

    public function clients_lists()
    {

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
    
                WHERE clients.contract_id = '" . trim($rows['contract_id'], "'") . "'"

            );

            $query_client_franchise_count->execute();

            $get_data_count = $query_client_franchise_count->rowCount();

?>

            <tr>
                <td hidden><?php echo $rows['id']; ?></td>
                <td>
                    <div class="media-body">
                        <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee'] ?></div>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                        <?php

                        if ($rows['contract_status'] == 0) {

                        ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                                                                                                                    } else if ($rows['contract_status'] == 1) {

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
                        <strong class="text-small">Contact No. </strong> : <label class="text-dark font-bold text-small"><?php echo $rows['contact_no']; ?></label><br />
                        <strong class="text-small">Email Address </strong> : <label class="text-dark font-bold text-small"><?php echo $rows['email_address']; ?></label><br />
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

                        <br />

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

                        <br />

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

                    ?><small><strong>Date of Application </strong> : <br /> <?php echo date('F d, Y', strtotime($rows['date_time_application'])); ?></small><?php

                                                                                                                                                                    } else if ($rows['application_status'] == 1) {

                                                                                                                                                                        $query_approved = $this->connection->prepare("SELECT date_time_approval FROM approved_applications WHERE contract_id = '" . $rows['contract_id'] . "'");

                                                                                                                                                                        $query_approved->execute();

                                                                                                                                                                        $date_approved = $query_approved->fetch(PDO::FETCH_ASSOC);

                                                                                                                                                                        ?><small><strong>Date Approved</strong> : <br /> <?php echo date('F d, Y', strtotime($date_approved['date_time_approval'])); ?></small><?php

                                                                                                                                                                        if ($rows['contract_status'] == 1) {

                                                                                                                                                                        ?>
                            <br />
                            <small><strong>Start Contract</strong> : <br /><?php echo date('F d, Y', strtotime($rows['start_contract'])); ?></small><br />
                            <small><strong>End Contract</strong> : <br /><?php echo date('F d, Y', strtotime($rows['end_contract'])); ?></small><br />
                        <?php

                                                                                                                                                                        }
                                                                                                                                                                    } else if ($rows['application_status'] == 2) {

                                                                                                                                                                        $query_disapproved = $this->connection->prepare("SELECT date_time_disapproved FROM disapproved_applications WHERE contract_id = '" . $rows['contract_id'] . "'");

                                                                                                                                                                        $query_disapproved->execute();

                                                                                                                                                                        $date_disapproved = $query_disapproved->fetch(PDO::FETCH_ASSOC);

                        ?><small><strong>Date Disapproved</strong> : <br /> <?php echo date('F d, Y', strtotime($date_disapproved['date_time_disapproved'])); ?></small><?php

                                                                                                                                                                            } else if ($rows['application_status'] == 3) {

                                                                                                                                                                                $query_decline = $this->connection->prepare("SELECT date_time_declined FROM declined_applications WHERE contract_id = '" . $rows['contract_id'] . "'");

                                                                                                                                                                                $query_decline->execute();

                                                                                                                                                                                $date_decline = $query_decline->fetch(PDO::FETCH_ASSOC);

                                                                                                                                                                                ?><small><strong>Date Declined</strong> : <br /> <?php echo date('F d, Y', strtotime($date_decline['date_time_declined'])); ?></small><?php

                                                                                                                                                                            }

                                                                                                                                                                        ?>
                </td>
                <td>
                    <div class="dropdown d-inline">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-cog"> </i>
                        </button>
                        <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                            <a href="view-client?client_id=<?php echo $rows['client_id'] ?>&contract_id=<?php echo $rows['contract_id'] ?>" class="dropdown-item text-success has-icon"><i class="fas fa-edit"></i> View / Edit Details</a>
                            <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-client" id="<?php echo $rows['client_id'] ?>" data-user-id="<?php echo $_SESSION['user_id'] ?>" data-name="<?php echo $_SESSION['name'] ?>" data-role="<?php echo $_SESSION['role'] ?>"><i class="fas fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </td>
            </tr>

        <?php

        }
    }

    public function client_details()
    {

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
            
            WHERE clients.client_id = '" . trim($_GET['client_id'], "'") . "'"

        );

        $query_client_details->execute();

        $get_data_count = $query_client_details->rowCount();

        if ($get_data_count == 0) {

            require('home.php');

            $redirect = new HomeRedirect();

        ?><script>
                window.location.href = "<?php $redirect->home_redirect(); ?>"
            </script><?php

                    }

                    $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

                        ?><div class="row"><?php

                            if ($client_details['application_status'] == 0) {

                                if ($client_details['application_type'] == 1) {

                            ?>
                    <div class="form-group col-md-12">
                        <div class="note info-note">
                            <p class="note-details">
                                <i class="fas fa-exclamation-triangle text-info font-23"></i>
                                <strong class="ml-2 font-20">Remarks</strong>
                            <p class="ml-5 font-15 text-dark">

                                Client <strong><?php echo $client_details['name_of_franchisee']; ?></strong> is applying on Paystore Business Center with the package

                                <?php echo $client_details['package_name']; ?>,

                                price at ₱ <?php echo number_format($client_details['package_price'], 2, '.', ','); ?>,

                                date <?php echo date('jS', strtotime($client_details['date_time_application'])) ?> of <?php echo date('F', strtotime($client_details['date_time_application'])) ?>, <?php echo date('Y', strtotime($client_details['date_time_application'])) ?>, <?php echo date('D', strtotime($client_details['date_time_application'])) ?>, <?php echo date('h:i:s a', strtotime($client_details['date_time_application'])) ?>

                            </p>
                            </p>
                        </div>
                    </div>
                <?php

                                } else if ($client_details['application_type'] == 2) {

                ?>
                    <div class="form-group col-md-12">
                        <div class="note info-note">
                            <p class="note-details">
                                <i class="fas fa-exclamation-triangle text-info font-23"></i>
                                <strong class="ml-2 font-20">Remarks</strong>
                            <p class="ml-5 font-15 text-dark">

                                Client <strong><?php echo $client_details['name_of_franchisee']; ?></strong> is requesting for renewal with the package of

                                <?php echo $client_details['package_name']; ?>,

                                with ₱ <?php echo number_format($client_details['amount_paid'], 2, '.', ','); ?> amount paid,

                                date <?php echo date('jS', strtotime($client_details['date_time_application'])) ?> of <?php echo date('F', strtotime($client_details['date_time_application'])) ?>, <?php echo date('Y', strtotime($client_details['date_time_application'])) ?>, <?php echo date('D', strtotime($client_details['date_time_application'])) ?>, <?php echo date('h:i:s a', strtotime($client_details['date_time_application'])) ?>

                            </p>
                            </p>
                        </div>
                    </div>
                <?php

                                } else if ($client_details['application_type'] == 3) {

                ?>
                    <div class="form-group col-md-12">
                        <div class="note info-note">
                            <p class="note-details">
                                <i class="fas fa-exclamation-triangle text-info font-23"></i>
                                <strong class="ml-2 font-20">Remarks</strong>
                            <p class="ml-5 font-15 text-dark">

                                Client <strong><?php echo $client_details['name_of_franchisee']; ?></strong> is requesting for upgrade acccount with the package of

                                <?php

                                    $query_current_package = $this->connection->prepare(

                                        "SELECT availed_packages.contract_id,
                                                        availed_packages.client_id,
                                                        availed_packages.package_name,
                                                        contracts.contract_status
                                                            
                                                FROM availed_packages
                                
                                                INNER JOIN contracts ON availed_packages.contract_id = contracts.contract_id
                                
                                                WHERE availed_packages.client_id = '" . $client_details['client_id'] . "'
                                                
                                                && contracts.contract_status = 1"

                                    );

                                    $query_current_package->execute();

                                    $current_package = $query_current_package->fetch(PDO::FETCH_ASSOC);

                                    echo 'from ' . $current_package['package_name'];

                                    echo ' to ' . $client_details['package_name'];

                                ?>

                                with ₱ <?php echo number_format($client_details['amount_paid'], 2, '.', ','); ?> amount paid,

                                date <?php echo date('jS', strtotime($client_details['date_time_application'])) ?> of <?php echo date('F', strtotime($client_details['date_time_application'])) ?>, <?php echo date('Y', strtotime($client_details['date_time_application'])) ?>, <?php echo date('D', strtotime($client_details['date_time_application'])) ?>, <?php echo date('h:i:s a', strtotime($client_details['date_time_application'])) ?>

                            </p>
                            </p>
                        </div>
                    </div>
                <?php

                                }
                            } else if ($client_details['application_status'] == 1) {

                                $query_approved_remarks = $this->connection->prepare("SELECT application_remarks FROM approved_applications WHERE contract_id = '" . $client_details['contract_id'] . "'");

                                $query_approved_remarks->execute();

                                $approved_remarks = $query_approved_remarks->fetch(PDO::FETCH_ASSOC);

                ?>
                <div class="form-group col-md-12">
                    <div class="note success-note">
                        <p class="note-details">
                            <i class="fas fa-check text-success font-23"></i>
                            <strong class="ml-2 font-20">Remarks</strong>
                        <p class="ml-5 font-15 text-dark"><?php echo $approved_remarks['application_remarks']; ?></p>
                        </p>
                    </div>
                </div>
            <?php

                            } else if ($client_details['application_status'] == 2) {

                                $query_disapproved_remarks = $this->connection->prepare("SELECT application_remarks FROM disapproved_applications WHERE contract_id = '" . $client_details['contract_id'] . "'");

                                $query_disapproved_remarks->execute();

                                $disapproved_remarks = $query_disapproved_remarks->fetch(PDO::FETCH_ASSOC);

            ?>
                <div class="form-group col-md-12">
                    <div class="note warning-note">
                        <p class="note-details">
                            <i class="fas fa-exclamation-triangle text-warning font-23"></i>
                            <strong class="ml-2 font-20">Remarks</strong>
                        <p class="ml-5 font-15 text-dark"><?php echo $disapproved_remarks['application_remarks']; ?></p>
                        </p>
                    </div>
                </div>
            <?php

                            } else if ($client_details['application_status'] == 3) {

                                $query_declined_remarks = $this->connection->prepare("SELECT application_remarks FROM declined_applications WHERE contract_id = '" . $client_details['contract_id'] . "'");

                                $query_declined_remarks->execute();

                                $declined_remarks = $query_declined_remarks->fetch(PDO::FETCH_ASSOC);

            ?>
                <div class="form-group col-md-12">
                    <div class="note danger-note">
                        <p class="note-details">
                            <i class="fas fa-check text-danger font-23"></i>
                            <strong class="ml-2 font-20">Remarks</strong>
                        <p class="ml-5 font-15 text-dark"><?php echo $declined_remarks['application_remarks']; ?></p>
                        </p>
                    </div>
                </div>
                <?php

                            }

                            $query_contract_duration = $this->connection->prepare(

                                "SELECT contracts.term,
                        contracts.contract_status,
                        contracts.end_contract,
                        contracts.date_of_termination
    
                FROM contracts
                    
                WHERE contracts.contract_id = '" . $client_details['contract_id'] . "'"

                            );

                            $query_contract_duration->execute();

                            $contract_duration = $query_contract_duration->fetch(PDO::FETCH_ASSOC);

                            if ($contract_duration['term'] == 3 || $contract_duration['term'] == 5) {

                                $dateDuration = $contract_duration['date_of_termination'];

                                $oneMonthNotification = date('Y-m-d', strtotime($dateDuration . '- 1 months'));

                                $currentDate = date('Y-m-d');

                                if ($dateDuration != NULL) {

                                    if ($currentDate > $dateDuration) {

                ?>
                        <div class="form-group col-md-12">
                            <div class="note danger-note">
                                <p class="note-details">
                                    <i class="fas fa-exclamation-circle text-danger font-23"></i>
                                    <strong class="ml-2 font-20">Contract Status</strong>
                                <p class="ml-5 font-15 text-dark">
                                    This account has been terminated.
                                </p>
                                </p>
                            </div>
                        </div>
                    <?php

                                        $date_time = date("Y-m-d h:i:s a");

                                        $query_save_contract = $this->connection->prepare(

                                            "UPDATE contracts SET 
                                contract_status     = :contract_status, 
                                updated_at          = :updated_at
    
                                WHERE contract_id = :contract_id"

                                        );

                                        $contract_status = 3;

                                        $query_save_contract->bindParam(':contract_id', $_GET['contract_id']);
                                        $query_save_contract->bindParam(':contract_status', $contract_status);
                                        $query_save_contract->bindParam(':updated_at', $date_time);
                                        $query_save_contract->execute();
                                    } else if ($currentDate >= $oneMonthNotification) {

                    ?>
                        <div class="form-group col-md-12">
                            <div class="note warning-note">
                                <p class="note-details">
                                    <i class="fas fa-exclamation-circle text-warning font-23"></i>
                                    <strong class="ml-2 font-20">Reminder</strong>
                                <p class="ml-5 font-15 text-dark">This account will be terminated on
                                    <?php echo date('jS', strtotime($contract_duration['date_of_termination'])) ?> of <?php echo date('F', strtotime($contract_duration['date_of_termination'])) ?>, <?php echo date('Y', strtotime($contract_duration['date_of_termination'])) ?>, <?php echo date('l', strtotime($contract_duration['date_of_termination'])) ?>.
                                </p>
                                </p>
                            </div>
                        </div>
            <?php

                                    }
                                }
                            }

            ?>
        </div><?php

                $user_role = array(

                    0 => 'Admin (Main)',
                    1 => 'Admin (Documentation)',
                    2 => 'Admin (Login Credential)',
                    3 => 'Credit & Control',

                );

                $primary_id = array(
                    0 => 'No data',
                    1 => 'Philippine Passport issued by Department of Foreign Affair (DFA)',
                    2 => 'SSS ID or SSS UMID Card from  Social Security System (SSS)',
                    3 => 'GSIS ID or GSIS UMID Card Government Service Inusrance',
                    4 => 'Driver`s Licensed from Land Transportation Office (LTO)',
                    5 => 'PRC ID from Professional Regulatory Commission (PRC)',
                    6 => 'OWWA ID Overseas Workers Welfare Administration (OWWA)',
                    7 => 'iDOLE Card from Department of Labor & Employment (iDOLE)',
                    8 => 'Voter`s ID from Commission on Elections (COMELEC)',
                    9 => 'Voter`s Certification from the Officer of Election with Dry Seal',
                    10 => 'Firearms Licensed from the Philippine National Police (PNP)',
                    11 => 'Senior Citizen`s ID from Local Government Unit (LGU)',
                    12 => 'Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)',
                    13 => 'National Bureau of Investigation (NBI)',
                    14 => 'Alien Certification of Registration or Immigrant Certificate of Registration',
                    15 => 'PhilHealth ID (digitalized PVC)',
                    16 => 'Government Office and GOCC ID',
                    17 => 'Integrated Bar of the Philippines ID',
                    18 => 'School ID (for students) from the current School or University',
                    19 => 'Current Valid ePassport (for Renewal of ePassport)',
                    20 => 'For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship',
                );

                $secondary_id = array(
                    0 => 'No data',
                    1 => 'TIN ID',
                    2 => 'POSTAL ID (issued 2015 onwards)',
                    3 => 'Barangay Certification',
                    4 => 'Government Service Insurance System (GSIS) e-Card',
                    5 => 'Seaman`s Book',
                    6 => 'Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)',
                    7 => 'Department of Social Welfare & Development (DSWD) Certification',
                    8 => 'Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC',
                    9 => 'Police Clearance / PNP Certification',
                    10 => 'Barangay Clearance',
                    11 => 'Cedula or Community Tax Certificate',
                    12 => 'Government Service Record',
                    13 => 'Elementary or High School Form 137 for Students',
                    14 => 'Transcript of Records from University or College',
                    15 => 'Land Title',
                    16 => 'PSA Marriage Contract',
                    17 => 'PSA Birth Certificate',
                );

                ?>
        <form method="POST" id="client-form">
            <div class="row">
                <div class="form-group col-md-12" hidden>
                    <input type="text" value="<?php echo $_SESSION['user_id'] ?>" class="form-control" name="user_id" id="user_id" />
                    <input type="text" value="<?php echo $_SESSION['role'] ?>" class="form-control" name="role" id="role" />
                    <input type="text" value="<?php echo $_SESSION['name'] ?>" class="form-control" name="name" id="name" />
                    <input type="text" value="<?php echo $client_details['client_id'] ?>" class="form-control" name="client_id" id="client_id" />
                    <input type="text" class="form-control" name="client_form" id="client_form" placeholder="Client Form" />
                </div>
                <div class="form-group col-md-12">
                    <strong class="text-dark">GENERAL INFORMATION</strong>
                </div>
                <div class="form-group col-md-6">
                    <label>Full Name</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="name_of_franchisee"></label>
                    <input type="text" value="<?php echo $client_details['name_of_franchisee'] ?>" class="form-control bg-transparent" name="name_of_franchisee" id="name_of_franchisee" placeholder="Full Name" />
                </div>
                <div class="form-group col-md-3">
                    <label>Date of Birth</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="date_of_birth"></label>
                    <input type="date" value="<?php echo $client_details['date_of_birth'] ?>" class="form-control bg-transparent" name="date_of_birth" id="date_of_birth" />
                </div>
                <div class="form-group col-md-3">
                    <label>Age</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="age"></label>
                    <input type="text" value="<?php echo $client_details['age'] ?>" class="form-control bg-transparent" name="age" id="age" placeholder="0" readOnly />
                </div>
                <div class="form-group col-md-4">
                    <label>Nationality</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="nationality"></label>
                    <input type="text" value="<?php echo $client_details['nationality'] ?>" class="form-control bg-transparent" name="nationality" id="nationality" placeholder="Nationality" />
                </div>
                <div class="form-group col-md-8">
                    <label>Place of Birth</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="place_of_birth"></label>
                    <input type="text" value="<?php echo $client_details['place_of_birth'] ?>" class="form-control bg-transparent" name="place_of_birth" id="place_of_birth" placeholder="Place of Birth" />
                </div>
                <div class="form-group col-md-6">
                    <label>Present Address</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="present_address"></label>
                    <input type="text" value="<?php echo $client_details['present_address'] ?>" class="form-control bg-transparent" name="present_address" id="present_address" placeholder="Present Address" />
                </div>
                <div class="form-group col-md-6">
                    <label>Permanent Address</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="permanent_address"></label>
                    <input type="text" value="<?php echo $client_details['permanent_address'] ?>" class="form-control bg-transparent" name="permanent_address" id="permanent_address" placeholder="Permanent Address" />
                </div>
                <div class="form-group col-md-4">
                    <label>Years of Residency</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="years_of_residency"></label>
                    <input type="number" value="<?php echo $client_details['years_of_residency'] ?>" class="form-control bg-transparent" name="years_of_residency" id="years_of_residency" placeholder="Years of Residency" />
                </div>
                <div class="form-group col-md-4">
                    <label>Contact No.</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="contact_no"></label>
                    <input type="number" value="<?php echo $client_details['contact_no'] ?>" class="form-control bg-transparent" name="contact_no" id="contact_no" placeholder="Contact No." />
                </div>
                <div class="form-group col-md-4">
                    <label>Email Address</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="email_address"></label>
                    <input type="email" value="<?php echo $client_details['email_address'] ?>" class="form-control bg-transparent" name="email_address" id="email_address" placeholder="Email Address" />
                </div>
                <div class="form-group col-md-6">
                    <label>Primary ID's</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="primary_id"></label>
                    <input type="text" value="<?php echo $primary_id[$client_details['primary_id']] ?>" class="form-control bg-transparent" name="primary_id" id="primary_id" readOnly />
                </div>
                <div class="form-group col-md-6">
                    <label>Secondary ID's</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="secondary_id"></label>
                    <input type="text" value="<?php echo $secondary_id[$client_details['secondary_id']] ?>" class="form-control bg-transparent" name="secondary_id" id="secondary_id" readOnly />
                </div>
            </div>
        </form>
        <?php

    }

    public function package_availed_lists()
    {

        $query_package_availed_lists = $this->connection->prepare(

            "SELECT availed_packages.id,
                    availed_packages.client_id,
                    availed_packages.package_category_id,
                    availed_packages.package_name,
                    availed_packages.package_price,
                    availed_packages.created_at,
                    contracts.contract_id,
                    contracts.application_type,
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.term,
                    contracts.contract_status
            
            FROM availed_packages
            
            LEFT JOIN contracts ON availed_packages.contract_id = contracts.contract_id
            
            WHERE availed_packages.client_id = '" . trim($_GET['client_id'], "'") . "'"

        );

        $query_package_availed_lists->execute();

        $package_availed_lists = $query_package_availed_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($package_availed_lists as $rows) {

        ?>

            <tr>
                <td hidden><?php echo $rows['id']; ?></td>
                <td>
                    <strong><?php echo $rows['package_name'] ?></strong><br />
                    <small class="text-uppercase"><?php echo "TRANSID-" . strtoupper(substr(md5($rows['contract_id']), 0, 5)) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                </td>
                <td>
                    <?php

                    if ($rows['application_type'] == 1) {

                    ?><label class="text-info font-bold text-small">New Application</label><?php

                                                                                                    } else if ($rows['application_type'] == 2) {

                                                                                                        ?><label class="text-success font-bold text-small">Renewal</label><?php

                                                                                                    } else if ($rows['application_type'] == 3) {

                                                                                                    ?><label class="text-warning font-bold text-small">Upgrade</label><?php

                                                                                                    }

                                                                                                    ?>
                </td>
                <td>
                    <?php

                    switch ($rows['term']) {

                        case 'LT':

                            echo "----";

                            break;

                        default:

                            if ($rows['term'] == NULL) {

                    ?><label class="text-dark font-bold text-small">Not yet set</label><?php

                                                                                                        } else {

                                                                                                            echo date('F d, Y', strtotime($rows['start_contract']));
                                                                                                        }

                                                                                                        break;
                                                                                                }

                                                                                                            ?>
                </td>
                <td>
                    <?php

                    switch ($rows['term']) {

                        case 'LT':

                            echo "----";

                            break;

                        default:

                            if ($rows['term'] == NULL) {

                    ?><label class="text-dark font-bold text-small">Not yet set</label><?php

                                                                                                        } else {

                                                                                                            echo date('F d, Y', strtotime($rows['end_contract']));
                                                                                                        }

                                                                                                        break;
                                                                                                }

                                                                                                            ?>
                </td>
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

                                                                                                            echo $rows['term'];
                                                                                                        }

                                                                                                        break;
                                                                                                }

                                                                                                            ?>
                </td>
                <td>
                    <div class="media-body">

                        <?php

                        if ($rows['contract_status'] == 0) {

                        ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                                                                                                                    } else if ($rows['contract_status'] == 1) {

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
                    <div class="dropdown d-inline">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-cog"> </i>
                        </button>
                        <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                            <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-package" id="<?php echo $rows['package_category_id'] ?>"><i class="fas fa-eye"></i> View Details</a>
                        </div>
                    </div>
                </td>
            </tr>

        <?php

        }
    }

    public function renew_accounts()
    {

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
    
                WHERE clients.contract_id = '" . trim($rows['contract_id'], "'") . "'"

            );

            $query_client_franchise_count->execute();

            $get_data_count = $query_client_franchise_count->rowCount();

        ?>
            <tr>
                <td hidden></td>
                <td>
                    <div class="media-body">
                        <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee'] ?></div>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                        <?php

                        if ($rows['contract_status'] == 0) {

                        ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                                                                                                                    } else if ($rows['contract_status'] == 1) {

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
                <td>
                    <div class="dropdown d-inline">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-cog"> </i>
                        </button>
                        <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                            <a href="view-client?client_id=<?php echo $rows['client_id'] ?>&contract_id=<?php echo $rows['contract_id'] ?>" class="dropdown-item text-success has-icon"><i class="fas fa-edit"></i> View / Edit Details</a>
                            <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-upgrade" id="<?php echo $rows['contract_id'] ?>" data-user-id="<?php echo $_SESSION['user_id'] ?>" data-name="<?php echo $_SESSION['name'] ?>" data-role="<?php echo $_SESSION['role'] ?>"><i class="fas fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </td>
            </tr>
        <?php

        }
    }

    public function upgrade_accounts()
    {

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
    
                WHERE clients.contract_id = '" . trim($rows['contract_id'], "'") . "'"

            );

            $query_client_franchise_count->execute();

            $get_data_count = $query_client_franchise_count->rowCount();

        ?>
            <tr>
                <td hidden></td>
                <td>
                    <div class="media-body">
                        <div class="mt-0 mb-1 font-weight-bold text-uppercase"><?php echo $rows['name_of_franchisee'] ?></div>
                        <small class="text-uppercase"><?php echo "CLID-" . strtoupper(substr(md5($rows['client_id']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></small>
                        <?php

                        if ($rows['contract_status'] == 0) {

                        ?><div class="text-muted text-small font-600-bold"><i class="fas fa-circle"></i> Not Active</div><?php

                                                                                                                                    } else if ($rows['contract_status'] == 1) {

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
                <td>
                    <div class="dropdown d-inline">
                        <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-cog"> </i>
                        </button>
                        <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                            <a href="view-client?client_id=<?php echo $rows['client_id'] ?>&contract_id=<?php echo $rows['contract_id'] ?>" class="dropdown-item text-success has-icon"><i class="fas fa-edit"></i> View / Edit Details</a>
                            <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-upgrade" id="<?php echo $rows['contract_id'] ?>" data-user-id="<?php echo $_SESSION['user_id'] ?>" data-name="<?php echo $_SESSION['name'] ?>" data-role="<?php echo $_SESSION['role'] ?>"><i class="fas fa-trash"></i> Delete</a>
                        </div>
                    </div>
                </td>
            </tr>
        <?php

        }
    }

    public function modal_approval()
    {

        $query_client_details = $this->connection->prepare(

            "SELECT clients.contract_id,
                    clients.client_id,
                    clients.name_of_franchisee

            FROM clients
            
            WHERE clients.client_id = '" . trim($_GET['client_id'], "'") . "'"

        );

        $query_client_details->execute();

        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);

        ?>

        <!-- ======= Modal Approval Application ======= -->

        <form method="POST" id="form_approval_application">
            <div class="modal fade" id="modal_approval_application" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                    <div class="modal-content" style="height : 400px">
                        <div class="modal-header">
                            <h4 class="modal-title" id="approval_title"></h4>
                        </div>
                        <div class="modal-body">
                            <div class="row">
                                <div class="form-group col-md-12" hidden>
                                    <input type="text" class="form-control bg-transparent" name="approval_application" id="approval_application" />
                                    <input type="text" value="<?php echo $_SESSION['user_id'] ?>" class="form-control" name="user_id" id="user_id" />
                                    <input type="text" value="<?php echo $_SESSION['role'] ?>" class="form-control" name="role" id="role" />
                                    <input type="text" value="<?php echo $_SESSION['name'] ?>" class="form-control" name="name" id="name" />
                                    <input type="text" value="<?php echo $client_details['client_id'] ?>" class="form-control" name="client_id" id="client_id" />
                                    <input type="text" value="<?php echo $client_details['contract_id'] ?>" class="form-control bg-transparent" name="contract_id" id="contract_id" />
                                    <input type="text" value="<?php echo $client_details['name_of_franchisee'] ?>" class="form-control" name="name_of_franchisee" id="name_of_franchisee" />
                                </div>
                                <div class="form-group col-md-12">
                                    <label class="text-danger error" for="approval_application_remarks"></label>
                                    <textarea class=" form-control col-md-12" name="approval_application_remarks" id="approval_application_remarks" style="height: 200px"></textarea>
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