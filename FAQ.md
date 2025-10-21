# PhonePe PHP SDK - Frequently Asked Questions (FAQ)

## 📋 General Questions

### Q: What is this project?
**A:** This is a complete implementation of PhonePe Payment Gateway integration using the official PhonePe PHP SDK v2. It includes payment collection, refund processing, webhook handling, and a beautiful user interface.

### Q: Do I need a PhonePe business account?
**A:** Yes, you need a PhonePe Business account to get API credentials (CLIENT_ID, CLIENT_SECRET, CLIENT_VERSION). Register at [PhonePe Business](https://business.phonepe.com/).

### Q: Is this free to use?
**A:** The integration code is free. However, PhonePe charges transaction fees for processing payments. Check PhonePe's pricing on their website.

### Q: Can I use this in production?
**A:** Yes! This is production-ready code following PhonePe's best practices. Just ensure you:
- Use HTTPS
- Store credentials securely
- Implement proper error handling
- Add database integration
- Monitor transactions

---

## 🔧 Installation & Setup

### Q: What are the system requirements?
**A:** 
- PHP 8.2 or higher
- Composer (for dependency management)
- PhonePe Business account with API credentials
- Web server (Apache/Nginx) or PHP built-in server

### Q: How do I install the project?
**A:** 
```bash
# Option 1: Using the install script
chmod +x install.sh
./install.sh

# Option 2: Manual installation
composer install
cp .env.example .env
# Update .env with your credentials
php -S localhost:8000
```

### Q: Where do I get my PhonePe credentials?
**A:** 
1. Log in to [PhonePe Business Dashboard](https://business.phonepe.com/)
2. Navigate to the API section
3. Copy your CLIENT_ID, CLIENT_SECRET, and CLIENT_VERSION
4. Paste them in the `.env` file

### Q: Can I test without production credentials?
**A:** No. According to PhonePe documentation, the PHP SDK only works with production credentials. There's no UAT/sandbox mode for the PHP SDK.

### Q: What if Composer installation fails?
**A:** 
```bash
# Clear cache and try again
rm -rf vendor composer.lock
composer clear-cache
composer install

# If still failing, check PHP version
php -v  # Should be 8.2+

# Update Composer
composer self-update
```

---

## 💳 Payment Processing

### Q: How do I process a payment?
**A:** 
1. Customer visits `index.php`
2. Fills the payment form
3. Submits to `process_payment.php`
4. Gets redirected to PhonePe payment page
5. Completes payment
6. Returns to your `success.php` page

### Q: What payment methods are supported?
**A:** PhonePe supports:
- UPI (All UPI apps)
- Debit/Credit Cards
- Net Banking
- PhonePe Wallet
- EMI options

The payment methods are handled by PhonePe - you don't need to implement them separately.

### Q: How do I customize the payment form?
**A:** Edit `index.php` and modify:
- HTML structure (form fields)
- CSS styles (look and feel)
- JavaScript validation (client-side checks)

### Q: Can I add custom fields to the payment form?
**A:** Yes! Add fields in `index.php`, then process them in `process_payment.php`:
```php
// In process_payment.php
$customField = isset($_POST['custom_field']) ? trim($_POST['custom_field']) : '';
```

### Q: What is a Merchant Order ID?
**A:** It's a unique identifier you generate for each payment. Format: `ORD_timestamp_random`. Example: `ORD_1234567890_5678`

### Q: Can I use my own order ID format?
**A:** Yes, but ensure it's:
- Unique for each transaction
- Alphanumeric
- Maximum 36 characters
- No special characters (except underscore/hyphen)

---

## 🔄 Order Status & Callbacks

### Q: How do I check payment status?
**A:** Use `check_status.php`:
```php
GET /check_status.php?orderId=ORD_1234567890_5678
```

Returns JSON with payment details.

### Q: What is a webhook/callback?
**A:** A webhook is a server-to-server notification from PhonePe about payment status. It's sent to your `callback.php` URL.

### Q: Do I need to implement webhooks?
**A:** Yes! Webhooks are essential for:
- Real-time payment updates
- Reliable status tracking
- Handling network failures
- Compliance requirements

### Q: How do I configure the webhook URL?
**A:** 
1. In your `.env` file: Set `CALLBACK_URL=https://yourdomain.com/callback.php`
2. In PhonePe Dashboard: Configure the same URL
3. Ensure your server is publicly accessible

### Q: Why isn't my webhook being called?
**A:** Check:
- ✅ Server is publicly accessible (not localhost)
- ✅ HTTPS is enabled (required in production)
- ✅ Firewall allows incoming connections
- ✅ URL is correctly configured in PhonePe dashboard
- ✅ Server returns HTTP 200 response

### Q: Can I test webhooks on localhost?
**A:** For development, use tools like:
- ngrok: `ngrok http 8000`
- localtunnel: `lt --port 8000`
- serveo: `ssh -R 80:localhost:8000 serveo.net`

These create public URLs pointing to your localhost.

---

## 💰 Refunds

### Q: How do I process a refund?
**A:** Use `refund.php`:
```php
POST /refund.php
{
    "orderId": "ORD_1234567890_5678",
    "amount": 100.00,
    "reason": "Customer requested refund"
}
```

### Q: Can I do partial refunds?
**A:** Yes! Just specify a lower amount than the original transaction.

### Q: How long do refunds take?
**A:** Refund processing time depends on:
- Payment method (3-7 business days for cards)
- Bank processing time
- Customer's bank policies

### Q: How do I check refund status?
**A:** Use `check_refund_status.php`:
```php
GET /check_refund_status.php?refundId=REFUND_1234567890_5678
```

### Q: Can I cancel a refund?
**A:** No. Once initiated, refunds cannot be cancelled. Contact PhonePe support if needed.

---

## 🔒 Security

### Q: Is my payment data secure?
**A:** Yes! 
- All payment processing happens on PhonePe's secure servers
- Your server only initiates payments and receives callbacks
- No card/bank data is stored on your server

### Q: How do I secure the .env file?
**A:** 
```bash
# Set proper permissions
chmod 600 .env

# Never commit to git
# (already in .gitignore)

# Use environment variables in production
export CLIENT_ID="your_id"
export CLIENT_SECRET="your_secret"
```

### Q: Should I verify webhooks?
**A:** YES! Always verify using SDK:
```php
$callbackResponse = StandardCheckoutClient::verifyCallbackResponse(
    username: $username,
    password: $password,
    authorization: $authHeader,
    responseBody: $requestBody
);
```

This is already implemented in `callback.php`.

### Q: What about HTTPS?
**A:** HTTPS is mandatory for production:
- Required by PhonePe
- Protects customer data
- Required for PCI compliance
- Use Let's Encrypt for free SSL

---

## 🐛 Troubleshooting

### Q: Error: "Class 'StandardCheckoutClient' not found"
**A:** 
```bash
# Install dependencies
composer install

# Verify vendor directory exists
ls vendor/

# Check autoload is included
# Ensure process_payment.php has:
require_once 'vendor/autoload.php';
```

### Q: Error: "Invalid credentials"
**A:** 
- Check CLIENT_ID and CLIENT_SECRET in `.env`
- Ensure credentials are from production (not test)
- Remove any extra spaces
- Verify credentials in PhonePe Dashboard

### Q: Error: "Payment initialization failed"
**A:** Check:
- ✅ Amount is valid (> 0)
- ✅ Order ID is unique
- ✅ Redirect URL is valid
- ✅ Callback URL is accessible
- ✅ Internet connection is stable
- ✅ PhonePe API is up (check status page)

### Q: Webhook not receiving callbacks
**A:** 
```bash
# Test webhook endpoint manually
curl -X POST https://yourdomain.com/callback.php \
  -H "Content-Type: application/json" \
  -d '{"test": "data"}'

# Check server logs
tail -f logs/callback.log

# Verify URL in PhonePe dashboard
```

### Q: Payment stuck in "Pending" status
**A:** 
- Wait 5-10 minutes (sometimes delayed)
- Check order status via API
- Look for webhook in logs
- Contact PhonePe support with order ID

### Q: Refund failed
**A:** Check:
- Original payment is completed
- Refund amount ≤ original amount
- Sufficient merchant balance
- Check refund status API for error details

---

## 📱 Testing

### Q: How do I test payments?
**A:** 
1. Go to `http://localhost:8000`
2. Enter test details (use your real mobile for testing)
3. Complete payment on PhonePe page
4. Verify status on success page

### Q: Do I need to pay real money for testing?
**A:** Yes, PhonePe doesn't have a sandbox mode for PHP SDK. Use small amounts (₹1-10) for testing.

### Q: What is test.php for?
**A:** `test.php` is a diagnostic tool that checks:
- Environment configuration
- File structure
- Dependencies
- Logs

Access it at: `http://localhost:8000/test.php`

---

## 🚀 Production Deployment

### Q: What changes for production?
**A:** 
1. Update URLs in `.env`:
   ```env
   APP_URL=https://yourdomain.com
   CALLBACK_URL=https://yourdomain.com/callback.php
   REDIRECT_URL=https://yourdomain.com/success.php
   ```

2. Enable HTTPS/SSL

3. Configure webhook in PhonePe Dashboard

4. Add database integration

5. Set up monitoring/alerts

### Q: Do I need a database?
**A:** Not mandatory, but highly recommended for:
- Order tracking
- Customer history
- Analytics
- Compliance
- Reconciliation

### Q: How do I add database support?
**A:** Example in `process_payment.php`:
```php
// After successful payment initiation
$db->insert('orders', [
    'order_id' => $merchantOrderId,
    'customer_email' => $customerEmail,
    'amount' => $amount,
    'status' => 'pending',
    'created_at' => date('Y-m-d H:i:s')
]);
```

Update in `callback.php`:
```php
// After webhook verification
$db->update('orders', 
    ['status' => $orderState, 'transaction_id' => $transactionId],
    ['order_id' => $merchantOrderId]
);
```

### Q: How do I monitor transactions?
**A:** 
- Check logs in `logs/` directory
- Set up email alerts for failed payments
- Use monitoring tools (New Relic, Datadog)
- Implement admin dashboard
- Regular reconciliation with PhonePe reports

---

## 💡 Best Practices

### Q: What are the best practices?
**A:** 
1. **Always verify webhooks** - Never trust incoming data
2. **Log everything** - Helps with debugging and compliance
3. **Use unique order IDs** - Prevents duplicate charges
4. **Handle errors gracefully** - Show user-friendly messages
5. **Test thoroughly** - Before going live
6. **Monitor transactions** - Set up alerts
7. **Keep SDK updated** - Check for security patches
8. **Backup logs** - For compliance and disputes

### Q: How should I handle failed payments?
**A:** 
```php
try {
    // Payment code
} catch (PhonePeException $e) {
    // Log error
    error_log($e->getMessage());
    
    // Show user-friendly message
    $message = "Payment failed. Please try again.";
    
    // Optional: Send notification to admin
    notifyAdmin($e->getMessage());
    
    // Redirect with error
    header('Location: index.php?error=' . urlencode($message));
}
```

---

## 📞 Support

### Q: Where can I get help?
**A:** 
- **Documentation**: See README.md, QUICKSTART.md
- **PhonePe Support**: [Contact PhonePe](https://www.phonepe.com/contact-us/)
- **PhonePe Docs**: [Developer Portal](https://developer.phonepe.com/)
- **Community**: PhonePe Developer Forums

### Q: How do I report bugs?
**A:** 
- For this integration: Check the code and logs
- For PhonePe SDK: Contact PhonePe support
- Include: Error message, logs, order ID, timestamp

### Q: Can I contribute to this project?
**A:** Yes! This is a reference implementation. Feel free to:
- Improve code
- Add features
- Fix bugs
- Update documentation

---

## 📊 Performance

### Q: How many transactions can this handle?
**A:** Depends on:
- Server resources (CPU, RAM)
- PHP configuration (max execution time, memory limit)
- Database performance
- Network bandwidth

For high volume:
- Use load balancers
- Implement caching
- Optimize database queries
- Use queue for webhooks

### Q: Should I cache anything?
**A:** Yes, consider caching:
- Order status (5-minute TTL)
- Configuration data
- Static content

Don't cache:
- Payment credentials
- Sensitive data
- Real-time status

---

## 🎓 Learning Resources

### Q: Where can I learn more?
**A:** 
- [PhonePe Developer Docs](https://developer.phonepe.com/)
- [PHP Official Docs](https://www.php.net/)
- [Composer Documentation](https://getcomposer.org/doc/)
- This project's documentation files

### Q: What should I learn next?
**A:** 
- Database integration (MySQL/PostgreSQL)
- Advanced error handling
- Security best practices
- Performance optimization
- Payment reconciliation
- Subscription/recurring payments

---

**Still have questions?** Check the [README.md](README.md) or contact PhonePe support!
