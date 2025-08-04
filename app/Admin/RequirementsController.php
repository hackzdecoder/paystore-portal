<?php

class RequirementsController extends Database {

    public function requirements_details(){

        $query_requirements_details = $this->connection->prepare(
            
            "SELECT requirements.client_id,
                    requirements.valid_ids,
                    requirements.brgy_clearance,
                    requirements.dti,
                    requirements.vicinity_map,
                    requirements.picture_business,
                    requirements.mayors_permit,
                    requirements.MP_new,
                    requirements.MP_ex,
                    requirements.active_bank_account,
                    requirements.bir_permit,
                    requirements.BP_new,
                    requirements.BP_ex,
                    requirements.owner_name,
                    requirements.company_name,
                    requirements.company_email,
                    requirements.office_address,
                    requirements.requirements_remarks,
                    clients.contract_id,
                    availed_packages.package_name,
                    contracts.application_status,
                    contracts.payment_status

            FROM requirements 

            LEFT JOIN clients ON requirements.client_id = clients.client_id

            LEFT JOIN contracts ON clients.contract_id = contracts.contract_id

            LEFT JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE requirements.client_id = '".trim($_GET['client_id'], "'")."' &&
            
            clients.contract_id = '".trim($_GET['contract_id'], "'")."'" 
        
        );

        $query_requirements_details->execute();

        $requirements_details = $query_requirements_details->fetch(PDO::FETCH_ASSOC);

        if ($requirements_details['payment_status'] == 1) {        

            ?>
                <div class="row">
                    <div class="form-group col-md-6">
                        <div class="row">
                            <div class="form-group col-md-12 text-left">
                                <strong class="text-dark text-uppercase">Franchise Details</strong>                                                    
                            </div>
                            <div class="form-group col-md-12" hidden>
                                <input type="text" class="form-control bg-transparent" name="requirements_form" id="requirements_form" />
                            </div>
                            <div class="form-group col-md-12">
                                <label>Owner Name</label>
                                <label class="text-sm text-danger error" for="owner_name"></label>
                                <input type="text" value="<?php echo $requirements_details['owner_name'] ?? null; ?>" class="form-control bg-transparent" name="owner_name" id="owner_name" placeHolder="Full Name" readOnly/>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Company Name</label>
                                <label class="text-sm text-danger error" for="company_name"></label>
                                <input type="text" value="<?php echo $requirements_details['company_name'] ?? null; ?>" class="form-control bg-transparent" name="company_name" id="company_name" placeHolder="Name of Company" readOnly/>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Company Email</label>
                                <label class="text-sm text-danger error" for="company_email"></label>
                                <input type="email" value="<?php echo $requirements_details['company_email'] ?? null; ?>" class="form-control bg-transparent" name="company_email" id="company_email" placeHolder="Company Email" readOnly/>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Office Address</label>
                                <label class="text-sm text-danger error" for="office_address"></label>
                                <input type="text" value="<?php echo $requirements_details['office_address'] ?? null; ?>" class="form-control bg-transparent" name="office_address" id="office_address" placeHolder="Office Address" readOnly/>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Remarks</label>
                                <label class="text-sm text-danger error" for="requirements_remarks"></label>
                                <textarea class="form-control bg-transparent" style="height: 120px;" name="requirements_remarks" id="requirements_remarks" placeHolder="Remarks" readOnly><?php echo $requirements_details['requirements_remarks'] ?? null; ?></textarea>
                            </div>
                        </div>                        
                    </div>
                    <div class="form-group col-md-6 table-responsive">
                        <div class="row">
                            <div class="form-group col-md-12">
                                <strong class="text-dark text-uppercase">Requirements</strong>
                            </div>
                            <div class="form-group col-md-12 table-responsive">
                                <table class="table-borderless table-sm text-dark ml-3 mt-n2">

                                    <?php
                                    
                                        if ($requirements_details['package_name'] == "PREMIUM LITE (LT)" || $requirements_details['package_name'] == "PREMIUM PRO (LT)") {
                                            
                                            ?>

                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['valid_ids'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>2 Valid ID's</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['brgy_clearance'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Barangay Clearance / Permit</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['dti'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>DTI / SEC Permit</strong></td>
                                                </tr>
                                            
                                            <?php

                                        } else if ($requirements_details['package_name'] == "SILVER LITE (3Y)" || $requirements_details['package_name'] == "SILVER LITE (5Y)" || $requirements_details['package_name'] == "SILVER LITE (LT)" || $requirements_details['package_name'] == "SILVER PRO (3Y)" || $requirements_details['package_name'] == "SILVER PRO (5Y)" || $requirements_details['package_name'] == "SILVER PRO (LT)") {

                                            ?>

                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['valid_ids'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>2 Valid ID's</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['vicinity_map'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Picture of Vicinity Map</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['picture_business'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Picture of Store</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['brgy_clearance'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Barangay Permit</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                    
                                                            if ($requirements_details['mayors_permit'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }

                                                        ?>
                                                    </td>
                                                    <td>
                                                        <strong>Mayor's Permit</strong> &nbsp; (

                                                            <?php
                                    
                                                                if ($requirements_details['MP_ex'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }

                                                                ?> <strong>Existing</strong> &nbsp; &nbsp; <?php

                                                            ?>

                                                            <?php
                                    
                                                                if ($requirements_details['MP_new'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }
                                                                
                                                                ?> <strong>New</strong><?php
                                                                
                                                            ?>
                                                        
                                                        )
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                    
                                                            if ($requirements_details['bir_permit'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }

                                                        ?>
                                                    </td>
                                                    <td>
                                                        <strong>BIR Permit</strong> &nbsp; (

                                                            <?php
                                    
                                                                if ($requirements_details['BP_ex'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }

                                                                ?> <strong>Existing</strong> &nbsp; &nbsp; <?php

                                                            ?>

                                                            <?php
                                    
                                                                if ($requirements_details['BP_new'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }
                                                                
                                                                ?> <strong>New</strong><?php
                                                                
                                                            ?>
                                                        
                                                        )
                                                    </td>
                                                </tr>
                                            
                                            <?php

                                        } else if ($requirements_details['package_name'] == "ATM WITHDRAWAL (LT)" || $requirements_details['package_name'] == "CREDIT SWIPER (LT)") { 

                                            ?>

                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['valid_ids'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>2 Valid ID's</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['brgy_clearance'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Barangay Clearance / Permit</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['vicinity_map'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Picture of Vicinity Map</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['picture_business'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Picture of Store</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                
                                                            if ($requirements_details['active_bank_account'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }
                                                        
                                                        ?>
                                                    </td>
                                                    <td><strong>Active Bank Account for Settlement</strong></td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                    
                                                            if ($requirements_details['mayors_permit'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }

                                                        ?>
                                                    </td>
                                                    <td>
                                                        <strong>Mayor's Permit</strong> &nbsp; (

                                                            <?php
                                    
                                                                if ($requirements_details['MP_ex'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }

                                                                ?> <strong>Existing</strong> &nbsp; &nbsp; <?php

                                                            ?>

                                                            <?php
                                    
                                                                if ($requirements_details['MP_new'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }
                                                                
                                                                ?> <strong>New</strong><?php
                                                                
                                                            ?>
                                                        
                                                        )
                                                    </td>
                                                </tr>
                                                <tr>
                                                    <td>
                                                        <?php
                                    
                                                            if ($requirements_details['bir_permit'] == 1) {
                                
                                                                ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                
                                                            } else {
                                
                                                                ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                
                                                            }

                                                        ?>
                                                    </td>
                                                    <td>
                                                        <strong>BIR Permit</strong> &nbsp; (

                                                            <?php
                                    
                                                                if ($requirements_details['BP_ex'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }

                                                                ?> <strong>Existing</strong> &nbsp; &nbsp; <?php

                                                            ?>

                                                            <?php
                                    
                                                                if ($requirements_details['BP_new'] == 1) {
                                    
                                                                    ?><strong class="text-success"><i class="fas fa-check"></i></strong><?php
                                    
                                                                } else {
                                    
                                                                    ?><strong class="text-danger"><i class="fas fa-times"></i></strong><?php
                                    
                                                                }
                                                                
                                                                ?> <strong>New</strong><?php
                                                                
                                                            ?>
                                                        
                                                        )
                                                    </td>
                                                </tr>
                                            
                                            <?php
                                            
                                        }
                                        
                                    ?>

                                </table>
                            </div>
                            <div class="form-group col-md-12"><?php $this->requirements_status(); ?></div>
                        </div>
                        <?php $this->authorized_personnel_details(); ?>
                    </div>
                    <div class="form-group col-md-12 buttons">
                        <?php $this->approval_buttons(); ?>
                    </div>
                </div>
            <?php
            
        }


    }

    public function requirements_status(){

        $query_requirements_details = $this->connection->prepare(
                
            "SELECT clients.client_id, 
                    requirements.valid_ids,
                    requirements.vicinity_map,                                                 
                    requirements.picture_business, 
                    requirements.brgy_clearance,
                    requirements.mayors_permit,
                    requirements.bir_permit,
                    availed_packages.package_name
        
                                        
            FROM requirements 
        
            LEFT JOIN clients
        
            ON requirements.client_id = clients.client_id
        
            LEFT JOIN availed_packages
        
            ON clients.contract_id = availed_packages.contract_id
                                    
            && requirements.client_id = '" . $_GET['client_id'] .  "'" 
        
        );
        
        $query_requirements_details->execute();
        
        $requirements_details = $query_requirements_details->fetch(PDO::FETCH_ASSOC);
        
        if ($requirements_details['package_name'] == "PREMIUM LITE (LT)" || $requirements_details['package_name'] == "PREMIUM PRO (LT)") {

            $query_requirements_status = $this->connection->prepare(
                
                "SELECT valid_ids,
                        brgy_clearance,
                        dti
    
                                            
                FROM requirements    
                
                WHERE 0 
                                
                IN (valid_ids,
                    brgy_clearance,
                    dti) 
                                        
                && client_id = '".trim($_GET['client_id'], "'")."'" 
            
            );
    
            $query_requirements_status->execute();
    
            $get_data_count = $query_requirements_status->rowCount();
    
            if ($get_data_count == 0) {
    
                ?><span class="badge badge-success mt-3 float-right">Complete</span><?php
    
            } else {
    
                ?><span class="badge badge-warning mt-3 float-right">Incomplete</span><?php
    
            }
        
        
        } else if ($requirements_details['package_name'] == "SILVER LITE (3Y)" || $requirements_details['package_name'] == "SILVER LITE (5Y)" || $requirements_details['package_name'] == "SILVER PRO (3Y)" || $requirements_details['package_name'] == "SILVER PRO (5Y)") {
            
            $query_requirements_status = $this->connection->prepare(
                
                "SELECT valid_ids,
                        vicinity_map,                                                 
                        picture_business, 
                        brgy_clearance,
                        mayors_permit,
                        bir_permit
    
                                            
                FROM requirements    
                
                WHERE 0 
                                
                IN (valid_ids,
                    vicinity_map,                                                 
                    picture_business, 
                    brgy_clearance,
                    mayors_permit,
                    bir_permit) 
                                        
                && client_id = '".trim($_GET['client_id'], "'")."'" 
            
            );
    
            $query_requirements_status->execute();
    
            $get_data_count = $query_requirements_status->rowCount();
    
            if ($get_data_count == 0) {
    
                ?><span class="badge badge-success mt-3 float-right">Complete</span><?php
    
            } else {
    
                ?><span class="badge badge-warning mt-3 float-right">Incomplete</span><?php
    
            }
        
            
        } else if ($requirements_details['package_name'] == "ATM WITHDRAWAL (LT)" || $requirements_details['package_name'] == "CREDIT SWIPER (LT)") {
        
            $query_requirements_status = $this->connection->prepare(
                
                "SELECT valid_ids,
                        vicinity_map,                                                 
                        picture_business, 
                        brgy_clearance,
                        mayors_permit,
                        active_bank_account,
                        bir_permit
    
                                            
                FROM requirements    
                
                WHERE 0 
                                
                IN (valid_ids,
                    vicinity_map,                                                 
                    picture_business, 
                    brgy_clearance,
                    mayors_permit,
                    active_bank_account,
                    bir_permit) 
                                        
                && client_id = '".trim($_GET['client_id'], "'")."'" 
            
            );
    
            $query_requirements_status->execute();
    
            $get_data_count = $query_requirements_status->rowCount();
    
            if ($get_data_count == 0) {
    
                ?><span class="badge badge-success mt-3 float-right">Complete</span><?php
    
            } else {
    
                ?><span class="badge badge-warning mt-3 float-right">Incomplete</span><?php
    
            }
        
        }

    }

    public function edit_authorize_representative(){

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        $query_authorized_representatives_details = $this->connection->prepare(

            "SELECT authorized_representatives.id,                                    
                    authorized_representatives.client_ARID,
                    authorized_representatives.client_id, 
                    authorized_representatives.personnel_name,
                    authorized_representatives.contact_no, 
                    authorized_representatives.position,
                    clients.name_of_franchisee

            FROM authorized_representatives

            LEFT JOIN clients ON authorized_representatives.client_id = clients.client_id

            WHERE authorized_representatives.client_id = '".trim($_GET['client_id'], "'")."'" 

        );

        $query_authorized_representatives_details->execute();

        $authorized_representatives_details = $query_authorized_representatives_details->fetch(PDO::FETCH_ASSOC);

        ?>

            <form method="POST" id="form_edit_authorize_personnel_details">
                <div class="row">
                    <div class="form-group col-md-5">
                        <div class="row">
                            <div class="form-group col-md-12" hidden>
                                <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control" name="user_id" id="user_id" />
                                <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control" name="role" id="role" />
                                <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control" name="name" id="name" />
                                <input type="text" value="<?php echo $authorized_representatives_details['client_id']?>" class="form-control" name="client_id" id="client_id" />
                                <input type="text" value="<?php echo $authorized_representatives_details['name_of_franchisee']?>" class="form-control" name="name_of_franchisee" id="name_of_franchisee" />
                                <input type="text" value="<?php echo $authorized_representatives_details['client_ARID'] ?>" class="form-control" name="client_ARID" id="client_ARID" />
                                <input type="text" class="form-control bg-transparent" name="update_authorize_personnel_form" id="update_authorize_personnel_form" />
                            </div>
                            <div class="form-group col-md-12">
                                <label>Name of personnel</label>
                                <label class="text-sm text-danger error" for="personnel_name"></label> <span class="text-danger">*</span>
                                <input type="text" value="<?php echo $authorized_representatives_details['personnel_name']?>" class="form-control bg-transparent" name="personnel_name" id="personnel_name" placeHolder="Full Name"/>
                            </div>                            
                            <div class="form-group col-md-12">
                                <label>Contact No.</label>
                                <label class="text-sm text-danger error" for="personnel_contact_no"></label> <span class="text-danger">*</span>
                                <input type="number" value="<?php echo $authorized_representatives_details['contact_no']?>" class="form-control bg-transparent" name="personnel_contact_no" id="personnel_contact_no" placeHolder="Contact No."/>
                            </div>
                            <div class="form-group col-md-12">
                                <label>Position</label>
                                <label class="text-sm text-danger error" for="position"></label> <span class="text-danger">*</span>
                                <input type="text" value="<?php echo $authorized_representatives_details['position']?>" class="form-control bg-transparent" name="position" id="position" placeHolder="Position"/>
                            </div>
                            <?php

                                if ($_SESSION['role'] == 1) {

                                    ?>

                                        <div class="form-group col-md-12">
                                            <button type="submit" class="btn btn-success col-md-12" id="authorize_personnel_form_save_btn"><i class="fas fa-check"></i> Save </button>
                                        </div>

                                    <?php

                                }
                            
                            ?>
                        </div>
                    </div>
                    <div class="form-group col-md-7">
                        <?php $this->authorize_representative_ids(); ?>
                    </div>
                </div>
            </form>

        <?php

    }

    public function authorized_personnel_details() {

        ?>
        
            <div class="row">
                <div class="form-group col-md-12">
                    <strong class="text-dark text-uppercase">Authorized Personnel</strong>
                </div>
                <div class="form-group col-md-12 table-responsive">
                    <table class="table table-hover table-md" id="authorize-personnel-lists-0" style="width:100%">
                        <thead>
                            <th hidden>ID</th>
                            <th>Name</th>
                            <th>Position</th>
                            <th>Contact No.</th>
                            <th>Actions</th>
                        </thead>
                        <tbody>
                        <?php

                            $query_authorized_representatives_details = $this->connection->prepare(

                                "SELECT authorized_representatives.id,                                    
                                        authorized_representatives.client_ARID,
                                        authorized_representatives.client_id, 
                                        authorized_representatives.personnel_name,
                                        authorized_representatives.contact_no, 
                                        authorized_representatives.position

                                FROM authorized_representatives

                                WHERE authorized_representatives.client_id = '".trim($_GET['client_id'], "'")."'" 

                            );

                            $query_authorized_representatives_details->execute();

                            $authorized_representatives_details = $query_authorized_representatives_details->fetchAll(PDO::FETCH_ASSOC);

                            foreach ($authorized_representatives_details as $rows) {

                                ?>
                                    <tr>
                                        <td hidden></td>
                                        <td><?php echo $rows['personnel_name'] ?></td>
                                        <td><?php echo $rows['contact_no'] ?></td>
                                        <td><?php echo $rows['position'] ?></td>
                                        <td>
                                            <div class="dropdown d-inline">
                                                <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <i class="fas fa-cog"> </i>
                                                </button>
                                                <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                                    <a href="view-authorize-personnel?client_id=<?php echo $rows['client_id']?>&client_ARID=<?php echo $rows['client_ARID']?>&contract_id=<?php echo $_GET['contract_id']?>" class="dropdown-item text-info has-icon view-authorize-personnel">
                                                        <i class="fas fa-eye"></i> View / Edit Details
                                                    </a>
                                                </div>
                                            </div> 
                                        </td>
                                    </tr>
                                <?php

                            }

                        ?>
                        </tbody>
                    </table>                        
                </div>
            </div>

        <?php

    }

    public function authorize_representative_ids(){

        ?>
            <div class="row">
                <div class="form-group col-md-12 table-responsive">
                    <table class="table table-hover table-md" id="authorize-personnel-id-lists-0" style="width: 100%">
                        <thead>
                            <th hidden>ID</th>
                            <th>Image</th>
                            <th>AR_ID</th>
                            <th>Date Created</th>
                        </thead>
                        <tbody>

                            <?php

                                $query_authorized_representatives_details = $this->connection->prepare(

                                    "SELECT authorized_representative_ids.id,
                                            authorized_representative_ids.client_ARID,
                                            authorized_representative_ids.client_id, 
                                            authorized_representative_ids.image,
                                            authorized_representative_ids.created_at

                                    FROM authorized_representative_ids

                                    WHERE authorized_representative_ids.client_ARID = '".trim($_GET['client_ARID'], "'")."'" 

                                );

                                $query_authorized_representatives_details->execute();

                                $get_data_count = $query_authorized_representatives_details->rowCount();

                                $authorized_representatives_details = $query_authorized_representatives_details->fetchAll(PDO::FETCH_ASSOC);

                                foreach ($authorized_representatives_details as $rows) {

                                    ?>
                                        <tr>
                                            <td hidden><?php echo $rows['id'] ?></td>
                                            <td>
                                                <div class="gallery gallery-fw" data-item-height="100">
                                                    <div class="gallery-item" data-image="./public/img/authorized-personnel/<?php echo $rows['image'] ?>" data-title="<?php echo $rows['image'] ?>" data-featherlight-close-on-click="false"></div>
                                                </div>
                                            </td>
                                            <td><?php echo "AR_ID-" . strtoupper(substr(md5($rows['client_ARID']), 0, 5)) . '-' . str_pad($get_data_count, 6, "0", STR_PAD_LEFT) . '-' . date('Y', strtotime($rows['created_at'])); ?></td>
                                            <td><?php echo $rows['created_at'] ?></td>
                                        </tr>
                                    <?php

                                }

                            ?>

                        </tbody>
                    </table>                        
                </div>
            </div>

        <?php

    }

    public function approval_buttons(){

        $query_approval_button = $this->connection->prepare(
            
            "SELECT clients.id,
                    clients.client_id,
                    clients.contract_id,
                    clients.name_of_franchisee,
                    clients.contact_no,
                    clients.email_address,
                    clients.created_at,
                    contracts.contract_id,
                    contracts.contract_status,
                    contracts.payment_status,
                    contracts.application_type,
                    contracts.application_status,
                    contracts.date_time_application
            
            FROM clients 

            INNER JOIN contracts ON clients.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON clients.contract_id = availed_packages.contract_id
            
            WHERE contracts.contract_id = '".trim($_GET['contract_id'], "'")."'"

        );

        $query_approval_button->execute();

        $approval_button = $query_approval_button->fetch(PDO::FETCH_ASSOC);


        if ($approval_button['application_status'] == 0) {

            ?>
                <button type="button" class="btn btn-danger btn-icon icon-left float-right" id="btn_decline_application"><i class="fas fa-edit"></i> Decline Application</button>
                <button type="button" class="btn btn-warning btn-icon icon-left float-right" id="btn_disapprove_application"><i class="fas fa-edit"></i> Disapproved Application</button>
                <button type="button" class="btn btn-primary btn-icon icon-left float-right" id="btn_approve_application"><i class="fas fa-edit"></i> Approve Application</button>
            <?php

        } else if ($approval_button['application_status'] == 1) {

            ?>
                <button type="button" class="btn btn-danger btn-icon icon-left float-right" id="btn_decline_application" disabled><i class="fas fa-edit"></i> Decline Application</button>
                <button type="button" class="btn btn-warning btn-icon icon-left float-right" id="btn_disapprove_application" disabled><i class="fas fa-edit"></i> Disapproved Application</button>
                <button type="button" class="btn btn-primary btn-icon icon-left float-right" id="btn_approve_application" disabled><i class="fas fa-edit"></i> Approve Application</button>
            <?php

        } else if ($approval_button['application_status'] == 2) {

            ?>
                <button type="button" class="btn btn-danger btn-icon icon-left float-right" id="btn_decline_application"><i class="fas fa-edit"></i> Decline Application</button>
                <button type="button" class="btn btn-warning btn-icon icon-left float-right" id="btn_disapprove_application" disabled><i class="fas fa-edit"></i> Disapproved Application</button>
                <button type="button" class="btn btn-primary btn-icon icon-left float-right" id="btn_approve_application"><i class="fas fa-edit"></i> Approve Application</button>
            <?php

        } else if ($approval_button['application_status'] == 3) {

            ?>
                <button type="button" class="btn btn-danger btn-icon icon-left float-right" id="btn_decline_application" disabled><i class="fas fa-edit"></i> Decline Application</button>
                <button type="button" class="btn btn-warning btn-icon icon-left float-right" id="btn_disapprove_application" disabled><i class="fas fa-edit"></i> Disapproved Application</button>
                <button type="button" class="btn btn-primary btn-icon icon-left float-right" id="btn_approve_application" disabled><i class="fas fa-edit"></i> Approve Application</button>
            <?php
            
        }

    }

}

$requirements = new RequirementsController();

?>