<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\standardCheckout\request\builder\StandardCheckoutRefundRequestBuilder;
use PhonePe\payments\v2\common\exception\PhonePeException;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

// Set response header
header('Content-Type: application/json');

try {
    // Get refund parameters
    $originalOrderId = isset($_POST['orderId']) ? trim($_POST['orderId']) : '';
    $refundAmount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;
    $reason = isset($_POST['reason']) ? trim($_POST['reason']) : 'Customer requested refund';
    
    if (empty($originalOrderId) || $refundAmount <= 0) {
        throw new Exception('Invalid refund parameters');
    }
    
    // Convert amount to paisa
    $refundAmountInPaisa = (int)($refundAmount * 100);
    
    // Generate unique refund ID
    $merchantRefundId = 'REFUND_' . time() . '_' . rand(1000, 9999);
    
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
    
    // Build refund request
    $refundRequest = StandardCheckoutRefundRequestBuilder::newBuilder()
        ->merchantRefundId($merchantRefundId)
        ->originalMerchantOrderId($originalOrderId)
        ->amount($refundAmountInPaisa)
        ->build();
    
    // Initiate refund
    $refundResponse = $client->refund($refundRequest);
    
    // Log the refund
    $logFile = __DIR__ . '/logs/refunds.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $logData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'merchantRefundId' => $merchantRefundId,
        'originalOrderId' => $originalOrderId,
        'refundAmount' => $refundAmount,
        'reason' => $reason,
        'refundState' => $refundResponse->refundState
    ];
    
    file_put_contents($logFile, json_encode($logData, JSON_PRETTY_PRINT) . "\n\n", FILE_APPEND);
    
    // Return success response
    echo json_encode([
        'success' => true,
        'merchantRefundId' => $merchantRefundId,
        'refundState' => $refundResponse->refundState,
        'message' => 'Refund initiated successfully'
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
