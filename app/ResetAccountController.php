<?php

class ResetAccountController extends Database {

    public function reset_account_details(){

        $query_account_details = $this->connection->prepare(

            "SELECT role,
                    user_id,
                    name,
                    email,
                    plain,
                    status
            
            FROM users 
            
            WHERE user_id = '".trim($_GET['user_id'], "'")."'"
            
        );

        $query_account_details->execute();

        $get_data_count = $query_account_details->rowCount();

        if ($get_data_count > 0) {

            $account_details = $query_account_details->fetch(PDO::FETCH_ASSOC);

            ?>

                <div class="form-group col-md-12" hidden>
                    <input type="text" value="<?php echo $account_details['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                    <input type="text" value="<?php echo $account_details['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                    <input type="text" value="<?php echo $account_details['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                    <input type="text" name="reset_email_form" id="reset_email_form" class="form-control bg-transparent"/>
                </div>
                <div class="form-group col-md-12">
                    <label>Email</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="reset_email"></label>
                    <input type="email" name="reset_email" id="reset_email" class="form-control bg-transparent" placeHolder="Email Address" autofocus/>
                </div>
                <div class="form-group col-md-12">
                    <label>New Password</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="new_password"></label>
                    <input type="password" name="new_password" id="new_password" class="form-control bg-transparent" placeHolder="Password"/>
                </div>
                <div class="form-group col-md-12">
                    <label>Re-type Password</label> <span class="text-danger">*</span>
                    <label class="text-sm text-danger error" for="retype_password"></label>
                    <input type="password" name="retype_password" id="retype_password" class="form-control bg-transparent" placeHolder="Re-type Password"/>
                </div>
                <div class="form-group col-md-12">
                    <button type="submit" class="btn btn-primary float-right" id="reset_accoun_btn">Submit</button>
                </div>

            <?php
            

        } else {

            header('location: index');

        }

    }

}

$reset_account = new ResetAccountController();

?>