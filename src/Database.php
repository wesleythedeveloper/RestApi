<?php
declare(strict_types=1);
class Database{
    public function __construct(
        private string $host,
        private  string $name,
        private string $user,
        private string $password
    ){
  
    }
  public function getConnection():PDO
  {
     try{
        $dsn="mysql:host={$this->host};dbname={$this->name}; charset=utf8";
     $pdo=new PDO($dsn,$this->user,$this->password,[
      PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,
      PDO::ATTR_EMULATE_PREPARES=>false,
      PDO::ATTR_STRINGIFY_FETCHES=>false
     ]);
     echo json_encode(["message"=>"connected successfully"]);
     return $pdo;
     }
     catch(PDOException $e){
      echo json_encode(["message"=> $e->getMessage()]);
    die("connection Error Occurred" . $e->getMessage());
     }
  }
}