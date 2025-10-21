<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test PhonePe Integration</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        h1 {
            color: #5f259f;
            margin-bottom: 30px;
        }
        
        .test-section {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .test-section h2 {
            color: #333;
            margin-bottom: 20px;
            border-bottom: 2px solid #5f259f;
            padding-bottom: 10px;
        }
        
        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 15px;
            background: #f8f9fa;
            border-radius: 5px;
            margin-bottom: 10px;
        }
        
        .status-label {
            font-weight: 600;
            color: #555;
        }
        
        .status-value {
            color: #333;
        }
        
        .status-ok {
            color: #28a745;
        }
        
        .status-error {
            color: #dc3545;
        }
        
        .btn {
            padding: 10px 20px;
            background: #5f259f;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-right: 10px;
        }
        
        .btn:hover {
            background: #4a1d7a;
        }
        
        pre {
            background: #f4f4f4;
            padding: 15px;
            border-radius: 5px;
            overflow-x: auto;
            font-size: 12px;
        }
        
        .log-viewer {
            max-height: 400px;
            overflow-y: auto;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🧪 PhonePe Integration Test Suite</h1>
        
        <!-- Environment Check -->
        <div class="test-section">
            <h2>📋 Environment Configuration</h2>
            <?php
            require_once 'vendor/autoload.php';
            use Dotenv\Dotenv;
            
            try {
                $dotenv = Dotenv::createImmutable(__DIR__);
                $dotenv->load();
                
                $checks = [
                    'PHP Version' => [
                        'value' => PHP_VERSION,
                        'status' => version_compare(PHP_VERSION, '8.2.0', '>=') ? 'ok' : 'error'
                    ],
                    'Client ID' => [
                        'value' => !empty($_ENV['CLIENT_ID']) ? 'Configured ✓' : 'Not configured ✗',
                        'status' => !empty($_ENV['CLIENT_ID']) ? 'ok' : 'error'
                    ],
                    'Client Secret' => [
                        'value' => !empty($_ENV['CLIENT_SECRET']) ? 'Configured ✓' : 'Not configured ✗',
                        'status' => !empty($_ENV['CLIENT_SECRET']) ? 'ok' : 'error'
                    ],
                    'Environment' => [
                        'value' => $_ENV['ENV'] ?? 'Not set',
                        'status' => 'ok'
                    ],
                    'Composer Autoload' => [
                        'value' => file_exists('vendor/autoload.php') ? 'Found ✓' : 'Not found ✗',
                        'status' => file_exists('vendor/autoload.php') ? 'ok' : 'error'
                    ],
                ];
                
                foreach ($checks as $label => $check) {
                    $statusClass = $check['status'] === 'ok' ? 'status-ok' : 'status-error';
                    echo "<div class='status-item'>";
                    echo "<span class='status-label'>{$label}:</span>";
                    echo "<span class='status-value {$statusClass}'>{$check['value']}</span>";
                    echo "</div>";
                }
            } catch (Exception $e) {
                echo "<div class='status-item'>";
                echo "<span class='status-error'>Error: " . $e->getMessage() . "</span>";
                echo "</div>";
            }
            ?>
        </div>
        
        <!-- File Structure Check -->
        <div class="test-section">
            <h2>📁 File Structure</h2>
            <?php
            $requiredFiles = [
                'index.php',
                'process_payment.php',
                'callback.php',
                'success.php',
                'check_status.php',
                'refund.php',
                'check_refund_status.php',
                'composer.json',
                '.env',
                'README.md'
            ];
            
            foreach ($requiredFiles as $file) {
                $exists = file_exists(__DIR__ . '/' . $file);
                $statusClass = $exists ? 'status-ok' : 'status-error';
                $status = $exists ? '✓ Found' : '✗ Missing';
                
                echo "<div class='status-item'>";
                echo "<span class='status-label'>{$file}:</span>";
                echo "<span class='status-value {$statusClass}'>{$status}</span>";
                echo "</div>";
            }
            ?>
        </div>
        
        <!-- Quick Actions -->
        <div class="test-section">
            <h2>🚀 Quick Actions</h2>
            <button class="btn" onclick="window.location.href='index.php'">Test Payment Flow</button>
            <button class="btn" onclick="viewLogs('payments')">View Payment Logs</button>
            <button class="btn" onclick="viewLogs('callback')">View Callback Logs</button>
            <button class="btn" onclick="viewLogs('refunds')">View Refund Logs</button>
        </div>
        
        <!-- Logs Viewer -->
        <div class="test-section" id="logsSection" style="display: none;">
            <h2>📝 Logs</h2>
            <div class="log-viewer">
                <pre id="logContent"></pre>
            </div>
        </div>
        
        <!-- Installation Instructions -->
        <div class="test-section">
            <h2>📖 Installation Instructions</h2>
            <ol style="line-height: 2;">
                <li>Run <code>composer install</code> to install dependencies</li>
                <li>Copy <code>.env.example</code> to <code>.env</code></li>
                <li>Update <code>.env</code> with your PhonePe credentials</li>
                <li>Start PHP server: <code>php -S localhost:8000</code></li>
                <li>Open browser: <code>http://localhost:8000</code></li>
            </ol>
        </div>
        
        <!-- API Endpoints -->
        <div class="test-section">
            <h2>🔗 Available Endpoints</h2>
            <div class="status-item">
                <span class="status-label">Payment Form:</span>
                <span class="status-value"><a href="index.php">index.php</a></span>
            </div>
            <div class="status-item">
                <span class="status-label">Process Payment:</span>
                <span class="status-value">process_payment.php (POST)</span>
            </div>
            <div class="status-item">
                <span class="status-label">Check Order Status:</span>
                <span class="status-value">check_status.php?orderId={id}</span>
            </div>
            <div class="status-item">
                <span class="status-label">Webhook Callback:</span>
                <span class="status-value">callback.php (POST)</span>
            </div>
            <div class="status-item">
                <span class="status-label">Success Page:</span>
                <span class="status-value">success.php?orderId={id}</span>
            </div>
            <div class="status-item">
                <span class="status-label">Initiate Refund:</span>
                <span class="status-value">refund.php (POST)</span>
            </div>
            <div class="status-item">
                <span class="status-label">Check Refund Status:</span>
                <span class="status-value">check_refund_status.php?refundId={id}</span>
            </div>
        </div>
    </div>
    
    <script>
        function viewLogs(type) {
            const logsSection = document.getElementById('logsSection');
            const logContent = document.getElementById('logContent');
            
            fetch(`view_logs.php?type=${type}`)
                .then(response => response.text())
                .then(data => {
                    logContent.textContent = data || 'No logs found';
                    logsSection.style.display = 'block';
                    logsSection.scrollIntoView({ behavior: 'smooth' });
                })
                .catch(error => {
                    logContent.textContent = 'Error loading logs: ' + error.message;
                    logsSection.style.display = 'block';
                });
        }
    </script>
</body>
</html>
