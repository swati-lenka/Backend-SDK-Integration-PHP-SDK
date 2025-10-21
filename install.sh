#!/bin/bash

# PhonePe PHP SDK Installation Script
# This script helps you set up the PhonePe Payment Gateway integration

echo "============================================"
echo "  PhonePe PHP SDK Installation Script"
echo "============================================"
echo ""

# Check PHP version
echo "✓ Checking PHP version..."
PHP_VERSION=$(php -r 'echo PHP_VERSION;')
echo "  PHP Version: $PHP_VERSION"

if php -r 'exit(version_compare(PHP_VERSION, "8.2.0", ">=") ? 0 : 1);'; then
    echo "  ✓ PHP version is compatible"
else
    echo "  ✗ PHP 8.2 or higher is required"
    exit 1
fi

echo ""

# Check if Composer is installed
echo "✓ Checking Composer..."
if ! command -v composer &> /dev/null; then
    echo "  ✗ Composer is not installed"
    echo "  Please install Composer from https://getcomposer.org/"
    exit 1
else
    echo "  ✓ Composer is installed"
fi

echo ""

# Install dependencies
echo "✓ Installing dependencies..."
composer install

if [ $? -eq 0 ]; then
    echo "  ✓ Dependencies installed successfully"
else
    echo "  ✗ Failed to install dependencies"
    exit 1
fi

echo ""

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "✓ Creating .env file..."
    cp .env.example .env
    echo "  ✓ .env file created"
    echo "  ⚠ Please update .env with your PhonePe credentials"
else
    echo "  ℹ .env file already exists"
fi

echo ""

# Create logs directory
echo "✓ Creating logs directory..."
mkdir -p logs
chmod 755 logs
echo "  ✓ Logs directory created"

echo ""

# Display next steps
echo "============================================"
echo "  Installation Complete!"
echo "============================================"
echo ""
echo "Next Steps:"
echo "1. Update .env file with your PhonePe credentials:"
echo "   - CLIENT_ID"
echo "   - CLIENT_SECRET"
echo "   - CLIENT_VERSION"
echo ""
echo "2. Get credentials from PhonePe Business Dashboard:"
echo "   https://business.phonepe.com/"
echo ""
echo "3. Start the development server:"
echo "   php -S localhost:8000"
echo ""
echo "4. Open in browser:"
echo "   http://localhost:8000"
echo ""
echo "5. Run tests:"
echo "   http://localhost:8000/test.php"
echo ""
echo "============================================"
echo "  Happy coding! 🚀"
echo "============================================"
