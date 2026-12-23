<?php

// Direct database connection
$mysqli = new mysqli('localhost', 'root', '', 'final1');

if ($mysqli->connect_error) {
    die('Connection failed: ' . $mysqli->connect_error);
}

echo "Connected to database\n\n";

// Get current value
$result = $mysqli->query("SELECT id, name, email, profile_photo FROM drivers WHERE email = 'makda@gmail.com'");
$row = $result->fetch_assoc();

echo "Before:\n";
echo "ID: " . $row['id'] . "\n";
echo "Name: " . $row['name'] . "\n";
echo "Email: " . $row['email'] . "\n";
echo "Profile Photo: " . ($row['profile_photo'] ?? 'NULL') . "\n\n";

// Update
$update = $mysqli->query("UPDATE drivers SET profile_photo = 'drivers/makda_profile.jpg' WHERE email = 'makda@gmail.com'");

if ($update) {
    echo "Updated successfully\n\n";
} else {
    echo "Update failed: " . $mysqli->error . "\n";
}

// Verify
$result = $mysqli->query("SELECT id, name, email, profile_photo FROM drivers WHERE email = 'makda@gmail.com'");
$row = $result->fetch_assoc();

echo "After:\n";
echo "ID: " . $row['id'] . "\n";
echo "Name: " . $row['name'] . "\n";
echo "Email: " . $row['email'] . "\n";
echo "Profile Photo: " . ($row['profile_photo'] ?? 'NULL') . "\n";

// Check if file exists
$file_path = 'storage/app/public/' . $row['profile_photo'];
echo "\nFile exists: " . (file_exists($file_path) ? 'YES' : 'NO') . "\n";
if (file_exists($file_path)) {
    echo "File size: " . filesize($file_path) . " bytes\n";
}

$mysqli->close();
?>
