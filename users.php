<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/UsersController.php');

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
                            <h4><i data-feather="users"></i> Users</h4>
                            <div class="card-header-action">
                                <button type="button" class="btn btn-primary" id="btn_add_user"><i class="fas fa-user-plus"></i> Add User</button>
                            </div>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12 table-responsive">
                                    <table class="table table-striped table-hover" id="user-lists-0" style="width:100%;">
                                        <thead>
                                            <th hidden>ID</th>
                                            <th>User ID</th>
                                            <th>Account Name</th>
                                            <th>Account Email</th>
                                            <th>Date Created</th>
                                            <th>Account Status</th>
                                            <th>Action</th>
                                        </thead>
                                        <tbody>
                                            <?php $user->user_lists(); ?>
                                        </tbody>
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

            $user->modal_add_user();
            $user->modal_edit_user();

        }
    
    ?>
    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>