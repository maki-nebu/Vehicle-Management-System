<?php
$mysqli = new mysqli('localhost', 'root', '', 'final1');

if ($mysqli->connect_error) {
    die('Connection error: ' . $mysqli->connect_error);
}

$result = $mysqli->query("SELECT id, name, email, profile_photo FROM drivers WHERE email = 'makda@gmail.com'");

if ($result) {
    while($row = $result->fetch_assoc()) {
        echo "ID: " . $row['id'] . "\n";
        echo "Name: " . $row['name'] . "\n";
        echo "Email: " . $row['email'] . "\n";
        echo "Profile Photo: " . $row['profile_photo'] . "\n";
    }
} else {
    echo 'Query error: ' . $mysqli->error;
}

$mysqli->close();
?>
