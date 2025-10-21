# Complete Setup Guide for PhonePe SDK V2 Integration

## ⚠️ Prerequisites Setup

Before you can use this PhonePe integration, you need to install the required tools.

---

## 📦 Step 1: Install Composer (Required)

Composer is not installed on your system. Here's how to install it on macOS:

### Method 1: Using Homebrew (Recommended)

```bash
# Install Homebrew if not already installed
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install Composer
brew install composer

# Verify installation
composer --version
```

### Method 2: Direct Download

```bash
# Download and install Composer
php -r "copy('https://getcomposer.org/installer', 'composer-setup.php');"
php composer-setup.php
php -r "unlink('composer-setup.php');"

# Move to global location
sudo mv composer.phar /usr/local/bin/composer

# Make it executable
sudo chmod +x /usr/local/bin/composer

# Verify installation
composer --version
```

### Method 3: Using the Installation Script

```bash
# Make the install script executable
chmod +x install.sh

# Run it (will guide you through Composer installation if needed)
./install.sh
```

---

## ✅ Step 2: Verify PHP Version

This integration requires PHP 8.2 or higher:

```bash
# Check PHP version
php -v

# Should show: PHP 8.2.x or higher
```

### If PHP version is too old:

```bash
# Install PHP 8.2 using Homebrew
brew install php@8.2

# Link PHP 8.2
brew link php@8.2 --force --overwrite

# Verify
php -v
```

---

## 🔑 Step 3: Get PhonePe V2 Credentials

### Where to Get Credentials:

1. **Visit**: https://business.phonepe.com/
2. **Login** to your merchant account
3. **Navigate** to API/Developer section
4. **Select** V2 Credentials (NOT v1)
5. **Copy**:
   - CLIENT_ID
   - CLIENT_SECRET
   - Ensure version is 2

### Important Notes:
- ⚠️ You MUST use **V2 credentials** (not v1)
- ⚠️ PhonePe SDK v2 works only in **PRODUCTION** mode
- ⚠️ There's no sandbox/test mode for v2

---

## ⚙️ Step 4: Complete Installation

Once Composer is installed, run these commands:

```bash
# Navigate to project directory
cd /Users/swati.lenka/Downloads/PHPSDK

# Install all dependencies
composer install

# This will install:
# - PhonePe PHP SDK v2
# - phpdotenv (environment variables)
# - jsonmapper (JSON mapping)
```

---

## 🔧 Step 5: Configure Your Credentials

### Edit the .env file:

```bash
# Open .env file in editor
nano .env
# or
open -e .env
```

### Update with your V2 credentials:

```env
# PhonePe Payment Gateway Credentials (SDK V2)
CLIENT_ID=YOUR_ACTUAL_CLIENT_ID_HERE
CLIENT_VERSION=2
CLIENT_SECRET=YOUR_ACTUAL_CLIENT_SECRET_HERE

# Environment
ENV=PRODUCTION

# Application URLs (update for production)
APP_URL=http://localhost:8000
CALLBACK_URL=http://localhost:8000/callback.php
REDIRECT_URL=http://localhost:8000/success.php
```

**Replace**:
- `YOUR_ACTUAL_CLIENT_ID_HERE` with your actual Client ID
- `YOUR_ACTUAL_CLIENT_SECRET_HERE` with your actual Client Secret
- Ensure `CLIENT_VERSION=2` (for v2)

---

## 🚀 Step 6: Start the Server

```bash
# Start PHP development server
php -S localhost:8000

# Server will start on http://localhost:8000
```

---

## 🧪 Step 7: Test Your Setup

### Test 1: Environment Check
Open in browser: http://localhost:8000/test.php

This will show:
- ✅ PHP version
- ✅ Composer dependencies
- ✅ Credentials configured
- ✅ File structure

### Test 2: Payment Flow
Open in browser: http://localhost:8000

