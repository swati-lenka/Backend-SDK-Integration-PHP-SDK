# Quick ngrok Setup for PhonePe Testing

## The Problem
PhonePe's UAT environment shows "Network Error" because it cannot reach `http://localhost:8000` for the redirect callback. You need a **public URL**.

## Solution: ngrok (Already Installed! ✅)

### Step 1: Get Your Free ngrok Account
1. Visit: https://dashboard.ngrok.com/signup
2. Sign up for a free account (takes 30 seconds)
3. Copy your authtoken from: https://dashboard.ngrok.com/get-started/your-authtoken

### Step 2: Configure ngrok (One-time setup)
```bash
# Replace YOUR_AUTHTOKEN with the token from step 1
ngrok config add-authtoken YOUR_AUTHTOKEN
```

### Step 3: Start ngrok Tunnel
```bash
# Make sure your PHP server is running on localhost:8000
# Then in a NEW terminal window, run:
ngrok http 8000
```

You'll see output like:
```
Forwarding   https://abc123xyz.ngrok-free.app -> http://localhost:8000
```

**Copy that https URL** (e.g., `https://abc123xyz.ngrok-free.app`)

### Step 4: Update Your .env File
Replace localhost URLs with your ngrok URL:

```env
# PhonePe Payment Gateway Credentials (SDK V2)
CLIENT_ID=SWATILENKAUAT_2508061148
CLIENT_VERSION=2
CLIENT_SECRET=YjE0NmJmZjItNGE2My00MTE1LWI1YWQtMzNlZDIxMWI4M2Y0

# Environment
ENV=UAT

# Application Settings - USE YOUR NGROK URL HERE
APP_URL=https://abc123xyz.ngrok-free.app
CALLBACK_URL=https://abc123xyz.ngrok-free.app/callback.php
REDIRECT_URL=https://abc123xyz.ngrok-free.app/success.php

# Merchant Details
MERCHANT_ID=SWATILENKAUAT_2508061148
```

### Step 5: Test Payment Again!
1. Open your ngrok URL in browser: `https://abc123xyz.ngrok-free.app`
2. Enter amount (e.g., ₹10)
3. Click "Proceed to Payment"
4. Complete payment on PhonePe
5. You'll be redirected back successfully! ✅

---

## Important Notes

- ⚠️ **Keep ngrok running**: Don't close the ngrok terminal while testing
- ⚠️ **URL changes on restart**: Each time you restart ngrok, you get a new URL (update .env again)
- ✅ **Free tier**: ngrok free tier works perfectly for testing
- ✅ **Secure**: ngrok URLs use HTTPS by default

---

## Alternative: Production Testing

If you don't want to use ngrok and have a production domain:

1. Deploy your code to a server with a public domain
2. Update .env with your production URLs
3. Change to production credentials if needed

---

## Need Help?

If you encounter issues:
1. Make sure PHP server is running: `php -S localhost:8000`
2. Make sure ngrok is running: `ngrok http 8000`
3. Update .env with the correct ngrok URL
4. Clear browser cache and try again

The "Network Error" will be fixed once PhonePe can reach your redirect URL! 🚀
