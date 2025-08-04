<?php

class UsersController extends Database {

    public function user_lists(){

        $query_user_lists = $this->connection->prepare(
            
            "SELECT id,
                    role, 
                    user_id, 
                    user_profile, 
                    email, 
                    name, 
                    password,
                    plain,
                    status, 
                    created_at,
                    updated_at
                    
            FROM users"

        );

        $query_user_lists->execute();

        $user_lists = $query_user_lists->fetchAll(PDO::FETCH_ASSOC);

        $user_role = array(
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
        );

        foreach ($user_lists as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['role'];?></td>
                    <td><strong><?php echo strtoupper(substr(md5($rows['user_id']), 0, 10)) ?></strong></td>
                    <td><?php echo $rows['name'];?></td>
                    <td>
                        <strong><?php echo $rows['email'];?></strong><br/>
                        <small><?php echo $user_role[$rows['role']];?></small>
                    </td>
                    <td><?php echo date('F d, Y', strtotime($rows['created_at']));?></td>
                    <td>
                        <?php

                            if ($rows['status'] == 0) {

                                ?><span class="badge badge-danger badge-sm">Suspended</span><?php

                            } else if ($rows['status'] == 1) {

                                ?><span class="badge badge-success badge-sm">Active</span><?php

                            } else if ($rows['status'] == 2) {

                                ?><span class="badge badge-warning badge-sm">Disabled </span><?php

                            }
                        
                        ?>
                    </td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <?php

                                    if ($rows['status'] == 0) {

                                        if ($rows['role'] == 0) {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                            <?php

                                        } else {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                                <a href="#" class="dropdown-item text-danger has-icon delete-user" id="<?php echo $rows['user_id']?>"><i class="fas fa-times"></i> Delete</a>
                                            <?php 

                                        }

                                    } else if ($rows['status'] == 1) {

                                        if ($rows['role'] == 0) {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                            <?php

                                        } else {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                                <a href="#" class="dropdown-item text-warning has-icon disable-user" id="<?php echo $rows['user_id']?>"><i class="fas fa-ban"></i> Disable</a>
                                                <a href="#" class="dropdown-item text-danger has-icon suspend-user" id="<?php echo $rows['user_id']?>"><i class="fas fa-times"></i> Suspend</a>
                                            <?php

                                        }

                                    } else if ($rows['status'] == 2) {

                                        if ($rows['role'] == 0) {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                            <?php

                                        } else {

                                            ?>
                                                <a href="#" class="dropdown-item text-success has-icon edit-user" id="<?php echo $rows['user_id']?>" data-toggle="modal" data-target="#edit-user" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View / Edit Details</a>
                                                <a href="#" class="dropdown-item text-success has-icon enable-user" id="<?php echo $rows['user_id']?>"><i class="fas fa-check"></i> Enable</a>
                                                <a href="#" class="dropdown-item text-danger has-icon suspend-user" id="<?php echo $rows['user_id']?>"><i class="fas fa-times"></i> Suspend</a>
                                            <?php

                                        }

                                    }
                                
                                ?>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php

        }

    }

    public function modal_add_user(){

        ?>

            <!-- ======= Modal Add User ======= -->

                <form method="POST" id="form_add_user">
                    <div class="modal fade" id="modal_add_user" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add User</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control" name="name" id="name"/>
                                            <input type="text" class="form-control" name="add_user_form" id="add_user_form"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Full Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="account_name"></label>
                                            <input type="text" name="account_name" id="account_name" class="form-control bg-transparent" placeHolder="Full Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Email &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="account_email"></label>
                                            <input type="email" name="account_email" id="account_email" class="form-control bg-transparent" placeHolder="E mail"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Position &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="account_position"></label>
                                            <select class="form-control bg-transparent" name="account_position" id="account_position">
                                                <option value="">--Select Here--</option>
                                                <option value="0">Admin (Main)</option>
                                                <option value="1">Admin (Documentation)</option>
                                                <option value="2">Admin (Login Credential)</option>
                                                <option value="3">Credit & Control</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Password &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="account_password"></label>
                                            <input type="password" name="account_password" id="account_password" class="form-control bg-transparent" placeHolder="Password"/>
                                            <div class="text-right mt-3">
                                                <button type="button" class="btn btn-primary btn-sm" id="generate-password"><i class="fas fa-upload"></i> Generate Password</button>
                                                <br/><br/>
                                                <input type="checkbox" class="show_password"/> <span> Show Password</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="save_user_btn"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Add User ======= -->

        <?php

    }

    public function modal_edit_user(){

        ?>

            <!-- ======= Modal Edit User ======= -->

                <form method="POST" id="form_edit_user">
                    <div class="modal fade" id="modal_edit_user" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">View Edit User</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control" name="name" id="name"/>
                                            <input type="text" name="edit_account_user_id" id="edit_account_user_id" class="form-control bg-transparent" />
                                            <input type="text" class="form-control" name="update_user_form" id="update_user_form"/>                                            
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Full Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_account_name"></label>
                                            <input type="text" name="edit_account_name" id="edit_account_name" class="form-control bg-transparent" placeHolder="Full Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Email &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_account_email"></label>
                                            <input type="email" name="edit_account_email" id="edit_account_email" class="form-control bg-transparent" placeHolder="E mail"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Position &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_account_position"></label>
                                            <input type="text" id="change_account_position" class="form-control bg-transparent" readOnly/>
                                            <select class="form-control bg-transparent" name="edit_account_position" id="edit_account_position">
                                                <option value="">--Select Here--</option>
                                                <option value="0">Admin (Main)</option>
                                                <option value="1">Admin (Documentation)</option>
                                                <option value="2">Admin (Login Credential)</option>
                                                <option value="3">Credit & Control</option>
                                            </select>
                                            <div class="text-right">
                                                <a href="#" class="btn btn-link" id="change-account-position"><i class="fas fa-edit"></i> Change Position</a>
                                                <a href="#" class="btn btn-link text-danger" id="cancel-account-position"><i class="fas fa-times"></i> Cancel</a>
                                            </div>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Password &nbsp</label>
                                            <input type="password" name="edit_account_password" class="form-control bg-transparent" id="edit_account_password" />
                                            <small class="font-italic">Note: You cannot change password here, please reset password</small>
                                            <div class="text-right">
                                                <input type="checkbox" class="show_password mt-2"/><span> Show Password</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="update_user_btn"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Edit User ======= -->

        <?php

    }
    
}

$user = new UsersController();

?>