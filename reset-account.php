<?php 

    include('header.php');

    if (!$_GET['user_id']) {

        header('location: index');

    }

    require('databases/config/db.config.php');

    require('app/ResetAccountController.php');

?>
<!-- Main Content -->
<div class="main-content py-5">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="offset-sm-0 col-md-6 offset-md-1 col-lg-5 offset-lg-1 col-xl-7 offset-xl-1">
                    <div class="card ">
                        <div class="card-header">
                            <h4>Reset Account</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <form method="POST" id="reset-account-form">
                                        <div class="row">
                                            <?php $reset_account->reset_account_details(); ?>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
<?php include('footer.php');?>