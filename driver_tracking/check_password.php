<?php
// Check driver record
$url = "http://192.168.8.170:8000/api/mobile/login";
$data = [
    'email' => 'makda@gmail.com',
    'password' => 'makda123' // Try common password
];

$options = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/json',
        'content' => json_encode($data),
        'timeout' => 5
    ]
]);

$response = @file_get_contents($url, false, $options);
if ($response === false) {
    echo "Try with makda123 - FAILED\n";
} else {
    $result = json_decode($response, true);
    echo "Response:\n" . json_encode($result, JSON_PRETTY_PRINT) . "\n";
}

// Try simple password
$data['password'] = 'password';
$options = stream_context_create([
    'http' => [
        'method'  => 'POST',
        'header'  => 'Content-Type: application/json',
        'content' => json_encode($data),
        'timeout' => 5
    ]
]);

$response = @file_get_contents($url, false, $options);
if ($response === false) {
    echo "Try with 'password' - FAILED\n";
} else {
    $result = json_decode($response, true);
    echo "Response:\n" . json_encode($result, JSON_PRETTY_PRINT) . "\n";
}
?>
