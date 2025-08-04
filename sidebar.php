<?php require('home.php');?>
<div class="main-sidebar sidebar-style-2">
    <aside id="sidebar-wrapper">
        <div class="sidebar-brand">
            <a href="<?php $redirect->home_redirect(); ?>"><img alt="image" src="public/img/logo.png" class="header-logo"/></a>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-header">Main</li>
            <?php

                $current_url = basename($_SERVER['PHP_SELF']);

                $active = "class=\"dropdown active\"";

                if ($_SESSION['role'] == 0 || $_SESSION['role'] == 1 || $_SESSION['role'] == 2 || $_SESSION['role'] == 3) {

                    ?>
                        <li <?php echo $current_url == "index.php" ? $active : ''; ?>>
                            <a href="index" class="nav-link"><i data-feather="monitor"></i><span>Dashboard</span></a>
                        </li>
                    
                    <?php

                        function clients_link(){

                            $current_url = basename($_SERVER['PHP_SELF']);

                            $active = "class=\"dropdown active\"";

                            if ($current_url == "clients.php") {

                                echo $current_url == "clients.php" ? $active : '';

                            } else if ($current_url == "view-client.php") {

                                echo $current_url == "view-client.php" ? $active : '';

                            } else if ($current_url == "proof_of_payment.php") {

                                echo $current_url == "proof_of_payment.php" ? $active : '';

                            } else if ($current_url == "renewal-accounts.php") {

                                echo $current_url == "renewal-accounts.php" ? $active : '';

                            } else if ($current_url == "upgrade-accounts.php") {

                                echo $current_url == "upgrade-accounts.php" ? $active : '';

                            } else if ($current_url == "view-authorize-personnel.php") {

                                echo $current_url == "view-authorize-personnel.php" ? $active : '';

                            }
                            
                        }

                    ?>
                        <li <?php echo clients_link(); ?>>
                            <a href="clients" class="menu-toggle nav-link has-dropdown"><i data-feather="users"></i><span>Clients </span></a>
                            <ul class="dropdown-menu">
                                <li <?php echo $current_url == "clients.php" ? $active : ''; echo $current_url == "view-client.php" ? $active : ''; echo $current_url == "proof_of_payment.php" ? $active : ''; echo $current_url == "view-authorize-personnel.php" ? $active : '';?>>
                                    <a class="nav-link" href="clients"> Clients</a>
                                </li>
                                <li <?php echo $current_url == "renewal-accounts.php" ? $active : ''; ?>><a class="nav-link" href="renewal-accounts"> Renewals</a></li>
                                <li <?php echo $current_url == "upgrade-accounts.php" ? $active : ''; ?>><a class="nav-link" href="upgrade-accounts"> Upgrades</a></li>
                            </ul>
                        </li>

                    <?php

                    if ($_SESSION['role'] == 0 || $_SESSION['role'] == 3) {

                        function system_management_link(){

                            $current_url = basename($_SERVER['PHP_SELF']);

                            $active = "class=\"dropdown active\"";

                            if ($current_url == "inventory.php") {

                                echo $current_url == "inventory.php" ? $active : '';

                            } else if ($current_url == "suppliers.php") {

                                echo $current_url == "suppliers.php" ? $active : '';

                            } else if ($current_url == "transactions.php") {

                                echo $current_url == "transactions.php" ? $active : '';

                            } else if ($current_url == "view-create-transaction.php") {

                                echo $current_url == "view-create-transaction.php" ? $active : '';

                            } else if ($current_url == "view-client-transaction.php") {

                                echo $current_url == "view-client-transaction.php" ? $active : '';

                            } else if ($current_url == "users.php") {

                                echo $current_url == "users.php" ? $active : '';

                            }
                            
                        }

                        ?>

                            <li <?php echo $current_url == "sales-report.php" ? $active : ''; ?>>
                                <a href="sales-report" class="nav-link"><i data-feather="clipboard"></i><span>Sales Report</span></a>
                            </li>
                            <li <?php echo $current_url == "expenses.php" ? $active : ''; ?>>
                                <a href="expenses" class="nav-link"><i data-feather="database"></i><span>Expenses</span></a>
                            </li>
                            <li <?php echo $current_url == "refund-request.php" ? $active : ''; ?>>
                                <a href="refund-request" class="nav-link"><i data-feather="file-text"></i><span>Refund & Request</span></a>
                            </li>
                            <li <?php echo system_management_link(); ?>>
                                <a href="system-settings" class="menu-toggle nav-link has-dropdown"><i data-feather="settings"></i><span>System Management</span></a>
                                <ul class="dropdown-menu">
                                    <li <?php echo $current_url == "inventory.php" ? $active : ''; ?>><a class="nav-link" href="inventory"> Inventory</a></li>
                                    <li <?php echo $current_url == "suppliers.php" ? $active : ''; ?>><a class="nav-link" href="suppliers"> Suppliers</a></li>
                                    <li <?php echo $current_url == "transactions.php" ? $active : ''; echo $current_url == "view-create-transaction.php" ? $active : ''; echo $current_url == "view-client-transaction.php" ? $active : ''; ?>><a class="nav-link" href="transactions"> Transactions</a></li>
                                    <?php
                                        if ($_SESSION['role'] == 0) {
                                            ?><li <?php echo $current_url == "users.php" ? $active : ''; ?>><a class="nav-link" href="users"> Users</a></li><?php
                                        }                                            
                                    ?>
                                </ul>
                            </li>

                        <?php

                    }

                    if ($_SESSION['role'] == 1 || $_SESSION['role'] == 2 || $_SESSION['role'] == 3) {
                                                                                                                
                        ?>
                            <li <?php echo $current_url == "activity-logs.php" ? $active : ''; ?>>
                                <a href="activity-logs" class="nav-link"><i data-feather="activity"></i><span>Activity Logs</span></a>
                            </li>
                        <?php

                    }

                    if ($_SESSION['role'] == 0) {

                        ?>
                            <li <?php echo $current_url == "activity-logs.php" ? $active : ''; ?>>
                                <a href="activity-logs" class="nav-link"><i data-feather="activity"></i><span>Activity Logs</span></a>
                            </li>
                        <?php

                    }

                }
            
            ?>
        </ul>
    </aside>
</div>