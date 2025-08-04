<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }    

    if ($_SESSION['role'] == 0) {

        require('app/Admin/ClientController.php');
        require('app/Admin/PaymentController.php');
        require('app/Admin/RequirementsController.php');

    } else if ($_SESSION['role'] == 1) {
        
        require('app/Documentation/ClientController.php');
        require('app/Documentation/PaymentController.php');
        require('app/Documentation/RequirementsController.php');

    } else if ($_SESSION['role'] == 2) {

        require('app/LoginCredentials/ClientController.php');
        require('app/LoginCredentials/RequirementsController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/ClientController.php');
        require('app/CreditControl/PaymentController.php');
        require('app/CreditControl/RequirementsController.php');

    }

    include('header.php');
    include('navbar.php');
    include('sidebar.php');

?>

<body>

    <!-- Main Content -->

    <div class="main-content">
        <section class="section">
            <div class="section-body">                
                <div class="container">
                    <div class="card">
                        <div class="card-header">
                            <h4><i data-feather="user"></i> Client Details</h4>
                        </div>
                        <div class="card-body">

                            <?php $client->client_details(); ?>
                            
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <hr/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <strong class="text-dark text-uppercase">Availed Packages</strong>
                                </div>
                                <div class="form-group col-md-12 table-responsive">
                                    <table class="table table-hover table-md" id="availed-package-lists-0" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Availed Package</th>
                                                <th>Type</th>
                                                <th>Start Contract</th>
                                                <th>End Contract</th>
                                                <th>Term</th>
                                                <th>Contract Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $client->package_availed_lists(); ?></tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <hr/>
                                </div>
                            </div>
                            <?php

                                if ($_SESSION['role'] == 0) {

                                    ?>

                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <strong class="text-dark text-uppercase">Payment Details</strong>
                                            </div>
                                            <div class="form-group col-md-12 table-responsive">
                                                <table class="table table-hover table-md" id="client-payment-lists-0" style="width:100%;">
                                                    <thead>
                                                        <tr>
                                                            <th hidden>ID</th>
                                                            <th>Transacion ID</th>
                                                            <th>Payment Status</th>
                                                            <th>Package Price</th>
                                                            <th>Amount Paid</th>
                                                            <th>Date</th>
                                                            <th>Action</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody><?php $payments->payment_lists(); ?></tbody>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-12">
                                                <hr/>
                                            </div>
                                        </div>

                                    <?php 

                                }

                                $requirements->requirements_details();
                               
                            ?>
                            
                        </div>
                    </div>                        
                </div>
            </div>
        </section>
    </div>

    <?php 

        if ($_SESSION['role'] == 0) {

            $client->modal_approval();
            
        } else if ($_SESSION['role'] == 1) {

            $requirements->modal_add_authorize_personnel();
            $requirements->modal_edit_contract();
            $requirements->modal_terminate_contract();

        } else if ($_SESSION['role'] == 2) {

            $client->modal_activation_account();

        }
    
    ?>

    <!-- ======= Modal Package Details ======= -->

    <div class="modal fade" id="modal_package_details" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">PACKAGE DETAILS</h4>
                </div>
                <div class="modal-body">                                                
                    <div class="row g-3">
                        <div class="form-group col-md-6">
                            <div id="package-img"></div>
                        </div>
                        <div class="form-group col-md-6">
                            <div class="row g-3">
                                <div class="form-group col-12">
                                    <h4 id="txt_package_name"></h4>
                                </div>
                                <div class="form-group col-12 mt-2">
                                    <h5 class="text-end" id="txt_package_price"></h5>
                                </div>
                                <div class="form-group col-12 mt-2">
                                    <div class="show-package-descriptions">
                                        <div class="show-package-descriptions-container">
                                            <div class="show-package-descriptions-head">
                                                <strong class="text-white" id="txt_offers"></strong>
                                            </div>
                                            <div class="show-package-descriptions-content">
                                                <span class="text-muted mt-3" id="service_offers"></span>
                                                <ul class="text-muted mt-2" id="lists_package_description"></ul>
                                            </div>
                                        </div>
                                        <div class="show-package-descriptions-container">
                                            <div class="show-package-descriptions-head">
                                                <strong class="text-white" id="txt_package_inclusions"></strong>
                                            </div>
                                            <div class="show-package-descriptions-content">
                                                <ul class="text-muted mt-2" id="lists_package_inclusions"></ul>
                                            </div>
                                        </div>
                                        <div class="show-package-descriptions-container">
                                            <div class="show-package-descriptions-head">
                                                <strong class="text-white" id="txt_advantages"></strong>
                                            </div>
                                            <div class="show-package-descriptions-content">
                                                <ul class="text-muted mt-2" id="renewal_upgrade"></ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-dark" data-dismiss="modal"><i class="ri-close-line"></i> Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- ======= End Modal Package Details ======= -->

    <!-- End Main Content -->
    
</body>


<?php include('footer.php'); ?>

</html>