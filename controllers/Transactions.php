<?php

class Transaction{

    public string $description;
    public string $amount;
    public object $database_handler;
    public string $id;

    public function __construct($random_word_to_constructor){

        $this->database_handler = $random_word_to_constructor;

    }

    function create_transaction(){

        $sql_query = "INSERT INTO regnskabs_db SET description = \"$this->description\", amount = \"$this->amount\"";

        $this->database_handler->exec($sql_query);

    }

    function save_attached_file_with_transaction(){


        $target_dir = "../attachments/  ";
        $target_file = $target_dir . basename($_FILES["file_attached_to_transaction"]["name"]);
        move_uploaded_file($_FILES["file_attached_to_transaction"]["tmp_name"], $target_file);

    }

    function delete_transaction(){

        $sql_query = "DELETE FROM regnskabs_db WHERE id = $this->id";

        $this->database_handler->exec($sql_query);

    }

    function read_and_return_all_transactions(){

        $sql_query = "SELECT * FROM regnskabs_db";

        return $this->database_handler->query($sql_query);

    }

    function read_transaction_to_be_updated(){

        $sql_query = "SELECT * FROM regnskabs_db WHERE id=$this->id";

        $transaction_to_be_updated=$this->database_handler->query($sql_query)->fetch();

        $this->id = $transaction_to_be_updated['id'];
        $this->description = $transaction_to_be_updated['description'];
        $this->amount = $transaction_to_be_updated['amount'];

    }

    function update_transaction(){

        $sql_query = "UPDATE regnskabs_db SET description = \"$this->description\", amount = \"$this->amount\" 
            WHERE id = \"$this->id\"";

        $this->database_handler->query($sql_query);

    }

    function return_sum_of_income(){

        $sql_query = "SELECT sum(amount) as sum_income FROM regnskabs_db WHERE amount > 0;";

        return $this->database_handler->query($sql_query)->fetch()['sum_income'];

    }

    function return_sum_of_expenses(){

        $sql_query = "SELECT sum(amount) as sum_expenses FROM regnskabs_db WHERE amount < 0;";

        return $this->database_handler->query($sql_query)->fetch()['sum_expenses'];

    }

    function return_net_income(){

        $sql_query = "SELECT sum(amount) as sum_income FROM regnskabs_db";

        return $this->database_handler->query($sql_query)->fetch()['sum_income'];

    }




}