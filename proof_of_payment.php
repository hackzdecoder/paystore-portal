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
                    <div class="invoice">
                        <?php $payments->invoice(); ?>
                    </div>
                </div> 
            </div>
        </section>
    </div>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>