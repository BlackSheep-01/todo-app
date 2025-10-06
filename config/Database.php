
<?php

class Database{
    private $db_host= "localhost";
    private $db_user= "root";
    private $db_password= "";
    private $db_name= "todo_project";
    private $port= 3307;
    
    public $connection;

    public function connect(){
        $this->connection= new mysqli($this->db_host, $this->db_user, $this->db_password, $this->db_name, $this->port);
        if($this->connection->connect_error){
            die("Connection failed" . $this->connection->connect_error);
        }
        
        return $this->connection;
    }
}