<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PhonePe Payment Gateway - Demo</title>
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
            max-width: 500px;
            width: 100%;
            padding: 40px;
        }
        
        .logo {
            text-align: center;
            margin-bottom: 30px;
        }
        
        .logo h1 {
            color: #5f259f;
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .logo p {
            color: #666;
            font-size: 14px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e8ed;
            border-radius: 8px;
            font-size: 16px;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #5f259f;
            box-shadow: 0 0 0 3px rgba(95, 37, 159, 0.1);
        }
        
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(95, 37, 159, 0.3);
        }
        
        .btn-submit:active {
            transform: translateY(0);
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #5f259f;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 25px;
        }
        
        .info-box p {
            font-size: 13px;
            color: #555;
            line-height: 1.6;
        }
        
        .currency-symbol {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #666;
            font-weight: 600;
        }
        
        .form-group.amount-group {
            position: relative;
        }
        
        .form-group.amount-group input {
            padding-left: 35px;
        }
        
        .error-message {
            background: #fee;
            border-left: 4px solid #f44;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            color: #c33;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <h1>🛒 PhonePe Payment Gateway</h1>
            <p>Secure Payment Integration Demo</p>
        </div>

        <?php if (isset($_GET['error'])): ?>
            <div class="error-message">
                <strong>Error:</strong> <?php echo htmlspecialchars($_GET['error']); ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <p><strong>Test Payment:</strong> This is a demo integration with PhonePe Payment Gateway. Enter the amount to initiate a payment.</p>
        </div>

        <form action="process_payment.php" method="POST" id="paymentForm">
            <div class="form-group amount-group">
                <label for="amount">Amount (₹)</label>
                <span class="currency-symbol">₹</span>
                <input type="number" 
                       id="amount" 
                       name="amount" 
                       placeholder="Enter amount" 
                       min="1" 
                       step="0.01" 
                       required>
            </div>

            <button type="submit" class="btn-submit">
                Pay with PhonePe 🚀
            </button>
        </form>
    </div>

    <script>
        // Form validation
        document.getElementById('paymentForm').addEventListener('submit', function(e) {
            const amount = document.getElementById('amount').value;
            
            if (parseFloat(amount) <= 0) {
                e.preventDefault();
                alert('Please enter a valid amount greater than 0');
                return;
            }
        });
    </script>
</body>
</html>
