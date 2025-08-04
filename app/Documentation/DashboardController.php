<?php

class DashboardController extends Database {

    public function gross_sales(){

        $query_gross_sales = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_gross_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE contracts.payment_status = 1"

        );

        $query_gross_sales->execute();

        $gross_sales = $query_gross_sales->fetch(PDO::FETCH_ASSOC);

        return $gross_sales['total_gross_sales'];

    }

    public function expenses(){

        $query_expenses = $this->connection->prepare(
            
            "SELECT SUM(expenses.total_amount) AS total_expenses FROM expenses"

        );

        $query_expenses->execute();

        $expenses = $query_expenses->fetch(PDO::FETCH_ASSOC);

        return $expenses['total_expenses'];

    }

    public function premium_lite(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'PREMIUM LITE (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function pending(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 0"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function approved(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function disapproved() {

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.application_status = 2"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function total_clients() {

        $query_dashboard = $this->connection->prepare(
            
            "SELECT contracts.client_id FROM contracts WHERE contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function premium_lite_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'PREMIUM LITE (LT)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function premium_pro(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'PREMIUM PRO (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function premium_pro_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'PREMIUM PRO (LT)'
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_3Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (3Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_3Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (3Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_5Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (5Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_5Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (5Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_lite_LT(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_lite_LT_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER LITE (LT)'
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_3Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (3Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_3Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (3Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_5Y(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (5Y)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_5Y_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (5Y)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function silver_pro_LT(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (LT)' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function silver_pro_LT_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'SILVER PRO (LT)' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function atm_withdrawals(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'ATM WITHDRAWAL' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function atm_withdrawal_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'ATM WITHDRAWAL' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }

    public function credit_swipers(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT SUM(availed_packages.amount_paid) AS total_sales 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'CREDIT SWIPER' 
            
            && contracts.payment_status = 1"

        );

        $query_dashboard->execute();

        $premium_lite = $query_dashboard->fetch(PDO::FETCH_ASSOC);

        return $premium_lite['total_sales'];

    }

    public function credit_swiper_users(){

        $query_dashboard = $this->connection->prepare(
            
            "SELECT availed_packages.package_name 
            
            FROM contracts JOIN availed_packages 
            
            ON contracts.client_id = availed_packages.client_id 
            
            WHERE availed_packages.package_name = 'CREDIT SWIPER' 
            
            && contracts.contract_status = 1"

        );

        $query_dashboard->execute();

        $get_data_count = $query_dashboard->rowCount();

        echo $get_data_count;

    }
    
}

$dashboard = new DashboardController();

?>