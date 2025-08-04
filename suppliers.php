<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/SuppliersController.php');

    } else if ($_SESSION['role'] == 3) {
        
        require('app/CreditControl/SuppliersController.php');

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
                                <h4><i data-feather="users"></i> Suppliers</h4>
                                <?php 

                                    if ($_SESSION['role'] == 3) {

                                        ?>

                                            <div class="card-header-action">
                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#modal_add_suppliers" data-backdrop="static" data-keyboard="false"><i class="fas fa-user-plus"></i> Add Supplier</button>
                                            </div>

                                        <?php

                                    }
                                
                                ?>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-12 table-responsive">
                                        <table class="table table-hover table-md" id="supplier-lists-0" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th hidden>ID</th>
                                                    <th>Supplier Name</th>
                                                    <th>Email</th>
                                                    <th>Contact No.</th>
                                                    <th>Date</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php $suppliers->supplier_lists(); ?></tbody>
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

    <?php

        if ($_SESSION['role'] == 0) {

            ?>
                <!-- ======= Modal View Suppliers ======= -->

                    <div class="modal fade" id="modal_view_suppliers" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Supplier Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">                                
                                    <div class="row">
                                        <div class="form-group col-md-12">
                                            <label>Supplier Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_name"></label>
                                            <input type="text" name="edit_view_supplier_name" id="edit_view_supplier_name" class="form-control bg-transparent" placeHolder="Supplier Name" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Company &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_company"></label>
                                            <input type="text" name="edit_view_supplier_company" id="edit_view_supplier_company" class="form-control bg-transparent" placeHolder="Supplier Company Name" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Address &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_address"></label>
                                            <input type="text" name="edit_view_supplier_address" id="edit_view_supplier_address" class="form-control bg-transparent" placeHolder="Supplier Address" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Email &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_email"></label>
                                            <input type="email" name="edit_view_supplier_email" id="edit_view_supplier_email" class="form-control bg-transparent" placeHolder="Supplier Email" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Contact No. &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_contact_no"></label>
                                            <input type="number" name="edit_view_supplier_contact_no" id="edit_view_supplier_contact_no" class="form-control bg-transparent" placeHolder="Supplier Contact No." readOnly/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                                </div>
                            </div>
                        </div>
                    </div>

                <!-- ======= End Modal View Suppliers ======= -->
            <?php

        } else if ($_SESSION['role'] == 3) {

            $suppliers->modal_add_supplier();
            $suppliers->modal_view_edit_supplier();

        }
    
    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>