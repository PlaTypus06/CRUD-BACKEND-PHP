<?php

class database {
    protected $conn;

    public function __construct() {
    $this->connect();
    }
    

    protected function connect() {
        $host = "localhost";
        $user = "root";
        $password = "";
        $db = "backEnd";

    $this ->conn = new mysqli($host, $user, $password, $db);

    if ($this ->conn->connect_error) {
        die("Koneksi error" . $this ->conn->connect_error);

    }
    }
}
?>