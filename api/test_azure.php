<?php

$endpoint = getenv('AZURE_FACE_ENDPOINT') ?: "https://face-liveness-ai.cognitiveservices.azure.com/";
$apiKey   = getenv('AZURE_FACE_SUBSCRIPTION_KEY') ?: "";

$url = $endpoint . "face/v1.2-preview.1/detectLiveness/singleModal/sessions";

$data = [
    "livenessOperationMode" => "Passive"
];

$ch = curl_init($url);

curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST => true,
    CURLOPT_HTTPHEADER => [
        "Ocp-Apim-Subscription-Key: $apiKey",
        "Content-Type: application/json"
    ],
    CURLOPT_POSTFIELDS => json_encode($data)
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP CODE: " . $httpCode . "\n\n";
echo $response;
