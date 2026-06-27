<?php

class Config {
  public function __construct() {
    self::autoload();
  }
  
  // AUTOLOAD DEFINITION
  private static function PSR4Applyer($path){
    $map = [
      "App/" => "src/",
    ];
    $new_path = str_replace(array_keys($map), array_values($map), $path);
  
    return $new_path;
  }
  
  private static function autoload(){
    spl_autoload_register(function ($class) {
      $APP_DIR = str_replace(DIRECTORY_SEPARATOR . "src" . DIRECTORY_SEPARATOR . "Resources", '', __DIR__) . DIRECTORY_SEPARATOR;

      $file = $APP_DIR . str_replace('\\', '/', $class) . '.php';
  
      $file = self::PSR4Applyer($file);
  
      if (file_exists($file)) {
        require_once $file;
      } else {
        throw new Exception("Cannot load class $class from file $file");
      }
    });
  } 
}
