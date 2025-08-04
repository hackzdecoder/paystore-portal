<?php $JSVersion = '4.8.24'; ?>


<!-- ======= JS Components ======= -->

<script src="public/bundles/app.min.js?rs=<?php echo $JSVersion ?>"></script>
<script src="public/bundles/chocolat/dist/js/jquery.chocolat.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/sweetalert/sweetalert.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/izitoast/js/iziToast.min.js?rs=<?php echo $JSVersion; ?>"></script>


<!-- ======= JS Datatable ======= -->

<script src="public/bundles/datatables/datatables.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/dataTables.buttons.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/buttons.flash.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/buttons.print.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/buttons.colVis.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/jszip.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/pdfmake.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/datatables/export-tables/vfs_fonts.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/js/datatables.js?rs=<?php echo $JSVersion; ?>"></script>

<!-- ======= JQuery UI ======= -->

<script src="public/bundles/jquery-ui/dist/jquery-ui.min.js?rs=<?php echo $JSVersion; ?>"></script>


<!-- ======= JQuery Validation ======= -->

<script src="public/bundles/jquery-validation/dist/jquery.validate.min.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="public/bundles/jquery-validation/dist/additional-methods.min.js?rs=<?php echo $JSVersion; ?>"></script>


<!-- ======= JS Custom ======= -->

<script src="public/bundles/scripts.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/app.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/client.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/contract.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/expenses.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/request-cancellation.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/suppliers.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/inventory.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/transactions.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/user.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/reset-account.js?rs=<?php echo $JSVersion; ?>"></script>
<script src="resources/custom.js?rs=<?php echo $JSVersion; ?>"></script>

<?php

    if (isset($_SESSION['user_id'])) {

        if ($_SESSION['role'] == 1) {

            ?>
                <script src="public/bundles/dropzonejs/min/dropzone.min.js?rs=<?php echo $JSVersion; ?>"></script>
                <script src="resources/authorize_personnel.js?rs=<?php echo $JSVersion; ?>"></script>
            <?php
    
        }

    }

?>