<?php
// Database connection
$servername = "localhost";
$username = "root"; // Default WAMP username
$password = ""; // Default WAMP password (empty)
$database = "eprocurement"; // Your database name

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Run SQL query to get columns
$result = $conn->query("SHOW COLUMNS FROM users");

// Display column names
if ($result) {
    echo "<h3>Columns in 'users' table:</h3>";
    while ($row = $result->fetch_assoc()) {
        echo $row['Field'] . "<br>";
    }
} else {
    echo "Error: " . $conn->error;
}

// Close connection
$conn->close();
?>
