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
                                <a href="#" class="dropdown-item text-info has-icon edit-supplier" id="<?php echo $rows['supplier_id']; ?>" data-toggle="modal" data-target="#modal_view_suppliers" data-backdrop="static" data-keyboard="false"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>
                    </td>
                </tr>

            <?php
            
        }

    }
    
}

$suppliers = new SuppliersController();

?>