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

        require('app/Documentation/RequirementsController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/DashboardController.php');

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
                            <h4><i data-feather="user"></i> Authorize Representative Details</h4>
                            <div class="card-header-action">
                                <a href="view-client?contract_id=<?php echo $_GET['contract_id']?>&client_id=<?php echo $_GET['client_id']?>" class="btn btn-dark btn-icon icon-left float-right"><i class="fas fa-reply"></i> Back</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php $requirements->edit_authorize_representative();?>
                        </div>
                    </div>                        
                </div>
            </div>
        </section>
    </div>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>
<script src="public/bundles/dropzonejs/min/dropzone.min.js?rs=4.0.0"></script>
<script src="resources/authorize_personnel.js?rs=4.0.0"></script>
</html>