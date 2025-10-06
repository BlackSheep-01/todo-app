
<?php

class Task{
    private $connection;
    private $table= "tasks";
    public $id;   //tasks table columns 
    public $task;
    public $is_completed;
    public $created_at;

    public function __construct($db)
    {
        $this->connection= $db;
    }

    public function create(){
        // prepared statements
        $query= "INSERT INTO " . $this->table . " (task) VALUES (?)";  
        $stmt= $this->connection->prepare($query);  //send the query template to the db, its treated as sql 
        $stmt->bind_param("s", $this->task);    //send the actual user data to the db, its treated as mere data
        return $stmt->execute();
    }

    public function read(){
        $query= "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
        $result= $this->connection->query($query);
        return $result;
    }

    public function complete($id){
        $query= "UPDATE ". $this->table . " SET is_completed = 1 WHERE id = ?";
        $stmt= $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function undoComplete($id){
        $query= "UPDATE ". $this->table . " SET is_completed = 0 WHERE id = ?";
        $stmt= $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

    public function delete($id){
        $query= "DELETE FROM ". $this->table . " WHERE id = ?";
        $stmt= $this->connection->prepare($query);
        $stmt->bind_param("i", $id);
        return $stmt->execute();
    }

}


