<?php
session_start();

if(isset($_POST['email'])){

    $email = $_POST['email'];

    // Générer un code aléatoire
    $code = rand(100000, 999999);

    $_SESSION['code'] = $code;
    $_SESSION['email'] = $email;

    $subject = "Votre code de vérification";
    $message = "Votre code est : " . $code;
    $headers = "From: no-reply@monsite.com";

    if(mail($email, $subject, $message, $headers)){
        echo "success";
    } else {
        echo "Erreur envoi email";
    }
}
?>