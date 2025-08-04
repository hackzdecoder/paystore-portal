<?php 

if (isset($_SESSION['user_id'])) {

    ?>
        <footer class="main-footer">
            <div class="footer-left">
                <a href="../index.php" target="_blank">Paystore Business Center &copy <?php echo date('Y')?></a></a>
            </div>
            <div class="footer-right">
            </div>
        </footer>
    <?php

}

include('libraries/script.php'); 

?>
