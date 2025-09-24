<!-- Code para sa logout tangina bala kayo jan  -->
 <?php
 
    session_unset();
    session_destroy();
    header ("enroll/index.php");
 ?>