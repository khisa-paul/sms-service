<?php
header("Content-Type: application/json");

// API credentials
$username = "sandbox"; // or production username
$apiKey   = "atsk_d1096945b49d5af339b56f24c576ba13219fd1d6ea8cb7ab552696208ee0c81d6b8f4578"; // replace with your sandbox/production key

if (empty($_REQUEST['to']) || empty($_REQUEST['message'])) {
    echo json_encode(["error" => "Missing 'to' or 'message' parameters"]);
    exit;
}

$to      = $_REQUEST['to'];
$message = $_REQUEST['message'];

// Africa's Talking endpoint
$url = "https://api.sandbox.africastalking.com/version1/messaging";

// cURL request
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "apikey: " . $apiKey,
    "Content-Type: application/x-www-form-urlencoded"
]);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query([
    "username" => $username,
    "to"       => $to,
    "message"  => $message
]));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
if (curl_errno($ch)) {
    echo json_encode(["error" => curl_error($ch)]);
} else {
    echo $response;
}
curl_close($ch);
