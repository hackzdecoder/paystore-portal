<?php

require('../../databases/config/db.config.php');

class PackageController extends Database {

    public function view_package(){

        if (isset($_REQUEST['form_package'])) {

            header('Content-type: application/json');

            $query_package_details = $this->connection->prepare(

                "SELECT packages.package_id,
                        packages.package_image, 
                        packages.package_title,
                        package_categories.category_id, 
                        package_categories.package_name,
                        package_categories.package_type,
                        package_categories.service_offers,
                        package_categories.package_inclusions,
                        package_categories.package_price,
                        package_categories.renewal_upgrade_descriptions
                
                FROM packages 
                
                INNER JOIN package_categories
                
                ON packages.package_id = package_categories.package_id
                
                WHERE package_categories.category_id = '" . $_REQUEST['package_category_id'] . "'"

            );

            $query_package_details->execute();

            $package_details = $query_package_details->fetch(PDO::FETCH_ASSOC);

            echo json_encode($package_details);

        }

    }
    
}

$package_details = new PackageController();

$package_details->view_package();


?>