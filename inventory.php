<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/InventoryController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/InventoryController.php');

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
                            <h4><i data-feather="briefcase"></i> Inventory</h4>
                            <?php 

                                if ($_SESSION['role'] == 3) {

                                    ?>

                                        <div class="card-header-action buttons">
                                            <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#add-inventory" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> Add New Inventory</button>
                                            <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#modal_add_item" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> Add New Item</button>
                                            <button type="button" class="btn btn-dark" data-toggle="modal" data-target="#modal_view_all_items" data-backdrop="static" data-keyboard="false"><i class="fas fa-bars"></i> View All Items</button>
                                        </div>

                                    <?php

                                }
                            
                            ?>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12 table-responsive">
                                    <table class="table table-hover table-md" id="inventory-lists-0" cellspacing="0" style="width: 100%;">
                                        <thead>
                                            <tr>
                                                <th hidden>ID</th>
                                                <th>Inventory ID</th>
                                                <th>Equipment</th>
                                                <th>Brand Name</th>
                                                <th>Stocks</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody><?php $inventory->inventory_lists() ?></tbody>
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

        if ($_SESSION['role']== 0) {

            $inventory->modal_view_inventory();

        } else if ($_SESSION['role']== 3) {

            $inventory->modal_add_inventory();
            $inventory->modal_edit_inventory();
            $inventory->modal_add_stock();
            $inventory->modal_add_item();
            $inventory->modal_view_all_items();
            
        } 
    
    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>