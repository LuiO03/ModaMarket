<?php
session_start();
session_destroy();
error_reporting(0);
$varsesion=$_SESSION['user'];
if($varsesion== null || $varsesion=''){
    echo "No tiene Autorización...";
    die();
}

header('Location:index.php');

