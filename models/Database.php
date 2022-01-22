<?php

class Database {

    private string $host = "lmc8ixkebgaq22lo.chr7pe7iynqr.eu-west-1.rds.amazonaws.com";
    private string $username = "bwcktoegcadtavbg";
    private string $pw = "z3jaixr28zl9ohkb";
    private string $database = "jwdb48qa03fo88a3";

    function connect_to_database(): PDO{

        $database_handler = new PDO("mysql:host=$this->host;dbname=$this->database", $this->username, $this->pw);

        return $database_handler;
    }

}