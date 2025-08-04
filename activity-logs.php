<!DOCTYPE html>
<html lang="en">

<?php 

    session_start();

    require('databases/config/db.config.php');

    if (!isset($_SESSION['user_id'])) {

        header("location:login");

    }

    require('app/ActivityLogsController.php');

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
                            <h4><i data-feather="activity"></i> Activity Logs</h4>
                        </div>
                        <div class="card-body">
                            <div class="form-group col-md-12 table-responsive">
                                <table class="table table-striped table-hover" id="activity-logs-0" style="width:100%;">
                                    <thead>
                                        <tr>
                                            <th hidden>ID</th>
                                            <th>Name</th>
                                            <th>Activity</th>
                                            <th>Date/Time</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $activity->activity_lists();?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>                        
                </div>
            </div>
        </section>
    </div>

    <!-- End Main Content -->
    
</body>

<?php include('footer.php') ?>

</html>