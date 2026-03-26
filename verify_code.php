<?php
session_start();

if(isset($_POST['code'])){

    $code = $_POST['code'];

    if($code == $_SESSION['code']){
        echo "success";
    } else {
        echo "error";
    }
}
?>