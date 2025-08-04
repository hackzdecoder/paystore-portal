<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/RefundRequest.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/RefundRequest.php');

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
                    <div class="card ">
                        <div class="card-header">
                            <h4>Refund & Request</h4>
                            <?php

                                if ($_SESSION['role'] == 3) {

                                    ?>
                                        <div class="card-header-action">
                                            <button class="btn btn-primary" type="button" id="add_request_form" data-toggle="modal" data-target="#request-details" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Add Request</button>
                                        </div>
                                    <?php
                            
                                }
                            
                            ?>
                            
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="row">
                                    <div class="form-group col-md-12 table-responsive">
                                        <table class="table table-striped" id="request-lists-0" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th hidden>ID</th>
                                                    <th>Response ID</th>
                                                    <th>Request ID</th>
                                                    <th>Reference No</th>
                                                    <th>Date Process</th>
                                                    <th>Amount</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php $refund_request->request_lists();?></tbody>
                                        </table>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>        
    </div>

    <?php 

        if ($_SESSION['role'] == 0) {

            $refund_request->modal_view_refund_request();
            
        } else if ($_SESSION['role'] == 3) {

            $refund_request->modal_refund_request();
            
        }
    
    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>