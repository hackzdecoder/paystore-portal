<?php

require('databases/config/db.config.php');

class LoginController extends Database
{

    protected function login_id($length = 6) {

        $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomID = '';

        for ($i = 0; $i < $length; $i++) {
            $randomID .= $characters[rand(0, $charactersLength - 1)];
        }

        return $randomID;

    }

    public function authenticate(){

        if (isset($_REQUEST['login'])) {

            $query_login_auth = $this->connection->prepare(
        
                "SELECT user_id, role, user_profile, name, email, password, status
                                    
                FROM users 
                
                WHERE email = :email && password = :password"
                
            );
            
            $password = md5($_REQUEST['password']);
            
            $query_login_auth->bindParam(':email', $_REQUEST['email']);
            $query_login_auth->bindParam(':password', $password);
            $query_login_auth->execute();

            $get_data_count = $query_login_auth->rowCount();

            if ($get_data_count > 0) {

                $login_auth = $query_login_auth->fetch(PDO::FETCH_ASSOC);

                $date_time = date("Y-m-d h:i:s a");

                $login_id = md5($this->login_id());

                $_SESSION['user_id'] = $login_auth['user_id'];
                $_SESSION['role'] = $login_auth['role'];                        
                $_SESSION['user_profile'] = $login_auth['user_profile'];
                $_SESSION['name'] = $login_auth['name'];
                $_SESSION['email'] = $login_auth['email'];
                $_SESSION['status'] = $login_auth['status'];
                $_SESSION['plain'] = $login_auth['plain'];

                $user_role = array(

                    0 => 'Admin (Main)',
                    1 => 'Admin (Documentation)',
                    2 => 'Admin (Login Credential)',
                    3 => 'Credit & Control',
    
                );

                switch ($login_auth['status']) {

                    case 0:

                        ?>
    
                            <div class="form-group">
                                <div class="alert alert-danger alert-has-icon">
                                    <div class="alert-icon"><i class="fas fa-times-circle"></i></div>
                                    <div class="alert-body">
                                        <div class="alert-title">Invalid</div>
                                        Your account has been suspended
                                    </div>
                                </div>
                            </div>
    
                        <?php

                        break;

                    case 1:

                        if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2 || $_SESSION['role'] == 3) {

                            $log_activity = $_SESSION['name'] . " " . $user_role[$_SESSION['role']] . " has been logged in";

                            $query_log_activity = $this->connection->prepare(
            
                                "INSERT INTO activity_logs (activity_id, user_id, role, description, created_at, updated_at) 
                                
                                VALUES (:activity_id, :user_id, :role, :description, :created_at, :updated_at)
                                
                            ");        
                            
                            $query_log_activity->bindParam(':activity_id', $login_id);
                            $query_log_activity->bindParam(':user_id', $_SESSION['user_id']);
                            $query_log_activity->bindParam(':role', $_SESSION['role']);
                            $query_log_activity->bindParam(':description', $log_activity);
                            $query_log_activity->bindParam(':created_at', $date_time);
                            $query_log_activity->bindParam(':updated_at', $date_time);
                            $query_log_activity->execute();

                        }

                        ?><script>window.location.href="index?login-id=<?php echo $login_id ?>";</script><?php

                        break;

                    case 2:

                        ?>
    
                            <div class="form-group">
                                <div class="alert alert-warning alert-has-icon">
                                    <div class="alert-icon"><i class="fas fa-times-circle"></i></div>
                                    <div class="alert-body">
                                        <div class="alert-title">Invalid</div>
                                        Your account has been temporarily disabled
                                    </div>
                                </div>
                            </div>
    
                        <?php

                        break;
                    
                    default:

                        return false;

                        break;

                }
        
            } else {

                ?>

                    <div class="form-group">
                        <div class="alert alert-danger alert-has-icon">
                            <div class="alert-icon"><i class="fas fa-times-circle"></i></div>
                            <div class="alert-body">
                                <div class="alert-title">Invalid</div>
                                Username/Email and Password is incorrect.
                            </div>
                        </div>
                    </div>

                <?php

            }

        }

    }
    
}

$login = new LoginController();


?>