<?php

namespace App\Resources;

use PDO;
use PDOException;

class DB {
  public static function exec($SQL, ...$values){
    $conn = self::conn();

    $stmt = $conn->prepare($SQL);
    return $stmt->execute($values);
  }

  private static function conn(){
    try{
      $conn = new PDO(env("DB_PROV") . ":host=" . env("DB_HOST") . ";dbname=" . env("DB_NAME") . ";charset=utf8mb4", env("DB_USER"), env("DB_PASS"));

      return $conn;
    } catch( PDOException $e ){
        if( $e->errorInfo[1] == 1049 ){
          $conn = new PDO(env("DB_PROV") . ":host=" . env("DB_HOST") . ";charset=utf8mb4", env("DB_USER"), env("DB_PASS"));

          $conn->exec("CREATE DATABASE " . env("DB_NAME"));

          return $conn->exec("USE " . env("DB_NAME"));
        }
    }
  }
}