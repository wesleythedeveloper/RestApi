<?php
declare(strict_types=1);
class taskGateway{
    private PDO $conn;
    public function __construct(Database $database){
   $this->conn=$database->getConnection();
    }
    public function getAll():Array{
        $query="SELECT * FROM task ORDER  BY name";
        $stmt=$this->conn->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function get(string $id):Array|false{
        $query="SELECT * FROM task WHERE id=? ;";
        $stmt=$this->conn->prepare($query);
        $result=$stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}