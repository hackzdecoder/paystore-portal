<?php

class SuppliersController extends Database {

    public function supplier_lists(){

        $query_supplier_lists = $this->connection->prepare(
            
            "SELECT id, supplier_id, supplier_company, supplier_name, supplier_address, supplier_email, supplier_contact_no, created_at FROM suppliers ORDER BY id DESC"

        );

        $query_supplier_lists->execute();

        $supplier_lists = $query_supplier_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($supplier_lists as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']?></td>
                    <td><?php echo $rows['supplier_name']?> <br/> <small><?php echo $rows['supplier_company'] ?></td>
                    <td><?php echo $rows['supplier_email']?></td>
                    <td><?php echo $rows['supplier_contact_no']?></td>
                    <td><?php echo date('F d, Y', strtotime($rows['created_at'])) ?> <br/> <small><?php echo date('h:i:s a', strtotime($rows['created_at'])) ?></small></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-success has-icon edit-supplier" id="<?php echo $rows['supplier_id']; ?>" data-toggle="modal" data-target="#modal_edit_suppliers_3" data-backdrop="static" data-keyboard="false"><i class="fas fa-edit"></i> View Edit Details</a>
                                <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-supplier" id="<?php echo $rows['supplier_id']; ?>"><i class="fas fa-trash"></i> Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function modal_add_supplier(){

        ?>

            <!-- ======= Modal Add Supplier ======= -->

                <form method="POST" id="form_add_supplier">
                    <div class="modal fade" id="modal_add_suppliers" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">Add Supplier</h5>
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
                                            <input type="text" name="add_supplier_form" id="add_supplier_form" class="form-control"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_name"></label>
                                            <input type="text" name="supplier_name" id="supplier_name" class="form-control bg-transparent" placeHolder="Supplier Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Company &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_company"></label>
                                            <input type="text" name="supplier_company" id="supplier_company" class="form-control bg-transparent" placeHolder="Supplier Company Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Address &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_address"></label>
                                            <input type="text" name="supplier_address" id="supplier_address" class="form-control bg-transparent" placeHolder="Supplier Address"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Email &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_email"></label>
                                            <input type="email" name="supplier_email" id="supplier_email" class="form-control bg-transparent" placeHolder="Supplier Email"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Contact No. &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_contact_no"></label>
                                            <input type="number" name="supplier_contact_no" id="supplier_contact_no" class="form-control bg-transparent" placeHolder="Supplier Contact No."/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="btn_add_supplier"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Add Supplier ======= -->
            
        <?php

    }
    
    public function modal_view_edit_supplier(){

        ?>

            <!-- ======= Modal Edit Suppliers ======= -->

                <form method="POST" id="form_edit_supplier">
                    <div class="modal fade" id="modal_edit_suppliers_3" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">View Edit Supplier</h5>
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
                                            <input type="text" name="edit_supplier_form_id" id="edit_supplier_form_id" class="form-control"/>
                                            <input type="text" name="update_supplier_form" id="update_supplier_form" class="form-control"/>                                            
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_name"></label>
                                            <input type="text" name="edit_view_supplier_name" id="edit_view_supplier_name" class="form-control bg-transparent" placeHolder="Supplier Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Company &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_company"></label>
                                            <input type="text" name="edit_view_supplier_company" id="edit_view_supplier_company" class="form-control bg-transparent" placeHolder="Supplier Company Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Address &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_address"></label>
                                            <input type="text" name="edit_view_supplier_address" id="edit_view_supplier_address" class="form-control bg-transparent" placeHolder="Supplier Address"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Email &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_email"></label>
                                            <input type="email" name="edit_view_supplier_email" id="edit_view_supplier_email" class="form-control bg-transparent" placeHolder="Supplier Email"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Contact No. &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_view_supplier_contact_no"></label>
                                            <input type="number" name="edit_view_supplier_contact_no" id="edit_view_supplier_contact_no" class="form-control bg-transparent" placeHolder="Supplier Contact No."/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="btn_update_supplier"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Edit Suppliers ======= -->
            
        <?php

    }
}

$suppliers = new SuppliersController();

?>