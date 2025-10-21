# PhonePe Payment Gateway PHP SDK Integration

This is a complete implementation of PhonePe Payment Gateway using the official PHP SDK v2.

## 📋 Prerequisites

- PHP 8.2 or higher
- Composer installed
- PhonePe Business Account with API credentials
- Production environment credentials (CLIENT_ID, CLIENT_SECRET, CLIENT_VERSION)

## 🚀 Installation Steps

### 1. Install Dependencies

```bash
composer install
```

This will install:
- PhonePe PHP SDK v2
- phpdotenv (for environment variable management)
- jsonmapper (for JSON mapping)

### 2. Configure Environment Variables

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
```

Update the `.env` file with your PhonePe credentials:

```env
CLIENT_ID=your_client_id_here
CLIENT_VERSION=1
CLIENT_SECRET=your_client_secret_here
ENV=PRODUCTION
```

**Note:** Get these credentials from your PhonePe Business Dashboard.

### 3. Start PHP Development Server

```bash
php -S localhost:8000
```

### 4. Access the Application

Open your browser and navigate to:
```
http://localhost:8000
```

## 📁 Project Structure

```
PHPSDK/
├── vendor/                  # Composer dependencies (auto-generated)
├── logs/                    # Callback logs
├── .env                     # Environment variables (not in git)
├── .env.example            # Example environment file
├── .gitignore              # Git ignore rules
├── composer.json           # Composer configuration
├── composer.lock           # Locked versions (auto-generated)
├── index.php               # Landing page with payment form
├── process_payment.php     # Payment processing logic
├── callback.php            # Webhook handler for PhonePe callbacks
├── success.php             # Payment success/status page
├── check_status.php        # API to check order status
└── README.md               # This file
```

## 🔧 Key Files Explained

### index.php
- Landing page with payment form
- Collects customer details and amount
- Beautiful UI with form validation

### process_payment.php
- Processes payment requests
- Initializes PhonePe SDK
- Creates payment session
- Redirects to PhonePe payment page

### callback.php
- Receives webhook notifications from PhonePe
- Verifies callback authenticity
- Logs payment status updates
- Updates your database (implement as needed)

### success.php
- Displays payment status to customer
- Fetches real-time order status
- Shows transaction details

### check_status.php
- API endpoint to check order status
- Returns JSON response with payment details

## 📝 Integration Flow

1. **Customer visits** `index.php` and enters payment details
2. **Form submits to** `process_payment.php`
3. **Payment session created** using PhonePe SDK
4. **Customer redirected** to PhonePe payment page
5. **Customer completes payment** on PhonePe
6. **PhonePe sends webhook** to `callback.php` (server-to-server)
7. **PhonePe redirects customer** to `success.php`
8. **Status page fetches** final status via `check_status.php`

## 🔐 Security Notes

- Never commit `.env` file to version control
- Always validate webhook callbacks using SDK verification
- Use HTTPS in production
- Store sensitive credentials in environment variables
- Implement proper database logging for transactions

## 🧪 Testing

### Test Payment Flow:

1. Start the PHP server: `php -S localhost:8000`
2. Open browser: `http://localhost:8000`
3. Enter test details:
   - Amount: 100
   - Customer Name: Test User
   - Mobile: 9999999999
   - Email: test@example.com
4. Click "Pay with PhonePe"
5. Complete payment on PhonePe page
6. Check payment status

## 📚 PhonePe SDK Methods Used

### Initialize Client
```php
$client = StandardCheckoutClient::getInstance(
    clientId: $clientId,
    clientVersion: $clientVersion,
    clientSecret: $clientSecret,
    env: $env
);
```

### Initiate Payment
```php
$payRequest = StandardCheckoutPayRequestBuilder::newBuilder()
    ->merchantOrderId($merchantOrderId)
    ->amount($amount)
    ->redirectUrl($redirectUrl)
    ->callbackUrl($callbackUrl)
    ->build();

$payResponse = $client->pay($payRequest);
```

### Check Order Status
```php
$statusResponse = $client->getOrderStatus(
    merchantOrderId: $merchantOrderId,
    details: false
);
```

### Verify Callback
```php
$callbackResponse = StandardCheckoutClient::verifyCallbackResponse(
    username: $username,
    password: $password,
    authorization: $authHeader,
    responseBody: $requestBody
);
```

## 🔄 Production Deployment

1. Update `.env` with production URLs
2. Set up SSL certificate (HTTPS required)
3. Configure proper webhook URL in PhonePe dashboard
4. Update `CALLBACK_URL` and `REDIRECT_URL` in `.env`
5. Implement database logging
6. Set up error monitoring
7. Test with production credentials

## 📞 Support

- PhonePe Documentation: https://developer.phonepe.com/
- PhonePe Support: https://www.phonepe.com/contact-us/

## 📄 License

This is a demo integration. Refer to PhonePe's terms of service for production use.

## ⚠️ Important Notes

- This SDK works **only in PRODUCTION environment** (not UAT)
- Requires PHP 8.2 or higher
- Composer installation is mandatory
- Get credentials from PhonePe Business Dashboard
- Always verify callbacks for security
