<?php

namespace App\Commands;

use App\Resources\DB;

class Migrate {
  private const PATH = __DIR__ . "/../database/";

  
  public static function main(...$args){
    $migrations = self::getPendingMigrationFiles();
    
    foreach($migrations as $migration){
      $SQL = file_get_contents($migration);
      $result = DB::exec($SQL);

      if($result){
        self::changeMigrationStatus($migration);
      }
    }
  }



  ## AUXILIARY
  private static function getPendingMigrationFiles() {
    $migrations = [];

    foreach(glob(self::PATH ."*") as $file) {
      $basename = basename($file);
      $init = explode('_', $basename)[0];

      if($init != env("MIGRATION_IDENTIFIER")){
        $migrations[] = $file;
      }
    }

    return $migrations;
  }

  private static function changeMigrationStatus($file){
    $basename = basename($file);
    $new_path = self::PATH . env("MIGRATION_IDENTIFIER") . '_'. date('Ymd-His') . '_'. $basename;

    rename($file, $new_path);
  }
}
