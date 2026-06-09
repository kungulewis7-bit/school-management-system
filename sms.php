<?php

function sendSMS($phone, $message) {

    $username = "YOUR_USERNAME";
    $apiKey   = "YOUR_API_KEY";

    $url = "https://api.africastalking.com/version1/messaging";

    $data = [
        "username" => $username,
        "to" => $phone,
        "message" => $message,
        "from" => "SCHOOL"
    ];

    $headers = [
        "Content-Type: application/x-www-form-urlencoded",
        "apiKey: " . $apiKey
    ];

    $ch = curl_init();

    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

    $response = curl_exec($ch);

    curl_close($ch);

    return $response;
}

?>