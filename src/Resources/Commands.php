<?php

namespace App\Resources;

class Commands {
  private const COMMANDS_MAP = [
    "migrate" => \App\Commands\Migrate::class,
  ];

  public static function runCommand($class, $method = "main", $args = []) {
    $class = self::COMMANDS_MAP[$class];

    if(is_callable([$class, $method])) {
      $class::$method(...$args);
    } else {
      echo "\n\e[41mmethod does not exists. Please check the instruction and try again.\e[0m\n";
    }
  }
}