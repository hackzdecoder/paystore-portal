<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/ExpensesController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/ExpensesController.php');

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
                            <h4><i data-feather="database"></i> Expenses</h4>
                            <?php

                                    if ($_SESSION['role'] == 3) {

                                        ?>
                                            <div class="card-header-action">
                                                <button class="btn btn-primary" id="add-expenses-btn" type="button" data-toggle="modal" data-target="#add-expenses" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Add Expense</button>
                                            </div>
                                        <?php

                                    }                                
                                
                                ?>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12 table-responsive">
                                    <table class="table table-hover table-md" id="expenses-lists-0" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Receipt Type</th>
                                                <th>Type</th>
                                                <th>Requested By</th>
                                                <th>Date Expenses</th>
                                                <th>Quantity</th>                    
                                                <th>Amount</th>                    
                                                <th>Total</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $expenses->expenses_lists(); ?></tbody>
                                    </table>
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

            $expenses->modal_view_expenses();
            
        } else if ($_SESSION['role'] == 3) {

            $expenses->modal_add_expenses();
            $expenses->modal_view_expenses();
            
        }
    
    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>