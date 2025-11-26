# Portfolio Website - Laravel Project

A complete portfolio website built with Laravel featuring both frontend and admin modules.

## Features

### Frontend Module
- Beautiful, responsive homepage with hero section
- Projects showcase with filtering
- About page with skills, experience, and education
- Contact form
- Modern UI with Bootstrap 5

### Admin Module
- Secure authentication system
- Dashboard with statistics
- Project management (CRUD)
- Skills management
- Experience management
- Education management
- Portfolio settings (profile, contact info, social links)

## Installation

1. **Clone the repository**
   ```bash
   cd /var/www/html/Portfolio
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate application key**
   ```bash
   php artisan key:generate
   ```

5. **Configure database**
   Edit `.env` file and set your database credentials:
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=portfolio_db
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed database (optional)**
   ```bash
   php artisan db:seed
   ```

8. **Create storage link**
   ```bash
   php artisan storage:link
   ```

9. **Set permissions**
   ```bash
   chmod -R 775 storage bootstrap/cache
   chown -R www-data:www-data storage bootstrap/cache
   ```

## Default Admin Credentials

After seeding:
- **Email:** admin@example.com
- **Password:** password

**Important:** Change these credentials immediately after first login!

## Usage

### Access Frontend
Visit `http://localhost` or your domain to view the portfolio.

### Access Admin Panel
Visit `http://localhost/admin/login` to access the admin panel.

## Project Structure

```
Portfolio/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Frontend/     # Frontend controllers
│   │       └── Admin/        # Admin controllers
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── seeders/             # Database seeders
├── resources/
│   └── views/
│       ├── frontend/        # Frontend views
│       ├── admin/           # Admin views
│       └── layouts/         # Layout templates
├── routes/
│   └── web.php              # Application routes
└── public/                  # Public assets
```

## Technologies Used

- PHP 8.1+
- Laravel 10
- MySQL
- Bootstrap 5
- Bootstrap Icons

## License

MIT License

