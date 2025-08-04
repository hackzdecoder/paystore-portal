<?php

class PaymentController extends Database {

    public function payment_lists() {

        $query_payment_lists = $this->connection->prepare(

            "SELECT availed_packages.id,
                    availed_packages.client_id,
                    availed_packages.package_name,
                    availed_packages.package_price,
                    availed_packages.amount_paid,
                    availed_packages.created_at,
                    contracts.contract_id,
                    contracts.application_type,
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.term,
                    contracts.contract_status,
                    contracts.payment_status
            
            FROM availed_packages
            
            LEFT JOIN contracts ON availed_packages.contract_id = contracts.contract_id
            
            WHERE availed_packages.client_id = '".trim($_GET['client_id'], "'")."'"
            
        );
            
        $query_payment_lists->execute();
        
        $payment_lists = $query_payment_lists->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($payment_lists as $rows) {
        
            ?>
            
                <tr>
                    <td hidden><?php echo $rows['id']; ?></td>
                    <td><strong><?php echo "TRANSID-" . strtoupper(substr(md5($rows['contract_id']), 0, 5)) . '-' . date('Y', strtotime($rows['created_at'])); ?></strong></td>
                    <td>
                        <?php
            
                            if ($rows['payment_status'] == 0) {
            
                                ?><label class="text-info font-bold text-small">Pending</label><?php
            
                            } else if ($rows['payment_status'] == 1) {
            
                                ?><label class="text-success font-bold text-small">Received</label><?php
            
                            }
                        
                        ?>
                    </td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['package_price'], 2, '.', ',');?></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['amount_paid'], 2, '.', ',');?></td>
                    <td><?php echo date('F d, Y', strtotime($rows['created_at']));?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="proof_of_payment?client_id=<?php echo $rows['client_id']?>&contract_id=<?php echo $rows['contract_id']?>" class="dropdown-item text-info has-icon"><i class="fas fa-eye"></i> View Details</a>
                            </div>
                        </div>                        
                    </td>
                </tr>
                
