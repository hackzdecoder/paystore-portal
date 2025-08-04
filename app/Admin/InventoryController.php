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
            
            INNER JOIN items ON inventory_stocks.item_id = items.item_id

            INNER JOIN suppliers ON inventory_stocks.supplier_id = suppliers.supplier_id"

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
                        <small>Supplier Name : <?php echo $rows['supplier_name']?></small>
                    </td>
                    <td><?php echo $rows['brand_name']?></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong>&#8369; </strong> <?php echo number_format($rows['price'], 2, '.', ',') ?></td>
                    <td><strong>&#8369; </strong> <?php echo number_format($rows['total_price'], 2, '.', ',') ?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0)" class="dropdown-item text-info has-icon view-inventory" id="<?php echo $rows['inventory_id'] ?>"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }

    public function modal_view_inventory(){

        ?>

            <!-- ======= Modal View Inventory ======= -->
            
                <form method="POST" id="form_edit_inventory">                
                    <div class="modal fade" id="modal_edit_inventory" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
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
                                        <div class="form-group col-md-12">
                                            <label>Supplier Info &nbsp</label>
                                            <input type="text" class="form-control bg-transparent" name="edit_supplier_name" id="edit_supplier_name" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Equipment &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_equipment"></label>
                                            <input type="text" class="form-control bg-transparent" name="edit_equipment" id="edit_equipment" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Brand Name &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_brand_name"></label>
                                            <input type="text" class="form-control bg-transparent" name="edit_brand_name" id="edit_brand_name" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Description </label>
                                            <label class="text-sm text-danger error" for="edit_item_description"></label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="edit_item_description" id="edit_item_description" readOnly></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Price &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_item_price"></label>
                                            <input type="text" class="form-control bg-transparent" name="edit_item_price" id="edit_item_price" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Quantity &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_item_quantity"></label>
                                            <input type="number" class="form-control bg-transparent" name="edit_item_quantity" id="edit_item_quantity" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Total &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_item_total_price"></label>
                                            <input type="text" class="form-control bg-transparent" name="edit_item_total_price" id="edit_item_total_price" readOnly/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Remarks </label>
                                            <textarea class="form-control bg-transparent bg-transparent" style="height:100px" name="edit_item_remarks" id="edit_item_remarks" placeHolder="Remarks Description" readOnly></textarea>
                                        </div>
                                        <div class="form-group col-md-12 ">
                                            <label>Date &nbsp</label>
                                            <label class="text-sm text-danger error" for="edit_inventory_date"></label>
                                            <input type="date" class="form-control bg-transparent" name="edit_inventory_date" id="edit_inventory_date" readOnly/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal View Inventory ======= -->
        <?php

    }
    
}

$inventory = new InventoryController();

?>