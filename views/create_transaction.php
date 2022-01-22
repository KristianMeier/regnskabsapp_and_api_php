<?php
include_once "../views/templates/header.php";
include_once "../models/Database.php";
include_once "../controllers/Transactions.php";

if($_POST){

    $database = new Database();
    $connected_databse = $database->connect_to_database();

    $transaction = new Transactions($connected_databse);

    $transaction->description = $_POST['description'];
    $transaction->amount = $_POST['amount'];

    $transaction->create_transaction();
    $transaction->save_attached_file_with_transaction();

}

?>

<a href="frontpage.php" class="btn btn-primary btn sm">Frontpage</a>

<br><br>

<form action="create_transaction.php" method="post" enctype="multipart/form-data">

    <table class="table table-bordered">
        <thead class="table-dark">
        <tr>
            <td>Field</td>
            <td>Value</td>
        </tr>
        </thead>
        <tr>
            <td>description</td>
            <td><input type="text" name="description" class="form-control" required></td>
        </tr>
        <tr>
            <td>amount</td>
            <td><input type="number" name="amount" class="form-control" required></td>
        </tr>
        <tr>
            <td>attachment</td>
            <td><input type="file" name="file_attached_to_transaction"</td>
        </tr>
        <tr>
            <td></td>
            <td> <button type="submit" class="btn btn-success btn-sm"> Create </button> </td>
        </tr>
    </table>
</form>
    <br>
<?php

if($_POST){

    echo "Transaction created successfully";

}

