<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    if ($_SESSION['role'] == 0) {

        require('app/Admin/DashboardController.php');

    } else if ($_SESSION['role'] == 1) {

        require('app/Documentation/DashboardController.php');

    } else if ($_SESSION['role'] == 2) {

        require('app/LoginCredentials/DashboardController.php');

    } else if ($_SESSION['role'] == 3) {

        require('app/CreditControl/DashboardController.php');

    }

    include('header.php');
    include('navbar.php');
    include('sidebar.php');

    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

        $total_gross_sales = $dashboard->gross_sales() + ($dashboard->inventory_expenses() + $dashboard->inventory_gross_sales());

        $total_expenses = $dashboard->expenses() + $dashboard->inventory_expenses();

        $total_net_sales = $total_gross_sales - $total_expenses;

    }

?>

<body>

    <!-- Main Content -->

    <div class="main-content">
        <section class="section">
            <div class="section-body">
                <?php

                    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                        ?>
                            <div class="row">
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <div class="card card-view" id="gross_sales_view">
                                        <div class="card-statistic-4">
                                            <div class="align-items-center justify-content-between">
                                                <div class="row ">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                                        <div class="card-content">
                                                            <h5 class="font-15">Gross Sales</h5>
                                                            <h2 class="mb-3 font-15">&#8369 <?php echo number_format($total_gross_sales, 2, '.', ',')?> </h2>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                                        <div class="banner-img">
                                                            <img src="public/img/dashboard/gross-sales.png" width="60%"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <div class="card card-view" id="expenses_lists_view">
                                        <div class="card-statistic-4">
                                            <div class="align-items-center justify-content-between">
                                                <div class="row ">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                                        <div class="card-content">
                                                            <h5 class="font-15">Expenses</h5>
                                                            <h2 class="mb-3 font-15">&#8369 <?php echo number_format($total_expenses, 2, '.', ',')?> </h2>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                                        <div class="banner-img">
                                                            <img src="public/img/dashboard/expenses.png" width="60%"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xl-4 col-lg-4 col-md-4 col-sm-4 col-xs-12">
                                    <div class="card card-view" id="net_lists_view">
                                        <div class="card-statistic-4">
                                            <div class="align-items-center justify-content-between">
                                                <div class="row ">
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                                        <div class="card-content">
                                                            <h5 class="font-15">Net Sales</h5>
                                                            <h2 class="mb-3 font-15">&#8369 <?php echo number_format($total_net_sales, 2, '.', ',')?> </h2>
                                                        </div>
                                                    </div>
                                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                                        <div class="banner-img">
                                                            <img src="public/img/dashboard/net-sales.png" width="60%"/>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>                    
                            </div>
                        <?php

                    }
                
                ?>
                
                <div class="row">
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="card">
                            <div class="card-statistic-4">
                                <div class="align-items-center justify-content-between">
                                    <div class="row mb-0">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                            <div class="card-content">
                                                <h5 class="font-15">Pending</h5>
                                                <h2 class="mb-3 font-30"><?php echo $dashboard->pending(); ?></h2>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                            <div class="banner-img">
                                                <img src="public/img/dashboard/pending.png"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="card">
                            <div class="card-statistic-4">
                                <div class="align-items-center justify-content-between">
                                    <div class="row mb-0">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                            <div class="card-content">
                                                <h5 class="font-15">Approved</h5>
                                                <h2 class="mb-3 font-30"><?php echo $dashboard->approved(); ?></h2>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                            <div class="banner-img">
                                                <img src="public/img/dashboard/approved.png"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>                        
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="card">
                            <div class="card-statistic-4">
                                <div class="align-items-center justify-content-between">
                                    <div class="row mb-0">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                            <div class="card-content">
                                                <h5 class="font-15">Disapproved</h5>
                                                <h2 class="mb-3 font-30"><?php echo $dashboard->disapproved(); ?></h2>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                            <div class="banner-img">
                                                <img src="public/img/dashboard/disapproved.png"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="card">
                            <div class="card-statistic-4">
                                <div class="align-items-center justify-content-between">
                                    <div class="row mb-0">
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pr-0 pt-3">
                                            <div class="card-content">
                                                <h5 class="font-15">Total Clients</h5>
                                                <h2 class="mb-3 font-30"><?php echo $dashboard->total_clients(); ?></h2>
                                            </div>
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6 pl-0">
                                            <div class="banner-img">
                                                <img src="public/img/dashboard/clients.png"/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-6 col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-blue justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Premium Lite</h6>
                                        <?php
                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->premium_lite(), 2, '.', ',')?></span><?php

                                            }
                                        ?>                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php $dashboard->premium_lite_users(); ?></p>
                                    </div>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>                                    
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-blue justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Premium Pro</h6>
                                        <?php
                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->premium_pro(), 2, '.', ',')?></span><?php

                                            }
                                        ?>
                                        <p class="mb-0"><strong>Active users</strong> - <?php $dashboard->premium_pro_users(); ?></p>
                                    </div>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>                                    
                            </div>
                        </div>
                    </div>                    
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Lite 3Y</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_lite_3Y(), 2, '.', ',')?></span><?php

                                            }

                                        ?>
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_lite_3Y_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Lite 5Y</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_lite_5Y(), 2, '.', ',')?></span><?php

                                            }

                                        ?>                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_lite_5Y_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Lite LT</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_lite_LT(), 2, '.', ',')?></span><?php

                                            }

                                        ?>
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_lite_5Y_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Pro 3Y</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_pro_3Y(), 2, '.', ',')?></span><?php

                                            }

                                        ?>
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_pro_3Y_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Pro 5Y</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_pro_5Y(), 2, '.', ',')?></span><?php

                                            }

                                        ?>
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_pro_5Y_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-gray justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Silver Pro LT</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->silver_pro_LT(), 2, '.', ',')?></span><?php

                                            }

                                        ?>                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->silver_pro_LT_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-orange justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Gold Accounts</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format(0, 2, '.', ',')?></span><?php

                                            }

                                        ?>                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo 0; ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-blue justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">ATM Withdrawals</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->atm_withdrawals(), 2, '.', ',')?></span><?php

                                            }

                                        ?>                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->atm_withdrawal_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-12">
                        <div class="card">
                            <div class="card-bg">
                                <div class="p-t-20 d-flex col-green justify-content-between">
                                    <div class="col mb-3">
                                        <h6 class="mb-0">Credit Swipers</h6>
                                        <?php

                                            if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                                                ?><span class="font-weight-bold mb-0 font-20">&#8369 <?php echo number_format($dashboard->credit_swipers(), 2, '.', ',')?></span><?php

                                            }

                                        ?> 
                                        
                                        <p class="mb-0"><strong>Active users</strong> - <?php echo $dashboard->credit_swiper_users(); ?></p>
                                    </div>
                                    <br/><br/><br/>
                                    <i class="fas fa-address-card card-icon font-30 p-r-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>        
    </div>
    
        <?php 
            
            if($_SESSION['role'] == 0 || $_SESSION['role'] == 3){
                
                ?>
                
                    <!-- ======= Modal Gross Sales Details ======= -->
        
                        <div class="modal fade" id="modal_gross_sales_details" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">GROSS SALES DETAILS</h4>
                                    </div>
                                    <div class="modal-body">                                                
                                        <div class="row">
                                            <div class="form-group col-md-12 table-responsive">
                                                <table class="table table-hover table-md" id="gross-sales-lists-0" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th hidden>ID</th>
                                                            <th>Transaction ID</th>
                                                            <th>Description</th>
                                                            <th>Date</th>
                                                            <th>Quantity</th>
                                                            <th>Price</th>
                                                            <th>Markup (&#8369;)</th>
                                                            <th>Total Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $dashboard->gross_sales_table(); ?>
                                                        <?php $dashboard->inventory_gross_table();?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-right"><strong>Total Amount</strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo number_format($total_gross_sales, 2, '.', ',') ?></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-dark" data-dismiss="modal"><i class="ri-close-line"></i> Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                    <!-- ======= End Modal Gross Sales Details ======= -->

                    <!-- ======= Modal Expenses Details ======= -->
        
                        <div class="modal fade" id="modal_expenses_details" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">EXPENSES DETAILS</h4>
                                    </div>
                                    <div class="modal-body">                                                
                                        <div class="row">
                                            <div class="form-group col-md-12 table-responsive">
                                                <table class="table table-hover table-md" id="dashboard-expenses-lists-0" style="width: 100%;">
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
                                                        </tr>
                                                    </thead>
                                                    <tbody><?php $dashboard->expenses_table();?></tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td> 
                                                            <td></td>
                                                            <td class="text-right"><strong>Total Amount :</strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo number_format($dashboard->expenses(), 2, '.', ',') ?></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                            <div class="form-group col-md-12 table-responsive">
                                                <table class="table table-striped table-hover" id="transact-items-lists-1" style="width:100%;">
                                                    <thead>
                                                        <tr>
                                                            <th hidden>ID</th>
                                                            <th>Transaction ID</th>
                                                            <th>Purchase Items</th>
                                                            <th>Date Purchased</th>
                                                            <th>Price</th>
                                                            <th>Quantity</th>
                                                            <th>Total Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody><?php $dashboard->transact_items()?></tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td><strong>Total Amount : </strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo $dashboard->total_purchase_expenses();?></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12 table-responsive">
                                            <hr/>
                                        </div>
                                        <div class="form-group col-md-12 table-responsive">
                                            <div class="float-right">
                                                <h4>Overall Amount : <strong>&#8369;</strong> <?php echo number_format($total_expenses, 2, '.', ',');?></h4>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-dark" data-dismiss="modal"><i class="ri-close-line"></i> Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                    <!-- ======= End Modal Expenses Details ======= -->

                    <!-- ======= Modal Net Sales Details ======= -->
        
                        <div class="modal fade" id="modal_net_sales_details" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
                            <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h4 class="modal-title">NET SALES DETAILS</h4>
                                    </div>
                                    <div class="modal-body">                                                
                                        <div class="row">
                                            <div class="form-group col-md-12 table-responsive">
                                                <table class="table table-hover table-md" id="net-sales-lists-0" style="width: 100%;">
                                                    <thead>
                                                        <tr>
                                                            <th hidden>ID</th>
                                                            <th>Transaction ID</th>
                                                            <th>Description</th>
                                                            <th>Date</th>
                                                            <th>Quantity</th>
                                                            <th>Price</th>
                                                            <th>Markup (&#8369;)</th>
                                                            <th>Total Price</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        <?php $dashboard->net_sales_table(); ?>
                                                        <?php $dashboard->inventory_gross_table();?>
                                                    </tbody>
                                                    <tfoot>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-right"><strong>Total Gross: </strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo number_format($total_gross_sales, 2, '.', ',') ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-right"><strong>Total Expenses : </strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo number_format($total_expenses, 2, '.', ',') ?></td>
                                                        </tr>
                                                        <tr>
                                                            <td hidden></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td></td>
                                                            <td class="text-right"><strong>Total Net Sales : </strong></td>
                                                            <td><strong>&#8369;</strong> <?php echo number_format($total_net_sales, 2, '.', ',') ?></td>
                                                        </tr>
                                                    </tfoot>
                                                </table>
                                            </div>
                                        </div>
                                        <div>
                                            <h4></h4>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-dark" data-dismiss="modal"><i class="ri-close-line"></i> Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
            
                    <!-- ======= End Modal Net Sales Details ======= -->
            
                <?php
                
            }
        
        ?>
        
    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>