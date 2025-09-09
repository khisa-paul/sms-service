<?php
// send_sms.php
header("Content-Type: application/json");

// --- CONFIG ---
// Sandbox credentials
$username   = "sandbox";  
$apiKey     = "atsk_d1096945b49d5af339b56f24c576ba13219fd1d6ea8cb7ab552696208ee0c81d6b8f4578";   // Replace with your sandbox API key
$from       = "sandbox";  

// --- INPUT ---
if (!isset($_GET['to']) || !isset($_GET['message'])) {
    echo json_encode([
        "success" => false,
        "error"   => "Missing 'to' or 'message' parameters"
    ]);
    exit;
}

$to      = $_GET['to'];
$message = $_GET['message'];

// --- CURL SEND SMS ---
$url = "https://api.sandbox.africastalking.com/version1/messaging";
$data = http_build_query([
    "username" => $username,
    "to"       => $to,
    "message"  => $message,
    "from"     => $from
]);

$headers = [
    "apikey: " . $apiKey,
    "Accept: application/json"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

$response = curl_exec($ch);

if ($response === false) {
    echo json_encode([
        "success" => false,
        "error"   => "Curl error: " . curl_error($ch)
    ]);
} else {
    echo $response; // Africa’s Talking raw response
}

curl_close($ch);
