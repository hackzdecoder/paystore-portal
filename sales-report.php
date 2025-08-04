<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/SalesReportController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/SalesReportController.php');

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
                <form method="POST">
                    <div class="container">
                        <div class="card">
                            <div class="card-header">
                                <h4><i data-feather="clipboard"></i> Sales Report</h4>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-12 table-responsive">
                                        <table class="table table-hover table-md" id="sales-report-0" style="width: 100%;">
                                            <thead>
                                                <tr>
                                                    <th hidden>ID</th>
                                                    <th>Client Name</th>
                                                    <th>Availed Package</th>
                                                    <th>Years of Term</th>
                                                    <th>Date</th>
                                                    <th>Price</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php $sales_report->clients_lists()?></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>                        
                    </div>                    
                </form>
            </div>
        </section>
    </div>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>