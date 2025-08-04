<?php 

    include('header.php');

    require('databases/config/db.config.php');

    require('app/ResetAccountController.php');

?>
<!-- Main Content -->
<div class="main-content offset-0 col-xl-10 col-md-12 py-5">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                    <div class="card ">
                        <div class="card-header">
                            <h4>Verify Email Account</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="form-group col-md-12">
                                    <form method="POST" id="verify-account-form">
                                        <div class="row">
                                            <div class="form-group col-md-12" hidden>
                                                <input type="text" value="1" name="verify_email_form" id="verify_email_form" class="form-control bg-transparent"/>
                                            </div>                
                                            <div class="form-group col-md-12">
                                                <label>Email</label> <span class="text-danger">*</span>
                                                <label class="text-sm text-danger error" for="verify_email"></label>
                                                <input type="email" name="verify_email" id="verify_email" class="form-control bg-transparent" placeHolder="Verify Email Address"/>
                                            </div>
                                            <div class="form-group col-md-12">
                                                <button type="submit" class="btn btn-primary text-white float-right" name="submit_email_verification" id="submit_email_verification">Submit <img id="submit-loader" src="public/img/spinner.gif" alt="loading" width="20px"/></button>
                                            </div>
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