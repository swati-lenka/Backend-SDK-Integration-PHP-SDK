# PhonePe PHP SDK - Quick Start Guide

## 🎯 What You'll Build

A complete payment gateway integration with PhonePe including:
- Payment collection
- Order status tracking
- Refund processing
- Webhook handling
- Beautiful UI

## 📦 Files Created

Your project now includes:

### Core Files
- **composer.json** - Dependency management configuration
- **.env** - Environment variables (credentials)
- **index.php** - Payment form landing page
- **process_payment.php** - Payment processing logic
- **callback.php** - Webhook handler for PhonePe callbacks
- **success.php** - Payment status/success page
- **check_status.php** - API to check payment status

### Additional Features
- **refund.php** - Initiate refunds
- **check_refund_status.php** - Check refund status
- **test.php** - Integration test suite
- **view_logs.php** - Log viewer utility
- **install.sh** - Automated installation script

### Documentation
- **README.md** - Complete documentation
- **QUICKSTART.md** - This file
- **.env.example** - Example environment file

## 🚀 5-Minute Setup

### Step 1: Install Dependencies (2 minutes)

**Option A: Using the install script (Recommended)**
```bash
chmod +x install.sh
./install.sh
```

**Option B: Manual installation**
```bash
composer install
cp .env.example .env
mkdir -p logs
```

### Step 2: Configure Credentials (1 minute)

Open `.env` file and add your PhonePe credentials:

```env
CLIENT_ID=your_client_id_here
CLIENT_SECRET=your_client_secret_here
CLIENT_VERSION=1
```

**Where to get credentials:**
1. Go to [PhonePe Business Dashboard](https://business.phonepe.com/)
2. Navigate to API section
3. Copy your credentials

### Step 3: Start Server (30 seconds)

```bash
php -S localhost:8000
```

### Step 4: Test Integration (1 minute)

Open your browser:
- **Payment Form**: http://localhost:8000
- **Test Suite**: http://localhost:8000/test.php

## 🧪 Testing Your Integration

### Test a Payment

1. Go to http://localhost:8000
2. Enter test details:
   - Amount: `100`
   - Name: `Test User`
   - Mobile: `9999999999`
   - Email: `test@example.com`
3. Click "Pay with PhonePe"
4. Complete payment on PhonePe page
5. You'll be redirected to success page

### View Test Results

Check the test suite: http://localhost:8000/test.php

This shows:
- ✅ Environment configuration
- 📁 File structure check
- 📝 Payment logs
- 🔗 Available endpoints

## 📋 Project Structure

```
PHPSDK/
├── 🎨 Frontend
│   ├── index.php           # Payment form
│   └── success.php         # Success page
│
├── ⚙️ Backend
│   ├── process_payment.php    # Payment processing
│   ├── callback.php           # Webhook handler
│   ├── check_status.php       # Status API
│   ├── refund.php             # Refund processing
│   └── check_refund_status.php # Refund status API
│
├── 🧪 Testing & Utils
│   ├── test.php            # Test suite
│   └── view_logs.php       # Log viewer
│
├── ⚙️ Configuration
│   ├── composer.json       # Dependencies
│   ├── .env               # Credentials (secret)
│   └── .env.example       # Example config
│
├── 📝 Logs
│   └── logs/              # Auto-generated logs
│       ├── payments.log
│       ├── callback.log
│       └── refunds.log
│
└── 📚 Documentation
    ├── README.md          # Full docs
    ├── QUICKSTART.md      # This file
    └── install.sh         # Setup script
```

## 🔄 Integration Flow

```
Customer         Your Server              PhonePe
   |                  |                      |
   |-- Fill form ---->|                      |
   |                  |                      |
   |                  |-- Create payment --->|
   |                  |                      |
   |<----- Redirect to PhonePe --------------|
   |                  |                      |
   |-- Complete pay ->|                      |
   |                  |                      |
   |                  |<-- Webhook callback -|
   |                  |                      |
   |<-- Success page -|                      |
   |                  |                      |
   |                  |-- Check status ----->|
   |                  |<-- Status response --|
```

## 🎨 Customization

### Change Payment Form Design

Edit `index.php` - modify the `<style>` section

### Add Custom Fields

Edit `index.php` - add new form fields
Edit `process_payment.php` - process the new fields

### Customize Success Page

Edit `success.php` - modify the status display

## 🔐 Security Checklist

- [ ] Never commit `.env` file
- [ ] Use HTTPS in production
- [ ] Validate all webhooks
- [ ] Store credentials securely
- [ ] Log all transactions
- [ ] Implement rate limiting
- [ ] Use CSRF protection
- [ ] Sanitize user inputs

## 📊 Monitoring

### View Logs

```bash
# Payment logs
tail -f logs/payments.log

# Callback logs
tail -f logs/callback.log

# Refund logs
tail -f logs/refunds.log
```

Or use the web interface: http://localhost:8000/test.php

## 🐛 Troubleshooting

### "Composer not found"
```bash
# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer
```

### "PHP version too old"
```bash
# Check version
php -v

# Upgrade PHP (macOS with Homebrew)
brew install php@8.2
```

### "Dependencies not installing"
```bash
# Clear cache and reinstall
rm -rf vendor composer.lock
composer install
```

### "Cannot load .env file"
```bash
# Make sure .env exists
cp .env.example .env

# Check file permissions
chmod 644 .env
```

## 🚀 Going to Production

### 1. Update Environment URLs

Edit `.env`:
```env
APP_URL=https://yourdomain.com
CALLBACK_URL=https://yourdomain.com/callback.php
REDIRECT_URL=https://yourdomain.com/success.php
```

### 2. Configure Webhooks

In PhonePe Dashboard:
- Set callback URL: `https://yourdomain.com/callback.php`

### 3. Enable HTTPS

Use Let's Encrypt or your hosting provider's SSL

### 4. Database Integration

Implement order tracking in `process_payment.php`:
```php
// Save order to database
$db->insert('orders', [
    'order_id' => $merchantOrderId,
    'amount' => $amount,
    'status' => 'pending',
    // ...
]);
```

Update status in `callback.php`:
```php
// Update order status
$db->update('orders', [
    'status' => $orderState,
    'transaction_id' => $transactionId
], ['order_id' => $merchantOrderId]);
```

## 📚 Additional Resources

- [PhonePe Documentation](https://developer.phonepe.com/)
- [PHP SDK Reference](https://developer.phonepe.com/payment-gateway/backend-sdk/php-be-sdk/introduction)
- [API Reference](https://developer.phonepe.com/payment-gateway/website-integration/standard-checkout/api-integration/api-reference/authorization)

## 💡 Pro Tips

1. **Always test in production environment** - PhonePe SDK only works with production credentials
2. **Log everything** - Helps with debugging and compliance
3. **Verify webhooks** - Always use SDK verification methods
4. **Handle failures gracefully** - Show user-friendly error messages
5. **Monitor transactions** - Set up alerts for failed payments

## 🎉 You're Ready!

Your PhonePe integration is complete and ready to accept payments!

**Questions?** Check the [full README.md](README.md) for detailed documentation.

**Need help?** Contact PhonePe Support: https://www.phonepe.com/contact-us/
