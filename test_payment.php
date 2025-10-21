<?php
/**
 * Test Payment Simulator
 * Use this to simulate successful/failed payments without PhonePe's payment page
 * This helps you test your success page and status checking logic
 */

require_once 'vendor/autoload.php';
use Dotenv\Dotenv;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Simulate order ID from URL or create new one
$orderId = isset($_GET['orderId']) ? $_GET['orderId'] : 'ORD_' . time() . '_' . rand(1000, 9999);
$simulateStatus = isset($_GET['status']) ? $_GET['status'] : 'success';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Simulator - PhonePe Integration Test</title>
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
        }
        
        h1 {
            color: #5f259f;
            margin-bottom: 10px;
            text-align: center;
        }
        
        .subtitle {
            text-align: center;
            color: #666;
            margin-bottom: 30px;
            font-size: 14px;
        }
        
        .alert {
            background: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            color: #856404;
        }
        
        .alert strong {
            display: block;
            margin-bottom: 5px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            color: #333;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        input, select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #5f259f;
        }
        
        .btn {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
            margin-top: 10px;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        }
        
        .info {
            background: #e7f3ff;
            border-left: 4px solid #2196F3;
            padding: 15px;
            margin-top: 20px;
            border-radius: 4px;
            font-size: 14px;
        }
        
        .order-info {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .order-info p {
            margin: 5px 0;
            color: #666;
        }
        
        .order-info strong {
            color: #333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 Payment Simulator</h1>
        <p class="subtitle">Test your PhonePe integration without the UAT environment</p>
        
        <div class="alert">
            <strong>⚠️ Testing Mode</strong>
            Use this simulator to test your success page and status checking while the PhonePe UAT environment is unavailable.
        </div>
        
        <div class="order-info">
            <p><strong>Test Order ID:</strong> <?php echo htmlspecialchars($orderId); ?></p>
            <p><strong>Amount:</strong> ₹10.00 (Test Amount)</p>
        </div>
        
        <form method="GET" action="test_payment.php">
            <div class="form-group">
                <label for="orderId">Order ID</label>
                <input type="text" id="orderId" name="orderId" value="<?php echo htmlspecialchars($orderId); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="status">Simulate Payment Status</label>
                <select id="status" name="status">
                    <option value="success" <?php echo $simulateStatus === 'success' ? 'selected' : ''; ?>>✅ Success</option>
                    <option value="failed" <?php echo $simulateStatus === 'failed' ? 'selected' : ''; ?>>❌ Failed</option>
                    <option value="pending" <?php echo $simulateStatus === 'pending' ? 'selected' : ''; ?>>⏳ Pending</option>
                </select>
            </div>
            
            <button type="submit" class="btn">Update Simulation</button>
            
            <a href="success.php?orderId=<?php echo urlencode($orderId); ?>" class="btn btn-secondary" style="display: block; text-align: center; text-decoration: none;">
                Go to Success Page (Test Status Check)
            </a>
        </form>
        
        <div class="info">
            <strong>💡 How to Use:</strong><br>
            1. Click "Go to Success Page" to test your status page<br>
            2. The success page will attempt to fetch status from check_status.php<br>
            3. Since this is a test order, it may show "Could not fetch payment status"<br>
            4. Once PhonePe UAT is working, real orders will work properly<br><br>
            
            <strong>🔧 To Fix the Network Error:</strong><br>
            • Contact PhonePe support to activate your UAT merchant account<br>
            • Or set up ngrok for a public URL (see NGROK_SETUP.md)<br>
            • Or use production credentials (charges will apply)
        </div>
        
        <div style="margin-top: 20px; text-align: center;">
            <a href="index.php" style="color: #5f259f; text-decoration: none; font-weight: 600;">← Back to Payment Form</a>
        </div>
    </div>
</body>
</html>
