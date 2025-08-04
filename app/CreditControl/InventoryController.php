<?php

class InventoryController extends Database {

    public function inventory_lists(){

        $query_inventory = $this->connection->prepare(

            "SELECT inventory_stocks.id,
                    inventory_stocks.inventory_id,
                    inventory_stocks.brand_name, 
                    inventory_stocks.description, 
                    inventory_stocks.quantity, 
                    inventory_stocks.price, 
                    inventory_stocks.total_price, 
                    inventory_stocks.date, 
                    inventory_stocks.created_at, 
                    inventory_stocks.updated_at,
                    items.item_id,
                    items.item_name,
                    suppliers.supplier_id,
                    suppliers.supplier_name,
                    suppliers.supplier_company
            
            FROM inventory_stocks
            
            LEFT JOIN items ON inventory_stocks.item_id = items.item_id

            LEFT JOIN suppliers ON inventory_stocks.supplier_id = suppliers.supplier_id"

        );

        $query_inventory->execute();

        $inventory = $query_inventory->fetchAll(PDO::FETCH_ASSOC);

        foreach ($inventory as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']?></td>
                    <td><strong><?php echo "INVT ID-" . strtoupper(substr(md5($rows['inventory_id']), 0, 5)); ?></strong></td>
                    <td>
                        <strong><?php echo $rows['item_name']?></strong><br/>
                        <small>Supplier Name : <?php echo $rows['supplier_name']?></small><br/>
                        <small>Supplier Company : <?php echo $rows['supplier_company']?></small>
                    </td>
                    <td><?php echo $rows['brand_name']?></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong>&#8369 </strong> <?php echo number_format($rows['price'], 2, '.', ',') ?></td>
                    <td><strong>&#8369 </strong> <?php echo number_format($rows['total_price'], 2, '.', ',') ?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon add-stock" id="<?php echo $rows['inventory_id'] ?>"><i class="fas fa-plus"></i> Add Stock</a>
                                <a href="javascript:void(0)" class="dropdown-item text-success has-icon edit-inventory" id="<?php echo $rows['inventory_id'] ?>"><i class="fas fa-edit"></i> View / Edit Details</a>
                                <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-inventory" id="<?php echo $rows['inventory_id'] ?>"><i class="fas fa-times"></i> Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

        ?>

            <tr>
                <td hidden></td>
                <td></td>
                <td></td>
                <td></td>
                <td></td>
                <td class="text-right"><strong>Total :</strong></td>
                <td><strong>&#8369; </strong> <?php echo $this->overall_inventory() ?></td>
                <td></td>
            </tr>

        <?php

    }

    public function item_lists(){

        $query_items = $this->connection->prepare(

            "SELECT id,
                    item_id,
                    item_name,
                    created_at,
                    updated_at
            
            FROM items"

        );

        $query_items->execute();

        $items = $query_items->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id']?></td>
                    <td><?php echo $rows['item_id']?></td>
                    <td><?php echo $rows['item_name']?></td>
                    <td><?php echo $rows['created_at']?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-danger has-icon delete-item" id="<?php echo $rows['item_id'] ?>"><i class="fas fa-times"></i> Delete</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function overall_inventory(){

        $query_inventory = $this->connection->prepare(
            
            "SELECT SUM(total_price) AS total_amount 
            
            FROM inventory_stocks"

        );

        $query_inventory->execute();

        $inventory_overall = $query_inventory->fetch(PDO::FETCH_ASSOC);

        return number_format(abs($inventory_overall['total_amount']), 2, '.', ',');

    }

    public function suppliers(){

        $query_suppliers = $this->connection->prepare(

            "SELECT supplier_id, 
                    supplier_name, 
                    supplier_company, 
                    supplier_address, 
                    supplier_email, 
                    supplier_contact_no, 
                    created_at, 
                    updated_at 
            
            FROM suppliers"

        );

        $query_suppliers->execute();

        $suppliers = $query_suppliers->fetchAll(PDO::FETCH_ASSOC);

        foreach ($suppliers as $rows) {

            ?><option value="<?php echo $rows['supplier_id']?>"><?php echo $rows['supplier_name']?></option><?php

        }

    }

    public function items(){

        $query_items = $this->connection->prepare(

            "SELECT item_id, item_name, created_at, updated_at FROM items"

        );

        $query_items->execute();

        $items = $query_items->fetchAll(PDO::FETCH_ASSOC);

        foreach ($items as $rows) {

            ?><option value="<?php echo $rows['item_id']?>"><?php echo $rows['item_name']?></option><?php

        }

    }

    public function modal_add_inventory(){

        ?>

            <!-- ======= Modal Add Inventory ======= -->
            
                <form method="POST" id="form_add_inventory">                
                    <div class="modal fade" id="add-inventory" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="formModal">Inventory Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                                            <input type="text" name="add_inventory_form" id="add_inventory_form" class="form-control bg-transparent"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Info &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="supplier_name_id"></label>
                                            <select class="form-control bg-transparent bg-transparent" name="supplier_name_id" id="supplier_name_id">
                                                <option value="">--Select Here--</option>
                                                <?php $this->suppliers(); ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Equipment &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="equipment"></label>
                                            <select class="form-control bg-transparent bg-transparent" name="equipment" id="equipment">
                                                <option value="">--Select Here--</option>
                                                <?php $this->items(); ?>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Brand Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="brand_name"></label>
                                            <input type="text" class="form-control bg-transparent" name="brand_name" id="brand_name" placeHolder="Brand Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Description </label>
                                            <label class="text-sm text-danger error" for="item_description"></label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="item_description" id="item_description" placeHolder="Description"></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Price &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="item_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="item_price" id="item_price" placeHolder="0.00"/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Quantity &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="item_quantity"></label>
                                            <input type="number" class="form-control bg-transparent" name="item_quantity" id="item_quantity" placeHolder="Quantity"/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Total &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="item_total_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="item_total_price" id="item_total_price" placeHolder="0.00"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Remarks </label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="item_remarks" id="item_remarks" placeHolder="Remarks Description"></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Date &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="inventory_date"></label>
                                            <input type="date" value="<?php echo date('Y-m-d'); ?>" class="form-control bg-transparent" name="inventory_date" id="inventory_date"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="save_inventory_btn"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Add Inventory ======= -->
            
        <?php

    }

    public function modal_edit_inventory(){

        ?>

            <!-- ======= Modal Edit Inventory ======= -->
            
                <form method="POST" id="form_edit_inventory">                
                    <div class="modal fade" id="modal_edit_inventory" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="formModal">Edit Inventory Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                                            <input type="text" name="edit_inventory_id" id="edit_inventory_id" class="form-control bg-transparent"/>
                                            <input type="text" name="update_inventory_form" id="update_inventory_form" class="form-control bg-transparent"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Supplier Info &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_supplier_name_id"></label>
                                            <select class="form-control bg-transparent bg-transparent" name="edit_supplier_name_id" id="edit_supplier_name_id">
                                                <option value="">--Select Here--</option>
                                                <?php $this->suppliers()?>
                                            </select>
                                            <input type="text" class="form-control bg-transparent bg-transparent" name="supplier_name" id="supplier_name" readOnly/>
                                            <input type="text" class="form-control bg-transparent bg-transparent" name="supplier_id" id="supplier_id" hidden/>
                                            <a href="javascript:void(0)" class="text-success float-right" id="change_supplier_details"><i class="fas fa-edit"></i> Change Details</a>
                                            <a href="javascript:void(0)" class="text-danger float-right" id="cancel_supplier_details"><i class="fas fa-times"></i> Cancel</a>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Equipment &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_equipment_id"></label>
                                            <select class="form-control bg-transparent bg-transparent" name="edit_equipment_id" id="edit_equipment_id">
                                                <option value="">--Select Here--</option>
                                                <?php $this->items()?>
                                            </select>
                                            <input type="text" class="form-control bg-transparent bg-transparent" name="equipment_name" id="equipment_name" readOnly/>
                                            <input type="text" class="form-control bg-transparent bg-transparent" name="equipment_id" id="equipment_id" hidden/>
                                            <a href="javascript:void(0)" class="text-success float-right" id="change_equipment_details"><i class="fas fa-edit"></i> Change Details</a>
                                            <a href="javascript:void(0)" class="text-danger float-right" id="cancel_equipment_details"><i class="fas fa-times"></i> Cancel</a>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Brand Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_brand_name"></label>
                                            <input type="text" class="form-control bg-transparent" name="edit_brand_name" id="edit_brand_name" placeHolder="Brand Name"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Description </label>
                                            <label class="text-sm text-danger error" for="edit_item_description"></label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="edit_item_description" id="edit_item_description" placeHolder="Description"></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Price &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_item_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="edit_item_price" id="edit_item_price" placeHolder="0.00"/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Quantity &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_item_quantity"></label>
                                            <input type="number" class="form-control bg-transparent" name="edit_item_quantity" id="edit_item_quantity" placeHolder="Quantity"/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Total &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_item_total_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="edit_item_total_price" id="edit_item_total_price" placeHolder="0.00" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Remarks </label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="edit_item_remarks" id="edit_item_remarks" placeHolder="Remarks Description"></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Date &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="edit_inventory_date"></label>
                                            <input type="date" class="form-control bg-transparent" name="edit_inventory_date" id="edit_inventory_date"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="update_inventory_btn"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Edit Inventory ======= -->
        <?php

    }

    public function modal_add_stock(){

        ?>

            <!-- ======= Modal Add Stock ======= -->
            
                <form method="POST" id="form_add_stock">
                    <div class="modal fade" id="modal_add_stock" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                        <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="formModal">Add Stock Details</h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                        <span aria-hidden="true">&times;</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                                            <input type="text" name="add_stock_form" id="add_stock_form" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_inventory_id" id="add_stock_inventory_id" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_item_id" id="add_stock_item_id" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_existing_quantity" id="add_stock_existing_quantity" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_existing_total_price" id="add_stock_existing_total_price" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_brand_name" id="add_stock_brand_name" class="form-control bg-transparent"/>
                                            <input type="text" name="add_stock_description" id="add_stock_description" class="form-control bg-transparent"/>
                                        </div>
                                        <div class="form-group col-md-12 table-responsive">
                                            <table class="table table-md table-bordered">
                                                <tr>
                                                    <td><strong>Item Name :</strong></td>
                                                    <td id="add_stock_item_name_txt"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Brand Name : </strong></td>
                                                    <td id="add_stock_brand_name_txt"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Supplier Name :</strong></td>
                                                    <td id="add_stock_supplier_name_txt"></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Description :</strong></td>
                                                    <td id="add_stock_description_txt"></td>
                                                </tr>                                                
                                            </table>
                                        </div>
                                        <div class="form-group col-md-12 mt-n3">
                                            <label>Price &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="add_stock_item_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="add_stock_item_price" id="add_stock_item_price" placeHolder="0.00" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Quantity &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="add_stock_item_quantity"></label>
                                            <input type="number" class="form-control bg-transparent" name="add_stock_item_quantity" id="add_stock_item_quantity" placeHolder="Quantity"/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Total &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="add_stock_item_total_price"></label>
                                            <input type="number" class="form-control bg-transparent" name="add_stock_item_total_price" id="add_stock_item_total_price" placeHolder="0.00" readOnly/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="submit" class="btn btn-md btn-success" id="add_stock_btn"><i class="fas fa-check"></i> Save</button>
                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Add Stock ======= -->
        <?php

    }

    public function modal_add_item(){

        ?>

            <!-- ======= Modal Modal Add Item ======= -->

            <form method="POST" id="form_add_item">
                <div class="modal fade" id="modal_add_item" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-md modal-dialog-scrollable" role="document">
                        <div class="modal-content" style="height : 300px;">
                            <div class="modal-header">
                                <h5 class="modal-title" id="formModal">Add New Item</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-12" hidden>
                                        <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                        <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                        <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                                        <input type="text" name="add_item_form" id="add_item_form" class="form-control bg-transparent"/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <div class="form-group col-md-12 ">
                                            <label>Item Name &nbsp<span class="text-danger">*</span></label>
                                            <label class="text-sm text-danger error" for="add_item_name"></label>
                                            <input type="text" class="form-control bg-transparent" name="add_item_name" id="add_item_name" placeHolder="Item Name"/>
                                        </div>                                        
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="submit" class="btn btn-md btn-success" id="btn_add_item"><i class="fas fa-check"></i> Save</button>
                                <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            <!-- ======= End Modal Add Item ======= -->
        <?php

    }

    public function modal_view_all_items(){

        ?>

            <!-- ======= Modal View All Items ======= -->

                <div class="modal fade" id="modal_view_all_items" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="formModal">Item Lists</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-12 table-responsive">
                                        <table class="table table-striped table-hover" id="item-lists" style="width:100%;">
                                            <thead>
                                                <tr>
                                                    <th hidden>ID</th>
                                                    <th>Item ID</th>
                                                    <th>Item Name</th>
                                                    <th>Date Added</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php $this->item_lists(); ?></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- ======= End Modal View All Items ======= -->
        <?php

    }
    
}

$inventory = new InventoryController();

?>