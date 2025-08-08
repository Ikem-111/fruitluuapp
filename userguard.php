<?php
    if(!isset($_SESSION['custonline'])){
        $_SESSION['custerror'] = "You must be logged in to view this page";
        header("location:login.php");
        exit;
    }

?>