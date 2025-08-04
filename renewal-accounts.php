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

    } else if ($_SESSION['role'] == 1) {

        require('app/Documentation/ClientController.php');

    } else if ($_SESSION['role'] == 2) {

        require('app/LoginCredentials/ClientController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/ClientController.php');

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
                            <h4><i data-feather="users"></i> Renewal Accounts</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12 table-responsive">
                                    <table class="table table-hover table-md" id="renew-account-lists-0" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Name</th>
                                                <th>Renew Account</th>
                                                <th>Date Application</th>
                                                <th>Renewal Amount</th>
                                                <?php

                                                    if ($_SESSION['role'] != 3) {

                                                        ?>
                                                            <th>Action</th>
                                                        <?php

                                                    }
                                                
                                                ?>
                                            </tr>
                                        </thead>
                                        <tbody><?php $client->renew_accounts(); ?></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>                        
                </div>
            </div>
        </section>        
    </div>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>