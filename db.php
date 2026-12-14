<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "library_book_inventory";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);

  echo "<h1>Database is not connected!</h1>";
}
