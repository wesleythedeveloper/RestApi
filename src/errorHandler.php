<?php
 declare(strict_types=1);
  class errorHandler{
    public static function handleException(Throwable $exception):void{
        echo json_encode([
            "message"=>$exception->getMessage(),
            "file"=>$exception->getFile()
        ]);
    }
  }