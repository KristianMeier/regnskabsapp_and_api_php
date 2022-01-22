<?php
include_once "../views/templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";


echo "<a href='frontpage.php' class='btn btn-primary btn-sm'> Frontpage </a><br>";
if($_GET){

    $database = new Database();
    $connected_databse = $database->connect_to_database();

    $transaction = new Transactions($connected_databse);

    $transaction->description = $_GET['id'];

    $transaction->delete_transaction();
}

echo "Transaction Deleted.";



