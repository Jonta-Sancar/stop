<?php
date_default_timezone_set("America/Bahia");

require_once __DIR__ . "/Resources/Config.php";
use App\Resources\Env;
use App\Resources\Commands;

new Config();

// Auxiliary functions
function env($key, $default = false) {
  return Env::get($key, $default);
}

function run_commands(){
  global $argv;
  
  if(isset($argv[1]) && !empty(trim($argv[1]))) {
    $args = $argv;
    unset($args[0]);
    unset($args[1]);
    
    $command_parts = explode(":", $argv[1]);
    $command = !empty($command_parts[0]) ? $command_parts[0] : null;
    
    if($command === null){
      echo "Command not found";exit;
    }

    $method = !empty($command_parts[1]) ? $command_parts[1] : "main";

    Commands::runCommand($command, $method, $args);
  }
}