            <?php
        
        }

    }

    public function payment_summary_lists(){

        $query_payment_lists = $this->connection->prepare(

            "SELECT availed_packages.id,
                    availed_packages.client_id,
                    availed_packages.package_name,
                    availed_packages.package_price,
                    availed_packages.amount_paid,
                    availed_packages.created_at,
                    contracts.contract_id,
                    contracts.application_type,
                    contracts.start_contract,
                    contracts.end_contract,
                    contracts.term,
                    contracts.contract_status,
                    contracts.payment_status
            
            FROM availed_packages
            
            LEFT JOIN contracts ON availed_packages.contract_id = contracts.contract_id
            
            WHERE availed_packages.client_id = '".trim($_GET['client_id'], "'")."'"
            
        );
            
        $query_payment_lists->execute();
        
        $payment_lists = $query_payment_lists->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($payment_lists as $rows) {
        
            ?>
            
                <tr>
                    <td hidden><?php echo $rows['id']; ?></td>
                    <td><strong><?php echo "TRANSID-" . strtoupper(substr(md5($rows['contract_id']), 0, 5)) . '-' . date('Y', strtotime($rows['created_at'])); ?></strong></td>
                    <td>

                        <?php

                            $query_proof_of_payment = $this->connection->prepare(
    
                                "SELECT clients.contract_id                              AS  contract_id,
                                        contracts.payment_status                       AS  payment_status,
                                        availed_packages.amount_paid                   AS  amount_paid,
                                        over_counter_transfers.reference_no            AS  reference_no,
                                        gcash_transfers.gcash_reference_no             AS  gcash_reference,
                                        paymaya_transfers.paymaya_reference_no         AS  paymaya_reference,
                                        paypal_transfers.paypal_reference_no           AS  paypal_reference,
                                        metro_bank_transfers.metrobank_reference_no    AS  metro_bank_reference,
                                        bdo_bank_transfers.bdo_reference_no            AS  bdo_reference,
                                        bpi_bank_transfers.bpi_reference_no            AS  bpi_reference,
                                        cebuana_transfers.control_no                   AS  cebuana_reference
                            
                                FROM clients
                                
                                LEFT JOIN availed_packages        ON  clients.contract_id = availed_packages.contract_id
                                LEFT JOIN contracts               ON  clients.contract_id = contracts.contract_id
                                LEFT JOIN over_counter_transfers  ON  clients.contract_id = over_counter_transfers.contract_id
                                LEFT JOIN gcash_transfers         ON  clients.contract_id = gcash_transfers.contract_id 
                                LEFT JOIN paymaya_transfers       ON  clients.contract_id = paymaya_transfers.contract_id
                                LEFT JOIN paypal_transfers        ON  clients.contract_id = paypal_transfers.contract_id 
                                LEFT JOIN metro_bank_transfers    ON  clients.contract_id = metro_bank_transfers.contract_id 
                                LEFT JOIN bdo_bank_transfers      ON  clients.contract_id = bdo_bank_transfers.contract_id 
                                LEFT JOIN bpi_bank_transfers      ON  clients.contract_id = bpi_bank_transfers.contract_id
                                LEFT JOIN cebuana_transfers       ON  clients.contract_id = cebuana_transfers.contract_id
                            
                                WHERE clients.contract_id                     = '" . $rows['contract_id'] . "'  &&
                                        availed_packages.contract_id          = '" . $rows['contract_id'] . "'  &&
                                        over_counter_transfers.contract_id    = '" . $rows['contract_id'] . "'  ||
                                        gcash_transfers.contract_id           = '" . $rows['contract_id'] . "'  ||
                                        paymaya_transfers.contract_id         = '" . $rows['contract_id'] . "'  ||
                                        paypal_transfers.contract_id          = '" . $rows['contract_id'] . "'  ||
                                        metro_bank_transfers.contract_id      = '" . $rows['contract_id'] . "'  ||
                                        bdo_bank_transfers.contract_id        = '" . $rows['contract_id'] . "'  ||
                                        bpi_bank_transfers.contract_id        = '" . $rows['contract_id'] . "'  ||
                                        cebuana_transfers.contract_id         = '" . $rows['contract_id'] . "'"
                            
                            );
                            
                            $query_proof_of_payment->execute();
                            
                            $proof_of_payment = $query_proof_of_payment->fetch(PDO::FETCH_ASSOC);
                    
                            if ($proof_of_payment['reference_no'] != "") {
                        
                                $query_reference_no = $this->connection->prepare("SELECT id, reference_no, created_at FROM over_counter_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                    
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    ?><img src="./public/img/logo.png" width="100px" class="img-fluid"/> &nbsp; <?php
                    
                                }
                    
                            } 
                            
                            if ($proof_of_payment['gcash_reference'] != "") {
                    
                                $query_reference_no = $this->connection->prepare("SELECT id, gcash_reference_no, created_at FROM gcash_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['gcash_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['paymaya_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, paymaya_reference_no, created_at FROM paymaya_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['paymaya_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['paypal_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, paypal_reference_no, created_at FROM paypal_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['paypal_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['metro_bank_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, metrobank_reference_no, created_at FROM metro_bank_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['metrobank_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['bdo_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, bdo_reference_no, created_at FROM bdo_bank_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['bdo_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['bpi_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, bpi_reference_no, created_at FROM bpi_bank_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['bpi_reference_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                    
                            if ($proof_of_payment['cebuana_reference'] != "") {
                            
                                $query_reference_no = $this->connection->prepare("SELECT id, control_no, created_at FROM cebuana_transfers WHERE contract_id = '" . $rows['contract_id'] . "' ORDER BY id DESC");
                    
                                $query_reference_no->execute();
                            
                                while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                                    
                                    $string_separator = substr_replace($reference_no['control_no'], "", -2);

                                    $string_separator = explode("," , $string_separator);

                                    foreach ($string_separator AS $str) {

                                        echo "<li>" . $str . "</li>";

                                    }
                            
                                }
                            
                            }
                            
                        ?>                

                    </td>
                    <td>
                        <?php
            
                            if ($rows['payment_status'] == 0) {
            
                                ?><label class="text-info font-bold text-small">Pending</label><?php
            
                            } else if ($rows['payment_status'] == 1) {
            
                                ?><label class="text-success font-bold text-small">Received</label><?php
            
                            }
                        
                        ?>
                    </td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['package_price'], 2, '.', ',');?></td>
                    <td><strong>&#8369;</strong> <?php echo number_format($rows['amount_paid'], 2, '.', ',');?></td>
                </tr>
                
            <?php
        
        }
        

    }

    public function invoice() {

        $query_proof_of_payments_lists = $this->connection->prepare(
                                                    
            "SELECT clients.name_of_franchisee,
                    clients.permanent_address,
                    payment_slips.contract_id,
                    payment_slips.client_id,
                    payment_slips.payment_slip,
                    payment_slips.created_at,
                    availed_packages.amount_paid,
                    availed_packages.package_price,
                    contracts.date_time_application,
                    contracts.contract_status,
                    contracts.payment_status
            
            FROM payment_slips

            INNER JOIN clients ON payment_slips.contract_id = clients.contract_id

            INNER JOIN contracts ON payment_slips.contract_id = contracts.contract_id

            INNER JOIN availed_packages ON payment_slips.contract_id = availed_packages.contract_id
            
            WHERE payment_slips.contract_id = '".trim($_GET['contract_id'], "'")."'"

        );

        $query_proof_of_payments_lists->execute();

        $get_data_count = $query_proof_of_payments_lists->rowCount();

        if ($get_data_count == 0) {

            ?><script>window.location.href="clients"</script><?php

        }

        $payment_details = $query_proof_of_payments_lists->fetch(PDO::FETCH_ASSOC);

        $user_role = array(
    
            0 => 'Admin (Main)',
            1 => 'Admin (Documentation)',
            2 => 'Admin (Login Credential)',
            3 => 'Credit & Control',
    
        );

        ?>
        
        <form method="POST" id="form_payment_details">
            <div class="form-group col-md-12" hidden>
                <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control" name="user_id" id="user_id"/>
                <input type="text" value="<?php echo $user_role[$_SESSION['role']]?>" class="form-control" name="role" id="role"/>
                <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control" name="name" id="name"/>
                <input type="text" value="<?php echo $payment_details['client_id']?>" class="form-control" name="client_id" id="client_id"/>
                <input type="text" value="<?php echo $payment_details['name_of_franchisee']?>" class="form-control" name="name_of_franchisee" id="name_of_franchisee"/>
            </div>
            <div class="invoice-print">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="invoice-title">
                            <h2>Invoice</h2>
                            <div class="invoice-number"><?php echo "TRANSID-" . strtoupper(substr(md5($payment_details['contract_id']), 0, 5)) . '-' . date('Y', strtotime($payment_details['created_at'])); ?></div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-9">
                                <address>
                                    <strong>Order To:</strong><br>
                                    <strong>Paystore Business Center</strong><br>
                                    contact.paystore@gmail.com <br/><br/>
                                    Doña Marilou Bldg, Alexander St. <br/>
                                    Poblacion Urdaneta City <br/>
                                    Pangasinan
                                </address>
                            </div>
                            <div class="col-md-3 text-md-right" style="word-wrap: break-word">
                                <address>
                                    <strong>Order By:</strong><br>
                                    <strong><?php echo $payment_details['name_of_franchisee']; ?></strong> <br>
                                    <?php echo $payment_details['permanent_address']; ?><br>
                                </address>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                            <address>
                                <strong>Payment Method:</strong><br>
                                <div class="images mt-2 mb-2">
                                    <?php $this->payment_method(); ?>
                                </div>
                            </address>
                            </div>
                            <div class="col-md-6 text-md-right">
                            <address>
                                <strong>Application Date:</strong><br>
                                <?php echo date('F d, Y', strtotime($payment_details['date_time_application'])); ?><br>
                                <?php echo date('h:i:s a', strtotime($payment_details['date_time_application'])); ?>
                            </address>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-12">
                        <div class="section-title">Order Summary</div>
                        <p class="section-lead">All items here cannot be deleted.</p>
                        <div class="table-responsive">
                            <table class="table table-hover table-md">
                                <thead>
                                    <tr>
                                        <th hidden>ID</th>
                                        <th>Transacion ID</th>
                                        <th>Reference No's</th>
                                        <th>Payment Status</th>
                                        <th>Package Price</th>
                                        <th>Amount Paid</th>
                                    </tr>
                                </thead>
                                <tbody><?php $this->payment_summary_lists(); ?></tbody>
                            </table>
                        </div>
                        <div class="row mt-4">
                            <div class="col-lg-8">
                            <div class="section-title">Payment Method</div>
                            <p class="section-lead">The payment method that we provide is to make it easier for you to pay
                                invoices.</p>
                            <div class="images">
                                <img src="./public/img/logo.png" width="100px" class="img-fluid"/> &nbsp; &nbsp;
                                <img src="./public/img/logos/gcash.png" width="40px" class="img-fluid"/> &nbsp; &nbsp;
                                <img src="./public/img/logos/paymaya.png" width="100px" class="img-fluid"/> &nbsp; &nbsp;
                                <img src="./public/img/logos/paypal.png" width="80px" class="img-fluid"/> &nbsp; &nbsp;
                                <img src="./public/img/logos/bdo.png" width="70px" class="img-fluid"/> &nbsp; &nbsp;
                                <img src="./public/img/logos/cebuana.png" width="80px"/> &nbsp; &nbsp;
                            </div>
                            </div>
                            <div class="col-lg-4 text-right">
                                <div class="invoice-detail-item">
                                    <div class="invoice-detail-name">Subtotal</div>
                                    <div class="invoice-detail-value">&#8369; <?php echo number_format($payment_details['package_price'], 2, '.', ',');?></div>
                                </div>
                                <div class="invoice-detail-item">
                                    <div class="invoice-detail-name">Shipping</div>
                                    <div class="invoice-detail-value">&#8369; <?php echo number_format(0, 2, '.', ',');?></div>
                                </div>
                                <hr class="mt-2 mb-2">
                                <div class="invoice-detail-item">
                                    <div class="invoice-detail-name">Total</div>
                                    <div class="invoice-detail-value invoice-detail-value-lg">&#8369; <?php echo number_format($payment_details['amount_paid'], 2, '.', ',');?></div>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="section-title">Proof of Payment</div>
                                <table class="table table-hover table-md">
                                    <thead>
                                        <tr>
                                            <th hidden>ID</th>
                                            <th>Payment Slip</th>
                                            <th>Payment Status</th>
                                            <th class="text-right">Date Paid</th>
                                        </tr>                                
                                    </thead>
                                    <tbody>
                                        <?php

                                            $query_payment_slips = $this->connection->prepare(
                                                            
                                                "SELECT payment_slips.id,
                                                        payment_slips.contract_id,
                                                        payment_slips.payment_slip,
                                                        payment_slips.created_at,
                                                        contracts.payment_status
                                                
                                                FROM payment_slips 

                                                LEFT JOIN contracts ON payment_slips.contract_id = contracts.contract_id
                                                                    
                                                WHERE payment_slips.client_id = '".trim($_GET['client_id'], "'")."'"

                                            );

                                            $query_payment_slips->execute();

                                            $payment_slips = $query_payment_slips->fetchAll(PDO::FETCH_ASSOC);

                                            foreach ($payment_slips as $rows) {

                                                ?>                                    
                                                    <tr>
                                                        <td hidden></td>
                                                        <td>
                                                            <div class="gallery gallery-fw" data-item-height="100">
                                                                <div class="gallery-item" data-image="./public/img/payment-slips/<?php echo $rows['payment_slip']; ?>" data-title="<?php echo $rows['payment_slip']; ?>" data-featherlight-close-on-click="false"></div>
                                                            </div>
                                                        </td>
                                                        <td>
                                                            <?php
                
                                                                if ($rows['payment_status'] == 0) {

                                                                    ?><label class="text-info font-bold text-small">Pending</label><?php

                                                                } else if ($rows['payment_status'] == 1) {

                                                                    ?><label class="text-success font-bold text-small">Received</label><?php

                                                                }
                                                            
                                                            ?>
                                                        </td>
                                                        <td class="text-right"><?php echo date('F d, Y', strtotime($rows['created_at'])) ?><br/><small><?php echo date('h:i:s a', strtotime($rows['created_at'])) ?></small></td>
                                                    </tr>
                                                <?php

                                            }
                                        
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <hr/>
                        <div class="text-md-right buttons">
                            <input type="text" class="form-control" name="confirm_payment" id="confirm_payment" hidden/>
                            <input type="text" value="<?php echo $payment_details['contract_id']; ?>" class="form-control" name="contract_id" id="contract_id" hidden/>
                            <div class="float-lg-left mb-lg-0 mb-3">
                                <?php

                                    if ($payment_details['payment_status'] == 0) {

                                        ?><button type="button" class="btn btn-primary btn-icon icon-left" id="btn_confirm_payment"><i class="fas fa-check"></i> Confirm Payment</button><?php

                                    }

                                    if ($payment_details['payment_status'] == 1) {

                                        ?><button type="button" class="btn btn-danger btn-icon icon-left" id="cancel_payment"><i class="fas fa-times"></i> Cancel Payment</button><?php

                                    }
                                
                                ?>                                
                                <a href="view-client?contract_id=<?php echo $_GET['contract_id']?>&client_id=<?php echo $_GET['client_id']?>" class="btn btn-dark btn-icon icon-left"><i class="fas fa-reply"></i> Back</a>
                            </div>
                            <button type="button" class="btn btn-warning btn-icon icon-left" id="print_invoice"><i class="fas fa-print"></i> Print</button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
        <?php

    }

    public function payment_method(){

        $query_payment_details = $this->connection->prepare(
    
            "SELECT clients.client_id                              AS  client_id,
                    contracts.payment_status                       AS  payment_status,
                    availed_packages.amount_paid                   AS  amount_paid,
                    over_counter_transfers.reference_no            AS  reference_no,
                    gcash_transfers.gcash_reference_no             AS  gcash_reference,
                    paymaya_transfers.paymaya_reference_no         AS  paymaya_reference,
                    paypal_transfers.paypal_reference_no           AS  paypal_reference,
                    metro_bank_transfers.metrobank_reference_no    AS  metro_bank_reference,
                    bdo_bank_transfers.bdo_reference_no            AS  bdo_reference,
                    bpi_bank_transfers.bpi_reference_no            AS  bpi_reference,
                    cebuana_transfers.control_no                   AS  cebuana_reference
        
            FROM clients
            
            LEFT JOIN availed_packages        ON  clients.client_id = availed_packages.client_id
            LEFT JOIN contracts               ON  clients.client_id = contracts.client_id
            LEFT JOIN over_counter_transfers  ON  clients.client_id = over_counter_transfers.client_id
            LEFT JOIN gcash_transfers         ON  clients.client_id = gcash_transfers.client_id 
            LEFT JOIN paymaya_transfers       ON  clients.client_id = paymaya_transfers.client_id
            LEFT JOIN paypal_transfers        ON  clients.client_id = paypal_transfers.client_id 
            LEFT JOIN metro_bank_transfers    ON  clients.client_id = metro_bank_transfers.client_id 
            LEFT JOIN bdo_bank_transfers      ON  clients.client_id = bdo_bank_transfers.client_id 
            LEFT JOIN bpi_bank_transfers      ON  clients.client_id = bpi_bank_transfers.client_id
            LEFT JOIN cebuana_transfers       ON  clients.client_id = cebuana_transfers.client_id
        
            WHERE clients.client_id                     = '".trim($_GET['client_id'], "'")."'  &&
                    availed_packages.client_id          = '".trim($_GET['client_id'], "'")."'  &&
                    over_counter_transfers.client_id    = '".trim($_GET['client_id'], "'")."'  ||
                    gcash_transfers.client_id           = '".trim($_GET['client_id'], "'")."'  ||
                    paymaya_transfers.client_id         = '".trim($_GET['client_id'], "'")."'  ||
                    paypal_transfers.client_id          = '".trim($_GET['client_id'], "'")."'  ||
                    metro_bank_transfers.client_id      = '".trim($_GET['client_id'], "'")."'  ||
                    bdo_bank_transfers.client_id        = '".trim($_GET['client_id'], "'")."'  ||
                    bpi_bank_transfers.client_id        = '".trim($_GET['client_id'], "'")."'  ||
                    cebuana_transfers.client_id         = '".trim($_GET['client_id'], "'")."'"
        
        );
        
        $query_payment_details->execute();
        
        $payment_details = $query_payment_details->fetch(PDO::FETCH_ASSOC);

        if ($payment_details['reference_no'] != "") {
    
            $query_reference_no = $this->connection->prepare("SELECT id, reference_no, created_at FROM over_counter_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();

            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logo.png" width="100px" class="img-fluid"/> &nbsp; <?php

            }

        } 
        
        if ($payment_details['gcash_reference'] != "") {

            $query_reference_no = $this->connection->prepare("SELECT id, gcash_reference_no, created_at FROM gcash_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/gcash.png" width="40px" class="img-fluid"/> &nbsp; <?php
        
            }
        
        }

        if ($payment_details['paymaya_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, paymaya_reference_no, created_at FROM paymaya_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/paymaya.png" width="100px" class="img-fluid"/> &nbsp; <?php
        
            }
        
        }

        if ($payment_details['paypal_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, paypal_reference_no, created_at FROM paypal_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/paypal.png" width="100px" class="img-fluid"/> &nbsp; <?php
        
            }
        
        }

        if ($payment_details['metro_bank_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, metrobank_reference_no, created_at FROM metro_bank_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/paypal.png" width="70px" class="img-fluid"/>  &nbsp; <?php
        
            }
        
        }

        if ($payment_details['bdo_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, bdo_reference_no, created_at FROM bdo_bank_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/metrobank.png" width="120px" class="img-fluid"/> &nbsp; <?php
        
            }
        
        }

        if ($payment_details['bpi_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, bpi_reference_no, created_at FROM bpi_bank_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/bdo.png" width="70px" class="img-fluid"/> &nbsp; <?php
        
            }
        
        }

        if ($payment_details['cebuana_reference'] != "") {
        
            $query_reference_no = $this->connection->prepare("SELECT id, control_no, created_at FROM cebuana_transfers WHERE client_id = '".trim($_GET['client_id'], "'")."' ORDER BY id DESC");

            $query_reference_no->execute();
        
            while($reference_no = $query_reference_no->fetch(PDO::FETCH_ASSOC)){
                
                ?><img src="./public/img/logos/cebuana.png" width="80px"/> &nbsp; <?php
        
            }
        
        }

    }

}

$payments = new PaymentController();

?>