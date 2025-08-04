<?php

require('../../databases/config/db.config.php');

class ViewSupplierController extends Database {

    public function edit_view_supplier(){

        if (isset($_REQUEST['edit_view_supplier'])) {

            header('Content-type: application/json');

            $query_supplier = $this->connection->prepare(
                    
                "SELECT supplier_id, supplier_name, supplier_company, supplier_address, supplier_email, supplier_contact_no, created_at, updated_at
                
                FROM suppliers WHERE supplier_id = '".$_REQUEST['supplier_id']."'"
                
            );
            
            $query_supplier->execute();

            $supplier_data = $query_supplier->fetch(PDO::FETCH_ASSOC);

            echo json_encode($supplier_data);

        }

    }
    
}

$supplier_details = new ViewSupplierController();
$supplier_details->edit_view_supplier();


?>