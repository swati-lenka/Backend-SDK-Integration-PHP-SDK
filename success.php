<?php

require_once 'vendor/autoload.php';

use PhonePe\payments\v2\standardCheckout\StandardCheckoutClient;
use PhonePe\common\exceptions\PhonePeException;
use PhonePe\Env;
use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(paths: __DIR__);
$dotenv->load();

$merchantOrderId = isset($_GET['orderId']) ? $_GET['orderId'] : '';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Status - PhonePe</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            max-width: 600px;
            width: 100%;
            padding: 40px;
            text-align: center;
        }
        
        .status-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
        
        .status-icon.success {
            color: #28a745;
        }
        
        .status-icon.failed {
            color: #dc3545;
        }
        
        .status-icon.pending {
            color: #ffc107;
        }
        
        h1 {
            color: #333;
            margin-bottom: 15px;
            font-size: 28px;
        }
        
        .order-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin: 30px 0;
            text-align: left;
        }
        
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        
        .detail-row:last-child {
            border-bottom: none;
        }
        
        .detail-label {
            color: #666;
            font-weight: 600;
        }
        
        .detail-value {
            color: #333;
            font-weight: 500;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 20px;
            transition: transform 0.2s ease;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .loading {
            text-align: center;
            padding: 40px;
        }
        
        .spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #5f259f;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 20px;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if (empty($merchantOrderId)): ?>
            <div class="status-icon failed">❌</div>
            <h1>Invalid Request</h1>
            <p>No order ID provided.</p>
            <a href="index.php" class="btn">Back to Home</a>
        <?php else: ?>
            <div class="loading">
                <div class="spinner"></div>
                <p>Fetching payment status...</p>
            </div>
            <div id="statusContainer" style="display: none;">
                <div class="status-icon" id="statusIcon"></div>
                <h1 id="statusTitle"></h1>
                <p id="statusMessage"></p>
                
                <div class="order-details">
                    <div class="detail-row">
                        <span class="detail-label">Order ID:</span>
                        <span class="detail-value" id="orderId"><?php echo htmlspecialchars($merchantOrderId); ?></span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Transaction ID:</span>
                        <span class="detail-value" id="transactionId">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Amount:</span>
                        <span class="detail-value" id="amount">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status:</span>
                        <span class="detail-value" id="status">-</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Date:</span>
                        <span class="detail-value" id="date"><?php echo date('Y-m-d H:i:s'); ?></span>
                    </div>
                </div>
                
                <a href="index.php" class="btn">Make Another Payment</a>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Fetch order status from backend
        <?php if (!empty($merchantOrderId)): ?>
        fetch('check_status.php?orderId=<?php echo urlencode($merchantOrderId); ?>')
            .then(response => response.json())
            .then(data => {
                document.querySelector('.loading').style.display = 'none';
                document.getElementById('statusContainer').style.display = 'block';
                
                const statusIcon = document.getElementById('statusIcon');
                const statusTitle = document.getElementById('statusTitle');
                const statusMessage = document.getElementById('statusMessage');
                
                if (data.orderState === 'COMPLETED') {
                    statusIcon.textContent = '✅';
                    statusIcon.className = 'status-icon success';
                    statusTitle.textContent = 'Payment Successful!';
                    statusMessage.textContent = 'Your payment has been processed successfully.';
                } else if (data.orderState === 'FAILED') {
                    statusIcon.textContent = '❌';
                    statusIcon.className = 'status-icon failed';
                    statusTitle.textContent = 'Payment Failed';
                    statusMessage.textContent = 'Your payment could not be processed. Please try again.';
                } else {
                    statusIcon.textContent = '⏳';
                    statusIcon.className = 'status-icon pending';
                    statusTitle.textContent = 'Payment Pending';
                    statusMessage.textContent = 'Your payment is being processed. Please wait.';
                }
                
                document.getElementById('transactionId').textContent = data.transactionId || '-';
                document.getElementById('amount').textContent = '₹' + (data.amount / 100).toFixed(2);
                document.getElementById('status').textContent = data.orderState;
            })
            .catch(error => {
                document.querySelector('.loading').style.display = 'none';
                document.getElementById('statusContainer').style.display = 'block';
                document.getElementById('statusIcon').textContent = '⚠️';
                document.getElementById('statusIcon').className = 'status-icon failed';
                document.getElementById('statusTitle').textContent = 'Error';
                document.getElementById('statusMessage').textContent = 'Could not fetch payment status.';
            });
        <?php endif; ?>
    </script>
</body>
</html>
