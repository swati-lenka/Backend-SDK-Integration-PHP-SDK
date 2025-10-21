<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\payments\v2\models\request\builders\StandardCheckoutPayRequestBuilder;
use PhonePe\common\exceptions\PhonePeException;
use PhonePe\Env;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Get form data
$amount = isset($_POST['amount']) ? floatval($_POST['amount']) : 0;

// Validate input
if ($amount <= 0) {
    header('Location: index.php?error=' . urlencode('Invalid amount. Please enter a valid amount.'));
    exit;
}

// Convert amount to paisa (smallest currency unit)
$amountInPaisa = (int)($amount * 100);

// Generate unique merchant order ID
$merchantOrderId = 'ORD_' . time() . '_' . rand(1000, 9999);

try {
    // Fetch credentials from .env (your UAT credentials)
    $clientId = $_ENV['CLIENT_ID'] ?? "SWATILENKAUAT_2508061148";
    $clientVersion = (int)($_ENV['CLIENT_VERSION'] ?? 2);
    $clientSecret = $_ENV['CLIENT_SECRET'] ?? "YjE0NmJmZjItNGE2My00MTE1LWI1YWQtMzNlZDIxMWI4M2Y0";
    $env = Env::UAT;  // Use UAT environment for UAT credentials
    
    // Initialize PhonePe Client (singleton pattern)
    $client = StandardCheckoutClient::getInstance(
        clientId: $clientId,
        clientVersion: $clientVersion,
        clientSecret: $clientSecret,
        env: $env
    );
    
    // Build payment request
    // Note: redirectUrl is where user will be redirected after payment completion
    $redirectUrl = $_ENV['REDIRECT_URL'] . '?orderId=' . $merchantOrderId;
    
    $payRequest = StandardCheckoutPayRequestBuilder::builder()
        ->merchantOrderId($merchantOrderId)
        ->amount($amountInPaisa)
        ->message("Payment for Order " . $merchantOrderId)
        ->redirectUrl($redirectUrl)
        ->build();
    
    // Initiate payment
    $payResponse = $client->pay($payRequest);
    
    // Log the payment initiation
    $logFile = __DIR__ . '/logs/payments.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0777, true);
    }
    
    $logData = [
        'timestamp' => date('Y-m-d H:i:s'),
        'merchantOrderId' => $merchantOrderId,
        'amount' => $amount,
        'amountInPaisa' => $amountInPaisa,
        'status' => 'initiated',
        'redirectUrl' => $payResponse->getRedirectUrl()
    ];
    
    file_put_contents($logFile, json_encode($logData, JSON_PRETTY_PRINT) . "\n\n", FILE_APPEND);
    
    // Redirect to PhonePe payment page
    header('Location: ' . $payResponse->getRedirectUrl());
    exit;
    
} catch (PhonePeException $e) {
    // Log the error
    error_log('PhonePe Error: ' . $e->getMessage());
    
    // Redirect back with error message
    header('Location: index.php?error=' . urlencode('Payment initialization failed: ' . $e->getMessage()));
    exit;
} catch (Exception $e) {
    // Log general errors
    error_log('General Error: ' . $e->getMessage());
    
    header('Location: index.php?error=' . urlencode('An unexpected error occurred'));
    exit;
}