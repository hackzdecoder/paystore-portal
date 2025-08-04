<?php

class ExpensesController extends Database {

    public function expenses_lists(){

        $query_expenses_lists = $this->connection->prepare(
            
            "SELECT id,
                    tin_no,
                    invoice_no,
                    type_expense,
                    quantity, 
                    amount,
                    total_amount, 
                    requested_by, 
                    date_expense,
                    created_at, 
                    updated_at 
                    
            FROM expenses 
            
            ORDER BY date_expense DESC"

        );

        $query_expenses_lists->execute();

        $expenses_lists = $query_expenses_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($expenses_lists as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id'] ?></td>
                    <td>
                        <?php 

                            if ($rows['invoice_no'] != NULL) {

                                echo $rows['invoice_no'];

                            } else if($rows['tin_no'] != NULL){

                                echo $rows['tin_no'];

                            }
                        
                        ?>
                    </td>
                    <td>
                        <?php 
                            
                            if ($rows['type_expense'] == 1) {

                                echo 'Voucher';
                                

                            } else if ($rows['type_expense'] == 2) {

                                echo 'Tax Reciept';
                                

                            }


                        ?>
                    </td>
                    <td><strong><?php echo $rows['requested_by']?></strong></td>
                    <td><?php echo date('F d, Y', strtotime($rows['date_expense'])); ?></td>
                    <td><?php echo $rows['quantity']?></td>
                    <td><strong class="font-bold">&#8369;</strong> <?php echo number_format($rows['amount'], 2, '.', ',');?></td>
                    <td><strong class="font-bold">&#8369;</strong> <?php echo number_format($rows['total_amount'], 2, '.', ',');?></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"> </i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0);" class="dropdown-item text-info has-icon view-expenses-details" id="<?php echo $rows['invoice_no'] . $rows['tin_no']; ?>"><i class="fas fa-eye"></i> View Details</a>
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
                <td></td>                 
                <td class="text-right"><strong>Total Amount</strong></td>
                <td><strong>&#8369;</strong> <?php echo number_format($this->total_expenses(), 2, '.', ',') ?></td>
                <td></td>
            </tr>
            
        <?php

    }

    public function total_expenses(){

        $query_expenses_total = $this->connection->prepare(
            
            "SELECT SUM(total_amount) AS total_expenses FROM expenses"

        );

        $query_expenses_total->execute();

        $expenses_lists = $query_expenses_total->fetch(PDO::FETCH_ASSOC);

        return $expenses_lists['total_expenses'];

    }

    public function modal_view_expenses(){

        ?>
        
            <!-- ======= Modal View Expenses ======= -->

                <div class="modal fade" id="modal_view_expenses" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="formModal">View Details</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="form-group col-md-12">
                                        <label>Type Of Expenses </label>
                                        <input type="text" class="form-control bg-transparent" name="type_expense" id="type_expense" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12" id="invcNo">
                                        <label>Invoice No.</label>
                                        <input type="text" class="form-control bg-transparent" name="invoice_no" id="invoice_no" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12" id="tinNo">
                                        <label>Tin No. </label>
                                        <input type="text" class="form-control bg-transparent" name="receipt_tin_no" id="receipt_tin_no" placeHolder="Tin No." readOnly/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Description </label>
                                        <textarea class="form-control bg-transparent" style="height:100px" name="description" id="description" placeHolder="Description" readOnly></textarea>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Quantity </label>
                                        <input type="number" class="form-control bg-transparent" name="expense_quantity" id="expense_quantity" placeHolder="Quantity" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Amount </label>
                                        <input type="number" class="form-control bg-transparent" name="expense_amount" id="expense_amount" placeHolder="0.00" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Total Amount </label>
                                        <input type="number" class="form-control bg-transparent" name="expense_total_amount" id="expense_total_amount" placeHolder="0.00" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Requested By </label>
                                        <input type="text" class="form-control bg-transparent" name="requested_by" id="requested_by" placeHolder="Requested By" readOnly/>
                                    </div>
                                    <div class="form-group col-md-12">
                                        <label>Date Expense </label>
                                        <input type="date" class="form-control bg-transparent" name="date_expense" id="date_expense" readOnly/>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-md btn-dark" data-dismiss="modal"><i class="fas fa-times"></i> Close</button>
                            </div>
                        </div>
                    </div>
                </div>

            <!-- ======= End Modal View Expenses ======= -->

        <?php

    }
    
}

$expenses = new ExpensesController();

?>