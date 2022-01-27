<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

$database = new Database();
$connected_database = $database->connect_to_database();

$transaction = new Transaction($connected_database);
$all_transactions = $transaction->read_and_return_all_transactions();

echo "
<a href='create_transaction.php' class='btn btn-success btn-sm'> Create Transaction </a>
<a href='trial_balance.php' class='btn btn-primary btn-sm'> Trial Balance </a>
<a href='../api/documentation.php' class='btn btn-primary btn-sm'> API Documentation </a>

<br><br>

<table class='table table-bordered text-center'>
    <thead class='table-dark'>
    <tr>
        <td>description</td>
        <td>price</td>
        <td>what to do?</td>
    </tr>
    </thead>
    <tbody>
    ";


while ($one_row_of_data = $all_transactions->fetch(PDO::FETCH_ASSOC)){
    extract($one_row_of_data);
        echo "
        <tr>
            <td>$description</td>
            <td>$amount</td>
            <td>
                <a href='update_transaction.php?id=$id' class='btn btn-primary btn-sm'>edit</a>
                <a href='delete_transaction.php?id=$id' class='btn btn-danger btn-sm'>delete</a>
            </td>
        </tr>
        ";
}
