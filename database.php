<?php
function connectToDatabase() {
  $host = "localhost";
  $username = "postgres";
  $password = "root";
  $database = "EventBookingSystem";

  $conn = pg_connect("host=$host dbname=$database user=$username password=$password");
  if (!$conn) {
    die("Connection failed: " . pg_last_error());
  }

  return $conn;
}
?>
