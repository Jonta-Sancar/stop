<?php

namespace App\Resources;

class Env {
  public static function get($key, $default = false) {
    $env = self::convertFileToArray();
    return isset($env[$key]) ? $env[$key] : $default;
  }

  private static function convertFileToArray(){
    $file = fopen(__DIR__ ."/../../.env","r");

    $arr = [];

    while ($line = fgets($file)) {
      $line = trim($line);

      if (empty($line) || $line[0] === '#') {
        continue;
      }
      list($key, $value) = explode('=', $line, 2);
      $arr[$key] = trim($value, '"');
    }
    
    return $arr;
  }
}