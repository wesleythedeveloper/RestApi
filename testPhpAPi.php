<?php
header("Content-type:application/json");
require_once dirname(__DIR__) . "/web2/vendor/autoload.php";
set_exception_handler("errorHandler::handleException");
$dotenv=Dotenv\Dotenv::createImmutable(dirname(__DIR__ . "/web2"));
$dotenv->load();
$parsedUrl=parse_url($_SERVER["REQUEST_URI"],PHP_URL_PATH);
$parts=explode("/",$parsedUrl);
$length=count($parts);
switch($_SERVER["REQUEST_METHOD"]){
    case "POST":
      //  echo json_encode([
      //    "data"=>$_POST["data"]
      //  ]);
    case "GET":
     http_response_code(200);
     echo json_encode([
        "message"=> "Method Supported",
        "url_length"=>$length,
        "url"=>$parts
     ]);
     break;
    default:
     http_response_code(405);
     echo json_encode([
        "message"=>"Method Not Supported"
     ]);
     break;
}
$id=$parts[$length-1];
 $Database=new Database($_ENV["DB_HOST"],$_ENV["DB_NAME"],$_ENV["DB_USER"],$_ENV["DB_PASS"]);
  $taskGateway= new taskGateway($Database);
   $newController=new taskController($taskGateway);
   $newController->checkRequestMethod($_SERVER["REQUEST_METHOD"],$parts[$length-1]);