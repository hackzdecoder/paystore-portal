<?php

class ProfileController extends Database {

    public function profile_details(){

        $query_profile = $this->connection->prepare(

            "SELECT role,
                    user_id,
                    name,
                    email,
                    plain,
                    status
            
            FROM users 
            
            WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile->execute();

        $profile_details = $query_profile->fetch(PDO::FETCH_ASSOC);

        ?>
            <div class="row">
                <div class="form-group col-md-12">
                    <div class="row">
                        <div class="form-group col-md-12" hidden>
                            <input type="text" value="<?php echo $profile_details['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                            <input type="text" value="<?php echo $profile_details['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                            <input type="text" value="<?php echo $profile_details['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                            <input type="text" class="form-control" name="profile_form" id="profile_form"/>
                        </div>
                        <div class="form-group col-md-7">
                            <label>Name</label>
                            <label class="text-sm text-danger error" for="profile_name"></label>
                            <input type="text" value="<?php echo $profile_details['name']?>" class="form-control bg-transparent" name="profile_name" id="profile_name" placeHolder="Fullname" readOnly/>
                        </div>
                        <div class="form-group col-md-5 buttons mt-2">
                            <br/>
                            <button type="button" class="btn btn-primary" id="edit-profile-name"><i class="fas fa-edit"></i></button>
                            <button type="submit" class="btn btn-success" id="save-profile-name"><i class="fas fa-check"></i></button>
                            <button type="button" class="btn btn-danger" id="cancel-edit-profile-name"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="form-group col-md-12">
                            <label>Email</label>
                            <input type="text" name="email" id="email" value="<?php echo $profile_details['email']?>" class="form-control bg-transparent" readOnly/>
                        </div>
                        <div class="form-group col-md-12">                            
                            <div class="d-block">
                                <label>Password</label>
                                <div class="float-right">
                                    <input class="form-group-input show_password" type="checkbox" name="show_password" id="show_password">
                                    <label class="form-group-label text-small" for="show_password">
                                        Show Password
                                    </label>
                                </div>
                            </div>
                            <input type="password" name="password" id="password" value="<?php echo $profile_details['plain']?>" class="form-control bg-transparent" readOnly/>
                        </div>
                        <div class="form-group col-md-12 text-right">
                            <a class="text-small" href="verify-email" target="_blank"><i class="fas fa-undo"></i> Reset Account Details</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php

    }

    public function profile_picture() {

        $query_profile_picture = $this->connection->prepare(

            "SELECT user_profile FROM users WHERE user_id = '" . $_SESSION['user_id'] . "'"
            
        );

        $query_profile_picture->execute();

        $profile_picture = $query_profile_picture->fetch(PDO::FETCH_ASSOC);

        if ($profile_picture['user_profile'] == null) {

            ?><img alt="image" src="public/img/avatars/user.png" width="30%"/><?php

        } else {

            ?>
            
                <img alt="image" src="public/img/avatars/<?php echo $profile_picture['user_profile']; ?>" width="30%"/>
            <?php

        }

    }
    
}

$profile = new ProfileController();

?>