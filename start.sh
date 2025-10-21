#!/bin/bash

echo "🚀 Laravel Starter Application - Setup & Start Script"
echo "======================================================"
echo ""

# Check if MySQL is accessible
echo "🔍 Checking MySQL connection..."
php artisan db:show || { echo "❌ Database connection failed. Please check your .env configuration."; exit 1; }
echo "✅ Database connected successfully"
echo ""

# Install Composer dependencies
echo "📦 Installing Composer dependencies..."
composer install --no-interaction --prefer-dist --optimize-autoloader
if [ $? -ne 0 ]; then
    echo "❌ Composer install failed"
    exit 1
fi
echo "✅ Composer dependencies installed"
echo ""

# Install NPM dependencies
echo "📦 Installing NPM dependencies..."
npm install
if [ $? -ne 0 ]; then
    echo "❌ NPM install failed"
    exit 1
fi
echo "✅ NPM dependencies installed"
echo ""

# Check .env file
echo "🔑 Checking .env file..."
if [ ! -f .env ]; then
    cp .env.example .env
    php artisan key:generate
    echo "⚠️  .env file created. Please configure your database settings and run this script again."
    exit 1
fi
echo "✅ .env file exists"
echo ""

# Run database migrations
echo "🗃️  Running database migrations..."
php artisan migrate --force
if [ $? -ne 0 ]; then
    echo "❌ Database migration failed"
    exit 1
fi
echo "✅ Migrations completed"
echo ""

# Seed database
echo "🌱 Seeding database..."
php artisan db:seed --force
if [ $? -ne 0 ]; then
    echo "❌ Database seeding failed"
    exit 1
fi
echo "✅ Database seeded"
echo ""

# Clear caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
echo "✅ Caches cleared"
echo ""

# Build frontend assets
echo "🎨 Building frontend assets..."
npm run build
if [ $? -ne 0 ]; then
    echo "❌ Frontend build failed"
    exit 1
fi
echo "✅ Frontend assets built"
echo ""

# Start Laravel development server
echo "🚀 Starting Laravel development server..."
php artisan serve --host=0.0.0.0 --port=8000 &
SERVER_PID=$!

# Wait for server to be ready
echo "⏳ Waiting for server to be ready..."
sleep 3

# Check server health
echo "🏥 Checking server health..."
MAX_RETRIES=10
RETRY_COUNT=0
while [ $RETRY_COUNT -lt $MAX_RETRIES ]; do
    if curl -s http://localhost:8000/health > /dev/null 2>&1; then
        echo "✅ Server is healthy and running"
        break
    fi
    RETRY_COUNT=$((RETRY_COUNT + 1))
    if [ $RETRY_COUNT -eq $MAX_RETRIES ]; then
        echo "❌ Server health check failed after $MAX_RETRIES attempts"
        kill $SERVER_PID 2>/dev/null
        exit 1
    fi
    echo "⏳ Still waiting... (attempt $RETRY_COUNT/$MAX_RETRIES)"
    sleep 2
done

echo ""
echo "🎉 Application is fully operational!"
echo "======================================================"
echo "🌐 Application URL: http://localhost:8000"
echo "🔐 Admin login:"
echo "   Email: admin@example.com"
echo "   Password: admin123"
echo ""
echo "👤 Regular user login:"
echo "   Email: user1@example.com"
echo "   Password: password123"
echo ""
echo "📝 Press Ctrl+C to stop the server"
echo "======================================================"
echo ""

# Wait for server process
wait $SERVER_PID

