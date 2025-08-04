<?php 

    session_start();

    include('header.php');

    if (!isset($_SESSION['user_id'])){

        header("location:login");

    }

    require('databases/config/db.config.php');

    require('app/ProfileController.php');

?>
<!-- Main Content -->
<div class="main-content offset-0 col-xl-10 col-md-12 py-5">
    <section class="section">
        <div class="section-body">
            <div class="row">
                <div class="col-12 col-sm-12 col-lg-12">
                    <div class="card ">
                        <div class="card-header">
                            <h4>Profile</h4>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-12">
                                    <form method="POST" id="update-profile-form" enctype="multipart/form-data">
                                        <div class="row">
                                            <div class="form-group col-md-6">
                                                <?php $profile->profile_details(); ?>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <div class="row">
                                                    <div class="form-group col-md-12 text-center" id="user-profile">
                                                        <?php $profile->profile_picture(); ?>                                                        
                                                    </div>
                                                    <div class="form-group col-md-12 text-center" id="upload-profile-picture">
                                                        <div class="dropzone" id="mydropzone"></div>
                                                    </div>
                                                    <div class="form-group col-md-12 text-center" id="change-profile">
                                                        <button type="button" class="btn btn-primary btn-sm" id="edit-profile"><i class="fas fa-edit"></i> Change Profile Picture</button>
                                                        <button type="submit" class="btn btn-success btn-sm" id="save-profile"><i class="fas fa-check"></i> Save Profile</button>
                                                        <button type="button" class="btn btn-light btn-sm" id="cancel-upload"><i class="fas fa-times"></i> Cancel Edit</button>
                                                    </div>
                                                    <div class="form-group col-md-12 text-right">
                                                        <a href="index" class="btn btn-link"><i class="fas fa-reply"></i> Go to dashboard</a>
                                                    </div>
                                                </div>  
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
<script src="public/bundles/dropzonejs/min/dropzone.min.js?rs=4.5.7"></script>
<script src="resources/profile.js?rs=4.5.7"></script>