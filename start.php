<?php

/**
 * Laravel Starter Application - Cross-Platform Setup & Start Script
 * 
 * This script provides a cross-platform alternative to start.sh
 * Works on Windows, Mac, and Linux
 */

echo "🚀 Laravel Starter Application - Setup & Start Script\n";
echo "======================================================\n\n";

/**
 * Run a command and display progress
 */
function runCommand($command, $emoji, $message) {
    echo "{$emoji} {$message}...\n";
    $output = [];
    $return_var = 0;
    exec($command . " 2>&1", $output, $return_var);
    
    if ($return_var !== 0) {
        echo "❌ Failed: " . implode("\n", $output) . "\n";
        exit(1);
    }
    
    echo "✅ Success\n\n";
    return $output;
}

// Check MySQL connection
echo "🔍 Checking MySQL connection...\n";
runCommand('php artisan db:show', '🗃️', 'Database check');

// Install Composer dependencies
runCommand('composer install --no-interaction --prefer-dist --optimize-autoloader', '📦', 'Installing Composer dependencies');

// Install NPM dependencies
runCommand('npm install', '📦', 'Installing NPM dependencies');

// Check .env file
echo "🔑 Checking .env file...\n";
if (!file_exists('.env')) {
    copy('.env.example', '.env');
    runCommand('php artisan key:generate', '🔑', 'Generating application key');
    echo "⚠️  .env file created. Please configure your database settings and run this script again.\n";
    exit(1);
}
echo "✅ .env file exists\n\n";

// Run migrations
runCommand('php artisan migrate --force', '🗃️', 'Running database migrations');

// Seed database
runCommand('php artisan db:seed --force', '🌱', 'Seeding database');

// Clear caches
echo "🧹 Clearing caches...\n";
runCommand('php artisan config:clear', '🧹', 'Clearing config cache');
runCommand('php artisan cache:clear', '🧹', 'Clearing application cache');
runCommand('php artisan view:clear', '🧹', 'Clearing view cache');
runCommand('php artisan route:clear', '🧹', 'Clearing route cache');

// Build frontend assets
runCommand('npm run build', '🎨', 'Building frontend assets');

// Display success message
echo "\n🎉 Application is fully operational!\n";
echo "======================================================\n";
echo "🌐 Application URL: http://localhost:8000\n";
echo "🔐 Admin login:\n";
echo "   Email: admin@example.com\n";
echo "   Password: admin123\n\n";
echo "👤 Regular user login:\n";
echo "   Email: user1@example.com\n";
echo "   Password: password123\n\n";
echo "📝 Starting Laravel development server...\n";
echo "   Press Ctrl+C to stop the server\n";
echo "======================================================\n\n";

// Start Laravel server
passthru('php artisan serve --host=0.0.0.0 --port=8000');

