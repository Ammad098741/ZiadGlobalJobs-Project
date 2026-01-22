<?php
$servername = "127.0.0.1";
$username = "root";       // your DB username
$password = "";           // your DB password
$dbname = "ZaidGLobalJobs";  // your DB name

$connection = new mysqli($servername, $username, $password, $dbname);

if ($connection->connect_error) {
  die("Connection failed: " . $connection->connect_error);
}
?>
