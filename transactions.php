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

    } else if ($_SESSION['role'] == 3) {
        
        require('app/CreditControl/TransactionsController.php');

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
                                <h4><i data-feather="list"></i> Transactions</h4>
                                <div class="card-header-action buttons">
                                    <?php 

                                        if ($_SESSION['role'] == 3) {

                                            ?>
                                                <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#create-transaction" data-backdrop="static" data-keyboard="false"><i class="fas fa-plus"></i> New Transaction</button>
                                            <?php

                                        }
                                    
                                    ?>
                                    <button type="button" class="btn btn-success" data-toggle="modal" data-target="#transact-items" data-backdrop="static" data-keyboard="false"><i class="fas fa-bars"></i> View Lists</button>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                                            <li class="nav-item text-info">
                                                <a class="nav-link text-info active" id="all-tab" data-toggle="tab" href="#all" role="tab"
                                                aria-controls="all" aria-selected="true"><i class="fas fa-list-ul"></i> All</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-info" id="on-going-tab" data-toggle="tab" href="#on-going" role="tab"
                                                aria-controls="on-going" aria-selected="false"><i class="fas fa-upload"></i> On Going</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-success" id="delivered-tab" data-toggle="tab" href="#delivered" role="tab"
                                                aria-controls="delivered" aria-selected="false"><i class="fas fa-check"></i> Delivered</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-warning" id="cancelled-tab" data-toggle="tab" href="#cancelled" role="tab"
                                                aria-controls="cancelled" aria-selected="false"><i class="fas fa-times"></i> Cancelled</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-dark" id="returned-tab" data-toggle="tab" href="#returned" role="tab"
                                                aria-controls="returned" aria-selected="false"><i class="fas fa-reply"></i> Returned</a>
                                            </li>
                                            <li class="nav-item">
                                                <a class="nav-link text-danger" id="damage-item-tab" data-toggle="tab" href="#damage_items" role="tab"
                                                aria-controls="damage_items" aria-selected="false"><i class="fas fa-exclamation-triangle"></i> Damaged / Defect Items</a>
                                            </li>
                                        </ul>
                                        <div class="tab-content" id="myTabContent">
                                            <div class="tab-pane fade show active" id="all" role="tabpanel" aria-labelledby="all-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="transaction-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase Items</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="on-going" role="tabpanel" aria-labelledby="on-going-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="on-going-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->ongoing_transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="delivered" role="tabpanel" aria-labelledby="delivered-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="delivered-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->delivered_transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>                                          
                                            </div>
                                            <div class="tab-pane fade" id="cancelled" role="tabpanel" aria-labelledby="cancelled-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="cancelled-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->cancelled_transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="tab-pane fade" id="returned" role="tabpanel" aria-labelledby="returned-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="returned-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->returned_transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>                                          
                                            </div>
                                            <div class="tab-pane fade" id="damage_items" role="tabpanel" aria-labelledby="damage-item-tab">
                                                <div class="row">
                                                    <div class="form-group col-md-12 table-responsive">
                                                        <table class="table table-striped table-hover" id="damaged-items-lists-0" style="width:100%;">
                                                            <thead>
                                                                <tr>
                                                                    <th hidden>ID</th>
                                                                    <th>Transaction ID</th>
                                                                    <th>Client Info</th>
                                                                    <th>Purchase</th>
                                                                    <th>Date Purchased</th>
                                                                    <th>Status</th>
                                                                    <th>Action</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody><?php $transaction->damaged_items_transaction_lists()?></tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>                                    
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

            $transaction->modal_view_transaction_details();
            $transaction->modal_view_transact_items();

        } else if ($_SESSION['role'] == 3) {

            $transaction->new_transaction();
            $transaction->modal_set_transaction();
            $transaction->modal_return_item();
            $transaction->modal_view_transaction();
            $transaction->modal_view_transact_items();

        }

    ?>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>