<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\models\response\StatusCheckResponse;
use PhonePe\common\exceptions\PhonePeException;
use PhonePe\Env;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

// Set response header to JSON
header('Content-Type: application/json');

try {
    // Get order ID from request
    $merchantOrderId = isset($_GET['orderId']) ? $_GET['orderId'] : '';
    
    if (empty($merchantOrderId)) {
        throw new Exception('Order ID is required');
    }
    
    // Initialize PhonePe client
    $clientId = $_ENV['CLIENT_ID'];
    $clientVersion = (int) $_ENV['CLIENT_VERSION'];
    $clientSecret = $_ENV['CLIENT_SECRET'];
    $env = Env::UAT;  // Use UAT environment for UAT credentials
    
    $client = StandardCheckoutClient::getInstance(
        clientId: $clientId,
        clientVersion: $clientVersion,
        clientSecret: $clientSecret,
        env: $env
    );
    
    // Check order status
    // details = true means fetch payment details including transaction ID
    $orderStatusResponse = $client->getOrderStatus($merchantOrderId, true);
    
    // Extract transaction ID from payment details
    $transactionId = null;
    $paymentDetails = $orderStatusResponse->getPaymentDetails();
    if (!empty($paymentDetails) && is_array($paymentDetails)) {
        $latestPayment = end($paymentDetails);
        if (isset($latestPayment) && method_exists($latestPayment, 'getTransactionId')) {
            $transactionId = $latestPayment->getTransactionId();
        }
    }
    
    // Extract order details
    $response = [
        'success' => true,
        'merchantOrderId' => $orderStatusResponse->getOrderId(),
        'transactionId' => $transactionId,
        'orderState' => $orderStatusResponse->getState(),
        'amount' => $orderStatusResponse->getAmount(),
        'paymentDetails' => $paymentDetails ?? []
    ];
    
    echo json_encode($response);
    
} catch (PhonePeException $e) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage(),
        'errorCode' => $e->getCode()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
