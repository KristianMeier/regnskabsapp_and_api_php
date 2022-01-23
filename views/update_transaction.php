<?php
include_once "templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

$database = new Database();
$connected_database = $database->connect_to_database();

$id = $_GET['id'];

$transaction = new Transaction($connected_database);
$transaction->id = $id;
$transaction->read_transaction_to_be_updated();

if ($_POST){

    $transaction->description = $_POST['description'];
    $transaction->amount = $_POST['amount'];

    $transaction->update_transaction();

    header("Location: frontpage.php");

}

echo "

<a href='frontpage.php' class='btn btn-primary btn-sm'> Frontpage </a>

<br><br>

<form action='update_transaction.php?id=$id' method='post'>
    <table class='table table-bordered'>
        <thead class='table-dark'>
        <tr>
            <td>Field</td>
            <td>Value</td>
        </tr>
        </thead>
        <tbody>
        <tr>
            <td>description</td>
            <td><input type='text' name='description' value='$transaction->description' class='form-control' required></td>
        </tr>
        <tr>
            <td>amount</td>
            <td><input type='number' name='amount' value='$transaction->amount' class='form-control' required></td>
        </tr>
        <tr>
            <td></td>
            <td> <button type='submit' class='btn btn-success btn-sm'> Update Transaction </button> </td>
        </tr>
        </tbody>
    </table>
</form>

";


