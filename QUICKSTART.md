# 🚀 Quick Start Guide

Get the Laravel Starter application running in **5 minutes**!

## Prerequisites Check

Run these commands to verify you have everything installed:

```bash
php --version    # Should be 8.2 or higher
composer --version
node --version   # Should be 18 or higher
npm --version
mysql --version  # Should be 8.0 or higher
```

If any command fails, install the missing software first.

## Step 1: Start MySQL

Make sure MySQL is running on your system.

**Mac (Homebrew):**
```bash
brew services start mysql
```

**Linux:**
```bash
sudo systemctl start mysql
```

**Windows:**
Start MySQL from Services or XAMPP/WAMP control panel.

## Step 2: Create Database

```bash
mysql -u root -p
```

Then in MySQL prompt:
```sql
CREATE DATABASE laravel_starter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;
```

## Step 3: Run the Setup Script

**Option A - Bash (Mac/Linux):**
```bash
./start.sh
```

**Option B - PHP (All platforms):**
```bash
php start.php
```

The script will:
- ✅ Install dependencies
- ✅ Configure environment
- ✅ Run migrations
- ✅ Seed sample data
- ✅ Build frontend
- ✅ Start server on http://localhost:8000

## Step 4: Access the Application

Open your browser to: **http://localhost:8000**

### Login Credentials:

**Admin:**
- Email: `admin@example.com`
- Password: `admin123`

**Regular User:**
- Email: `user1@example.com`
- Password: `password123`

## 🎉 You're Done!

Explore the application:
- 📊 Admin Dashboard: http://localhost:8000/admin/dashboard
- 💬 Messages: http://localhost:8000/messages
- 🏠 Home: http://localhost:8000

## 🔧 Troubleshooting

### "Access denied for user 'root'"
Update `.env` with your MySQL credentials:
```env
DB_USERNAME=your_mysql_username
DB_PASSWORD=your_mysql_password
```

### "SQLSTATE[HY000] [2002] Connection refused"
MySQL isn't running. Start it using the commands in Step 1.

### Port 8000 already in use
Change the port in start script or run manually:
```bash
php artisan serve --port=8080
```

### npm install fails
Try:
```bash
npm cache clean --force
npm install
```

## 📖 Next Steps

- Read the full [README.md](README.md) for detailed documentation
- Customize the views in `resources/views/pages/`
- Add your own features to the existing structure
- Deploy to production following the deployment guide in README

---

Need help? Check the README.md or Laravel documentation at https://laravel.com/docs

