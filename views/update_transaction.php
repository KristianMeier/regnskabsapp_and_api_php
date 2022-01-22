<?php
include_once "templates/header.php";
?>

<a href='frontpage.php' class='btn btn-primary btn-sm'> Frontpage </a>

<br><br>

<form action='' method='post'>
	<table class='table table-bordered'>
        <thead class="table-dark">
            <tr>
                <td>Field</td>
                <td>Value</td>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>description</td>
                <td><input type='text' name='description' value='' class='form-control' required></td>
            </tr>
            <tr>
                <td>amount</td>
                <td><input type='number' name='amount' value='' class='form-control' required></td>
            </tr>
            <tr>
                <td></td>
                <td> <button type="submit" class="btn btn-success btn-sm"> Update Transaction </button> </td>
            </tr>
        </tbody>
	</table>
</form>
