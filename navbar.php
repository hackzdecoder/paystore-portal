<?php

class ProfileController extends Database {

    public function validate_account(){

        $query_account_authentication = $this->connection->prepare(

            "SELECT user_id, status FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_account_authentication->execute();

        $get_data_count = $query_account_authentication->rowCount();

        $account_authentication = $query_account_authentication->fetch(PDO::FETCH_ASSOC);

        if ($get_data_count == 0 || $account_authentication['status'] == 0 || $account_authentication['status'] == 2) {

            session_start();

            session_destroy();

            header('location:login');

            exit();

        }

    }

    public function profile_picture() {

        $query_profile_picture = $this->connection->prepare(

            "SELECT user_id, user_profile FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile_picture->execute();

        $profile_picture = $query_profile_picture->fetch(PDO::FETCH_ASSOC);

        if ($profile_picture['user_profile'] == null) {

            ?><img alt="image" src="public/img/avatars/user.png" class="user-img-radious-style"/><?php

        } else {

            ?><img alt="image" src="public/img/avatars/<?php echo $profile_picture['user_profile']; ?>" class="user-img-radious-style"/><?php

        }

    }

    public function profile_name(){

        $query_profile_name = $this->connection->prepare(

            "SELECT name FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile_name->execute();

        $profile_name = $query_profile_name->fetch(PDO::FETCH_ASSOC);

        echo $profile_name['name'];

    }

    public function profile_position(){

        $user_role = array(
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
        );

        $query_profile_position = $this->connection->prepare(

            "SELECT role  FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile_position->execute();

        $profile_position = $query_profile_position->fetch(PDO::FETCH_ASSOC);

        echo $user_role[$profile_position['role']];

    }
    
}

$profile = new ProfileController();
$profile->validate_account();


?>
<div class="navbar-bg"></div>
<nav class="navbar navbar-expand-lg main-navbar sticky">
    <div class="form-inline mr-auto">
        <ul class="navbar-nav mr-3">
            <li>
                <a href="#" data-toggle="sidebar" class="nav-link nav-link-lg collapse-btn">
                    <i data-feather="align-justify"></i>
                </a>
            </li>
            <li>
                <a href="#" class="nav-link nav-link-lg fullscreen-btn">
                    <i data-feather="maximize"></i>
                </a>
            </li>
        </ul>
    </div>
    <ul class="navbar-nav navbar-right">
        <!-- <li class="dropdown dropdown-list-toggle">
            <a href="#" data-toggle="dropdown" class="nav-link nav-link-lg message-toggle" id="notify"><i data-feather="bell"></i>
                <span class="badge headerBadge1">1 </span>
            </a>
        </li> -->        
        <li class="dropdown">
            <a href="#" data-toggle="dropdown" class="nav-link dropdown-toggle nav-link-lg nav-link-user">            
                <?php $profile->profile_picture(); ?>
                <span class="d-sm-none d-lg-inline-block"></span>                
            </a>
            <div class="dropdown-menu dropdown-menu-right pullDown">               
                <div class="dropdown-title text-center">
                    <strong class="font-12"><?php $profile->profile_name(); ?></strong>
                    <br/>
                    <small><?php $profile->profile_position(); ?></small>
                </div>
                <a href="profile" class="dropdown-item has-icon"> 
                    <i class="far fa-user"></i> Profile
                </a>
                <div class="dropdown-divider"></div>
                <a href="app/LogoutController" class="dropdown-item has-icon text-danger"> 
                    <i class="fas fa-power-off"></i> Logout
                </a>
            </div>
        </li>
    </ul>
</nav>