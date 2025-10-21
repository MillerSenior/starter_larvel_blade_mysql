# Laravel Starter Application

A modern, production-ready full-stack application built with **Laravel 11**, **Livewire 3**, **Alpine.js**, and **Tailwind CSS**. Features user management, role-based access control, and real-time messaging.

## 🚀 Features

- **Modern Tech Stack**: Laravel 11, Livewire 3, Alpine.js, Tailwind CSS
- **Authentication**: Laravel Breeze with session-based auth
- **Role-Based Access Control**: Admin and Regular user roles
- **Real-Time Messaging**: iPhone-style messaging interface with read receipts
- **Admin Dashboard**: Complete user management with CRUD operations
- **Responsive Design**: Beautiful UI that works on all devices
- **Production Ready**: Includes deployment scripts and health checks

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

- **PHP 8.2+** ([Download](https://www.php.net/downloads.php))
- **Composer** ([Download](https://getcomposer.org/download/))
- **Node.js 18+** and **npm** ([Download](https://nodejs.org/))
- **MySQL 8.0+** ([Download](https://dev.mysql.com/downloads/mysql/))

## 🛠️ Installation

### Quick Start (Recommended)

1. **Clone or download this repository**

2. **Create the MySQL database**
   ```sql
   CREATE DATABASE laravel_starter CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

3. **Run the setup script**
   
   **Option A - Using Bash (Mac/Linux):**
   ```bash
   chmod +x start.sh
   ./start.sh
   ```
   
   **Option B - Using PHP (Cross-platform):**
   ```bash
   php start.php
   ```

The script will:
- ✅ Check database connection
- ✅ Install all dependencies
- ✅ Configure environment
- ✅ Run migrations and seeders
- ✅ Build frontend assets
- ✅ Start the development server

### Manual Installation

If you prefer to install manually:

```bash
# 1. Install Composer dependencies
composer install

# 2. Install NPM dependencies
npm install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure your database in .env
# Update DB_DATABASE, DB_USERNAME, DB_PASSWORD

# 6. Run migrations
php artisan migrate

# 7. Seed the database
php artisan db:seed

# 8. Build frontend assets
npm run build

# 9. Start the development server
php artisan serve
```

## 🔐 Default Credentials

After seeding, you can log in with:

**Admin Account:**
- Email: `admin@example.com`
- Password: `admin123`

**Regular User Accounts:**
- Email: `user1@example.com` through `user5@example.com`
- Password: `password123`

## 📁 Project Structure

```
laravel-app/
├── app/
│   ├── Enums/
│   │   └── UserRole.php
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   └── UserManagementController.php
│   │   │   ├── AboutController.php
│   │   │   ├── ContactController.php
│   │   │   ├── HomeController.php
│   │   │   ├── MessageController.php
│   │   │   └── ServicesController.php
│   │   └── Middleware/
│   │       └── EnsureUserIsAdmin.php
│   ├── Livewire/
│   │   ├── Admin/
│   │   │   ├── AdminDashboard.php
│   │   │   ├── UsersCard.php
│   │   │   └── UsersTable.php
│   │   ├── Messages/
│   │   │   ├── MessageList.php
│   │   │   ├── MessageThread.php
│   │   │   └── SendMessage.php
│   │   └── UserCount.php
│   ├── Models/
│   │   ├── Message.php
│   │   └── User.php
│   └── Services/
│       ├── MessageService.php
│       └── UserService.php
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   └── app.js
│   └── views/
│       ├── components/
│       ├── livewire/
│       └── pages/
├── routes/
│   └── web.php
├── start.sh           # Bash deployment script
├── start.php          # PHP deployment script (cross-platform)
└── README.md
```

## 🎨 Key Features Explained

### User Management
- View all users in a sortable, searchable table
- Inline editing of user information
- Toggle user roles (Admin/Regular)
- Delete users with confirmation
- Real-time updates with Livewire

### Messaging System
- iPhone-style message interface
- Real-time message updates (polling every 5 seconds)
- Read receipts
- Conversation threading
- Message to any user in the system

### Admin Dashboard
- Statistics cards showing:
  - Total users
  - New users this month
  - Admin/Regular user counts
  - Message statistics
- Quick actions for common tasks
- Role-based access control

### Pages
- **Home**: Hero section with features grid and user count
- **About**: Mission, vision, timeline, and team section
- **Contact**: Contact form and information
- **Services**: Service offerings with detailed descriptions
- **Messages**: Real-time messaging interface
- **Admin Dashboard**: System overview and management

## 🔧 Development

### Running in Development Mode

```bash
# Start the development server
php artisan serve

# In another terminal, watch for frontend changes
npm run dev
```

### Building for Production

```bash
# Build optimized frontend assets
npm run build

# Clear and optimize Laravel caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## 🧪 Testing

### Health Check

Visit `http://localhost:8000/health` to verify the application and database are working correctly.

Expected response:
```json
{
  "status": "ok",
  "database": "laravel_starter",
  "timestamp": "2024-10-19 12:00:00"
}
```

### Manual Testing Checklist

- [ ] Guest pages accessible (Home, About, Contact, Services)
- [ ] User registration works
- [ ] User login works (both admin and regular users)
- [ ] Admin can access dashboard and user management
- [ ] Regular users cannot access admin routes
- [ ] Messages can be sent and received
- [ ] Livewire components update in real-time
- [ ] Alpine.js interactions work (dropdowns, modals)
- [ ] Mobile responsive design works

## 🚀 Deployment

### Environment Configuration

Update your `.env` file for production:

```env
APP_ENV=production
APP_DEBUG=false
DB_CONNECTION=mysql
DB_HOST=your-database-host
DB_DATABASE=your-database-name
DB_USERNAME=your-database-username
DB_PASSWORD=your-secure-password
```

### Deployment Checklist

1. Set `APP_ENV=production` and `APP_DEBUG=false`
2. Configure your production database
3. Run `composer install --optimize-autoloader --no-dev`
4. Run `npm run build`
5. Run `php artisan migrate --force`
6. Run `php artisan config:cache`
7. Run `php artisan route:cache`
8. Run `php artisan view:cache`
9. Set proper file permissions
10. Configure your web server (Nginx/Apache)

## 🛡️ Security

- Passwords are hashed using Laravel's built-in bcrypt
- CSRF protection enabled on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection via Blade templating
- Role-based access control via middleware
- Session-based authentication

## 📝 Database Schema

### Users Table
- `id`: Primary key
- `name`: User's full name
- `email`: Unique email address
- `password`: Hashed password
- `role`: Enum (admin, regular)
- `email_verified_at`: Timestamp
- `remember_token`: For "remember me" functionality
- `created_at`, `updated_at`: Timestamps

### Messages Table
- `id`: Primary key
- `sender_id`: Foreign key to users
- `receiver_id`: Foreign key to users
- `content`: Message text
- `is_read`: Boolean (default false)
- `created_at`, `updated_at`: Timestamps
- Indexes on: `sender_id`, `receiver_id`, `is_read`

## 🤝 Contributing

Contributions are welcome! Please feel free to submit a Pull Request.

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🆘 Support

If you encounter any issues:

1. Check the [Laravel Documentation](https://laravel.com/docs)
2. Review the [Livewire Documentation](https://livewire.laravel.com/docs)
3. Ensure all prerequisites are installed correctly
4. Verify your database connection in `.env`

## 🎯 What's Next?

Consider adding:
- Email notifications for new messages
- Real-time updates with Laravel Echo and Pusher
- File upload functionality
- Two-factor authentication
- API endpoints with Laravel Sanctum
- Automated testing with PHPUnit

---

Built with ❤️ using Laravel, Livewire, Alpine.js, and Tailwind CSS
