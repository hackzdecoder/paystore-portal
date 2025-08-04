<?php

class RefundRequestController extends Database {

    public function request_lists() {

        $query_request_lists = $this->connection->prepare(
            
            "SELECT id,
                    request_form_id,
                    response_id,
                    request_id,
                    reference_no,
                    refund_amount,
                    date_process

            FROM request_for_cancellations
            
            ORDER BY date_process DESC"

        );

        $query_request_lists->execute();

        $request_lists = $query_request_lists->fetchAll(PDO::FETCH_ASSOC);

        foreach ($request_lists as $rows) {

            ?>

                <tr>
                    <td hidden><?php echo $rows['id'] ?></td>
                    <td><?php echo $rows['response_id'] ?></td>
                    <td><?php echo $rows['request_id']?></td>
                    <td><?php echo $rows['reference_no']?></td>
                    <td><strong><?php echo date('F d, Y', strtotime($rows['date_process']))?></strong></td>
                    <td><strong>&#8369 <?php echo number_format($rows['refund_amount'], 2, '.', ',')?></strong></td>
                    <td>
                        <div class="dropdown d-inline">
                            <button class="btn btn-primary btn-sm dropdown-toggle" type="button" id="dropdownMenuButton2" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <i class="fas fa-cog"></i>
                            </button>
                            <div class="dropdown-menu" x-placement="bottom-start" style="position: absolute; transform: translate3d(0px, 28px, 0px); top: 0px; left: 0px; will-change: transform;">
                                <a href="javascript:void(0);" class="dropdown-item text-success has-icon view-edit-request-details" id="<?php echo $rows['request_form_id']?>"><i class="fas fa-edit"></i> View / Edit Details</a>
                                <a href="javascript:void(0);" class="dropdown-item text-danger has-icon delete-request-details" id="<?php echo $rows['request_form_id']?>"><i class="fas fa-trash"></i> Delete</a>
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
                <td class="font-bold text-right">Total : </td>
                <td class="font-bold">&#8369 <?php echo $this->total_amount_request_cancellations(); ?></td>
                <td></td>
            </tr>
        <?php

    }

    public function total_amount_request_cancellations(){

        $query_request_lists = $this->connection->prepare(
            
            "SELECT SUM(refund_amount) AS overall_amount FROM request_for_cancellations"

        );

        $query_request_lists->execute();

        $request_lists = $query_request_lists->fetch(PDO::FETCH_ASSOC);

        echo number_format($request_lists['overall_amount'], 2, '.',',');

    }

    public function modal_refund_request() {

        ?>

            <!-- ======= Modal Refund & Cancellation Request ======= -->

                <form method="POST" id="form_request_cancellation">
                    <div class="modal fade" id="modal_view_edit_expenses" tabindex="-1" role="dialog" aria-labelledby="formModal" aria-hidden="true">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="formModal">Request Form</h5>
                                </div>
                                <div class="modal-body">
                                    <div class="row">                                
                                        <div class="form-group col-md-12" hidden>
                                            <input type="text" value="<?php echo $_SESSION['user_id']?>" class="form-control bg-transparent" name="user_id" id="user_id"/>
                                            <input type="text" value="<?php echo $_SESSION['role']?>" class="form-control bg-transparent" name="role" id="role"/>
                                            <input type="text" value="<?php echo $_SESSION['name']?>" class="form-control bg-transparent" name="name" id="name"/>
                                            <input type="text" name="request_form_id" id="request_form_id" class="form-control bg-transparent"/>
                                            <input type="text" name="request_cancellation_form" id="request_cancellation_form" class="form-control bg-transparent"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Requested By</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="requested_by"></label>
                                            <input type="text" class="form-control bg-transparent" name="requested_by" id="requested_by" placeholder="Requested By"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Response ID</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="response_id"></label>
                                            <input type="text" class="form-control bg-transparent" name="response_id" id="response_id" placeholder="Response ID"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Request ID</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="request_id"></label>
                                            <input type="text" class="form-control bg-transparent" name="request_id" id="request_id" placeholder="Request ID"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Reference No.</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="reference_no"></label>
                                            <input type="text" class="form-control bg-transparent" name="reference_no" id="reference_no" placeholder="Reference No"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Refund Amount</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="refund_amount"></label>
                                            <input type="number" class="form-control bg-transparent" name="refund_amount" id="refund_amount" placeholder="0.00"/>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Remarks</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="request_remarks"></label>
                                            <textarea class="form-control bg-transparent" style="height:100px" name="request_remarks" id="request_remarks" placeholder="Remarks"></textarea>
                                        </div>
                                        <div class="form-group col-md-12">
                                            <label>Date Process</label> <span class="text-danger">*</span>
                                            <label class="text-sm text-danger error" for="date_process"></label>
                                            <input type="date" class="form-control bg-transparent" name="date_process" value="<?php echo date('Y-m-d')?>" id="date_process" placeholder="Reference No"/>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">

                                    <?php

                                        if ($_SESSION['role'] == 3) {

                                            ?>
                                                <button type="submit" class="btn btn-md btn-success" id="save-request"><i class="fas fa-check"></i> Save</button>
                                                <button type="submit" class="btn btn-md btn-success" id="update-request"><i class="fas fa-check"></i> Update</button>
                                            <?php

                                        }                        

                                    ?>

                                    <button type="button" class="btn btn-md btn-dark" id="btn_cancel"><i class="fas fa-times"></i> Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>

            <!-- ======= End Modal Refund & Cancellation Request ======= -->

        <?php

    }
    
}

$refund_request = new RefundRequestController();

?>