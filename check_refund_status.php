<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\common\exception\PhonePeException;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

// Set response header
header('Content-Type: application/json');

try {
    // Get refund ID from request
    $merchantRefundId = isset($_GET['refundId']) ? $_GET['refundId'] : '';
    
    if (empty($merchantRefundId)) {
        throw new Exception('Refund ID is required');
    }
    
    // Initialize PhonePe client
    $clientId = $_ENV['CLIENT_ID'];
    $clientVersion = (int) $_ENV['CLIENT_VERSION'];
    $clientSecret = $_ENV['CLIENT_SECRET'];
    $env = Env::PRODUCTION;
    
    $client = StandardCheckoutClient::getInstance(
        clientId: $clientId,
        clientVersion: $clientVersion,
        clientSecret: $clientSecret,
        env: $env
    );
    
    // Check refund status
    $refundStatusResponse = $client->getRefundStatus(
        merchantRefundId: $merchantRefundId
    );
    
    // Return response
    echo json_encode([
        'success' => true,
        'merchantRefundId' => $refundStatusResponse->merchantRefundId,
        'originalOrderId' => $refundStatusResponse->originalMerchantOrderId,
        'refundState' => $refundStatusResponse->refundState,
        'amount' => $refundStatusResponse->amount,
        'refundAttempts' => $refundStatusResponse->refundAttempts ?? []
    ]);
    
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
