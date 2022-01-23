<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

if ($_GET) {

    $database = new Database();
    $connected_database = $database->connect_to_database();

    $transaction = new Transaction($connected_database);

    $transaction->id = $_GET['id'];

    $transaction->delete_transaction();

    header("Location: frontpage.php");
}

