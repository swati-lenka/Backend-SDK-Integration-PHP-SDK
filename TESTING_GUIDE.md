# PhonePe Integration Testing Guide

## Network Error Fix

If you're seeing a "Network Error" on PhonePe's payment page, this is likely because:

### Issue: Localhost URLs Not Accessible by PhonePe

PhonePe's UAT environment may require a **publicly accessible URL** for the redirect callback.

### Solution: Use ngrok (Recommended for Local Testing)

#### Step 1: Install ngrok
```bash
# Install ngrok via Homebrew
brew install ngrok

# Or download from https://ngrok.com/download
```

#### Step 2: Start ngrok tunnel
```bash
# In a new terminal, run:
ngrok http 8000
```

This will give you a public URL like: `https://abc123.ngrok.io`

#### Step 3: Update your .env file
```env
# Replace localhost with your ngrok URL
APP_URL=https://abc123.ngrok.io
CALLBACK_URL=https://abc123.ngrok.io/callback.php
REDIRECT_URL=https://abc123.ngrok.io/success.php
```

#### Step 4: Restart PHP Server
The PHP server should still run on localhost:8000 (ngrok will tunnel to it)

#### Step 5: Test Payment
1. Visit your ngrok URL: `https://abc123.ngrok.io`
2. Enter amount and proceed with payment
3. PhonePe can now reach your redirect URL

---

## Alternative: Check PhonePe Dashboard Configuration

### Verify UAT Account Setup

1. Login to PhonePe Business Dashboard: https://business.phonepe.com/
2. Go to **Developers** → **API Credentials**
3. Verify your UAT credentials are:
   - **Client ID**: `SWATILENKAUAT_2508061148`
   - **Status**: Active
   - **Environment**: UAT

### Check Webhook/Redirect URL Whitelist

Some payment gateways require you to whitelist redirect URLs:

1. Check if PhonePe requires whitelisting redirect domains
2. Add your ngrok URL or production URL to the whitelist
3. For localhost testing, ngrok is the recommended approach

---

## Testing Without Public URL

If you cannot use ngrok, you can:

### Option 1: Test on PhonePe's Test Cards
PhonePe provides test card numbers for UAT that don't require actual payment

### Option 2: Use Production Credentials
**⚠️ Warning**: Only if you have verified production credentials
- Update CLIENT_ID and CLIENT_SECRET in .env
- Change `Env::UAT` to `Env::PRODUCTION` in process_payment.php and check_status.php
- Use real payment methods (charges will apply)

---

## Common Network Error Causes

1. **Localhost not accessible**: PhonePe servers cannot reach `http://localhost:8000`
2. **Firewall blocking**: Check if firewall is blocking incoming connections
3. **Invalid redirect URL format**: Ensure URL is properly formatted
4. **Account not activated**: UAT merchant account might need activation
5. **API credentials issue**: Double-check CLIENT_ID and CLIENT_SECRET

---

## Contact PhonePe Support

If the issue persists:
- Email: support@phonepe.com
- Developer Support: https://developer.phonepe.com/support
- Provide them with:
  - Your Merchant ID: `SWATILENKAUAT_2508061148`
  - Error message: "Network Error"
  - Environment: UAT
