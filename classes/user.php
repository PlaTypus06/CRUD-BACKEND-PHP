<?php

require_once "config/database.php";

    class users extends database{

    private $table = "users";

    
    //method insert
    public function create($username, $email, $password){
        $querry = "INSERT INTO $this->table (username, email, password) VALUES (?,?,?)";
        $stmt = $this->conn -> prepare($querry);
        $stmt->bind_param("sss", $username, $email, $password);
        return $stmt->execute();
    }

    //method select all
    public function read (){
        $qry = "SELECT * FROM $this->table";
        return $this->conn->query($qry);
    }

    //method select by id

    public function readById($id){
        $qry = "SELECT * FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($qry);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }
    //method update

    public function update($id, $username, $email){
        $querry = "UPDATE $this->table SET username = ?, email = ? WHERE id = ?";
        $stmt = $this->conn->prepare($querry);
        $stmt->bind_param("ssi", $username, $email, $id);
        return $stmt->execute();
    }
    //method delete
    public function delete($id){
        $querry = "DELETE FROM $this->table WHERE id = ?";
        $stmt = $this->conn->prepare($querry);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function showAll(){
        $sql = "SELECT * FROM $this->table";
        return $this->conn->query($sql);
    }
    }
?>