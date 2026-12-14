<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_book_inventory";

try {
  $conn = new mysqli($servername, $username, $password, $dbname);
} catch (\Throwable $th) {
  echo "<h1>Database is not connected!</h1>";
}
