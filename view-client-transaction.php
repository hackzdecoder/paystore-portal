<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/TransactionsController.php');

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
                            <h4><i data-feather="file-text"></i> View Client Transaction</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <div class="row">
                                        <div class="form-group col-md-8 table-responsive">
                                            <?php $transaction->client_details()?>                                      
                                        </div>
                                        <div class="form-group col-md-12 table-responsive">
                                            <table class="table table-striped table-hover" id="transaction-lists-0" style="width:100%;">
                                                <thead>
                                                    <tr>
                                                        <th hidden>ID</th>
                                                        <th>Transaction ID</th>
                                                        <th>Purchased Item</th>
                                                        <th>Date Purchased</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody><?php $transaction->view_client_transaction_lists()?></tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                        
                </div>
            </div>
        </section>
    </div>

    <?php 

        if ($_SESSION['role'] == 0) {
            
            $transaction->modal_view_transaction_details();

        }

    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>