<?php
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

header("Content-type: application/json; charset=utf-8");

$database = new Database();
$connected_database = $database->connect_to_database();

$transaction = new Transaction($connected_database);

$received_data = json_decode(file_get_contents("php://input"));

if (!empty($received_data->description)&&!empty($received_data->amount)){

    $transaction->description = $received_data->description;
    $transaction->amount = $received_data->amount;

    $transaction->create_transaction();

    // http resonse code
    // Greate Succes

}
else{

    //http sdfs
    //check out our documentation for examples.

}