1. Enter a small amount (₹1-10 for testing)
2. Fill in customer details
3. Click "Pay with PhonePe"
4. Complete payment
5. Check status

---

## 📋 Complete Setup Commands (Copy & Paste)

```bash
# 1. Install Composer (if not installed)
brew install composer

# 2. Navigate to project
cd /Users/swati.lenka/Downloads/PHPSDK

# 3. Install dependencies
composer install

# 4. Edit credentials
nano .env
# Add your CLIENT_ID, CLIENT_SECRET, and set CLIENT_VERSION=2

# 5. Start server
php -S localhost:8000

# 6. Test in browser
# Visit: http://localhost:8000/test.php
```

---

## 🔍 Troubleshooting

### Issue: "composer: command not found"
**Solution**: Install Composer using one of the methods above

### Issue: "PHP version too old"
**Solution**: 
```bash
brew install php@8.2
brew link php@8.2 --force
php -v  # Verify
```

### Issue: "Could not find package phonepe/pg-php-sdk-v2"
**Solution**: This is normal - composer.json has the repository URL configured

### Issue: "Invalid credentials"
**Solution**:
- Ensure you're using V2 credentials (not v1)
- Check for extra spaces in .env
- Verify credentials in PhonePe dashboard
- Ensure CLIENT_VERSION=2

### Issue: "Dependencies not installing"
**Solution**:
```bash
# Clear cache
composer clear-cache
rm -rf vendor composer.lock

# Reinstall
composer install
```

---

## 📁 What Gets Installed

After running `composer install`, you'll have:

```
PHPSDK/
├── vendor/                    ← Created by Composer
│   ├── phonepe/              ← PhonePe SDK v2
│   ├── vlucas/               ← Dotenv package
│   ├── netresearch/          ← JsonMapper
│   └── autoload.php          ← Composer autoloader
│
├── composer.lock             ← Lock file (created)
└── (your existing files)
```

---

## ✅ Verification Checklist

Before starting, ensure:

- [ ] Composer is installed (`composer --version`)
- [ ] PHP 8.2+ is installed (`php -v`)
- [ ] You have PhonePe Business account
- [ ] You have **V2 credentials** (not v1)
- [ ] CLIENT_ID is set in .env
- [ ] CLIENT_SECRET is set in .env
- [ ] CLIENT_VERSION=2 in .env
- [ ] Dependencies installed (`vendor/` folder exists)
- [ ] Server starts successfully (`php -S localhost:8000`)

---

## 🎯 Quick Commands Reference

```bash
# Check if Composer is installed
composer --version

# Check PHP version
php -v

# Install dependencies
composer install

# Update dependencies
composer update

# Clear cache
composer clear-cache

# Start server
php -S localhost:8000

# View logs
tail -f logs/payments.log
```

---

## 📚 Additional Resources

- **Composer Installation**: https://getcomposer.org/download/
- **PhonePe Dashboard**: https://business.phonepe.com/
- **PhonePe Docs**: https://developer.phonepe.com/
- **PHP Installation**: https://www.php.net/downloads

---

## 🎉 You're Ready!

Once you complete all steps:

1. ✅ Composer installed
2. ✅ PHP 8.2+ installed
3. ✅ Dependencies installed (`composer install`)
4. ✅ V2 Credentials configured
5. ✅ Server running

You can start accepting payments! 🚀

---

## 💡 Pro Tips

1. **Test with small amounts** first (₹1-10)
2. **Check logs** in `logs/` directory for debugging
3. **Run test.php** regularly to verify setup
4. **Use ngrok** for local webhook testing
5. **Keep credentials secure** - never commit .env
6. **Monitor PhonePe dashboard** for transactions

---

**Need more help?** Check:
- `README.md` - Complete documentation
- `V2_CREDENTIALS_GUIDE.md` - V2 credentials details
- `FAQ.md` - Common questions
- `QUICKSTART.md` - Quick setup guide

---

**Ready to install?** Run: `brew install composer && composer install`
