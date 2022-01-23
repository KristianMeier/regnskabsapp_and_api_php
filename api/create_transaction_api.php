<?php
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

header("Content-type: application/json; charset=utf-8");

$database = new Database();
$connected_database = $database->connect_to_database();

$transaction = new Transaction($connected_database);

$received_data = json_decode(file_get_contents("php://input"));

if (!empty($received_data->description)&&!empty($received_data->amount)) {

    $transaction->description = $received_data->description;
    $transaction->amount = $received_data->amount;

    $transaction->create_transaction();

    http_response_code(201);

    echo json_encode("Transaction successfully created.");
}

else{

    http_response_code(400);

    echo json_encode("Unable to create transaction. Please see documentation: https://regnskabsapp.herokuapp.com/api/documentation.php");

}
