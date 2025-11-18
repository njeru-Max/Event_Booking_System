<?php
include 'database.php';
if ($_SERVER["REQUEST_METHOD"] === "POST") {
  // Call the connectToDatabase() function from database.php to get the database connection
  $conn = connectToDatabase();

  // Retrieve the form data
  $username = $_POST["username"];
  $email = $_POST["email"];
  $password = $_POST["password"];

  // Hash the password using bcrypt with a cost factor of 12
  $hashedPassword = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);

  // Prepare the INSERT query
  $query = "INSERT INTO users (username, email, password) VALUES ($1, $2, $3)";

  // Use prepared statements for better security
  $stmt = pg_prepare($conn, "insert_user", $query);

  // Execute the prepared statement with the data
  $result = pg_execute($conn, "insert_user", array($username, $email, $hashedPassword));

  // Check if the insertion was successful
  if ($result) {
    echo "Registration successful!";
  } else {
    echo "Error: Registration failed.";
  }

  // Close the database connection when done
  pg_close($conn);
}
?>
