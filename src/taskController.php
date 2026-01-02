<?php
declare(strict_types=1);
class taskController{
  public function __construct(private taskGateway $gateway){

  }
    public function checkRequestMethod(string $method,?string $id):void{
      // $task=$this->gateway->get($id);
      // if(!$task){
      //    $this->resourceNotFound($id);
      //    return;
      // }
      switch($method){
        case "POST":
             http_response_code(200);
            $data=(array)json_decode(file_get_contents("php://input"),true);
            var_dump($data);
             $task=$this->gateway->get($id);
      if(!$task){
         $this->resourceNotFound($id);
         return;
      }
      echo json_encode(["users"=>$task]);
             break;
        case "GET":
            echo json_encode(["users"=>$this->gateway->getAll()]);
            http_response_code(200);
            header("Allow:GET,POST");
            break;
        default:
            http_response_code(405);
            echo "Method Not Supported";
            break;   
      }
    }
      private function resourceNotFound(?string $id){
        http_response_code(404);
        echo json_encode([
          "message"=>"Task with id: $id not found"
        ]);
      }
}