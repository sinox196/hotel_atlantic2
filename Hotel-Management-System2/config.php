<?php

$server = "localhost";
$username = "bluebird_user";
$password = "password";
$database = "bluebirdhotel";

$conn = mysqli_connect($server,$username,$password,$database);

if(!$conn){
    // Update the die message to French
    die("<script>alert('Échec de la connexion à la base de données.')</script>");
}
// else{
//     echo "<script>alert('connection successfully.')</script>";
// }

// Start language logic: Set default language if not set
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'fr'; // Default to French
}
?>