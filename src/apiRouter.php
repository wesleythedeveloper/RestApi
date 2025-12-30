<?php
declare(strict_types=1);
class apiRouter{
    public function checkRequestMethod(string $method,?string $id):void{
      switch($method){
        case "POST":
        case "GET":
            http_response_code(200);
            header("Allow:GET,POST");
            echo "Yesss";
            break;
        default:
            http_response_code(405);
            echo "yeuwk";
            break;   
      }
    }
}