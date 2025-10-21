<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\common\exception\PhonePeException;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

// Get the callback response from PhonePe
$requestHeaders = getallheaders();
$requestBody = file_get_contents('php://input');

try {
    // Extract authorization header
    $authHeader = isset($requestHeaders['Authorization']) ? $requestHeaders['Authorization'] : '';
    
    // Extract username and password from Basic Auth (if applicable)
    // PhonePe sends webhook with authentication
    $username = ''; // Configure as per PhonePe documentation
    $password = ''; // Configure as per PhonePe documentation
    
    // Verify the callback response
    $callbackResponse = StandardCheckoutClient::verifyCallbackResponse(
        username: $username,
        password: $password,
        authorization: $authHeader,
        responseBody: $requestBody
    );
    
    // Extract payment details
    $merchantOrderId = $callbackResponse->merchantOrderId;
    $transactionId = $callbackResponse->transactionId;
    $eventType = $callbackResponse->eventType;
    $orderState = $callbackResponse->orderState;
    
    // Log the callback for debugging
    $logFile = __DIR__ . '/logs/callback.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $logData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'merchantOrderId' => $merchantOrderId,
        'transactionId' => $transactionId,
        'eventType' => $eventType,
        'orderState' => $orderState,
        'rawBody' => $requestBody
    ];
    
    file_put_contents($logFile, json_encode($logData, JSON_PRETTY_PRINT) . "\n\n", FILE_APPEND);
    
    // Update your database with payment status
    // updatePaymentStatus($merchantOrderId, $orderState, $transactionId);
    
    // Respond with HTTP 200 to acknowledge receipt
    http_response_code(200);
    echo json_encode(['status' => 'success', 'message' => 'Callback processed']);
    
} catch (PhonePeException $e) {
    // Log the error
    error_log('PhonePe Callback Error: ' . $e->getMessage());
    
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
