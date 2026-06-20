<?php

require 'Medoo.php';
 
// Using Medoo namespace.
use Medoo\Medoo;
 
$database = new Medoo([
	// [required]
	'type' => 'mysql',
	'host' => 'localhost',
	'database' => 'marketsistemi',
	'username' => 'root',
	'password' => '',
 
	// [optional]
	'charset' => 'utf8mb4',
	'port' => 3306
]);

?>